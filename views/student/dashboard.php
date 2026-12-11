<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card animate-in animate-delay-1">
        <div class="stat-icon">📊</div>
        <div class="stat-value"><?= number_format($stats['promedio_general'] ?? 0, 1) ?></div>
        <div class="stat-label">Promedio General</div>
    </div>
    <div class="stat-card animate-in animate-delay-2">
        <div class="stat-icon">✅</div>
        <div class="stat-value"><?= $stats['niveles_completados'] ?? 0 ?></div>
        <div class="stat-label">Niveles Completados</div>
    </div>
    <div class="stat-card animate-in animate-delay-3">
        <div class="stat-icon">🪙</div>
        <div class="stat-value"><?= number_format($puntos['puntos_totales'] ?? 0) ?></div>
        <div class="stat-label">Puntos Totales</div>
    </div>
    <div class="stat-card animate-in animate-delay-4">
        <div class="stat-icon">🏆</div>
        <div class="stat-value">#<?= $ranking ?></div>
        <div class="stat-label">Posición Ranking</div>
    </div>
</div>

<!-- Materias -->
<h2 style="font-size: 20px; font-weight: 800; margin-bottom: 20px;">📚 Mis Materias</h2>


<?php if (empty($materias)): ?>
    <div class="card" style="text-align: center; padding: 48px;">
        <div style="font-size: 48px; margin-bottom: 16px;">📭</div>
        <h3 style="margin-bottom: 8px;">Sin materias asignadas</h3>
        <p style="color: var(--text-muted);">Contacta con tu administrador para ser asignado a un curso.</p>
    </div>
<?php else: ?>
    <div class="card-grid">
        <?php
        $icons = ['calculator' => '🔢', 'flask' => '🧪', 'book-open' => '📖', 'globe' => '🌍', 'book' => '📘'];
        foreach ($materias as $i => $materia):
            $icon = $icons[$materia['icono']] ?? '📘';
        ?>
        <a href="<?= url('student/materia?id=' . $materia['id']) ?>" class="subject-card animate-in" style="animation-delay: <?= ($i + 1) * 0.1 ?>s; opacity: 0; text-decoration: none; color: inherit;">
            <div class="subject-card-bg" style="background: linear-gradient(135deg, <?= e($materia['color']) ?>, <?= e($materia['color']) ?>aa);">
                <div class="subject-icon"><?= $icon ?></div>
            </div>
            <div class="subject-card-body">
                <h3><?= e($materia['nombre']) ?></h3>
                <p><?= e($materia['docente_nombre'] ?? '') ?></p>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
