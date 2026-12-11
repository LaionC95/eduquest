<?php
/**
 * Clase Router - Manejo de rutas y despacho de controladores
 */
class Router
{
    private $routes;
    private $basePath;

    public function __construct()
    {
        $this->routes = require __DIR__ . '/../config/routes.php';
        $app = require __DIR__ . '/../config/app.php';
        $this->basePath = $app['base_path'];
    }

    /**
     * Resolver la ruta actual y despachar al controlador
     */
    public function dispatch()
    {
        $uri = $this->getUri();

        // Buscar la ruta
        if (!isset($this->routes[$uri])) {
            $this->notFound();
            return;
        }

        $route = $this->routes[$uri];

        // Verificar roles si es necesario
        if (isset($route['roles'])) {
            if (!Session::isLoggedIn()) {
                header('Location: ' . $this->basePath . '/login');
                exit;
            }

            $userRole = Session::get('user_role');
            if (!in_array($userRole, $route['roles'])) {
                $this->forbidden();
                return;
            }
        }

        // Cargar y ejecutar controlador
        $controllerName = $route['controller'];
        $actionName = $route['action'];

        $controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';

        if (!file_exists($controllerFile)) {
            $this->notFound();
            return;
        }

        require_once $controllerFile;

        if (!class_exists($controllerName)) {
            $this->notFound();
            return;
        }

        $controller = new $controllerName();

        if (!method_exists($controller, $actionName)) {
            $this->notFound();
            return;
        }

        $controller->$actionName();
    }

    /**
     * Obtener URI limpia
     */
    private function getUri()
    {
        $uri = $_SERVER['REQUEST_URI'];

        // Decodificar URL
        $uri = rawurldecode($uri);

        // Remover base path
        if (strpos($uri, $this->basePath) === 0) {
            $uri = substr($uri, strlen($this->basePath));
        }

        // Remover query string
        if (($pos = strpos($uri, '?')) !== false) {
            $uri = substr($uri, 0, $pos);
        }

        // Normalizar slashes múltiples (// → /)
        $uri = preg_replace('#/+#', '/', $uri);

        // Limpiar slashes inicial y final
        $uri = trim($uri, '/');

        return $uri;
    }

    /**
     * Página 404
     */
    private function notFound()
    {
        http_response_code(404);
        require __DIR__ . '/../views/layouts/404.php';
        exit;
    }

    /**
     * Página 403
     */
    private function forbidden()
    {
        http_response_code(403);
        require __DIR__ . '/../views/layouts/403.php';
        exit;
    }
}
