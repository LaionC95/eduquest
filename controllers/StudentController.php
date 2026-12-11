<?php
require_once __DIR__ . '/../models/MateriaModel.php';
require_once __DIR__ . '/../models/NivelModel.php';
require_once __DIR__ . '/../models/PuntosModel.php';
require_once __DIR__ . '/../models/IntentoModel.php';

/**
 * StudentController - Vista del estudiante
 */
class StudentController extends Controller
{
    private $materiaModel;
    private $nivelModel;
    private $puntosModel;
    private $intentoModel;

    public function __construct()
    {
        parent::__construct();
        $this->materiaModel = new MateriaModel();
        $this->nivelModel = new NivelModel();
        $this->puntosModel = new PuntosModel();
        $this->intentoModel = new IntentoModel();
    }

    /**
     * Dashboard del estudiante
     */
    public function dashboard()
    {
        $userId = Session::userId();
        $anioLectivo = $this->app['anio_lectivo'] ?? '2025-2026';

        $materias = $this->materiaModel->getMateriasEstudiante($userId, $anioLectivo);
        $puntos = $this->puntosModel->getPuntos($userId);

        // Estadísticas rápidas
        $stats = $this->db->fetch(
            "SELECT
                COUNT(DISTINCT i.nivel_id) as niveles_completados,
                COALESCE(AVG(i.nota), 0) as promedio_general,
                COALESCE(SUM(i.puntos_obtenidos), 0) as puntos_ganados_total
             FROM intentos i
             WHERE i.estudiante_id = ? AND i.estado IN ('completado', 'cerrado_tiempo')",
            [$userId]
        );

        // Ranking posición
        $ranking = $this->db->fetch(
            "SELECT COUNT(*) + 1 as posicion FROM puntos_estudiante WHERE puntos_totales > (
                SELECT COALESCE(puntos_totales, 0) FROM puntos_estudiante WHERE estudiante_id = ?
            )",
            [$userId]
        );

        $this->view('student/dashboard', [
            'materias'  => $materias,
            'puntos'    => $puntos,
            'stats'     => $stats,
            'ranking'   => $ranking['posicion'] ?? '-',
            'pageTitle' => 'Mi Panel'
        ], 'student');
    }

    /**
     * Ver materia con niveles
     */
    public function materia()
    {
        $materiaId = (int) $this->query('id');
        $userId = Session::userId();

        $materia = $this->materiaModel->find($materiaId);
        if (!$materia) {
            Session::flash('error', 'Materia no encontrada');
            $this->redirect('student/dashboard');
            return;
        }

        $niveles = $this->nivelModel->getNivelesConProgreso($materiaId, $userId);
        $puntos = $this->puntosModel->getPuntos($userId);

        $this->view('student/materia', [
            'materia'   => $materia,
            'niveles'   => $niveles,
            'puntos'    => $puntos,
            'pageTitle' => $materia['nombre']
        ], 'student');
    }

    /**
     * Ver detalle de nivel antes de iniciar
     */
    public function nivel()
    {
        $nivelId = (int) $this->query('id');
        $userId = Session::userId();

        $nivel = $this->nivelModel->find($nivelId);
        if (!$nivel) {
            Session::flash('error', 'Nivel no encontrado');
            $this->redirect('student/dashboard');
            return;
        }

        // Verificar desbloqueo
        if (!$this->nivelModel->isUnlocked($nivelId, $userId)) {
            Session::flash('error', 'Este nivel aún está bloqueado');
            $this->redirect('student/materia?id=' . $nivel['materia_id']);
            return;
        }

        $materia = $this->materiaModel->find($nivel['materia_id']);
        $historial = $this->intentoModel->getHistorial($userId, $nivelId);
        $intentoActivo = $this->nivelModel->getIntentoEnProgreso($nivelId, $userId);
        $totalPreguntas = $this->db->fetch(
            "SELECT COUNT(*) as total FROM preguntas WHERE nivel_id = ? AND activa = 1",
            [$nivelId]
        );

        $this->view('student/nivel', [
            'nivel'          => $nivel,
            'materia'        => $materia,
            'historial'      => $historial,
            'intentoActivo'  => $intentoActivo,
            'totalPreguntas' => $totalPreguntas['total'],
            'pageTitle'      => $nivel['titulo']
        ], 'student');
    }

    /**
     * Ranking general
     */
    public function ranking()
    {
        $userId = Session::userId();
        $anioLectivo = $this->app['anio_lectivo'] ?? '2025-2026';

        // Obtener curso del estudiante
        $cursoEstudiante = $this->db->fetch(
            "SELECT ec.curso_id, c.nombre, c.paralelo
             FROM estudiantes_cursos ec
             JOIN cursos c ON c.id = ec.curso_id
             WHERE ec.estudiante_id = ? AND ec.anio_lectivo = ?",
            [$userId, $anioLectivo]
        );

        $cursoId = $cursoEstudiante ? $cursoEstudiante['curso_id'] : null;
        $ranking = $this->puntosModel->getRanking($cursoId, $anioLectivo, 10);
        $puntos = $this->puntosModel->getPuntos($userId);

        $this->view('student/ranking', [
            'ranking'   => $ranking,
            'puntos'    => $puntos,
            'curso'     => $cursoEstudiante,
            'pageTitle' => 'Ranking'
        ], 'student');
    }

    /**
     * Perfil del estudiante
     */
    public function profile()
    {
        $userId = Session::userId();
        $puntos = $this->puntosModel->getPuntos($userId);
        $historialPuntos = $this->puntosModel->getHistorial($userId);

        // Insignias
        $insignias = $this->db->fetchAll(
            "SELECT ie.*, i.nombre, i.descripcion, i.icono
             FROM insignias_estudiante ie
             JOIN insignias i ON i.id = ie.insignia_id
             WHERE ie.estudiante_id = ?
             ORDER BY ie.obtenida_at DESC",
            [$userId]
        );

        $this->view('student/profile', [
            'puntos'          => $puntos,
            'historialPuntos' => $historialPuntos,
            'insignias'       => $insignias,
            'pageTitle'       => 'Mi Perfil'
        ], 'student');
    }
}
