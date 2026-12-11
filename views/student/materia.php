<a href="<?= url('student/dashboard') ?>" style="color: var(--text-muted); font-size: 14px; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 24px;">
    ← Volver a Materias
</a>

<div class="card" style="margin-bottom: 24px; padding: 24px; background: linear-gradient(135deg, <?= e($materia['color']) ?>22, transparent); border-color: <?= e($materia['color']) ?>33;">
    <h2 style="font-size: 22px; font-weight: 800;"><?= e($materia['nombre']) ?></h2>
    <p style="color: var(--text-muted); margin-top: 4px;"><?= e($materia['descripcion'] ?? 'Selecciona un nivel para comenzar') ?></p>
</div>

<h3 style="font-size: 18px; font-weight: 800; margin-bottom: 16px;">🎯 Niveles</h3>

<?php if (empty($niveles)): ?>
    <div class="card" style="text-align: center; padding: 40px;">
        <div style="font-size: 40px; margin-bottom: 12px;">🚧</div>
        <p style="color: var(--text-muted);">Aún no hay niveles disponibles para esta materia.</p>
    </div>
<?php else: ?>
    <?php foreach ($niveles as $i => $nivel):
        $isLocked = !$nivel['desbloqueado'];
        $isCompleted = $nivel['mejor_nota'] !== null && $nivel['mejor_nota'] >= $nivel['nota_minima'];
        $hasAttempt = $nivel['mejor_nota'] !== null;

        $bgColors = ['#7C3AED', '#EC4899', '#3B82F6', '#22C55E', '#F59E0B', '#06B6D4', '#EF4444'];
        $bgColor = $nivel['color_fondo'] ?? $bgColors[$i % count($bgColors)];
    ?>
    <a href="<?= $isLocked ? '#' : url('student/nivel?id=' . $nivel['id']) ?>"
       class="level-card <?= $isLocked ? 'locked' : '' ?> animate-in"
       style="animation-delay: <?= $i * 0.1 ?>s; opacity: 0; text-decoration: none; color: inherit;">

        <div class="level-number" style="background: <?= $isLocked ? 'rgba(100,116,139,0.3)' : $bgColor ?>;">
            <?php if ($isLocked): ?>
                🔒
            <?php elseif ($isCompleted): ?>
                ✅
            <?php else: ?>
                <?= $nivel['numero'] ?>
            <?php endif; ?>
        </div>

        <div class="level-info">
            <h3><?= e($nivel['titulo']) ?></h3>
            <p><?= e($nivel['descripcion'] ?? '') ?></p>
            <div class="level-meta">
                <span>⏱ <?= formatTime($nivel['tiempo_limite']) ?></span>
                <span>❓ <?= $nivel['total_preguntas'] ?> preguntas</span>
                <?php if ($hasAttempt): ?>
                    <span>📊 Mejor nota: <strong style="color: <?= notaColor($nivel['mejor_nota']) ?>"><?= number_format($nivel['mejor_nota'], 1) ?>/10</strong></span>
                <?php endif; ?>
                <?php if ($nivel['puntos_nivel']): ?>
                    <span>🪙 <?= $nivel['puntos_nivel'] ?> pts</span>
                <?php endif; ?>
            </div>
        </div>

        <div>
            <?php if ($isLocked): ?>
                <span class="level-badge badge-locked">🔒 Bloqueado</span>
            <?php elseif ($isCompleted): ?>
                <span class="level-badge badge-completed">✅ Completado</span>
            <?php elseif ($hasAttempt): ?>
                <span class="level-badge" style="background: rgba(245,158,11,0.15); color: #F59E0B;">🔄 Reintentar</span>
            <?php else: ?>
                <span class="level-badge badge-new">▶ Iniciar</span>
            <?php endif; ?>
        </div>
    </a>
    <?php endforeach; ?>
<?php endif; ?>
