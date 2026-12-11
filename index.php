<?php
/**
 * EduQuest - Punto de entrada principal
 * Sistema de Evaluación Gamificada
 *
 * @version 1.0.0
 */

// Reportar errores en desarrollo
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Zona horaria
date_default_timezone_set('America/Guayaquil');

// Cargar configuración
$app = require __DIR__ . '/config/app.php';

// Autocargar clases del core
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Session.php';
require_once __DIR__ . '/core/Model.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/core/Router.php';

// Cargar helpers
require_once __DIR__ . '/helpers/functions.php';

// Iniciar sesión
Session::start();

// Despachar ruta
$router = new Router();
$router->dispatch();
