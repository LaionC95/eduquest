<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Dashboard') ?> — <?= e($appName) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
    <meta name="csrf-token" content="<?= $csrfToken ?>">
</head>
<body>
    <div class="app-layout">
        <!-- SIDEBAR -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <div class="logo-icon">🎮</div>
                    <h2><?= e($appName) ?></h2>
                </div>
            </div>
            <nav class="sidebar-nav">
                <div class="nav-label">Menú</div>
                <a href="<?= url('student/dashboard') ?>" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false ? 'active' : '' ?>">
                    <span class="nav-icon">🏠</span> Inicio
                </a>
                <a href="<?= url('student/ranking') ?>" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'ranking') !== false ? 'active' : '' ?>">
                    <span class="nav-icon">🏆</span> Ranking
                </a>
                <a href="<?= url('shop') ?>" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'shop') !== false ? 'active' : '' ?>">
                    <span class="nav-icon">🛒</span> Tienda
                </a>
                <a href="<?= url('student/profile') ?>" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'profile') !== false ? 'active' : '' ?>">
                    <span class="nav-icon">👤</span> Mi Perfil
                </a>
            </nav>
            <div class="sidebar-footer">
                <div class="user-card">
                    <div class="user-avatar"><?= initials($currentUser['nombres'], $currentUser['apellidos']) ?></div>
                    <div class="user-info">
                        <div class="name"><?= e($currentUser['nombres']) ?></div>
                        <div class="role">Estudiante</div>
                    </div>
                </div>
                <a href="<?= url('auth/logout') ?>" class="nav-item" style="margin-top: 8px; color: var(--accent-red);">
                    <span class="nav-icon">🚪</span> Cerrar Sesión
                </a>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <div class="content-header">
                <h1><?= e($pageTitle ?? 'Dashboard') ?></h1>
                <?php if (isset($puntos)): ?>
                <div class="points-display">
                    <span class="coin">🪙</span>
                    <span><?= number_format($puntos['puntos_disponibles'] ?? 0) ?> pts</span>
                </div>
                <?php endif; ?>
            </div>
            <div class="content-body">
                <?php if ($flash = Session::getFlash('success')): ?>
                    <div class="alert alert-success">✅ <?= e($flash) ?></div>
                <?php endif; ?>
                <?php if ($flash = Session::getFlash('error')): ?>
                    <div class="alert alert-error">❌ <?= e($flash) ?></div>
                <?php endif; ?>

                <?= $content ?>
            </div>
        </main>
    </div>

    <button class="mobile-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
    <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
