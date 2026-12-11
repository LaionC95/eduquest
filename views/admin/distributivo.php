<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
    <h2 style="font-size: 20px; font-weight: 800;">📋 Distributivo Académico</h2>
    <button class="btn btn-primary" onclick="document.getElementById('distModal').classList.add('active')">+ Nueva Asignación</button>
</div>

<div class="table-container">
    <table class="data-table">
        <thead><tr><th>Docente</th><th>Materia</th><th>Curso</th><th>Año Lectivo</th></tr></thead>
        <tbody>
        <?php foreach ($distributivo as $d): ?>
        <tr>
            <td style="font-weight: 600;"><?= e($d['docente_nombre']) ?></td>
            <td><?= e($d['materia_nombre']) ?></td>
            <td><span class="badge badge-blue"><?= e($d['curso_nombre'] . ' ' . $d['paralelo']) ?></span></td>
            <td style="color: var(--text-muted);"><?= e($d['anio_lectivo']) ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal-overlay" id="distModal">
    <div class="modal" style="max-width: 480px;">
        <div class="modal-header">
            <h2>Nueva Asignación</h2>
            <button class="modal-close" onclick="document.getElementById('distModal').classList.remove('active')">✕</button>
        </div>
        <form method="POST" action="<?= url('admin/distributivo/save') ?>">
            <?= csrfField() ?>
            <div class="form-group">
                <label>Docente</label>
                <select name="docente_id" class="form-control" required>
                    <option value="">Seleccionar...</option>
                    <?php foreach ($docentes as $d): ?>
                    <option value="<?= $d['id'] ?>"><?= e($d['apellidos'] . ' ' . $d['nombres']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Materia</label>
                <select name="materia_id" class="form-control" required>
                    <option value="">Seleccionar...</option>
                    <?php foreach ($materias as $m): ?>
                    <option value="<?= $m['id'] ?>"><?= e($m['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Curso</label>
                <select name="curso_id" class="form-control" required>
                    <option value="">Seleccionar...</option>
                    <?php foreach ($cursos as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= e($c['nombre'] . ' ' . $c['paralelo']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Año Lectivo</label>
                <input type="text" name="anio_lectivo" class="form-control" value="<?= e($anioLectivo) ?>" required>
            </div>
            <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 16px;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('distModal').classList.remove('active')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>
