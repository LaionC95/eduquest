<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — EduQuest</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@700;900&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #0F172A; font-family: 'Nunito', sans-serif; color: #fff; text-align: center; }
        .code { font-size: 120px; font-weight: 900; background: linear-gradient(135deg, #7C3AED, #EC4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        p { color: #94A3B8; margin: 12px 0 24px; }
        a { display: inline-block; padding: 14px 28px; background: linear-gradient(135deg, #7C3AED, #EC4899); color: #fff; border-radius: 14px; font-weight: 700; text-decoration: none; }
    </style>
</head>
<body>
    <div>
        <div class="code">404</div>
        <h2>Página no encontrada</h2>
        <p>La página que buscas no existe o fue movida.</p>
        <?php
            $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
            $base = ($dir === '/' || $dir === '.') ? '' : rtrim($dir, '/');
        ?>
        <a href="<?= $base ?>/">Volver al inicio</a>
    </div>
</body>
</html>
