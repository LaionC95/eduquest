<h2 style="font-size: 20px; font-weight: 800; margin-bottom: 20px;">📊 Panel de Calificaciones</h2>

<!-- Filtros -->
<div class="card" style="margin-bottom: 24px; padding: 20px;">
    <form method="GET" action="<?= url('teacher/calificaciones') ?>" style="display: flex; gap: 16px; align-items: flex-end; flex-wrap: wrap;">
        <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 200px;">
            <label>Materia</label>
            <select name="materia_id" class="form-control" onchange="this.form.submit()">
                <option value="">Seleccionar materia...</option>
                <?php foreach ($materias as $m): ?>
                    <option value="<?= $m['id'] ?>" <?= $selectedMateria == $m['id'] ? 'selected' : '' ?>>
                        <?= e($m['nombre']) ?> — <?= e($m['curso_nombre'] . ' ' . $m['paralelo']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group" style="margin-bottom: 0; min-width: 180px;">
            <label>Curso</label>
            <select name="curso_id" class="form-control">
                <option value="">Todos</option>
                <?php foreach ($cursos as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $selectedCurso == $c['id'] ? 'selected' : '' ?>>
                        <?= e($c['nombre'] . ' ' . $c['paralelo']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Filtrar</button>
    </form>
</div>

<?php if ($selectedMateria && !empty($calificaciones)): ?>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Estudiante</th>
                    <th>Cédula</th>
                    <?php foreach ($niveles as $nv): ?>
                        <th style="text-align: center; font-size: 11px;">
                            Nv<?= $nv['numero'] ?><br><?= e(truncate($nv['titulo'], 15)) ?>
                        </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($calificaciones as $est): ?>
                <tr>
                    <td><strong><?= e($est['apellidos'] . ' ' . $est['nombres']) ?></strong></td>
                    <td style="color: var(--text-muted);"><?= e($est['cedula']) ?></td>
                    <?php foreach ($niveles as $nv):
                        $data = $est['niveles'][$nv['id']] ?? null;
                    ?>
                        <td style="text-align: center;">
                            <?php if ($data && $data['nota'] !== null): ?>
                                <span style="font-weight: 800; color: <?= notaColor($data['nota']) ?>;">
                                    <?= number_format($data['nota'], 1) ?>
                                </span>
                                <div style="font-size: 11px; color: var(--text-muted);">🪙<?= $data['puntos'] ?></div>
                            <?php else: ?>
                                <span style="color: var(--text-muted);">—</span>
                            <?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php elseif ($selectedMateria): ?>
    <div class="card" style="text-align: center; padding: 40px;">
        <p style="color: var(--text-muted);">No hay calificaciones registradas para esta selección.</p>
    </div>
<?php else: ?>
    <div class="card" style="text-align: center; padding: 48px;">
        <div style="font-size: 48px; margin-bottom: 12px;">📊</div>
        <p style="color: var(--text-muted);">Selecciona una materia para ver las calificaciones.</p>
    </div>
<?php endif; ?>
