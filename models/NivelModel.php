<?php
require_once __DIR__ . '/../core/Model.php';

/**
 * Modelo Nivel
 */
class NivelModel extends Model
{
    protected $table = 'niveles';

    /**
     * Obtener niveles de una materia con estado de progreso del estudiante
     */
    public function getNivelesConProgreso($materiaId, $estudianteId)
    {
        $niveles = $this->raw(
            "SELECT n.*,
                    (SELECT COUNT(*) FROM preguntas p WHERE p.nivel_id = n.id AND p.activa = 1) as total_preguntas,
                    (SELECT MAX(i.nota) FROM intentos i WHERE i.nivel_id = n.id AND i.estudiante_id = ? AND i.estado != 'en_progreso') as mejor_nota,
                    (SELECT SUM(i.puntos_obtenidos) FROM intentos i WHERE i.nivel_id = n.id AND i.estudiante_id = ? AND i.estado != 'en_progreso') as puntos_nivel,
                    (SELECT COUNT(*) FROM intentos i WHERE i.nivel_id = n.id AND i.estudiante_id = ? AND i.estado != 'en_progreso') as intentos_realizados,
                    (SELECT i.estado FROM intentos i WHERE i.nivel_id = n.id AND i.estudiante_id = ? ORDER BY i.id DESC LIMIT 1) as ultimo_estado
             FROM niveles n
             WHERE n.materia_id = ? AND n.activo = 1
             ORDER BY n.orden ASC",
            [$estudianteId, $estudianteId, $estudianteId, $estudianteId, $materiaId]
        );

        // Determinar qué niveles están desbloqueados
        $previousApproved = true; // El nivel 0 siempre está desbloqueado
        foreach ($niveles as &$nivel) {
            if ($nivel['numero'] == 0) {
                $nivel['desbloqueado'] = true;
            } else {
                $nivel['desbloqueado'] = $previousApproved;
            }

            // Un nivel se aprueba si la mejor nota >= nota mínima
            $previousApproved = ($nivel['mejor_nota'] !== null && $nivel['mejor_nota'] >= $nivel['nota_minima']);
        }

        return $niveles;
    }

    /**
     * Obtener niveles por materia (para docente)
     */
    public function getNivelesByMateria($materiaId)
    {
        return $this->raw(
            "SELECT n.*,
                    (SELECT COUNT(*) FROM preguntas p WHERE p.nivel_id = n.id AND p.activa = 1) as total_preguntas,
                    (SELECT SUM(p.puntos) FROM preguntas p WHERE p.nivel_id = n.id AND p.activa = 1) as total_puntos
             FROM niveles n
             WHERE n.materia_id = ? AND n.activo = 1
             ORDER BY n.orden ASC",
            [$materiaId]
        );
    }

    /**
     * Verificar si un nivel está desbloqueado para un estudiante
     */
    public function isUnlocked($nivelId, $estudianteId)
    {
        $nivel = $this->find($nivelId);
        if (!$nivel) return false;

        // El nivel 0 siempre está desbloqueado
        if ($nivel['numero'] == 0) return true;

        // Buscar nivel anterior
        $nivelAnterior = $this->rawOne(
            "SELECT n.id, n.nota_minima,
                    (SELECT MAX(i.nota) FROM intentos i WHERE i.nivel_id = n.id AND i.estudiante_id = ? AND i.estado != 'en_progreso') as mejor_nota
             FROM niveles n
             WHERE n.materia_id = ? AND n.orden < ? AND n.activo = 1
             ORDER BY n.orden DESC
             LIMIT 1",
            [$estudianteId, $nivel['materia_id'], $nivel['orden']]
        );

        if (!$nivelAnterior) return true;

        return $nivelAnterior['mejor_nota'] !== null &&
               $nivelAnterior['mejor_nota'] >= $nivelAnterior['nota_minima'];
    }

    /**
     * Verificar si el estudiante tiene un intento en progreso
     */
    public function getIntentoEnProgreso($nivelId, $estudianteId)
    {
        return $this->rawOne(
            "SELECT * FROM intentos
             WHERE nivel_id = ? AND estudiante_id = ? AND estado = 'en_progreso'
             ORDER BY id DESC LIMIT 1",
            [$nivelId, $estudianteId]
        );
    }
}
