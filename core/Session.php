<?php
/**
 * Clase Session - Manejo seguro de sesiones
 */
class Session
{
    private static $started = false;

    /**
     * Iniciar sesión
     */
    public static function start()
    {
        if (self::$started) return;

        $config = require __DIR__ . '/../config/app.php';

        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_strict_mode', 1);
        ini_set('session.cookie_samesite', 'Lax');

        session_name($config['session']['name']);
        session_set_cookie_params($config['session']['lifetime']);
        session_start();
        self::$started = true;

        // Regenerar ID periódicamente
        if (!isset($_SESSION['_last_regeneration'])) {
            $_SESSION['_last_regeneration'] = time();
        } elseif (time() - $_SESSION['_last_regeneration'] > 300) {
            session_regenerate_id(true);
            $_SESSION['_last_regeneration'] = time();
        }
    }

    /**
     * Establecer valor en sesión
     */
    public static function set($key, $value)
    {
        $_SESSION[$key] = $value;
    }

    /**
     * Obtener valor de sesión
     */
    public static function get($key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Verificar si existe una clave
     */
    public static function has($key)
    {
        return isset($_SESSION[$key]);
    }

    /**
     * Eliminar valor de sesión
     */
    public static function remove($key)
    {
        unset($_SESSION[$key]);
    }

    /**
     * Verificar si el usuario está logueado
     */
    public static function isLoggedIn()
    {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    /**
     * Obtener ID del usuario actual
     */
    public static function userId()
    {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Establecer mensaje flash
     */
    public static function flash($key, $message)
    {
        $_SESSION['_flash'][$key] = $message;
    }

    /**
     * Obtener y eliminar mensaje flash
     */
    public static function getFlash($key)
    {
        $message = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $message;
    }

    /**
     * Generar token CSRF
     */
    public static function csrfToken()
    {
        if (!isset($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }

    /**
     * Verificar token CSRF
     */
    public static function verifyCsrf($token)
    {
        return isset($_SESSION['_csrf_token']) && hash_equals($_SESSION['_csrf_token'], $token);
    }

    /**
     * Destruir sesión
     */
    public static function destroy()
    {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        self::$started = false;
    }
}
