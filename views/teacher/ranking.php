<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <h2 style="font-size: 20px; font-weight: 800;">🏆 Ranking de Estudiantes</h2>
    <form method="GET" action="<?= url('teacher/ranking') ?>" style="display: flex; gap: 12px; align-items: center;">
        <select name="curso_id" class="form-control" style="width: auto; margin-bottom: 0;" onchange="this.form.submit()">
            <option value="">Todos los cursos</option>
            <?php foreach ($cursos as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $selectedCurso == $c['id'] ? 'selected' : '' ?>>
                    <?= e($c['nombre'] . ' ' . $c['paralelo']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<?php if (empty($ranking)): ?>
    <div class="card" style="text-align: center; padding: 48px;">
        <div style="font-size: 48px; margin-bottom: 12px;">🏆</div>
        <p style="color: var(--text-muted);">No hay datos de ranking disponibles.</p>
    </div>
<?php else: ?>
    <?php foreach ($ranking as $i => $r):
        $pos = $i + 1;
        $posClass = $pos == 1 ? 'gold' : ($pos == 2 ? 'silver' : ($pos == 3 ? 'bronze' : 'normal'));
    ?>
    <div class="ranking-item animate-in" style="animation-delay: <?= $i * 0.08 ?>s; opacity: 0;">
        <div class="ranking-position <?= $posClass ?>">
            <?= $pos <= 3 ? ['🥇','🥈','🥉'][$pos-1] : $pos ?>
        </div>
        <div class="user-avatar"><?= initials($r['nombres'], $r['apellidos']) ?></div>
        <div style="flex: 1;">
            <div style="font-weight: 700;"><?= e($r['nombres'] . ' ' . $r['apellidos']) ?></div>
            <div style="font-size: 12px; color: var(--text-muted);"><?= e($r['cedula']) ?> · <?= e($r['curso_nombre'] ?? '') ?> <?= e($r['paralelo'] ?? '') ?></div>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 20px; font-weight: 900; color: var(--accent-yellow);">🪙 <?= number_format($r['puntos_totales']) ?></div>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>
