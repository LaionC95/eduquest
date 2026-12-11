<?php
/**
 * Clase Controller - Controlador base
 * Todos los controladores heredan de esta clase
 */
class Controller
{
    protected $db;
    protected $app;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->app = require __DIR__ . '/../config/app.php';
    }

    /**
     * Renderizar vista con layout
     */
    protected function view($view, $data = [], $layout = 'main')
    {
        // Extraer datos para la vista
        extract($data);

        // Variables globales disponibles en todas las vistas
        $appName = $this->app['name'];
        $basePath = $this->app['base_path'];
        $currentUser = $this->getCurrentUser();
        $csrfToken = Session::csrfToken();

        // Capturar contenido de la vista
        ob_start();
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            echo '<div class="alert alert-danger">Vista no encontrada: ' . htmlspecialchars($view) . '</div>';
        }
        $content = ob_get_clean();

        // Renderizar layout
        $layoutFile = __DIR__ . '/../views/layouts/' . $layout . '.php';
        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    /**
     * Renderizar vista sin layout (para AJAX)
     */
    protected function partial($view, $data = [])
    {
        extract($data);
        $basePath = $this->app['base_path'];
        require __DIR__ . '/../views/' . $view . '.php';
    }

    /**
     * Respuesta JSON
     */
    protected function json($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Redireccionar
     */
    protected function redirect($path)
    {
        header('Location: ' . $this->app['base_path'] . '/' . ltrim($path, '/'));
        exit;
    }

    /**
     * Obtener datos POST
     */
    protected function input($key = null, $default = null)
    {
        if ($key === null) {
            return $_POST;
        }
        return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
    }

    /**
     * Obtener datos GET
     */
    protected function query($key = null, $default = null)
    {
        if ($key === null) {
            return $_GET;
        }
        return isset($_GET[$key]) ? trim($_GET[$key]) : $default;
    }

    /**
     * Verificar que es POST
     */
    protected function isPost()
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /**
     * Verificar que es AJAX
     */
    protected function isAjax()
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    /**
     * Obtener usuario actual
     */
    protected function getCurrentUser()
    {
        if (!Session::isLoggedIn()) return null;

        return [
            'id'        => Session::get('user_id'),
            'nombres'   => Session::get('user_nombres'),
            'apellidos' => Session::get('user_apellidos'),
            'cedula'    => Session::get('user_cedula'),
            'rol'       => Session::get('user_role'),
            'rol_id'    => Session::get('user_rol_id'),
        ];
    }

    /**
     * Registrar actividad
     */
    protected function logActivity($accion, $detalle = null)
    {
        try {
            $this->db->query(
                "INSERT INTO logs_actividad (usuario_id, accion, detalle, ip, user_agent) VALUES (?, ?, ?, ?, ?)",
                [
                    Session::userId(),
                    $accion,
                    $detalle,
                    $_SERVER['REMOTE_ADDR'] ?? null,
                    $_SERVER['HTTP_USER_AGENT'] ?? null
                ]
            );
        } catch (Exception $e) {
            error_log('Log Error: ' . $e->getMessage());
        }
    }

    /**
     * Sanitizar entrada
     */
    protected function sanitize($value)
    {
        return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Verificar CSRF
     */
    protected function verifyCsrf()
    {
        $token = $this->input('_csrf_token') ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        if (!Session::verifyCsrf($token)) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Token de seguridad inválido'], 403);
            }
            Session::flash('error', 'Token de seguridad inválido. Intente de nuevo.');
            $this->redirect('login');
        }
    }
}
