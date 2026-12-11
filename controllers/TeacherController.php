<?php
require_once __DIR__ . '/../models/MateriaModel.php';
require_once __DIR__ . '/../models/NivelModel.php';
require_once __DIR__ . '/../models/PreguntaModel.php';
require_once __DIR__ . '/../models/IntentoModel.php';
require_once __DIR__ . '/../models/PuntosModel.php';
require_once __DIR__ . '/../models/CursoModel.php';

/**
 * TeacherController - Vista del docente
 */
class TeacherController extends Controller
{
    private $materiaModel;
    private $nivelModel;
    private $preguntaModel;
    private $intentoModel;
    private $puntosModel;
    private $cursoModel;

    public function __construct()
    {
        parent::__construct();
        $this->materiaModel = new MateriaModel();
        $this->nivelModel = new NivelModel();
        $this->preguntaModel = new PreguntaModel();
        $this->intentoModel = new IntentoModel();
        $this->puntosModel = new PuntosModel();
        $this->cursoModel = new CursoModel();
    }

    /**
     * Dashboard del docente
     */
    public function dashboard()
    {
        $userId = Session::userId();
        $anioLectivo = $this->app['anio_lectivo'] ?? '2025-2026';

        $materias = $this->materiaModel->getMateriasDocente($userId, $anioLectivo);
        $cursos = $this->cursoModel->getCursosDocente($userId, $anioLectivo);

        // Estadísticas
        $stats = $this->db->fetch(
            "SELECT
                (SELECT COUNT(DISTINCT ec.estudiante_id)
                 FROM estudiantes_cursos ec
                 JOIN distributivo d ON d.curso_id = ec.curso_id AND d.anio_lectivo = ec.anio_lectivo
                 WHERE d.docente_id = ? AND d.activo = 1) as total_estudiantes,
                (SELECT COUNT(*)
                 FROM niveles n
                 JOIN distributivo d ON d.materia_id = n.materia_id
                 WHERE d.docente_id = ? AND n.activo = 1) as total_niveles,
                (SELECT COUNT(*)
                 FROM intentos i
                 JOIN niveles n ON n.id = i.nivel_id
                 JOIN distributivo d ON d.materia_id = n.materia_id
                 WHERE d.docente_id = ? AND i.estado != 'en_progreso' AND DATE(i.fecha_inicio) = CURDATE()) as intentos_hoy",
            [$userId, $userId, $userId]
        );

        $this->view('teacher/dashboard', [
            'materias'  => $materias,
            'cursos'    => $cursos,
            'stats'     => $stats,
            'pageTitle' => 'Panel Docente'
        ], 'teacher');
    }

    /**
     * Gestión de niveles
     */
    public function niveles()
    {
        $materiaId = (int) $this->query('materia_id');
        $userId = Session::userId();

        $materia = $this->materiaModel->find($materiaId);
        if (!$materia) {
            Session::flash('error', 'Materia no encontrada');
            $this->redirect('teacher/dashboard');
            return;
        }

        $niveles = $this->nivelModel->getNivelesByMateria($materiaId);

        $this->view('teacher/niveles', [
            'materia'   => $materia,
            'niveles'   => $niveles,
            'pageTitle' => 'Niveles - ' . $materia['nombre']
        ], 'teacher');
    }

    /**
     * Guardar nivel (crear o actualizar)
     */
    public function saveNivel()
    {
        if (!$this->isPost()) {
            $this->redirect('teacher/dashboard');
            return;
        }

        $this->verifyCsrf();

        $id = (int) $this->input('id');
        $data = [
            'materia_id'    => (int) $this->input('materia_id'),
            'numero'        => (int) $this->input('numero'),
            'titulo'        => $this->sanitize($this->input('titulo')),
            'descripcion'   => $this->sanitize($this->input('descripcion')),
            'tiempo_limite' => (int) $this->input('tiempo_limite', 300),
            'color_fondo'   => $this->sanitize($this->input('color_fondo', '#1E293B')),
            'nota_minima'   => (float) $this->input('nota_minima', 7),
            'orden'         => (int) $this->input('orden', 0),
            'activo'        => 1,
        ];

        try {
            if ($id > 0) {
                $this->nivelModel->update($id, $data);
                $msg = 'Nivel actualizado correctamente';
            } else {
                $id = $this->nivelModel->create($data);
                $msg = 'Nivel creado correctamente';
            }

            $this->logActivity('nivel_save', "Nivel ID: $id");

            if ($this->isAjax()) {
                $this->json(['success' => true, 'message' => $msg, 'id' => $id]);
            }
            Session::flash('success', $msg);
        } catch (Exception $e) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Error al guardar: ' . $e->getMessage()]);
            }
            Session::flash('error', 'Error al guardar nivel');
        }

        $this->redirect('teacher/niveles?materia_id=' . $data['materia_id']);
    }

    /**
     * Eliminar nivel
     */
    public function deleteNivel()
    {
        if (!$this->isPost()) {
            $this->json(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $id = (int) $this->input('id');
        $nivel = $this->nivelModel->find($id);

        if ($nivel) {
            $this->nivelModel->update($id, ['activo' => 0]);
            $this->logActivity('nivel_delete', "Nivel ID: $id");
            $this->json(['success' => true, 'message' => 'Nivel eliminado']);
        } else {
            $this->json(['success' => false, 'message' => 'Nivel no encontrado']);
        }
    }

    /**
     * Gestión de preguntas
     */
    public function preguntas()
    {
        $nivelId = (int) $this->query('nivel_id');
        $nivel = $this->nivelModel->find($nivelId);

        if (!$nivel) {
            Session::flash('error', 'Nivel no encontrado');
            $this->redirect('teacher/dashboard');
            return;
        }

        $materia = $this->materiaModel->find($nivel['materia_id']);
        $preguntas = $this->preguntaModel->getPreguntasConOpciones($nivelId);

        $this->view('teacher/preguntas', [
            'nivel'     => $nivel,
            'materia'   => $materia,
            'preguntas' => $preguntas,
            'pageTitle' => 'Preguntas - ' . $nivel['titulo']
        ], 'teacher');
    }

    /**
     * Guardar pregunta con opciones
     */
    public function savePregunta()
    {
        if (!$this->isPost()) {
            $this->json(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $id = (int) $this->input('id');
        $nivelId = (int) $this->input('nivel_id');

        $data = [
            'nivel_id'   => $nivelId,
            'enunciado'  => $this->sanitize($this->input('enunciado')),
            'tipo'       => $this->sanitize($this->input('tipo', 'opcion_multiple')),
            'puntos'     => (int) $this->input('puntos', 10),
            'orden'      => (int) $this->input('orden', 0),
            'activa'     => 1,
        ];

        // Obtener opciones
        $opciones = [];
        $correcta = (int) $this->input('correcta', 0);

        for ($i = 0; $i < 4; $i++) {
            $texto = $this->input("opcion_$i");
            if (!empty($texto)) {
                $opciones[] = [
                    'texto'       => $this->sanitize($texto),
                    'es_correcta' => ($i == $correcta),
                ];
            }
        }

        if (count($opciones) < 2) {
            $this->json(['success' => false, 'message' => 'Se requieren al menos 2 opciones']);
            return;
        }

        try {
            if ($id > 0) {
                $this->preguntaModel->actualizarConOpciones($id, $data, $opciones);
                $msg = 'Pregunta actualizada';
            } else {
                $id = $this->preguntaModel->crearConOpciones($data, $opciones);
                $msg = 'Pregunta creada';
            }

            $this->logActivity('pregunta_save', "Pregunta ID: $id");
            $this->json(['success' => true, 'message' => $msg, 'id' => $id]);
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Eliminar pregunta
     */
    public function deletePregunta()
    {
        if (!$this->isPost()) {
            $this->json(['success' => false]);
            return;
        }

        $id = (int) $this->input('id');
        $this->preguntaModel->update($id, ['activa' => 0]);
        $this->logActivity('pregunta_delete', "Pregunta ID: $id");
        $this->json(['success' => true, 'message' => 'Pregunta eliminada']);
    }

    /**
     * Panel de calificaciones
     */
    public function calificaciones()
    {
        $userId = Session::userId();
        $anioLectivo = $this->app['anio_lectivo'] ?? '2025-2026';
        $materiaId = (int) $this->query('materia_id');
        $cursoId = (int) $this->query('curso_id');

        $materias = $this->materiaModel->getMateriasDocente($userId, $anioLectivo);
        $cursos = $this->cursoModel->getCursosDocente($userId, $anioLectivo);

        $calificaciones = [];
        $niveles = [];

        if ($materiaId) {
            $niveles = $this->nivelModel->getNivelesByMateria($materiaId);

            // Obtener calificaciones agrupadas por estudiante
            $sql = "SELECT u.id, u.nombres, u.apellidos, u.cedula,
                           n.id as nivel_id, n.titulo as nivel_titulo,
                           MAX(i.nota) as mejor_nota,
                           SUM(i.puntos_obtenidos) as total_puntos,
                           COUNT(i.id) as intentos
                    FROM usuarios u
                    JOIN estudiantes_cursos ec ON ec.estudiante_id = u.id
                    JOIN distributivo d ON d.curso_id = ec.curso_id AND d.materia_id = ?
                    LEFT JOIN intentos i ON i.estudiante_id = u.id AND i.nivel_id = n.id AND i.estado != 'en_progreso'
                    LEFT JOIN niveles n ON n.materia_id = d.materia_id AND n.activo = 1
                    WHERE d.docente_id = ? AND d.anio_lectivo = ?";
            $params = [$materiaId, $userId, $anioLectivo];

            if ($cursoId) {
                $sql .= " AND ec.curso_id = ?";
                $params[] = $cursoId;
            }

            $sql .= " GROUP BY u.id, n.id ORDER BY u.apellidos, u.nombres, n.orden";

            $raw = $this->db->fetchAll($sql, $params);

            // Reorganizar por estudiante
            foreach ($raw as $row) {
                if (!isset($calificaciones[$row['id']])) {
                    $calificaciones[$row['id']] = [
                        'nombres'   => $row['nombres'],
                        'apellidos' => $row['apellidos'],
                        'cedula'    => $row['cedula'],
                        'niveles'   => []
                    ];
                }
                if ($row['nivel_id']) {
                    $calificaciones[$row['id']]['niveles'][$row['nivel_id']] = [
                        'nota'    => $row['mejor_nota'],
                        'puntos'  => $row['total_puntos'] ?? 0,
                        'intentos'=> $row['intentos'] ?? 0,
                    ];
                }
            }
        }

        $this->view('teacher/calificaciones', [
            'materias'        => $materias,
            'cursos'          => $cursos,
            'niveles'         => $niveles,
            'calificaciones'  => $calificaciones,
            'selectedMateria' => $materiaId,
            'selectedCurso'   => $cursoId,
            'pageTitle'       => 'Calificaciones'
        ], 'teacher');
    }

    /**
     * Ranking
     */
    public function ranking()
    {
        $userId = Session::userId();
        $anioLectivo = $this->app['anio_lectivo'] ?? '2025-2026';
        $cursoId = (int) $this->query('curso_id');

        $cursos = $this->cursoModel->getCursosDocente($userId, $anioLectivo);
        $ranking = $this->puntosModel->getRanking($cursoId ?: null, $anioLectivo, 10);

        $this->view('teacher/ranking', [
            'cursos'        => $cursos,
            'ranking'       => $ranking,
            'selectedCurso' => $cursoId,
            'pageTitle'     => 'Ranking'
        ], 'teacher');
    }
}
