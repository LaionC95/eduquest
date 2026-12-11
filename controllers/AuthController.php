<?php
require_once __DIR__ . '/../models/UsuarioModel.php';

/**
 * AuthController - Autenticación
 */
class AuthController extends Controller
{
    private $usuarioModel;

    public function __construct()
    {
        parent::__construct();
        $this->usuarioModel = new UsuarioModel();
    }

    /**
     * Mostrar formulario de login
     */
    public function login()
    {
        // Si ya está logueado, redirigir
        if (Session::isLoggedIn()) {
            $this->redirectByRole();
            return;
        }
        $this->view('auth/login', [], 'auth');
    }

    /**
     * Procesar login
     */
    public function doLogin()
    {
        if (!$this->isPost()) {
            $this->redirect('login');
            return;
        }

        $cedula = $this->sanitize($this->input('cedula'));
        $password = $this->input('password');

        if (empty($cedula) || empty($password)) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Complete todos los campos']);
            }
            Session::flash('error', 'Complete todos los campos');
            $this->redirect('login');
            return;
        }

        $user = $this->usuarioModel->authenticate($cedula, $password);

        if (!$user) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Cédula o contraseña incorrecta']);
            }
            Session::flash('error', 'Cédula o contraseña incorrecta');
            $this->redirect('login');
            return;
        }

        // Guardar en sesión
        Session::set('user_id', $user['id']);
        Session::set('user_cedula', $user['cedula']);
        Session::set('user_nombres', $user['nombres']);
        Session::set('user_apellidos', $user['apellidos']);
        Session::set('user_role', $user['rol_nombre']);
        Session::set('user_rol_id', $user['rol_id']);

        $this->logActivity('login', 'Inicio de sesión exitoso');

        if ($this->isAjax()) {
            $this->json([
                'success' => true,
                'redirect' => $this->app['base_path'] . '/' . $this->getRedirectUrl($user['rol_nombre'])
            ]);
            return;
        }

        $this->redirectByRole();
    }

    /**
     * Cerrar sesión
     */
    public function logout()
    {
        $this->logActivity('logout', 'Cierre de sesión');
        Session::destroy();
        // Re-iniciar sesión para flash messages
        Session::start();
        Session::flash('success', 'Sesión cerrada correctamente');
        $this->redirect('login');
    }

    /**
     * Redirigir según rol
     */
    private function redirectByRole()
    {
        $role = Session::get('user_role');
        $this->redirect($this->getRedirectUrl($role));
    }

    private function getRedirectUrl($role)
    {
        switch ($role) {
            case 'administrador': return 'admin/dashboard';
            case 'docente':       return 'teacher/dashboard';
            case 'estudiante':    return 'student/dashboard';
            default:              return 'login';
        }
    }
}
