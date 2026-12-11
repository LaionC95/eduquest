<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
    <h2 style="font-size: 20px; font-weight: 800;">🏫 Gestión de Cursos</h2>
    <button class="btn btn-primary" onclick="document.getElementById('cursoModal').classList.add('active'); document.getElementById('cursoForm').reset(); document.getElementById('curso_id').value=0;">+ Nuevo Curso</button>
</div>

<div class="table-container">
    <table class="data-table">
        <thead><tr><th>Nombre</th><th>Paralelo</th><th>Año Lectivo</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($cursos as $c): ?>
        <tr>
            <td style="font-weight: 700;"><?= e($c['nombre']) ?></td>
            <td><span class="badge badge-purple"><?= e($c['paralelo']) ?></span></td>
            <td style="color: var(--text-muted);"><?= e($c['anio_lectivo']) ?></td>
            <td>
                <button class="btn btn-secondary btn-sm" onclick="document.getElementById('curso_id').value=<?= $c['id'] ?>; document.getElementById('curso_nombre').value='<?= e($c['nombre']) ?>'; document.getElementById('curso_paralelo').value='<?= e($c['paralelo']) ?>'; document.getElementById('curso_anio').value='<?= e($c['anio_lectivo']) ?>'; document.getElementById('cursoModal').classList.add('active');">✏️</button>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal-overlay" id="cursoModal">
    <div class="modal" style="max-width: 440px;">
        <div class="modal-header">
            <h2>Curso</h2>
            <button class="modal-close" onclick="document.getElementById('cursoModal').classList.remove('active')">✕</button>
        </div>
        <form id="cursoForm" method="POST" action="<?= url('admin/cursos/save') ?>">
            <?= csrfField() ?>
            <input type="hidden" name="id" id="curso_id" value="0">
            <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="nombre" id="curso_nombre" class="form-control" required placeholder="Ej: Décimo EGB">
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Paralelo</label>
                    <input type="text" name="paralelo" id="curso_paralelo" class="form-control" required placeholder="A">
                </div>
                <div class="form-group">
                    <label>Año Lectivo</label>
                    <input type="text" name="anio_lectivo" id="curso_anio" class="form-control" value="2025-2026">
                </div>
            </div>
            <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 16px;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('cursoModal').classList.remove('active')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>
