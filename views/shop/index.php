<div class="stats-grid" style="grid-template-columns: repeat(2, 1fr); max-width: 400px; margin-bottom: 32px;">
    <div class="stat-card">
        <div class="stat-icon">💰</div>
        <div class="stat-value"><?= number_format($puntos['puntos_disponibles'] ?? 0) ?></div>
        <div class="stat-label">Puntos Disponibles</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🛒</div>
        <div class="stat-value"><?= number_format($puntos['puntos_canjeados'] ?? 0) ?></div>
        <div class="stat-label">Canjeados</div>
    </div>
</div>

<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
    <h2 style="font-size: 20px; font-weight: 800;">🛍️ Productos Disponibles</h2>
    <a href="<?= url('shop/history') ?>" class="btn btn-secondary btn-sm">📋 Mis Canjes</a>
</div>

<?php if (empty($productos)): ?>
    <div class="card" style="text-align: center; padding: 48px;">
        <div style="font-size: 48px; margin-bottom: 12px;">🏪</div>
        <p style="color: var(--text-muted);">No hay productos disponibles por el momento.</p>
    </div>
<?php else: ?>
    <div class="card-grid">
        <?php
        $shopIcons = ['academico' => '📝', 'cosmético' => '✨', 'powerup' => '⚡', 'general' => '🎁'];
        foreach ($productos as $p):
            $canAfford = ($puntos['puntos_disponibles'] ?? 0) >= $p['costo_puntos'];
            $icon = $shopIcons[$p['categoria']] ?? '🎁';
        ?>
        <div class="shop-card animate-in">
            <div class="shop-card-img">
                <span><?= $icon ?></span>
            </div>
            <div class="shop-card-body">
                <h3><?= e($p['nombre']) ?></h3>
                <p><?= e($p['descripcion'] ?? '') ?></p>
                <span class="badge <?= $p['stock'] == -1 ? 'badge-green' : ($p['stock'] > 0 ? 'badge-yellow' : 'badge-red') ?>" style="margin-bottom: 8px;">
                    <?= $p['stock'] == -1 ? 'Ilimitado' : ($p['stock'] > 0 ? $p['stock'] . ' disponibles' : 'Agotado') ?>
                </span>
                <div class="shop-price">
                    <span class="price">🪙 <?= number_format($p['costo_puntos']) ?></span>
                    <?php if ($p['stock'] != 0): ?>
                    <button class="btn <?= $canAfford ? 'btn-primary' : 'btn-secondary' ?> btn-sm"
                            <?= !$canAfford ? 'disabled title="Puntos insuficientes"' : '' ?>
                            onclick="comprarProducto(<?= $p['id'] ?>, '<?= e($p['nombre']) ?>', <?= $p['costo_puntos'] ?>)">
                        <?= $canAfford ? 'Canjear' : '🔒 Puntos insuf.' ?>
                    </button>
                    <?php else: ?>
                    <span class="badge badge-red">Agotado</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Modal de confirmación -->
<div class="modal-overlay" id="confirmModal">
    <div class="modal">
        <div class="modal-header">
            <h2>Confirmar Canje</h2>
            <button class="modal-close" onclick="closeModal()">✕</button>
        </div>
        <div id="confirmBody" style="text-align: center; padding: 20px 0;">
        </div>
        <div style="display: flex; gap: 12px; justify-content: flex-end;">
            <button class="btn btn-secondary" onclick="closeModal()">Cancelar</button>
            <form id="buyForm" method="POST" action="<?= url('shop/buy') ?>">
                <?= csrfField() ?>
                <input type="hidden" name="producto_id" id="buyProductId">
                <button type="submit" class="btn btn-primary">Confirmar Canje</button>
            </form>
        </div>
    </div>
</div>

<script>
function comprarProducto(id, nombre, costo) {
    document.getElementById('buyProductId').value = id;
    document.getElementById('confirmBody').innerHTML = `
        <div style="font-size: 48px; margin-bottom: 12px;">🛒</div>
        <h3 style="margin-bottom: 8px;">¿Canjear "${nombre}"?</h3>
        <p style="color: var(--text-muted);">Se descontarán <strong style="color: var(--accent-yellow);">🪙 ${costo}</strong> puntos de tu cuenta.</p>
    `;
    document.getElementById('confirmModal').classList.add('active');
}
function closeModal() {
    document.getElementById('confirmModal').classList.remove('active');
}
</script>
