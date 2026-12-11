<a href="<?= url('shop') ?>" style="color: var(--text-muted); font-size: 14px; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 24px;">
    ← Volver a la Tienda
</a>

<h2 style="font-size: 20px; font-weight: 800; margin-bottom: 20px;">📋 Historial de Canjes</h2>

<?php if (empty($canjes)): ?>
    <div class="card" style="text-align: center; padding: 48px;">
        <div style="font-size: 48px; margin-bottom: 12px;">📭</div>
        <p style="color: var(--text-muted);">No has realizado canjes todavía.</p>
    </div>
<?php else: ?>
<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Producto</th>
                <th>Puntos</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($canjes as $c): ?>
            <tr>
                <td><?= formatDate($c['created_at']) ?></td>
                <td>
                    <strong><?= e($c['producto_nombre']) ?></strong>
                    <div style="font-size: 12px; color: var(--text-muted);"><?= e(truncate($c['producto_desc'] ?? '', 60)) ?></div>
                </td>
                <td style="font-weight: 700; color: var(--accent-yellow);">🪙 <?= number_format($c['puntos_usados']) ?></td>
                <td>
                    <?php
                    $estadoBadge = ['pendiente' => 'badge-yellow', 'entregado' => 'badge-green', 'cancelado' => 'badge-red'];
                    ?>
                    <span class="badge <?= $estadoBadge[$c['estado']] ?? 'badge-blue' ?>"><?= e(ucfirst($c['estado'])) ?></span>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
