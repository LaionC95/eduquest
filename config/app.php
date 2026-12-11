<?php
/**
 * EduQuest - Configuración General
 *
 * base_path: Ajustar según dónde esté instalado el sistema.
 *   - Si está en la raíz de wwwroot (IIS) o htdocs (Apache): dejar ''
 *   - Si está en una subcarpeta, ej: htdocs/eduquest: poner '/eduquest'
 */

// Auto-detectar base path
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$basePath  = ($scriptDir === '/' || $scriptDir === '.') ? '' : rtrim($scriptDir, '/');

return [
    'name'          => 'EjemploQuest',
    'version'       => '1.0.0',
    'url'           => 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $basePath,
    'base_path'     => $basePath,
    'timezone'      => 'America/Guayaquil',
    'anio_lectivo'  => '2026-2027',
    'debug'         => true,

    // Sesión
    'session' => [
        'name'     => 'EDUQUEST_SESSION',
        'lifetime' => 7200, // 2 horas
    ],

    // Puntos
    'puntos' => [
        'default_por_pregunta' => 10,
    ],

    // Evaluación
    'evaluacion' => [
        'nota_maxima'       => 10,
        'nota_aprobacion'   => 7,
        'intentos_maximos'  => 3,
        'tiempo_default'    => 300,
    ],

    // Uploads
    'uploads' => [
        'max_size'     => 5242880, // 5MB
        'allowed_ext'  => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
        'path'         => __DIR__ . '/../public/uploads/',
    ],
];
