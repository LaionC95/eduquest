<?php
require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../models/MateriaModel.php';
require_once __DIR__ . '/../models/CursoModel.php';
require_once __DIR__ . '/../models/PuntosModel.php';

/**
 * AdminController - Panel de administración
 */
class AdminController extends Controller
{
    private $usuarioModel;
    private $materiaModel;
    private $cursoModel;
    private $puntosModel;

    public function __construct()
    {
        parent::__construct();
        $this->usuarioModel = new UsuarioModel();
        $this->materiaModel = new MateriaModel();
        $this->cursoModel = new CursoModel();
        $this->puntosModel = new PuntosModel();
    }

    /**
     * Dashboard principal
     */
    public function dashboard()
    {
        $stats = [
            'total_estudiantes' => $this->db->fetch("SELECT COUNT(*) as t FROM usuarios u JOIN roles r ON r.id = u.rol_id WHERE r.nombre = 'estudiante' AND u.activo = 1")['t'],
            'total_docentes'    => $this->db->fetch("SELECT COUNT(*) as t FROM usuarios u JOIN roles r ON r.id = u.rol_id WHERE r.nombre = 'docente' AND u.activo = 1")['t'],
            'total_materias'    => $this->db->fetch("SELECT COUNT(*) as t FROM materias WHERE activa = 1")['t'],
            'total_cursos'      => $this->db->fetch("SELECT COUNT(*) as t FROM cursos WHERE activo = 1")['t'],
            'total_niveles'     => $this->db->fetch("SELECT COUNT(*) as t FROM niveles WHERE activo = 1")['t'],
            'total_intentos'    => $this->db->fetch("SELECT COUNT(*) as t FROM intentos WHERE estado != 'en_progreso'")['t'],
            'promedio_general'  => $this->db->fetch("SELECT COALESCE(AVG(nota), 0) as t FROM intentos WHERE estado IN ('completado','cerrado_tiempo')")['t'],
            'intentos_hoy'      => $this->db->fetch("SELECT COUNT(*) as t FROM intentos WHERE DATE(fecha_inicio) = CURDATE()")['t'],
        ];

        // Últimas actividades
        $actividades = $this->db->fetchAll(
            "SELECT la.*, u.nombres, u.apellidos
             FROM logs_actividad la
             LEFT JOIN usuarios u ON u.id = la.usuario_id
             ORDER BY la.created_at DESC
             LIMIT 15"
        );

        // Datos para gráfica de rendimiento (últimos 7 días)
        $rendimiento = $this->db->fetchAll(
            "SELECT DATE(fecha_inicio) as fecha, COUNT(*) as intentos, AVG(nota) as promedio
             FROM intentos
             WHERE estado != 'en_progreso' AND fecha_inicio >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
             GROUP BY DATE(fecha_inicio)
             ORDER BY fecha ASC"
        );

        $this->view('admin/dashboard', [
            'stats'       => $stats,
            'actividades' => $actividades,
            'rendimiento' => $rendimiento,
            'pageTitle'   => 'Panel de Administración'
        ], 'admin');
    }

    /**
     * Gestión de usuarios
     */
    public function usuarios()
    {
        $usuarios = $this->usuarioModel->getAllWithRole();
        $roles = $this->db->fetchAll("SELECT * FROM roles ORDER BY id");

        $this->view('admin/usuarios', [
            'usuarios'  => $usuarios,
            'roles'     => $roles,
            'pageTitle' => 'Gestión de Usuarios'
        ], 'admin');
    }

    /**
     * Guardar usuario
     */
    public function saveUsuario()
    {
        if (!$this->isPost()) { $this->redirect('admin/usuarios'); return; }
        $this->verifyCsrf();

        $id = (int) $this->input('id');
        $data = [
            'cedula'    => $this->sanitize($this->input('cedula')),
            'nombres'   => $this->sanitize($this->input('nombres')),
            'apellidos' => $this->sanitize($this->input('apellidos')),
            'email'     => $this->sanitize($this->input('email')),
            'rol_id'    => (int) $this->input('rol_id'),
            'activo'    => (int) $this->input('activo', 1),
        ];

        try {
            if ($id > 0) {
                $password = $this->input('password');
                if (!empty($password)) {
                    $data['password'] = password_hash($password, PASSWORD_DEFAULT);
                }
                $this->usuarioModel->update($id, $data);
                $msg = 'Usuario actualizado';
            } else {
                $data['password'] = password_hash($this->input('password', $data['cedula']), PASSWORD_DEFAULT);
                $id = $this->usuarioModel->create($data);

                // Si es estudiante, crear registro de puntos
                if ($data['rol_id'] == 3) {
                    $this->db->query(
                        "INSERT IGNORE INTO puntos_estudiante (estudiante_id, puntos_totales, puntos_disponibles) VALUES (?, 0, 0)",
                        [$id]
                    );
                }
                $msg = 'Usuario creado';
            }

            $this->logActivity('usuario_save', "Usuario ID: $id");

            if ($this->isAjax()) { $this->json(['success' => true, 'message' => $msg]); }
            Session::flash('success', $msg);
        } catch (Exception $e) {
            if ($this->isAjax()) { $this->json(['success' => false, 'message' => $e->getMessage()]); }
            Session::flash('error', 'Error: ' . $e->getMessage());
        }

        $this->redirect('admin/usuarios');
    }

    /**
     * Eliminar usuario (soft delete)
     */
    public function deleteUsuario()
    {
        if (!$this->isPost()) { $this->json(['success' => false]); return; }
        $id = (int) $this->input('id');
        $this->usuarioModel->update($id, ['activo' => 0]);
        $this->logActivity('usuario_delete', "Usuario ID: $id");
        $this->json(['success' => true, 'message' => 'Usuario desactivado']);
    }

    /**
     * Gestión de cursos
     */
    public function cursos()
    {
        $cursos = $this->cursoModel->getActivos();
        $this->view('admin/cursos', [
            'cursos'    => $cursos,
            'pageTitle' => 'Gestión de Cursos'
        ], 'admin');
    }

    public function saveCurso()
    {
        if (!$this->isPost()) { $this->redirect('admin/cursos'); return; }
        $this->verifyCsrf();
        $id = (int) $this->input('id');
        $data = [
            'nombre'      => $this->sanitize($this->input('nombre')),
            'paralelo'    => $this->sanitize($this->input('paralelo')),
            'anio_lectivo'=> $this->sanitize($this->input('anio_lectivo', '2025-2026')),
        ];
        try {
            if ($id > 0) { $this->cursoModel->update($id, $data); }
            else { $this->cursoModel->create($data); }
            Session::flash('success', 'Curso guardado');
        } catch (Exception $e) {
            Session::flash('error', $e->getMessage());
        }
        $this->redirect('admin/cursos');
    }

    /**
     * Gestión de materias
     */
    public function materias()
    {
        $materias = $this->materiaModel->getActivas();
        $this->view('admin/materias', [
            'materias'  => $materias,
            'pageTitle' => 'Gestión de Materias'
        ], 'admin');
    }

    public function saveMateria()
    {
        if (!$this->isPost()) { $this->redirect('admin/materias'); return; }
        $this->verifyCsrf();
        $id = (int) $this->input('id');
        $data = [
            'nombre'      => $this->sanitize($this->input('nombre')),
            'descripcion' => $this->sanitize($this->input('descripcion')),
            'color'       => $this->sanitize($this->input('color', '#3B82F6')),
            'icono'       => $this->sanitize($this->input('icono', 'book')),
        ];
        try {
            if ($id > 0) { $this->materiaModel->update($id, $data); }
            else { $this->materiaModel->create($data); }
            Session::flash('success', 'Materia guardada');
        } catch (Exception $e) {
            Session::flash('error', $e->getMessage());
        }
        $this->redirect('admin/materias');
    }

    /**
     * Distributivo
     */
    public function distributivo()
    {
        $anioLectivo = $this->app['anio_lectivo'] ?? '2025-2026';
        $distributivo = $this->db->fetchAll(
            "SELECT d.*, m.nombre as materia_nombre, c.nombre as curso_nombre, c.paralelo,
                    CONCAT(u.nombres, ' ', u.apellidos) as docente_nombre
             FROM distributivo d
             JOIN materias m ON m.id = d.materia_id
             JOIN cursos c ON c.id = d.curso_id
             JOIN usuarios u ON u.id = d.docente_id
             WHERE d.anio_lectivo = ? AND d.activo = 1
             ORDER BY m.nombre, c.nombre",
            [$anioLectivo]
        );

        $docentes = $this->usuarioModel->getByRol('docente');
        $materias = $this->materiaModel->getActivas();
        $cursos = $this->cursoModel->getActivos();

        $this->view('admin/distributivo', [
            'distributivo' => $distributivo,
            'docentes'     => $docentes,
            'materias'     => $materias,
            'cursos'       => $cursos,
            'anioLectivo'  => $anioLectivo,
            'pageTitle'    => 'Distributivo'
        ], 'admin');
    }

    public function saveDistributivo()
    {
        if (!$this->isPost()) { $this->redirect('admin/distributivo'); return; }
        $this->verifyCsrf();
        $data = [
            'docente_id'  => (int) $this->input('docente_id'),
            'materia_id'  => (int) $this->input('materia_id'),
            'curso_id'    => (int) $this->input('curso_id'),
            'anio_lectivo'=> $this->sanitize($this->input('anio_lectivo', '2025-2026')),
            'activo'      => 1,
        ];
        try {
            $this->db->query(
                "INSERT INTO distributivo (docente_id, materia_id, curso_id, anio_lectivo, activo)
                 VALUES (?, ?, ?, ?, 1)
                 ON DUPLICATE KEY UPDATE activo = 1",
                [$data['docente_id'], $data['materia_id'], $data['curso_id'], $data['anio_lectivo']]
            );
            Session::flash('success', 'Asignación guardada');
        } catch (Exception $e) {
            Session::flash('error', $e->getMessage());
        }
        $this->redirect('admin/distributivo');
    }

    /**
     * Reportes
     */
    public function reportes()
    {
        $this->view('admin/reportes', [
            'pageTitle' => 'Reportes'
        ], 'admin');
    }

    /**
     * Tienda admin
     */
    public function tienda()
    {
        $productos = $this->db->fetchAll("SELECT * FROM tienda ORDER BY activo DESC, nombre ASC");
        $this->view('admin/tienda', [
            'productos' => $productos,
            'pageTitle' => 'Gestión de Tienda'
        ], 'admin');
    }

    public function saveProducto()
    {
        if (!$this->isPost()) { $this->redirect('admin/tienda'); return; }
        $this->verifyCsrf();
        $id = (int) $this->input('id');
        $data = [
            'nombre'       => $this->sanitize($this->input('nombre')),
            'descripcion'  => $this->sanitize($this->input('descripcion')),
            'costo_puntos' => (int) $this->input('costo_puntos'),
            'stock'        => (int) $this->input('stock', -1),
            'categoria'    => $this->sanitize($this->input('categoria', 'general')),
            'activo'       => (int) $this->input('activo', 1),
        ];
        try {
            if ($id > 0) { $this->db->query("UPDATE tienda SET nombre=?, descripcion=?, costo_puntos=?, stock=?, categoria=?, activo=? WHERE id=?",
                [$data['nombre'], $data['descripcion'], $data['costo_puntos'], $data['stock'], $data['categoria'], $data['activo'], $id]); }
            else { $this->db->query("INSERT INTO tienda (nombre, descripcion, costo_puntos, stock, categoria, activo) VALUES (?,?,?,?,?,?)",
                [$data['nombre'], $data['descripcion'], $data['costo_puntos'], $data['stock'], $data['categoria'], $data['activo']]); }
            Session::flash('success', 'Producto guardado');
        } catch (Exception $e) {
            Session::flash('error', $e->getMessage());
        }
        $this->redirect('admin/tienda');
    }
}
