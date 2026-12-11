<?php
/**
 * EduQuest - Script de Instalación (v2 - Parser robusto)
 * Ejecutar una sola vez: http://localhost/eduquest/install.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

$messages = [];
$success  = false;

/**
 * Parser SQL robusto: separa un archivo .sql en sentencias individuales.
 * Recorre carácter por carácter para manejar correctamente:
 *   - Comentarios de línea  (-- … y # …)
 *   - Comentarios de bloque (/* … * /)
 *   - Cadenas con comillas simples y dobles (con escapes)
 */
function parseSqlStatements($sql)
{
    $statements     = [];
    $current        = '';
    $inString       = false;
    $stringChar     = '';
    $inLineComment  = false;
    $inBlockComment = false;
    $len            = strlen($sql);

    for ($i = 0; $i < $len; $i++) {
        $char = $sql[$i];
        $next = ($i + 1 < $len) ? $sql[$i + 1] : '';

        // ---- Dentro de comentario de bloque ----
        if ($inBlockComment) {
            if ($char === '*' && $next === '/') {
                $inBlockComment = false;
                $i++;
            }
            continue;
        }

        // ---- Dentro de comentario de línea ----
        if ($inLineComment) {
            if ($char === "\n" || $char === "\r") {
                $inLineComment = false;
                $current .= ' ';
            }
            continue;
        }

        // ---- Dentro de cadena (string) ----
        if ($inString) {
            $current .= $char;
            if ($char === '\\') {                // escape con backslash
                if ($next !== '') { $current .= $next; $i++; }
                continue;
            }
            if ($char === $stringChar) {          // posible fin de cadena
                if ($next === $stringChar) {      // comilla doble (escape SQL)
                    $current .= $next;
                    $i++;
                    continue;
                }
                $inString = false;
            }
            continue;
        }

        // ---- Fuera de cadena y comentarios ----

        if ($char === '/' && $next === '*') { $inBlockComment = true; $i++; continue; }
        if ($char === '-' && $next === '-') { $inLineComment  = true; $i++; continue; }
        if ($char === '#')                  { $inLineComment  = true; continue; }

        if ($char === '\'' || $char === '"') {
            $inString   = true;
            $stringChar = $char;
            $current   .= $char;
            continue;
        }

        if ($char === ';') {
            $trimmed = trim($current);
            if ($trimmed !== '') { $statements[] = $trimmed; }
            $current = '';
            continue;
        }

        $current .= $char;
    }

    $trimmed = trim($current);
    if ($trimmed !== '') { $statements[] = $trimmed; }

    return $statements;
}

// =====================================================================
// PROCESAR FORMULARIO
// =====================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $host     = trim($_POST['host']     ?? 'localhost');
    $username = trim($_POST['username'] ?? 'usuario_bd');
    $password = $_POST['password']      ?? '';

    try {
        // ---- 1. Conexión ----
        $pdo = new PDO(
            "mysql:host={$host};charset=utf8mb4",
            $username,
            $password,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $messages[] = ['ok', 'Conexión a MariaDB exitosa'];

        // ---- 2. Crear / seleccionar BD ----
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `eduquest` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `eduquest`");
        $messages[] = ['ok', 'Base de datos "eduquest" creada / seleccionada'];

        // ---- 3. Leer archivo SQL ----
        $sqlFile = __DIR__ . '/sql/database.sql';
        if (!file_exists($sqlFile)) {
            throw new Exception('No se encontró sql/database.sql');
        }
        $rawSql = file_get_contents($sqlFile);

        // ---- 4. Parsear sentencias ----
        $statements = parseSqlStatements($rawSql);
        $messages[] = ['ok', count($statements) . ' sentencias SQL detectadas en el archivo'];

        // ---- 5. Ejecutar ----
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");

        $executed = 0;
        $skipped  = 0;
        $warns    = 0;

        foreach ($statements as $stmt) {
            $upper = strtoupper(ltrim($stmt));

            // Saltar sentencias que ya manejamos arriba
            if (strpos($upper, 'CREATE DATABASE') === 0) { $skipped++; continue; }
            if (preg_match('/^USE\s+/i', $stmt))         { $skipped++; continue; }

            try {
                $pdo->exec($stmt);
                $executed++;
            } catch (PDOException $e) {
                $msg = $e->getMessage();
                // Tolerar "tabla ya existe" (1050) y "registro duplicado" (1062)
                if (strpos($msg, '1050') !== false || strpos($msg, '1062') !== false) {
                    $skipped++;
                } else {
                    $warns++;
                    $messages[] = ['warn', mb_substr($msg, 0, 160)];
                }
            }
        }

        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
        $messages[] = ['ok', "Ejecutadas: {$executed}  ·  Omitidas (ya existían): {$skipped}  ·  Advertencias: {$warns}"];

        // ---- 6. Contraseñas de demo ----
        $hashes = [
            '0000000001' => password_hash('admin123',   PASSWORD_DEFAULT),
            '1234567890' => password_hash('docente123', PASSWORD_DEFAULT),
            '1712345678' => password_hash('est123',     PASSWORD_DEFAULT),
            '1798765432' => password_hash('est123',     PASSWORD_DEFAULT),
            '1756781234' => password_hash('est123',     PASSWORD_DEFAULT),
        ];

        $upd = $pdo->prepare("UPDATE usuarios SET password = ? WHERE cedula = ?");
        foreach ($hashes as $cedula => $hash) {
            $upd->execute([$hash, $cedula]);
        }
        $messages[] = ['ok', 'Contraseñas de ' . count($hashes) . ' usuarios demo regeneradas con password_hash()'];

        // ---- 7. Guardar config/database.php ----
        $cfgPassword = addslashes($password);
        $phpConfig = "<?php\nreturn [\n"
            . "    'host'     => '$host',\n"
            . "    'dbname'   => 'eduquest',\n"
            . "    'username' => '$username',\n"
            . "    'password' => '$cfgPassword',\n"
            . "    'charset'  => 'utf8mb4',\n"
            . "    'options'  => [\n"
            . "        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,\n"
            . "        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,\n"
            . "        PDO::ATTR_EMULATE_PREPARES   => false,\n"
            . "    ]\n"
            . "];\n";

        file_put_contents(__DIR__ . '/config/database.php', $phpConfig);
        $messages[] = ['ok', 'config/database.php actualizado'];

        // ---- 8. Directorios ----
        foreach (['public/uploads', 'logs'] as $dir) {
            $p = __DIR__ . '/' . $dir;
            if (!is_dir($p)) { mkdir($p, 0755, true); }
        }

        // ---- 9. Verificación final ----
        $tables = $pdo->query("SHOW TABLES FROM `eduquest`")->fetchAll(PDO::FETCH_COLUMN);
        $messages[] = ['ok', count($tables) . ' tablas en la BD: ' . implode(', ', $tables)];

        $success = true;
        $messages[] = ['ok', '¡Instalación completada exitosamente!'];

    } catch (Exception $e) {
        $messages[] = ['error', 'Error fatal: ' . $e->getMessage()];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduQuest — Instalación</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Nunito',sans-serif;background:#0F172A;color:#F1F5F9;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
        .container{max-width:640px;width:100%}
        .card{background:rgba(30,41,59,.85);border:1px solid rgba(255,255,255,.08);border-radius:24px;padding:40px;backdrop-filter:blur(12px)}
        .logo{text-align:center;margin-bottom:32px}
        .logo-icon{width:64px;height:64px;background:linear-gradient(135deg,#7C3AED,#EC4899);border-radius:18px;display:inline-flex;align-items:center;justify-content:center;font-size:32px;margin-bottom:12px;box-shadow:0 8px 24px rgba(124,58,237,.35)}
        h1{font-size:28px;font-weight:900;text-align:center;margin-bottom:4px}
        .sub{text-align:center;color:#64748B;margin-bottom:32px;font-size:14px}
        .fg{margin-bottom:20px}
        label{display:block;font-size:13px;font-weight:700;color:#94A3B8;margin-bottom:6px}
        input{width:100%;padding:12px 16px;background:rgba(255,255,255,.05);border:2px solid rgba(255,255,255,.08);border-radius:12px;color:#F1F5F9;font-family:'Nunito';font-size:14px;transition:border .2s}
        input:focus{outline:none;border-color:#7C3AED;background:rgba(124,58,237,.06)}
        .btn{width:100%;padding:16px;background:linear-gradient(135deg,#7C3AED,#EC4899);border:none;border-radius:14px;color:#fff;font-family:'Nunito';font-size:16px;font-weight:800;cursor:pointer;text-transform:uppercase;letter-spacing:1px;transition:transform .2s,box-shadow .2s}
        .btn:hover{transform:translateY(-2px);box-shadow:0 8px 30px rgba(124,58,237,.45)}
        .msg{padding:10px 16px;border-radius:10px;font-size:13px;font-weight:600;margin-bottom:6px;display:flex;align-items:flex-start;gap:8px;line-height:1.5;word-break:break-word}
        .msg-ok{background:rgba(34,197,94,.1);color:#4ADE80;border:1px solid rgba(34,197,94,.2)}
        .msg-error{background:rgba(239,68,68,.1);color:#FCA5A5;border:1px solid rgba(239,68,68,.2)}
        .msg-warn{background:rgba(245,158,11,.1);color:#FCD34D;border:1px solid rgba(245,158,11,.2)}
        .sbox{text-align:center;margin-top:24px;padding:28px;background:rgba(34,197,94,.04);border:1px solid rgba(34,197,94,.18);border-radius:16px}
        .sbox h2{color:#4ADE80;margin-bottom:16px;font-size:22px}
        .cred{background:rgba(255,255,255,.03);border-radius:10px;padding:12px 16px;margin:8px 0;text-align:left;font-size:13px;line-height:1.7}
        .cred strong{color:#fff}
        code{background:rgba(124,58,237,.15);padding:2px 7px;border-radius:5px;font-size:12px;color:#C4B5FD}
        a.link{display:inline-block;margin-top:16px;padding:14px 32px;background:linear-gradient(135deg,#7C3AED,#EC4899);color:#fff;border-radius:14px;font-weight:800;text-decoration:none;font-size:15px;transition:transform .2s,box-shadow .2s}
        a.link:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(124,58,237,.4)}
        .note{background:rgba(59,130,246,.1);border:1px solid rgba(59,130,246,.2);border-radius:12px;padding:14px 18px;font-size:13px;color:#93C5FD;margin-top:16px;line-height:1.65}
        .scroll{max-height:380px;overflow-y:auto;padding-right:4px}
        .scroll::-webkit-scrollbar{width:5px}
        .scroll::-webkit-scrollbar-thumb{background:rgba(255,255,255,.12);border-radius:3px}
    </style>
</head>
<body>
<div class="container">
<div class="card">
    <div class="logo">
        <div class="logo-icon">🎮</div>
        <h1>EduQuest</h1>
        <p class="sub">Asistente de Instalación</p>
    </div>

    <?php if (!empty($messages)): ?>
    <div class="scroll" style="margin-bottom:24px;">
        <?php foreach ($messages as $m): ?>
        <div class="msg msg-<?= $m[0] ?>">
            <span style="flex-shrink:0"><?= $m[0]==='ok'?'✅':($m[0]==='error'?'❌':'⚠️') ?></span>
            <span><?= htmlspecialchars($m[1]) ?></span>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if ($success): ?>
    <div class="sbox">
        <div style="font-size:52px;margin-bottom:8px">🎉</div>
        <h2>¡Instalación Exitosa!</h2>
        <p style="color:#94A3B8;margin-bottom:20px;font-size:14px">El sistema está listo. Usa estas credenciales:</p>

        <div class="cred">
            <strong>🔴 Administrador</strong><br>
            Cédula: <code>0000000001</code> &nbsp;·&nbsp; Contraseña: <code>admin123</code>
        </div>
        <div class="cred">
            <strong>🟢 Docente (María García)</strong><br>
            Cédula: <code>1234567890</code> &nbsp;·&nbsp; Contraseña: <code>docente123</code>
        </div>
        <div class="cred">
            <strong>🔵 Estudiantes</strong><br>
            Carlos: <code>1712345678</code> · Ana: <code>1798765432</code> · Luis: <code>1756781234</code><br>
            Contraseña para los 3: <code>est123</code>
        </div>

        <a href="login" class="link">🚀 Ir al Login</a>

        <div class="note" style="margin-top:20px;text-align:left">
            ⚠️ <strong>Seguridad:</strong> Elimina o renombra <code>install.php</code> después de la instalación.
        </div>
    </div>

    <?php else: ?>
    <form method="POST">
        <div class="fg">
            <label>Host de MariaDB</label>
            <input type="text" name="host" value="<?= htmlspecialchars($_POST['host'] ?? 'localhost') ?>" required>
        </div>
        <div class="fg">
            <label>Usuario de MariaDB</label>
            <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? 'usuario_bd') ?>" required>
        </div>
        <div class="fg">
            <label>Contraseña de MariaDB</label>
            <input type="password" name="password" value="" placeholder="Dejar vacío si no tiene">
        </div>
        <button type="submit" class="btn">🚀 Instalar EduQuest</button>

        <div class="note">
            <strong>Requisitos:</strong> PHP 7.4+, MariaDB 10.3+, Apache con <code>mod_rewrite</code> habilitado.<br><br>
            El instalador creará la base de datos <code>eduquest</code>, todas las tablas, datos de ejemplo y usuarios de demostración automáticamente.
        </div>
    </form>
    <?php endif; ?>

</div>
</div>
</body>
</html>
