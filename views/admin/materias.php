<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
    <h2 style="font-size: 20px; font-weight: 800;">📚 Gestión de Materias</h2>
    <button class="btn btn-primary" onclick="document.getElementById('materiaModal').classList.add('active'); document.getElementById('materiaForm').reset(); document.getElementById('mat_id').value=0;">+ Nueva Materia</button>
</div>

<div class="card-grid">
    <?php
    $icons = ['calculator'=>'🔢','flask'=>'🧪','book-open'=>'📖','globe'=>'🌍','book'=>'📘'];
    foreach ($materias as $m):
        $icon = $icons[$m['icono']] ?? '📘';
    ?>
    <div class="card">
        <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 12px;">
            <div style="width: 48px; height: 48px; border-radius: 14px; background: <?= e($m['color']) ?>22; display: flex; align-items: center; justify-content: center; font-size: 24px;"><?= $icon ?></div>
            <div style="flex: 1;">
                <h3 style="font-size: 16px; font-weight: 800;"><?= e($m['nombre']) ?></h3>
                <p style="font-size: 12px; color: var(--text-muted);"><?= e(truncate($m['descripcion'] ?? '', 50)) ?></p>
            </div>
            <div style="width: 24px; height: 24px; border-radius: 6px; background: <?= e($m['color']) ?>;"></div>
        </div>
        <button class="btn btn-secondary btn-sm" style="width: 100%;"
            onclick="document.getElementById('mat_id').value=<?= $m['id'] ?>; document.getElementById('mat_nombre').value='<?= e($m['nombre']) ?>'; document.getElementById('mat_desc').value='<?= e($m['descripcion'] ?? '') ?>'; document.getElementById('mat_color').value='<?= e($m['color']) ?>'; document.getElementById('mat_icono').value='<?= e($m['icono']) ?>'; document.getElementById('materiaModal').classList.add('active');">
            ✏️ Editar
        </button>
    </div>
    <?php endforeach; ?>
</div>

<div class="modal-overlay" id="materiaModal">
    <div class="modal" style="max-width: 480px;">
        <div class="modal-header">
            <h2>Materia</h2>
            <button class="modal-close" onclick="document.getElementById('materiaModal').classList.remove('active')">✕</button>
        </div>
        <form id="materiaForm" method="POST" action="<?= url('admin/materias/save') ?>">
            <?= csrfField() ?>
            <input type="hidden" name="id" id="mat_id" value="0">
            <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="nombre" id="mat_nombre" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" id="mat_desc" class="form-control" rows="2"></textarea>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Color</label>
                    <input type="color" name="color" id="mat_color" class="form-control" value="#3B82F6" style="height: 48px;">
                </div>
                <div class="form-group">
                    <label>Ícono</label>
                    <select name="icono" id="mat_icono" class="form-control">
                        <option value="book">📘 Libro</option>
                        <option value="calculator">🔢 Calculadora</option>
                        <option value="flask">🧪 Ciencias</option>
                        <option value="globe">🌍 Geografía</option>
                        <option value="book-open">📖 Lectura</option>
                    </select>
                </div>
            </div>
            <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 16px;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('materiaModal').classList.remove('active')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>
