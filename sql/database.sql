-- ============================================================
-- EduQuest - Sistema de Evaluación Gamificada
-- Base de datos MariaDB
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS eduquest
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE eduquest;

-- ============================================================
-- TABLA: roles
-- ============================================================
CREATE TABLE roles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLA: usuarios
-- ============================================================
CREATE TABLE usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cedula VARCHAR(20) NOT NULL UNIQUE,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    email VARCHAR(150) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    rol_id INT UNSIGNED NOT NULL,
    avatar VARCHAR(255) DEFAULT NULL,
    activo TINYINT(1) DEFAULT 1,
    ultimo_acceso DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_cedula (cedula),
    INDEX idx_rol (rol_id),
    INDEX idx_activo (activo),
    FOREIGN KEY (rol_id) REFERENCES roles(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLA: cursos
-- ============================================================
CREATE TABLE cursos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    paralelo VARCHAR(10) NOT NULL,
    anio_lectivo VARCHAR(20) NOT NULL,
    activo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_anio (anio_lectivo),
    UNIQUE KEY uk_curso_paralelo_anio (nombre, paralelo, anio_lectivo)
) ENGINE=InnoDB;

-- ============================================================
-- TABLA: materias
-- ============================================================
CREATE TABLE materias (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT DEFAULT NULL,
    imagen VARCHAR(255) DEFAULT NULL,
    color VARCHAR(7) DEFAULT '#3B82F6',
    icono VARCHAR(50) DEFAULT 'book',
    activa TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLA: distributivo (asignación docente-materia-curso)
-- ============================================================
CREATE TABLE distributivo (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    docente_id INT UNSIGNED NOT NULL,
    materia_id INT UNSIGNED NOT NULL,
    curso_id INT UNSIGNED NOT NULL,
    anio_lectivo VARCHAR(20) NOT NULL,
    activo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_docente (docente_id),
    INDEX idx_materia (materia_id),
    INDEX idx_curso (curso_id),
    UNIQUE KEY uk_dist (docente_id, materia_id, curso_id, anio_lectivo),
    FOREIGN KEY (docente_id) REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (materia_id) REFERENCES materias(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLA: estudiantes_cursos (matrícula)
-- ============================================================
CREATE TABLE estudiantes_cursos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT UNSIGNED NOT NULL,
    curso_id INT UNSIGNED NOT NULL,
    anio_lectivo VARCHAR(20) NOT NULL,
    activo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_estudiante (estudiante_id),
    INDEX idx_curso (curso_id),
    UNIQUE KEY uk_est_curso (estudiante_id, curso_id, anio_lectivo),
    FOREIGN KEY (estudiante_id) REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLA: niveles
-- ============================================================
CREATE TABLE niveles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    materia_id INT UNSIGNED NOT NULL,
    numero INT UNSIGNED NOT NULL DEFAULT 0,
    titulo VARCHAR(150) NOT NULL,
    descripcion TEXT DEFAULT NULL,
    imagen_fondo VARCHAR(255) DEFAULT NULL,
    color_fondo VARCHAR(7) DEFAULT '#1E293B',
    tiempo_limite INT UNSIGNED NOT NULL DEFAULT 300 COMMENT 'Tiempo en segundos',
    puntos_minimos INT UNSIGNED DEFAULT 0 COMMENT 'Puntos mínimos para desbloquear siguiente',
    nota_minima DECIMAL(4,2) DEFAULT 7.00 COMMENT 'Nota mínima para aprobar',
    orden INT UNSIGNED DEFAULT 0,
    activo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_materia (materia_id),
    INDEX idx_orden (orden),
    UNIQUE KEY uk_materia_numero (materia_id, numero),
    FOREIGN KEY (materia_id) REFERENCES materias(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLA: preguntas
-- ============================================================
CREATE TABLE preguntas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nivel_id INT UNSIGNED NOT NULL,
    enunciado TEXT NOT NULL,
    tipo ENUM('opcion_multiple', 'verdadero_falso', 'respuesta_corta') DEFAULT 'opcion_multiple',
    imagen VARCHAR(255) DEFAULT NULL,
    puntos INT UNSIGNED NOT NULL DEFAULT 10,
    tiempo_pregunta INT UNSIGNED DEFAULT NULL COMMENT 'Tiempo individual opcional en segundos',
    orden INT UNSIGNED DEFAULT 0,
    activa TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_nivel (nivel_id),
    FOREIGN KEY (nivel_id) REFERENCES niveles(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLA: opciones (respuestas posibles)
-- ============================================================
CREATE TABLE opciones (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pregunta_id INT UNSIGNED NOT NULL,
    texto TEXT NOT NULL,
    es_correcta TINYINT(1) DEFAULT 0,
    orden INT UNSIGNED DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_pregunta (pregunta_id),
    FOREIGN KEY (pregunta_id) REFERENCES preguntas(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLA: intentos
-- ============================================================
CREATE TABLE intentos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT UNSIGNED NOT NULL,
    nivel_id INT UNSIGNED NOT NULL,
    fecha_inicio DATETIME NOT NULL,
    fecha_fin DATETIME DEFAULT NULL,
    tiempo_usado INT UNSIGNED DEFAULT 0 COMMENT 'Tiempo en segundos',
    nota DECIMAL(4,2) DEFAULT 0.00 COMMENT 'Nota sobre 10',
    puntos_obtenidos INT UNSIGNED DEFAULT 0,
    total_preguntas INT UNSIGNED DEFAULT 0,
    respuestas_correctas INT UNSIGNED DEFAULT 0,
    respuestas_incorrectas INT UNSIGNED DEFAULT 0,
    completado TINYINT(1) DEFAULT 0,
    cerrado_por_tiempo TINYINT(1) DEFAULT 0,
    estado ENUM('en_progreso', 'completado', 'cerrado_tiempo', 'abandonado') DEFAULT 'en_progreso',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_estudiante (estudiante_id),
    INDEX idx_nivel (nivel_id),
    INDEX idx_estado (estado),
    INDEX idx_fecha (fecha_inicio),
    FOREIGN KEY (estudiante_id) REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (nivel_id) REFERENCES niveles(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLA: detalle_intentos (respuesta por pregunta)
-- ============================================================
CREATE TABLE detalle_intentos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    intento_id INT UNSIGNED NOT NULL,
    pregunta_id INT UNSIGNED NOT NULL,
    opcion_seleccionada_id INT UNSIGNED DEFAULT NULL,
    respuesta_texto TEXT DEFAULT NULL COMMENT 'Para respuestas cortas',
    es_correcta TINYINT(1) DEFAULT 0,
    puntos_ganados INT UNSIGNED DEFAULT 0,
    tiempo_respuesta INT UNSIGNED DEFAULT 0 COMMENT 'Tiempo en segundos',
    respondida_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_intento (intento_id),
    INDEX idx_pregunta (pregunta_id),
    FOREIGN KEY (intento_id) REFERENCES intentos(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (pregunta_id) REFERENCES preguntas(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (opcion_seleccionada_id) REFERENCES opciones(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLA: puntos_estudiante (acumulado)
-- ============================================================
CREATE TABLE puntos_estudiante (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT UNSIGNED NOT NULL,
    puntos_totales INT UNSIGNED DEFAULT 0,
    puntos_disponibles INT UNSIGNED DEFAULT 0,
    puntos_canjeados INT UNSIGNED DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_estudiante (estudiante_id),
    FOREIGN KEY (estudiante_id) REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLA: historial_puntos
-- ============================================================
CREATE TABLE historial_puntos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT UNSIGNED NOT NULL,
    puntos INT NOT NULL,
    tipo ENUM('ganado', 'canjeado', 'bonus', 'penalizacion') DEFAULT 'ganado',
    descripcion VARCHAR(255) DEFAULT NULL,
    referencia_id INT UNSIGNED DEFAULT NULL COMMENT 'ID del intento o canje',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_estudiante (estudiante_id),
    INDEX idx_tipo (tipo),
    FOREIGN KEY (estudiante_id) REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLA: tienda (productos canjeables)
-- ============================================================
CREATE TABLE tienda (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT DEFAULT NULL,
    imagen VARCHAR(255) DEFAULT NULL,
    costo_puntos INT UNSIGNED NOT NULL,
    stock INT DEFAULT -1 COMMENT '-1 = ilimitado',
    categoria VARCHAR(50) DEFAULT 'general',
    activo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLA: canjes
-- ============================================================
CREATE TABLE canjes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT UNSIGNED NOT NULL,
    producto_id INT UNSIGNED NOT NULL,
    puntos_usados INT UNSIGNED NOT NULL,
    estado ENUM('pendiente', 'entregado', 'cancelado') DEFAULT 'pendiente',
    notas TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_estudiante (estudiante_id),
    INDEX idx_producto (producto_id),
    FOREIGN KEY (estudiante_id) REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES tienda(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLA: insignias
-- ============================================================
CREATE TABLE insignias (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) DEFAULT NULL,
    icono VARCHAR(100) DEFAULT NULL,
    condicion VARCHAR(100) NOT NULL COMMENT 'Ej: primer_10, racha_5, nivel_completado',
    valor_condicion INT DEFAULT 1,
    puntos_bonus INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLA: insignias_estudiante
-- ============================================================
CREATE TABLE insignias_estudiante (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT UNSIGNED NOT NULL,
    insignia_id INT UNSIGNED NOT NULL,
    obtenida_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_estudiante (estudiante_id),
    UNIQUE KEY uk_est_ins (estudiante_id, insignia_id),
    FOREIGN KEY (estudiante_id) REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (insignia_id) REFERENCES insignias(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLA: logs_actividad
-- ============================================================
CREATE TABLE logs_actividad (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED DEFAULT NULL,
    accion VARCHAR(100) NOT NULL,
    detalle TEXT DEFAULT NULL,
    ip VARCHAR(45) DEFAULT NULL,
    user_agent VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_usuario (usuario_id),
    INDEX idx_accion (accion),
    INDEX idx_fecha (created_at),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLA: configuracion
-- ============================================================
CREATE TABLE configuracion (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    clave VARCHAR(100) NOT NULL UNIQUE,
    valor TEXT DEFAULT NULL,
    descripcion VARCHAR(255) DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- DATOS INICIALES
-- ============================================================

-- Roles
INSERT INTO roles (nombre, descripcion) VALUES
('administrador', 'Administrador del sistema'),
('docente', 'Docente creador de contenido'),
('estudiante', 'Estudiante participante');

-- Configuración inicial
INSERT INTO configuracion (clave, valor, descripcion) VALUES
('nombre_sistema', 'EduQuest', 'Nombre del sistema'),
('anio_lectivo_actual', '2025-2026', 'Año lectivo activo'),
('puntos_por_defecto', '10', 'Puntos por defecto por pregunta'),
('tiempo_limite_defecto', '300', 'Tiempo límite por defecto en segundos'),
('nota_aprobacion', '7.00', 'Nota mínima de aprobación'),
('intentos_maximos', '3', 'Intentos máximos por nivel');

-- Usuario administrador (password: admin123)
INSERT INTO usuarios (cedula, nombres, apellidos, email, password, rol_id) VALUES
('0000000001', 'Admin', 'Sistema', 'admin@eduquest.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

-- Docente demo (password: docente123)
INSERT INTO usuarios (cedula, nombres, apellidos, email, password, rol_id) VALUES
('1234567890', 'María', 'García López', 'maria@eduquest.com', '$2y$10$HGxfOPKkPJBSJmGm7xm8UOQZTmTg0G8DBhsAGEH0wQ8xKFm1GXkKy', 2);

-- Estudiantes demo (password: est123)
INSERT INTO usuarios (cedula, nombres, apellidos, email, password, rol_id) VALUES
('1712345678', 'Carlos', 'Mendoza Ruiz', 'carlos@mail.com', '$2y$10$YAhBpHLOjSaguyPMkbr8hOD7BodVCFk5JGQPGiGsTjxR3sMqPr8GK', 3),
('1798765432', 'Ana', 'Torres Vega', 'ana@mail.com', '$2y$10$YAhBpHLOjSaguyPMkbr8hOD7BodVCFk5JGQPGiGsTjxR3sMqPr8GK', 3),
('1756781234', 'Luis', 'Ramírez Soto', 'luis@mail.com', '$2y$10$YAhBpHLOjSaguyPMkbr8hOD7BodVCFk5JGQPGiGsTjxR3sMqPr8GK', 3);

-- Cursos
INSERT INTO cursos (nombre, paralelo, anio_lectivo) VALUES
('Décimo EGB', 'A', '2025-2026'),
('Décimo EGB', 'B', '2025-2026'),
('Primero BGU', 'A', '2025-2026');

-- Materias
INSERT INTO materias (nombre, descripcion, color, icono) VALUES
('Matemáticas', 'Ciencias exactas y cálculo', '#EF4444', 'calculator'),
('Ciencias Naturales', 'Biología, Química y Física', '#22C55E', 'flask'),
('Lengua y Literatura', 'Comunicación y expresión', '#3B82F6', 'book-open'),
('Historia', 'Ciencias sociales', '#F59E0B', 'globe');

-- Distributivo
INSERT INTO distributivo (docente_id, materia_id, curso_id, anio_lectivo) VALUES
(2, 1, 1, '2025-2026'),
(2, 1, 2, '2025-2026'),
(2, 2, 1, '2025-2026');

-- Matrícula estudiantes
INSERT INTO estudiantes_cursos (estudiante_id, curso_id, anio_lectivo) VALUES
(3, 1, '2025-2026'),
(4, 1, '2025-2026'),
(5, 2, '2025-2026');

-- Niveles de ejemplo para Matemáticas
INSERT INTO niveles (materia_id, numero, titulo, descripcion, tiempo_limite, color_fondo, orden) VALUES
(1, 0, 'Introducción', 'Conocimientos previos de aritmética', 180, '#1E293B', 0),
(1, 1, 'Operaciones Básicas', 'Suma, resta, multiplicación y división', 300, '#7C3AED', 1),
(1, 2, 'Fracciones', 'Operaciones con fracciones', 300, '#0891B2', 2),
(1, 3, 'Ecuaciones', 'Ecuaciones de primer grado', 360, '#DC2626', 3);

-- Preguntas de ejemplo - Nivel 0 (Introducción)
INSERT INTO preguntas (nivel_id, enunciado, tipo, puntos, orden) VALUES
(1, '¿Cuánto es 15 + 27?', 'opcion_multiple', 10, 1),
(1, '¿Cuál es el resultado de 8 × 7?', 'opcion_multiple', 10, 2),
(1, '¿Cuánto es 100 - 37?', 'opcion_multiple', 10, 3),
(1, '¿Cuál es la mitad de 64?', 'opcion_multiple', 15, 4),
(1, '¿Cuánto es 144 ÷ 12?', 'opcion_multiple', 15, 5);

-- Opciones para pregunta 1
INSERT INTO opciones (pregunta_id, texto, es_correcta, orden) VALUES
(1, '42', 1, 1),
(1, '43', 0, 2),
(1, '41', 0, 3),
(1, '40', 0, 4);

-- Opciones para pregunta 2
INSERT INTO opciones (pregunta_id, texto, es_correcta, orden) VALUES
(2, '54', 0, 1),
(2, '56', 1, 2),
(2, '58', 0, 3),
(2, '52', 0, 4);

-- Opciones para pregunta 3
INSERT INTO opciones (pregunta_id, texto, es_correcta, orden) VALUES
(3, '73', 0, 1),
(3, '67', 0, 2),
(3, '63', 1, 3),
(3, '60', 0, 4);

-- Opciones para pregunta 4
INSERT INTO opciones (pregunta_id, texto, es_correcta, orden) VALUES
(4, '30', 0, 1),
(4, '32', 1, 2),
(4, '34', 0, 3),
(4, '36', 0, 4);

-- Opciones para pregunta 5
INSERT INTO opciones (pregunta_id, texto, es_correcta, orden) VALUES
(5, '11', 0, 1),
(5, '13', 0, 2),
(5, '12', 1, 3),
(5, '14', 0, 4);

-- Preguntas - Nivel 1
INSERT INTO preguntas (nivel_id, enunciado, tipo, puntos, orden) VALUES
(2, '¿Cuál es el resultado de 234 + 567?', 'opcion_multiple', 10, 1),
(2, '¿Cuánto es 1000 - 389?', 'opcion_multiple', 10, 2),
(2, '¿Cuál es el producto de 23 × 15?', 'opcion_multiple', 15, 3),
(2, 'Si tengo 456 y le sumo 278, ¿cuánto obtengo?', 'opcion_multiple', 10, 4);

INSERT INTO opciones (pregunta_id, texto, es_correcta, orden) VALUES
(6, '801', 1, 1), (6, '791', 0, 2), (6, '811', 0, 3), (6, '799', 0, 4),
(7, '621', 0, 1), (7, '611', 1, 2), (7, '601', 0, 3), (7, '589', 0, 4),
(8, '335', 0, 1), (8, '345', 1, 2), (8, '355', 0, 3), (8, '325', 0, 4),
(9, '724', 0, 1), (9, '734', 1, 2), (9, '744', 0, 3), (9, '714', 0, 4);

-- Productos de la tienda
INSERT INTO tienda (nombre, descripcion, costo_puntos, categoria) VALUES
('Punto extra en examen', 'Agrega 1 punto a tu próximo examen', 100, 'academico'),
('Sticker digital dorado', 'Sticker especial para tu perfil', 30, 'cosmético'),
('Tarea libre', 'Puedes omitir una tarea', 200, 'academico'),
('Avatar premium', 'Desbloquea un avatar exclusivo', 50, 'cosmético'),
('Tiempo extra (+2 min)', '+2 minutos en el próximo nivel', 80, 'powerup');

-- Insignias
INSERT INTO insignias (nombre, descripcion, icono, condicion, valor_condicion, puntos_bonus) VALUES
('Primera Victoria', 'Completaste tu primer nivel', '🏆', 'primer_nivel', 1, 20),
('Perfección', 'Obtuviste 10/10 en un nivel', '⭐', 'nota_perfecta', 1, 50),
('Racha de 3', 'Completaste 3 niveles seguidos', '🔥', 'racha', 3, 30),
('Estudioso', 'Completaste 10 niveles', '📚', 'niveles_completados', 10, 100),
('Velocista', 'Completaste un nivel en menos de 1 minuto', '⚡', 'velocidad', 60, 40);

-- Puntos iniciales para estudiantes demo
INSERT INTO puntos_estudiante (estudiante_id, puntos_totales, puntos_disponibles, puntos_canjeados) VALUES
(3, 0, 0, 0),
(4, 0, 0, 0),
(5, 0, 0, 0);

SET FOREIGN_KEY_CHECKS = 1;
