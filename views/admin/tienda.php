<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
    <h2 style="font-size: 20px; font-weight: 800;">🛒 Gestión de Tienda</h2>
    <button class="btn btn-primary" onclick="openProductModal()">+ Nuevo Producto</button>
</div>

<div class="table-container">
    <table class="data-table">
        <thead><tr><th>Producto</th><th>Categoría</th><th>Costo</th><th>Stock</th><th>Estado</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($productos as $p): ?>
        <tr>
            <td>
                <strong><?= e($p['nombre']) ?></strong>
                <div style="font-size: 12px; color: var(--text-muted);"><?= e(truncate($p['descripcion'] ?? '', 50)) ?></div>
            </td>
            <td><span class="badge badge-purple"><?= e($p['categoria']) ?></span></td>
            <td style="font-weight: 700; color: var(--accent-yellow);">🪙 <?= number_format($p['costo_puntos']) ?></td>
            <td><?= $p['stock'] == -1 ? '∞' : $p['stock'] ?></td>
            <td><span class="badge <?= $p['activo'] ? 'badge-green' : 'badge-red' ?>"><?= $p['activo'] ? 'Activo' : 'Inactivo' ?></span></td>
            <td>
                <button class="btn btn-secondary btn-sm" onclick='editProduct(<?= json_encode($p) ?>)'>✏️</button>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal-overlay" id="productModal">
    <div class="modal" style="max-width: 480px;">
        <div class="modal-header">
            <h2 id="prodModalTitle">Producto</h2>
            <button class="modal-close" onclick="document.getElementById('productModal').classList.remove('active')">✕</button>
        </div>
        <form method="POST" action="<?= url('admin/tienda/save') ?>">
            <?= csrfField() ?>
            <input type="hidden" name="id" id="prod_id" value="0">
            <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="nombre" id="prod_nombre" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" id="prod_desc" class="form-control" rows="2"></textarea>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Costo (puntos)</label>
                    <input type="number" name="costo_puntos" id="prod_costo" class="form-control" min="1" required>
                </div>
                <div class="form-group">
                    <label>Stock (-1 = ilimitado)</label>
                    <input type="number" name="stock" id="prod_stock" class="form-control" value="-1">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Categoría</label>
                    <select name="categoria" id="prod_cat" class="form-control">
                        <option value="general">General</option>
                        <option value="academico">Académico</option>
                        <option value="cosmético">Cosmético</option>
                        <option value="powerup">Power-Up</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Estado</label>
                    <select name="activo" id="prod_activo" class="form-control">
                        <option value="1">Activo</option>
                        <option value="0">Inactivo</option>
                    </select>
                </div>
            </div>
            <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 16px;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('productModal').classList.remove('active')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
function openProductModal() {
    document.getElementById('prodModalTitle').textContent = 'Nuevo Producto';
    document.getElementById('prod_id').value = 0;
    document.getElementById('prod_nombre').value = '';
    document.getElementById('prod_desc').value = '';
    document.getElementById('prod_costo').value = '';
    document.getElementById('prod_stock').value = -1;
    document.getElementById('productModal').classList.add('active');
}
function editProduct(p) {
    document.getElementById('prodModalTitle').textContent = 'Editar Producto';
    document.getElementById('prod_id').value = p.id;
    document.getElementById('prod_nombre').value = p.nombre;
    document.getElementById('prod_desc').value = p.descripcion || '';
    document.getElementById('prod_costo').value = p.costo_puntos;
    document.getElementById('prod_stock').value = p.stock;
    document.getElementById('prod_cat').value = p.categoria;
    document.getElementById('prod_activo').value = p.activo;
    document.getElementById('productModal').classList.add('active');
}
</script>
