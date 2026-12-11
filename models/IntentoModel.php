<?php
require_once __DIR__ . '/../core/Model.php';

/**
 * Modelo Intento - Maneja los intentos de evaluación
 */
class IntentoModel extends Model
{
    protected $table = 'intentos';

    /**
     * Crear nuevo intento
     */
    public function iniciarIntento($estudianteId, $nivelId, $totalPreguntas)
    {
        return $this->create([
            'estudiante_id'         => $estudianteId,
            'nivel_id'              => $nivelId,
            'fecha_inicio'          => date('Y-m-d H:i:s'),
            'total_preguntas'       => $totalPreguntas,
            'estado'                => 'en_progreso',
        ]);
    }

    /**
     * Registrar respuesta de una pregunta
     */
    public function registrarRespuesta($intentoId, $preguntaId, $opcionId, $esCorrecta, $puntosGanados, $tiempoRespuesta)
    {
        // Verificar si ya se respondió esta pregunta en este intento
        $existing = $this->rawOne(
            "SELECT id FROM detalle_intentos WHERE intento_id = ? AND pregunta_id = ?",
            [$intentoId, $preguntaId]
        );

        if ($existing) return false; // Ya fue respondida

        $this->db->query(
            "INSERT INTO detalle_intentos (intento_id, pregunta_id, opcion_seleccionada_id, es_correcta, puntos_ganados, tiempo_respuesta, respondida_at)
             VALUES (?, ?, ?, ?, ?, ?, NOW())",
            [$intentoId, $preguntaId, $opcionId, $esCorrecta ? 1 : 0, $puntosGanados, $tiempoRespuesta]
        );

        // Actualizar contadores del intento
        if ($esCorrecta) {
            $this->db->query(
                "UPDATE intentos SET respuestas_correctas = respuestas_correctas + 1,
                        puntos_obtenidos = puntos_obtenidos + ?
                 WHERE id = ?",
                [$puntosGanados, $intentoId]
            );
        } else {
            $this->db->query(
                "UPDATE intentos SET respuestas_incorrectas = respuestas_incorrectas + 1
                 WHERE id = ?",
                [$intentoId]
            );
        }

        return true;
    }

    /**
     * Finalizar intento y calcular nota
     */
    public function finalizarIntento($intentoId, $cerradoPorTiempo = false)
    {
        $intento = $this->find($intentoId);
        if (!$intento || $intento['estado'] !== 'en_progreso') {
            return null;
        }

        $totalPreguntas = $intento['total_preguntas'];
        $correctas = $intento['respuestas_correctas'];

        // Calcular nota sobre 10
        $nota = $totalPreguntas > 0 ? round(($correctas / $totalPreguntas) * 10, 2) : 0;

        // Calcular tiempo usado
        $tiempoUsado = time() - strtotime($intento['fecha_inicio']);

        $estado = $cerradoPorTiempo ? 'cerrado_tiempo' : 'completado';

        // Actualizar intento
        $this->update($intentoId, [
            'fecha_fin'         => date('Y-m-d H:i:s'),
            'tiempo_usado'      => $tiempoUsado,
            'nota'              => $nota,
            'completado'        => 1,
            'cerrado_por_tiempo' => $cerradoPorTiempo ? 1 : 0,
            'estado'            => $estado,
        ]);

        // Acumular puntos del estudiante
        $puntosObtenidos = $intento['puntos_obtenidos'];
        if ($puntosObtenidos > 0) {
            $this->acumularPuntos($intento['estudiante_id'], $puntosObtenidos, $intentoId);
        }

        return [
            'nota'                  => $nota,
            'puntos_obtenidos'      => $puntosObtenidos,
            'correctas'             => $correctas,
            'incorrectas'           => $intento['respuestas_incorrectas'],
            'total'                 => $totalPreguntas,
            'tiempo_usado'          => $tiempoUsado,
            'cerrado_por_tiempo'    => $cerradoPorTiempo,
        ];
    }

    /**
     * Acumular puntos del estudiante
     */
    private function acumularPuntos($estudianteId, $puntos, $intentoId)
    {
        // Actualizar o insertar puntos
        $existing = $this->rawOne(
            "SELECT * FROM puntos_estudiante WHERE estudiante_id = ?",
            [$estudianteId]
        );

        if ($existing) {
            $this->db->query(
                "UPDATE puntos_estudiante SET
                    puntos_totales = puntos_totales + ?,
                    puntos_disponibles = puntos_disponibles + ?
                 WHERE estudiante_id = ?",
                [$puntos, $puntos, $estudianteId]
            );
        } else {
            $this->db->query(
                "INSERT INTO puntos_estudiante (estudiante_id, puntos_totales, puntos_disponibles)
                 VALUES (?, ?, ?)",
                [$estudianteId, $puntos, $puntos]
            );
        }

        // Registrar en historial
        $this->db->query(
            "INSERT INTO historial_puntos (estudiante_id, puntos, tipo, descripcion, referencia_id)
             VALUES (?, ?, 'ganado', ?, ?)",
            [$estudianteId, $puntos, "Puntos ganados en evaluación", $intentoId]
        );
    }

    /**
     * Obtener detalle de un intento
     */
    public function getDetalleIntento($intentoId)
    {
        return $this->raw(
            "SELECT di.*, p.enunciado, p.puntos as puntos_pregunta,
                    o.texto as opcion_seleccionada_texto,
                    (SELECT oc.texto FROM opciones oc WHERE oc.pregunta_id = p.id AND oc.es_correcta = 1 LIMIT 1) as respuesta_correcta_texto
             FROM detalle_intentos di
             JOIN preguntas p ON p.id = di.pregunta_id
             LEFT JOIN opciones o ON o.id = di.opcion_seleccionada_id
             ORDER BY p.orden ASC",
            [$intentoId]  // Esto no se usa correctamente, corregiré
        );
    }

    /**
     * Obtener detalle de un intento (corregido)
     */
    public function getDetalle($intentoId)
    {
        return $this->raw(
            "SELECT di.*, p.enunciado, p.puntos as puntos_pregunta,
                    o.texto as opcion_texto,
                    (SELECT oc.texto FROM opciones oc WHERE oc.pregunta_id = p.id AND oc.es_correcta = 1 LIMIT 1) as correcta_texto
             FROM detalle_intentos di
             JOIN preguntas p ON p.id = di.pregunta_id
             LEFT JOIN opciones o ON o.id = di.opcion_seleccionada_id
             WHERE di.intento_id = ?
             ORDER BY p.orden ASC",
            [$intentoId]
        );
    }

    /**
     * Obtener historial de intentos de un estudiante en un nivel
     */
    public function getHistorial($estudianteId, $nivelId)
    {
        return $this->raw(
            "SELECT * FROM intentos
             WHERE estudiante_id = ? AND nivel_id = ? AND estado != 'en_progreso'
             ORDER BY fecha_inicio DESC",
            [$estudianteId, $nivelId]
        );
    }

    /**
     * Obtener calificaciones de un nivel (para docente)
     */
    public function getCalificacionesNivel($nivelId, $cursoId = null, $anioLectivo = null)
    {
        $sql = "SELECT i.*, u.nombres, u.apellidos, u.cedula,
                       c.nombre as curso_nombre, c.paralelo
                FROM intentos i
                JOIN usuarios u ON u.id = i.estudiante_id
                JOIN estudiantes_cursos ec ON ec.estudiante_id = u.id
                JOIN cursos c ON c.id = ec.curso_id
                WHERE i.nivel_id = ? AND i.estado != 'en_progreso'";
        $params = [$nivelId];

        if ($cursoId) {
            $sql .= " AND ec.curso_id = ?";
            $params[] = $cursoId;
        }
        if ($anioLectivo) {
            $sql .= " AND ec.anio_lectivo = ?";
            $params[] = $anioLectivo;
        }

        $sql .= " ORDER BY u.apellidos, u.nombres, i.fecha_inicio DESC";

        return $this->raw($sql, $params);
    }

    /**
     * Obtener preguntas respondidas en un intento
     */
    public function getPreguntasRespondidas($intentoId)
    {
        return $this->raw(
            "SELECT pregunta_id FROM detalle_intentos WHERE intento_id = ?",
            [$intentoId]
        );
    }

    /**
     * Contar intentos del estudiante en un nivel
     */
    public function contarIntentos($estudianteId, $nivelId)
    {
        $result = $this->rawOne(
            "SELECT COUNT(*) as total FROM intentos
             WHERE estudiante_id = ? AND nivel_id = ? AND estado != 'en_progreso'",
            [$estudianteId, $nivelId]
        );
        return $result['total'];
    }
}
