<div class="login-container">
    <div class="login-card">
        <div class="login-logo">
            <div class="logo-icon">🎮</div>
            <h1><?= e($appName) ?></h1>
            <p>Plataforma de Evaluación Gamificada</p>
        </div>

        <?php if ($error = Session::getFlash('error')): ?>
            <div class="alert-msg alert-error"><?= e($error) ?></div>
        <?php endif; ?>
        <?php if ($success = Session::getFlash('success')): ?>
            <div class="alert-msg alert-success"><?= e($success) ?></div>
        <?php endif; ?>

        <div id="loginError" class="alert-msg alert-error" style="display:none;"></div>

        <form id="loginForm" method="POST" action="<?= url('auth/login') ?>">
            <?= csrfField() ?>
            <div class="form-group">
                <label for="cedula">Número de Cédula</label>
                <input type="text" id="cedula" name="cedula" placeholder="Ej: 1712345678"
                       maxlength="20" autocomplete="username" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="••••••••"
                       autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn-login" id="btnLogin">
                <span class="btn-text">Ingresar</span>
            </button>
        </form>
    </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('btnLogin');
    const errorDiv = document.getElementById('loginError');
    btn.disabled = true;
    btn.querySelector('.btn-text').textContent = 'Verificando...';
    errorDiv.style.display = 'none';

    const formData = new FormData(this);

    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            btn.querySelector('.btn-text').textContent = '¡Bienvenido!';
            btn.style.background = 'linear-gradient(135deg, #22C55E, #16A34A)';
            setTimeout(() => window.location.href = data.redirect, 500);
        } else {
            errorDiv.textContent = data.message;
            errorDiv.style.display = 'block';
            btn.disabled = false;
            btn.querySelector('.btn-text').textContent = 'Ingresar';
        }
    })
    .catch(() => {
        // Fallback: submit normally
        e.target.submit();
    });
});
</script>
