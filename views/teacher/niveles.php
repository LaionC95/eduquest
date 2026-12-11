<a href="<?= url('teacher/dashboard') ?>" style="color: var(--text-muted); font-size: 14px; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 24px;">
    ← Volver al Dashboard
</a>

<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
    <div>
        <h2 style="font-size: 22px; font-weight: 800;"><?= e($materia['nombre']) ?></h2>
        <p style="color: var(--text-muted); font-size: 14px;">Gestión de niveles</p>
    </div>
    <button class="btn btn-primary" onclick="openNivelModal()">+ Nuevo Nivel</button>
</div>

<?php if (empty($niveles)): ?>
    <div class="card" style="text-align: center; padding: 48px;">
        <div style="font-size: 48px; margin-bottom: 12px;">🎯</div>
        <h3>Sin niveles</h3>
        <p style="color: var(--text-muted); margin-top: 4px;">Crea el primer nivel para esta materia.</p>
    </div>
<?php else: ?>
    <?php foreach ($niveles as $i => $n): ?>
    <div class="level-card animate-in" style="animation-delay: <?= $i*0.08 ?>s; opacity: 0;">
        <div class="level-number" style="background: <?= e($n['color_fondo'] ?? '#7C3AED') ?>;"><?= $n['numero'] ?></div>
        <div class="level-info" style="flex: 1;">
            <h3><?= e($n['titulo']) ?></h3>
            <p><?= e($n['descripcion'] ?? '') ?></p>
            <div class="level-meta">
                <span>⏱ <?= formatTime($n['tiempo_limite']) ?></span>
                <span>❓ <?= $n['total_preguntas'] ?? 0 ?> preguntas</span>
                <span>🪙 <?= $n['total_puntos'] ?? 0 ?> pts totales</span>
                <span>📊 Nota mín: <?= $n['nota_minima'] ?></span>
            </div>
        </div>
        <div style="display: flex; gap: 8px;">
            <a href="<?= url('teacher/preguntas?nivel_id=' . $n['id']) ?>" class="btn btn-secondary btn-sm">❓ Preguntas</a>
            <button class="btn btn-secondary btn-sm" onclick='editNivel(<?= json_encode($n) ?>)'>✏️</button>
            <button class="btn btn-danger btn-sm" onclick="deleteNivel(<?= $n['id'] ?>)">🗑</button>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Modal Nivel -->
<div class="modal-overlay" id="nivelModal">
    <div class="modal">
        <div class="modal-header">
            <h2 id="nivelModalTitle">Nuevo Nivel</h2>
            <button class="modal-close" onclick="closeNivelModal()">✕</button>
        </div>
        <form id="nivelForm" method="POST" action="<?= url('teacher/niveles/save') ?>">
            <?= csrfField() ?>
            <input type="hidden" name="id" id="nivel_id" value="0">
            <input type="hidden" name="materia_id" value="<?= $materia['id'] ?>">

            <div class="form-group">
                <label>Número de Nivel</label>
                <input type="number" name="numero" id="nivel_numero" class="form-control" min="0" required>
            </div>
            <div class="form-group">
                <label>Título</label>
                <input type="text" name="titulo" id="nivel_titulo" class="form-control" required placeholder="Ej: Operaciones Básicas">
            </div>
            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" id="nivel_descripcion" class="form-control" rows="2"></textarea>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Tiempo Límite (segundos)</label>
                    <input type="number" name="tiempo_limite" id="nivel_tiempo" class="form-control" value="300" min="30" required>
                </div>
                <div class="form-group">
                    <label>Nota Mínima (sobre 10)</label>
                    <input type="number" name="nota_minima" id="nivel_nota_min" class="form-control" value="7" min="1" max="10" step="0.5">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Color de Fondo</label>
                    <input type="color" name="color_fondo" id="nivel_color" class="form-control" value="#7C3AED" style="height: 48px; padding: 4px;">
                </div>
                <div class="form-group">
                    <label>Orden</label>
                    <input type="number" name="orden" id="nivel_orden" class="form-control" value="0" min="0">
                </div>
            </div>

            <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 24px;">
                <button type="button" class="btn btn-secondary" onclick="closeNivelModal()">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar Nivel</button>
            </div>
        </form>
    </div>
</div>

<script>
function openNivelModal() {
    document.getElementById('nivelModalTitle').textContent = 'Nuevo Nivel';
    document.getElementById('nivelForm').reset();
    document.getElementById('nivel_id').value = 0;
    document.getElementById('nivel_tiempo').value = 300;
    document.getElementById('nivel_nota_min').value = 7;
    document.getElementById('nivel_color').value = '#7C3AED';
    document.getElementById('nivelModal').classList.add('active');
}

function editNivel(n) {
    document.getElementById('nivelModalTitle').textContent = 'Editar Nivel';
    document.getElementById('nivel_id').value = n.id;
    document.getElementById('nivel_numero').value = n.numero;
    document.getElementById('nivel_titulo').value = n.titulo;
    document.getElementById('nivel_descripcion').value = n.descripcion || '';
    document.getElementById('nivel_tiempo').value = n.tiempo_limite;
    document.getElementById('nivel_nota_min').value = n.nota_minima;
    document.getElementById('nivel_color').value = n.color_fondo || '#7C3AED';
    document.getElementById('nivel_orden').value = n.orden;
    document.getElementById('nivelModal').classList.add('active');
}

function closeNivelModal() {
    document.getElementById('nivelModal').classList.remove('active');
}

function deleteNivel(id) {
    if (!confirm('¿Eliminar este nivel? Se eliminarán también sus preguntas.')) return;
    const fd = new FormData();
    fd.append('id', id);
    fd.append('_csrf_token', '<?= $csrfToken ?>');
    fetch('<?= url('teacher/niveles/delete') ?>', {
        method: 'POST', body: fd,
        headers: {'X-Requested-With': 'XMLHttpRequest'}
    }).then(r => r.json()).then(d => {
        if (d.success) location.reload();
        else alert(d.message);
    });
}
</script>
