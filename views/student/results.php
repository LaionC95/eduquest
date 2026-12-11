<a href="<?= url('student/materia?id=' . $materia['id']) ?>" style="color: var(--text-muted); font-size: 14px; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 24px;">
    ← Volver a <?= e($materia['nombre']) ?>
</a>

<div class="card" style="margin-bottom: 24px; text-align: center; padding: 40px;">
    <?php
        $nota = $intento['nota'];
        $notaCol = notaColor($nota);
        $emoji = $nota >= 9 ? '🌟' : ($nota >= 7 ? '👏' : ($nota >= 5 ? '💪' : '📚'));
    ?>
    <div style="font-size: 56px;"><?= $emoji ?></div>
    <h2 style="font-size: 24px; margin: 12px 0 4px;"><?= notaLabel($nota) ?></h2>
    <p style="color: var(--text-muted); margin-bottom: 20px;"><?= e($nivel['titulo']) ?> — <?= formatDate($intento['fecha_inicio']) ?></p>

    <div style="display: inline-flex; align-items: center; justify-content: center; width: 140px; height: 140px; border-radius: 50%; border: 5px solid <?= $notaCol ?>; margin-bottom: 20px;">
        <div>
            <div style="font-size: 42px; font-weight: 900; color: <?= $notaCol ?>;"><?= number_format($nota, 1) ?></div>
            <div style="font-size: 14px; color: var(--text-muted);">/10</div>
        </div>
    </div>

    <div class="stats-grid" style="max-width: 500px; margin: 0 auto;">
        <div class="stat-card">
            <div style="font-size: 24px; font-weight: 900; color: var(--accent-green);"><?= $intento['respuestas_correctas'] ?></div>
            <div class="stat-label">Correctas</div>
        </div>
        <div class="stat-card">
            <div style="font-size: 24px; font-weight: 900; color: var(--accent-red);"><?= $intento['respuestas_incorrectas'] ?></div>
            <div class="stat-label">Incorrectas</div>
        </div>
        <div class="stat-card">
            <div style="font-size: 24px; font-weight: 900; color: var(--accent-yellow);">🪙 <?= $intento['puntos_obtenidos'] ?></div>
            <div class="stat-label">Puntos</div>
        </div>
    </div>

    <?php if ($intento['cerrado_por_tiempo']): ?>
        <div class="alert alert-info" style="max-width: 400px; margin: 16px auto 0;">⏱ Esta evaluación fue cerrada por tiempo</div>
    <?php endif; ?>
</div>

<!-- Detalle de respuestas -->
<h3 style="font-size: 18px; font-weight: 800; margin-bottom: 16px;">📋 Detalle de Respuestas</h3>
<?php foreach ($detalle as $i => $d): ?>
<div class="card" style="margin-bottom: 8px; padding: 16px 20px; border-left: 4px solid <?= $d['es_correcta'] ? 'var(--accent-green)' : 'var(--accent-red)' ?>;">
    <div style="display: flex; align-items: center; gap: 12px;">
        <span style="font-size: 20px;"><?= $d['es_correcta'] ? '✅' : '❌' ?></span>
        <div style="flex: 1;">
            <div style="font-weight: 700; margin-bottom: 4px;"><?= e($d['enunciado']) ?></div>
            <div style="font-size: 13px; color: var(--text-muted);">
                Tu respuesta: <strong style="color: <?= $d['es_correcta'] ? 'var(--accent-green)' : 'var(--accent-red)' ?>;"><?= e($d['opcion_texto'] ?? 'Sin respuesta') ?></strong>
                <?php if (!$d['es_correcta']): ?>
                    | Correcta: <strong style="color: var(--accent-green);"><?= e($d['correcta_texto']) ?></strong>
                <?php endif; ?>
            </div>
        </div>
        <span style="font-weight: 800; color: <?= $d['es_correcta'] ? 'var(--accent-yellow)' : 'var(--text-muted)' ?>;">
            <?= $d['es_correcta'] ? '+' . $d['puntos_ganados'] . ' 🪙' : '+0' ?>
        </span>
    </div>
</div>
<?php endforeach; ?>
