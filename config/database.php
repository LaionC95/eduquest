<?php
/**
 * EduQuest - Configuración de Base de Datos
 */

return [
    'host'     => 'localhost',
    'dbname'   => 'eduquest',
    'username' => 'usuario_bd',
    'password' => 'CAMBIAR_CLAVE',
    'charset'  => 'utf8mb4',
    'options'  => [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]
];
