# 🎮 EduQuest — Plataforma de Evaluación Gamificada

## Descripción
EduQuest es un sistema web completo de evaluación gamificada estilo Kahoot, construido con PHP 7.4, MariaDB y arquitectura MVC. Permite a los docentes crear evaluaciones interactivas por niveles, mientras los estudiantes responden preguntas en una interfaz visualmente atractiva, acumulan puntos y los canjean en una tienda virtual.

---

## 🧩 Tecnologías
- **Backend:** PHP 7.4 (POO)
- **Base de datos:** MariaDB 10.3+
- **Arquitectura:** MVC
- **Frontend:** HTML5, CSS3, JavaScript Vanilla
- **Interacción:** AJAX (Fetch API)
- **Seguridad:** password_hash/verify, PDO, CSRF tokens, sesiones seguras

---

## 📁 Estructura del Proyecto

```
eduquest/
├── config/
│   ├── app.php              # Configuración general
│   ├── database.php         # Conexión a BD
│   └── routes.php           # Definición de rutas
├── core/
│   ├── Controller.php       # Controlador base
│   ├── Database.php         # Singleton PDO
│   ├── Model.php            # Modelo base
│   ├── Router.php           # Enrutador
│   └── Session.php          # Manejo de sesiones
├── controllers/
│   ├── AdminController.php  # Panel administrador
│   ├── ApiController.php    # Endpoints JSON
│   ├── AuthController.php   # Login/Logout
│   ├── QuizController.php   # Motor del quiz (CRÍTICO)
│   ├── ShopController.php   # Tienda de canjes
│   ├── StudentController.php# Vista estudiante
│   └── TeacherController.php# Vista docente
├── models/
│   ├── CursoModel.php
│   ├── IntentoModel.php     # Intentos y calificaciones
│   ├── MateriaModel.php
│   ├── NivelModel.php
│   ├── PreguntaModel.php    # Preguntas + opciones
│   ├── PuntosModel.php      # Puntos y tienda
│   └── UsuarioModel.php
├── views/
│   ├── admin/               # Vistas administrador
│   ├── auth/                # Login
│   ├── layouts/             # Layouts (student, teacher, admin, auth)
│   ├── shop/                # Tienda
│   ├── student/             # Vistas estudiante
│   └── teacher/             # Vistas docente
├── public/
│   ├── css/app.css          # Estilos principales
│   ├── js/app.js            # JavaScript global
│   ├── js/quiz.js           # Motor quiz Kahoot-style
│   ├── img/
│   └── uploads/
├── sql/
│   └── database.sql         # Schema completo + datos demo
├── helpers/
│   └── functions.php        # Funciones helper
├── logs/
├── .htaccess                # URL rewriting
├── index.php                # Punto de entrada
├── install.php              # Instalador web
└── README.md
```

---

## 🚀 Guía de Instalación en XAMPP

### Requisitos Previos
1. **XAMPP** instalado con Apache + MariaDB + PHP 7.4+
2. **mod_rewrite** habilitado en Apache

### Paso 1: Habilitar mod_rewrite
1. Abrir `C:\xampp\apache\conf\httpd.conf`
2. Buscar la línea: `#LoadModule rewrite_module modules/mod_rewrite.so`
3. Quitar el `#` para descomentar
4. Buscar `AllowOverride None` (dentro del bloque `<Directory "C:/xampp/htdocs">`) y cambiar a `AllowOverride All`
5. Reiniciar Apache

### Paso 2: Copiar el proyecto
1. Copiar la carpeta `eduquest` completa dentro de `C:\xampp\htdocs\`
2. La ruta final debe ser: `C:\xampp\htdocs\eduquest\`

### Paso 3: Instalar (opción A — Instalador Web)
1. Iniciar Apache y MySQL desde XAMPP Control Panel
2. Abrir en el navegador: `http://localhost/eduquest/install.php`
3. Ingresar datos de conexión (por defecto: host `localhost`, usuario `root`, sin contraseña)
4. Clic en **Instalar EduQuest**
5. El instalador crea la BD, tablas, datos demo y genera las contraseñas
6. **Eliminar `install.php`** después de instalar

### Paso 3: Instalar (opción B — Manual)
1. Abrir phpMyAdmin: `http://localhost/phpmyadmin`
2. Crear base de datos `eduquest` con cotejamiento `utf8mb4_unicode_ci`
3. Importar el archivo `sql/database.sql`
4. Editar `config/database.php` con sus credenciales
5. ⚠️ Las contraseñas de demo en el SQL deben regenerarse. Ejecutar en phpMyAdmin:
```sql
UPDATE usuarios SET password = '$2y$10$...' WHERE cedula = '0000000001';
```
   Usar PHP para generar: `echo password_hash('admin123', PASSWORD_DEFAULT);`

### Paso 4: Acceder
- URL: `http://localhost/eduquest/`

---

## 👥 Credenciales de Demo

| Rol           | Cédula       | Contraseña   |
|---------------|-------------|--------------|
| Administrador | 0000000001  | admin123     |
| Docente       | 1234567890  | docente123   |
| Estudiante 1  | 1712345678  | est123       |
| Estudiante 2  | 1798765432  | est123       |
| Estudiante 3  | 1756781234  | est123       |

---

## 🎮 Funcionalidades Implementadas

### ✅ Estudiante
- Login por cédula
- Dashboard con stats y materias como cards
- Visualización de niveles (desbloqueados/bloqueados)
- **Quiz estilo Kahoot** a pantalla completa con:
  - Timer global configurable
  - Botones grandes de colores (rojo, azul, amarillo, verde)
  - Feedback visual inmediato (correcto/incorrecto)
  - Cierre automático por tiempo
  - Cálculo de nota sobre 10
  - Acumulación de puntos independientes
- Pantalla de resultados detallada
- Historial de intentos por nivel
- Ranking por curso
- Tienda con canje de puntos
- Historial de canjes
- Perfil con insignias y puntos

### ✅ Docente
- Dashboard con materias y estadísticas
- CRUD de niveles (número, título, tiempo, color, nota mínima)
- CRUD de preguntas con 4 opciones (interfaz visual)
- Panel de calificaciones filtrable por materia/curso
- Ranking de estudiantes

### ✅ Administrador
- Dashboard con gráficas (Chart.js)
- Gestión de usuarios (CRUD con roles)
- Gestión de cursos y paralelos
- Gestión de materias (nombre, color, ícono)
- Distributivo (asignación docente-materia-curso)
- Gestión de tienda (productos canjeables)
- Reportes (estructura lista, exportación pendiente)
- Logs de actividad

### ✅ Sistema de Evaluación
- Tiempo límite configurable por nivel
- Cierre automático al expirar el tiempo
- Nota proporcional sobre 10 (correctas/total × 10)
- Puntos por pregunta configurables
- Desbloqueo progresivo de niveles
- Máximo de intentos configurable
- Registro detallado de cada respuesta

### ✅ Gamificación
- Puntos acumulables por respuesta correcta
- Puntos independientes de la nota
- Tienda con canje de puntos
- Sistema de insignias
- Ranking por paralelo/curso

### ✅ Seguridad
- password_hash / password_verify
- PDO con prepared statements
- Tokens CSRF en formularios y AJAX
- Sesiones seguras con regeneración
- Sanitización de entradas
- Control de acceso por roles

---

## 🔥 Mejoras Sugeridas (Futuras)

### Insignias Avanzadas
- Primera Victoria, Perfección (10/10), Rachas, Velocista
- Tabla `insignias` ya creada con condiciones configurables

### Rachas (Streaks)
- Contar días consecutivos de actividad
- Agregar campo `racha_actual` a `puntos_estudiante`
- Bonus de puntos por mantener racha

### Misiones Diarias/Semanales
- "Completa 3 niveles hoy" = 50 puntos extra
- Crear tabla `misiones` con objetivos y recompensas

### IA para Preguntas Adaptativas
- Analizar patrones de error del estudiante
- Ajustar dificultad automáticamente
- Generar preguntas con API de IA

### Reportes PDF/Excel
- Usar librería TCPDF o Dompdf para PDF
- PhpSpreadsheet para Excel
- Estructura de datos ya disponible

### Modo Competencia en Tiempo Real
- WebSockets para quiz simultáneo
- Docente proyecta preguntas
- Estudiantes responden desde sus dispositivos

---

## 📊 Base de Datos
La BD incluye 16 tablas con relaciones completas:
- `roles`, `usuarios`, `cursos`, `materias`
- `distributivo`, `estudiantes_cursos`
- `niveles`, `preguntas`, `opciones`
- `intentos`, `detalle_intentos`
- `puntos_estudiante`, `historial_puntos`
- `tienda`, `canjes`
- `insignias`, `insignias_estudiante`
- `logs_actividad`, `configuracion`

---

## 📝 Notas Técnicas
- El sistema usa un Router personalizado que mapea URIs a controladores/acciones
- Las vistas usan un sistema de layouts con output buffering
- El motor del quiz opera 100% via AJAX para experiencia fluida
- Los puntos se acumulan al finalizar cada intento (no en tiempo real)
- El desbloqueo de niveles se calcula dinámicamente comparando la mejor nota del nivel anterior

---

© 2025 EduQuest — Sistema de Evaluación Gamificada
