<?php
/**
 * EduQuest - Definición de Rutas
 * Formato: 'ruta' => ['controller' => 'NombreController', 'action' => 'metodo', 'roles' => [...]]
 */

return [
    // Auth
    ''                          => ['controller' => 'AuthController', 'action' => 'login'],
    'login'                     => ['controller' => 'AuthController', 'action' => 'login'],
    'auth/login'                => ['controller' => 'AuthController', 'action' => 'doLogin'],
    'auth/logout'               => ['controller' => 'AuthController', 'action' => 'logout'],

    // ========== ESTUDIANTE ==========
    'student/dashboard'         => ['controller' => 'StudentController', 'action' => 'dashboard', 'roles' => ['estudiante']],
    'student/materia'           => ['controller' => 'StudentController', 'action' => 'materia', 'roles' => ['estudiante']],
    'student/nivel'             => ['controller' => 'StudentController', 'action' => 'nivel', 'roles' => ['estudiante']],
    'student/quiz/start'        => ['controller' => 'QuizController', 'action' => 'start', 'roles' => ['estudiante']],
    'student/quiz/question'     => ['controller' => 'QuizController', 'action' => 'getQuestion', 'roles' => ['estudiante']],
    'student/quiz/answer'       => ['controller' => 'QuizController', 'action' => 'submitAnswer', 'roles' => ['estudiante']],
    'student/quiz/finish'       => ['controller' => 'QuizController', 'action' => 'finish', 'roles' => ['estudiante']],
    'student/quiz/timeout'      => ['controller' => 'QuizController', 'action' => 'timeout', 'roles' => ['estudiante']],
    'student/quiz/results'      => ['controller' => 'QuizController', 'action' => 'results', 'roles' => ['estudiante']],
    'student/ranking'           => ['controller' => 'StudentController', 'action' => 'ranking', 'roles' => ['estudiante']],
    'student/profile'           => ['controller' => 'StudentController', 'action' => 'profile', 'roles' => ['estudiante']],

    // Tienda
    'shop'                      => ['controller' => 'ShopController', 'action' => 'index', 'roles' => ['estudiante']],
    'shop/buy'                  => ['controller' => 'ShopController', 'action' => 'buy', 'roles' => ['estudiante']],
    'shop/history'              => ['controller' => 'ShopController', 'action' => 'history', 'roles' => ['estudiante']],

    // ========== DOCENTE ==========
    'teacher/dashboard'         => ['controller' => 'TeacherController', 'action' => 'dashboard', 'roles' => ['docente']],
    'teacher/niveles'           => ['controller' => 'TeacherController', 'action' => 'niveles', 'roles' => ['docente']],
    'teacher/niveles/save'      => ['controller' => 'TeacherController', 'action' => 'saveNivel', 'roles' => ['docente']],
    'teacher/niveles/delete'    => ['controller' => 'TeacherController', 'action' => 'deleteNivel', 'roles' => ['docente']],
    'teacher/preguntas'         => ['controller' => 'TeacherController', 'action' => 'preguntas', 'roles' => ['docente']],
    'teacher/preguntas/save'    => ['controller' => 'TeacherController', 'action' => 'savePregunta', 'roles' => ['docente']],
    'teacher/preguntas/delete'  => ['controller' => 'TeacherController', 'action' => 'deletePregunta', 'roles' => ['docente']],
    'teacher/calificaciones'    => ['controller' => 'TeacherController', 'action' => 'calificaciones', 'roles' => ['docente']],
    'teacher/ranking'           => ['controller' => 'TeacherController', 'action' => 'ranking', 'roles' => ['docente']],

    // ========== ADMIN ==========
    'admin/dashboard'           => ['controller' => 'AdminController', 'action' => 'dashboard', 'roles' => ['administrador']],
    'admin/usuarios'            => ['controller' => 'AdminController', 'action' => 'usuarios', 'roles' => ['administrador']],
    'admin/usuarios/save'       => ['controller' => 'AdminController', 'action' => 'saveUsuario', 'roles' => ['administrador']],
    'admin/usuarios/delete'     => ['controller' => 'AdminController', 'action' => 'deleteUsuario', 'roles' => ['administrador']],
    'admin/cursos'              => ['controller' => 'AdminController', 'action' => 'cursos', 'roles' => ['administrador']],
    'admin/cursos/save'         => ['controller' => 'AdminController', 'action' => 'saveCurso', 'roles' => ['administrador']],
    'admin/materias'            => ['controller' => 'AdminController', 'action' => 'materias', 'roles' => ['administrador']],
    'admin/materias/save'       => ['controller' => 'AdminController', 'action' => 'saveMateria', 'roles' => ['administrador']],
    'admin/distributivo'        => ['controller' => 'AdminController', 'action' => 'distributivo', 'roles' => ['administrador']],
    'admin/distributivo/save'   => ['controller' => 'AdminController', 'action' => 'saveDistributivo', 'roles' => ['administrador']],
    'admin/reportes'            => ['controller' => 'AdminController', 'action' => 'reportes', 'roles' => ['administrador']],
    'admin/tienda'              => ['controller' => 'AdminController', 'action' => 'tienda', 'roles' => ['administrador']],
    'admin/tienda/save'         => ['controller' => 'AdminController', 'action' => 'saveProducto', 'roles' => ['administrador']],

    // API endpoints
    'api/stats'                 => ['controller' => 'ApiController', 'action' => 'stats', 'roles' => ['administrador']],
];
