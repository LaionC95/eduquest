<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">🪙</div>
        <div class="stat-value"><?= number_format($puntos['puntos_totales'] ?? 0) ?></div>
        <div class="stat-label">Puntos Totales</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">💰</div>
        <div class="stat-value"><?= number_format($puntos['puntos_disponibles'] ?? 0) ?></div>
        <div class="stat-label">Disponibles</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🛒</div>
        <div class="stat-value"><?= number_format($puntos['puntos_canjeados'] ?? 0) ?></div>
        <div class="stat-label">Canjeados</div>
    </div>
</div>

<?php if (!empty($insignias)): ?>
<h3 style="font-size: 18px; font-weight: 800; margin-bottom: 16px;">🏅 Mis Insignias</h3>
<div class="card-grid" style="margin-bottom: 32px;">
    <?php foreach ($insignias as $ins): ?>
    <div class="card" style="text-align: center; padding: 24px;">
        <div style="font-size: 40px; margin-bottom: 8px;"><?= e($ins['icono']) ?></div>
        <h4 style="font-weight: 700;"><?= e($ins['nombre']) ?></h4>
        <p style="color: var(--text-muted); font-size: 13px;"><?= e($ins['descripcion']) ?></p>
        <div style="font-size: 11px; color: var(--text-muted); margin-top: 8px;"><?= formatDate($ins['obtenida_at']) ?></div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<h3 style="font-size: 18px; font-weight: 800; margin-bottom: 16px;">📋 Historial de Puntos</h3>
<?php if (empty($historialPuntos)): ?>
    <p style="color: var(--text-muted);">Aún no tienes historial de puntos.</p>
<?php else: ?>
<div class="table-container">
    <table class="data-table">
        <thead><tr><th>Fecha</th><th>Tipo</th><th>Descripción</th><th>Puntos</th></tr></thead>
        <tbody>
        <?php foreach ($historialPuntos as $hp): ?>
        <tr>
            <td><?= formatDate($hp['created_at']) ?></td>
            <td><span class="badge <?= $hp['tipo'] == 'ganado' ? 'badge-green' : 'badge-red' ?>"><?= e($hp['tipo']) ?></span></td>
            <td><?= e($hp['descripcion'] ?? '-') ?></td>
            <td style="font-weight: 700; color: <?= $hp['puntos'] >= 0 ? 'var(--accent-green)' : 'var(--accent-red)' ?>;">
                <?= $hp['puntos'] >= 0 ? '+' : '' ?><?= $hp['puntos'] ?>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
