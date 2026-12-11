<?php
/**
 * EduQuest - Funciones Helper
 */

/**
 * Generar URL base
 */
function url($path = '')
{
    $app = require __DIR__ . '/../config/app.php';
    return $app['base_path'] . '/' . ltrim($path, '/');
}

/**
 * URL de assets
 */
function asset($path)
{
    return url('public/' . ltrim($path, '/'));
}

/**
 * Escapar HTML
 */
function e($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Formatear fecha
 */
function formatDate($date, $format = 'd/m/Y H:i')
{
    if (empty($date)) return '-';
    return date($format, strtotime($date));
}

/**
 * Formatear tiempo en segundos a mm:ss
 */
function formatTime($seconds)
{
    $minutes = floor($seconds / 60);
    $secs = $seconds % 60;
    return sprintf('%02d:%02d', $minutes, $secs);
}

/**
 * Generar campo CSRF oculto
 */
function csrfField()
{
    return '<input type="hidden" name="_csrf_token" value="' . Session::csrfToken() . '">';
}

/**
 * Obtener color de nota
 */
function notaColor($nota)
{
    if ($nota >= 9) return '#22C55E';
    if ($nota >= 7) return '#3B82F6';
    if ($nota >= 5) return '#F59E0B';
    return '#EF4444';
}

/**
 * Obtener label de nota
 */
function notaLabel($nota)
{
    if ($nota >= 9) return 'Excelente';
    if ($nota >= 7) return 'Bueno';
    if ($nota >= 5) return 'Regular';
    return 'Insuficiente';
}

/**
 * Truncar texto
 */
function truncate($text, $length = 100)
{
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

/**
 * Colores para opciones tipo Kahoot
 */
function kahootColors()
{
    return [
        ['bg' => '#E21B3C', 'icon' => '▲', 'name' => 'Rojo'],
        ['bg' => '#1368CE', 'icon' => '◆', 'name' => 'Azul'],
        ['bg' => '#D89E00', 'icon' => '●', 'name' => 'Amarillo'],
        ['bg' => '#26890C', 'icon' => '■', 'name' => 'Verde'],
    ];
}

/**
 * Obtener iniciales del nombre
 */
function initials($nombres, $apellidos)
{
    return strtoupper(substr($nombres, 0, 1) . substr($apellidos, 0, 1));
}

/**
 * Verificar si la petición es AJAX
 */
function isAjax()
{
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}
