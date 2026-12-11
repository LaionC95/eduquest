<h2 style="font-size: 20px; font-weight: 800; margin-bottom: 20px;">🏆 Ranking <?= $curso ? e($curso['nombre'] . ' ' . $curso['paralelo']) : 'General' ?></h2>

<?php if (empty($ranking)): ?>
    <div class="card" style="text-align: center; padding: 40px;">
        <div style="font-size: 48px; margin-bottom: 12px;">🏆</div>
        <p style="color: var(--text-muted);">Aún no hay datos de ranking.</p>
    </div>
<?php else: ?>
    <?php foreach ($ranking as $i => $r):
        $pos = $i + 1;
        $posClass = $pos == 1 ? 'gold' : ($pos == 2 ? 'silver' : ($pos == 3 ? 'bronze' : 'normal'));
        $isMe = $r['id'] == ($currentUser['id'] ?? 0);
    ?>
    <div class="ranking-item animate-in" style="animation-delay: <?= $i * 0.08 ?>s; opacity: 0; <?= $isMe ? 'border-color: var(--accent-purple); background: rgba(124,58,237,0.05);' : '' ?>">
        <div class="ranking-position <?= $posClass ?>">
            <?= $pos <= 3 ? ['🥇','🥈','🥉'][$pos-1] : $pos ?>
        </div>
        <div class="user-avatar" style="<?= $isMe ? 'background: linear-gradient(135deg, var(--accent-purple), var(--accent-pink));' : '' ?>">
            <?= initials($r['nombres'], $r['apellidos']) ?>
        </div>
        <div style="flex: 1;">
            <div style="font-weight: 700;"><?= e($r['nombres'] . ' ' . $r['apellidos']) ?> <?= $isMe ? '<span class="badge badge-purple">Tú</span>' : '' ?></div>
            <div style="font-size: 12px; color: var(--text-muted);"><?= e($r['curso_nombre'] ?? '') ?> <?= e($r['paralelo'] ?? '') ?></div>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 20px; font-weight: 900; color: var(--accent-yellow);">🪙 <?= number_format($r['puntos_totales']) ?></div>
            <div style="font-size: 12px; color: var(--text-muted);">puntos</div>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>
