<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Admin') ?> — <?= e($appName) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
    <meta name="csrf-token" content="<?= $csrfToken ?>">
</head>
<body>
    <div class="app-layout">
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <div class="logo-icon" style="background: linear-gradient(135deg, #EF4444, #F59E0B);">⚙️</div>
                    <h2><?= e($appName) ?></h2>
                </div>
            </div>
            <nav class="sidebar-nav">
                <div class="nav-label">Administración</div>
                <a href="<?= url('admin/dashboard') ?>" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false ? 'active' : '' ?>">
                    <span class="nav-icon">📊</span> Dashboard
                </a>
                <a href="<?= url('admin/usuarios') ?>" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'usuarios') !== false ? 'active' : '' ?>">
                    <span class="nav-icon">👥</span> Usuarios
                </a>
                <a href="<?= url('admin/cursos') ?>" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'cursos') !== false ? 'active' : '' ?>">
                    <span class="nav-icon">🏫</span> Cursos
                </a>
                <a href="<?= url('admin/materias') ?>" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'materias') !== false ? 'active' : '' ?>">
                    <span class="nav-icon">📚</span> Materias
                </a>
                <a href="<?= url('admin/distributivo') ?>" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'distributivo') !== false ? 'active' : '' ?>">
                    <span class="nav-icon">📋</span> Distributivo
                </a>
                <a href="<?= url('admin/tienda') ?>" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'tienda') !== false ? 'active' : '' ?>">
                    <span class="nav-icon">🛒</span> Tienda
                </a>
            </nav>
            <div class="sidebar-footer">
                <div class="user-card">
                    <div class="user-avatar" style="background: linear-gradient(135deg, #EF4444, #F59E0B);">
                        <?= initials($currentUser['nombres'], $currentUser['apellidos']) ?>
                    </div>
                    <div class="user-info">
                        <div class="name"><?= e($currentUser['nombres']) ?></div>
                        <div class="role">Administrador</div>
                    </div>
                </div>
                <a href="<?= url('auth/logout') ?>" class="nav-item" style="margin-top: 8px; color: var(--accent-red);">
                    <span class="nav-icon">🚪</span> Cerrar Sesión
                </a>
            </div>
        </aside>
        <main class="main-content">
            <div class="content-header">
                <h1><?= e($pageTitle ?? 'Admin') ?></h1>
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
