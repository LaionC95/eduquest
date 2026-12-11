<div class="stats-grid">
    <div class="stat-card animate-in animate-delay-1">
        <div class="stat-icon">👨‍🎓</div>
        <div class="stat-value"><?= $stats['total_estudiantes'] ?? 0 ?></div>
        <div class="stat-label">Estudiantes</div>
    </div>
    <div class="stat-card animate-in animate-delay-2">
        <div class="stat-icon">🎯</div>
        <div class="stat-value"><?= $stats['total_niveles'] ?? 0 ?></div>
        <div class="stat-label">Niveles Creados</div>
    </div>
    <div class="stat-card animate-in animate-delay-3">
        <div class="stat-icon">📝</div>
        <div class="stat-value"><?= $stats['intentos_hoy'] ?? 0 ?></div>
        <div class="stat-label">Intentos Hoy</div>
    </div>
</div>

<h2 style="font-size: 20px; font-weight: 800; margin-bottom: 20px;">📚 Mis Materias y Cursos</h2>

<?php if (empty($materias)): ?>
    <div class="card" style="text-align: center; padding: 48px;">
        <div style="font-size: 48px; margin-bottom: 12px;">📭</div>
        <p style="color: var(--text-muted);">No tiene materias asignadas. Contacte al administrador.</p>
    </div>
<?php else: ?>
    <div class="card-grid">
        <?php
        $icons = ['calculator' => '🔢', 'flask' => '🧪', 'book-open' => '📖', 'globe' => '🌍', 'book' => '📘'];
        foreach ($materias as $i => $m):
            $icon = $icons[$m['icono']] ?? '📘';
        ?>
        <div class="card animate-in" style="animation-delay: <?= ($i+1)*0.1 ?>s; opacity: 0; cursor: pointer;"
             onclick="window.location.href='<?= url('teacher/niveles?materia_id=' . $m['id']) ?>'">
            <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 16px;">
                <div style="width: 52px; height: 52px; border-radius: 14px; background: <?= e($m['color']) ?>22; display: flex; align-items: center; justify-content: center; font-size: 26px;">
                    <?= $icon ?>
                </div>
                <div>
                    <h3 style="font-size: 17px; font-weight: 800;"><?= e($m['nombre']) ?></h3>
                    <p style="font-size: 13px; color: var(--text-muted);"><?= e($m['curso_nombre'] . ' ' . $m['paralelo']) ?></p>
                </div>
            </div>
            <div style="display: flex; gap: 16px; font-size: 13px; color: var(--text-secondary);">
                <span>🎯 <?= $m['total_niveles'] ?> niveles</span>
                <span>❓ <?= $m['total_preguntas'] ?> preguntas</span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
