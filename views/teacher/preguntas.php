<a href="<?= url('teacher/niveles?materia_id=' . $materia['id']) ?>" style="color: var(--text-muted); font-size: 14px; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 24px;">
    ← Volver a Niveles de <?= e($materia['nombre']) ?>
</a>

<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
    <div>
        <h2 style="font-size: 22px; font-weight: 800;">Nivel <?= $nivel['numero'] ?>: <?= e($nivel['titulo']) ?></h2>
        <p style="color: var(--text-muted); font-size: 14px;">⏱ <?= formatTime($nivel['tiempo_limite']) ?> · <?= count($preguntas) ?> preguntas</p>
    </div>
    <button class="btn btn-primary" onclick="openPreguntaModal()">+ Nueva Pregunta</button>
</div>

<?php if (empty($preguntas)): ?>
    <div class="card" style="text-align: center; padding: 48px;">
        <div style="font-size: 48px; margin-bottom: 12px;">❓</div>
        <h3>Sin preguntas</h3>
        <p style="color: var(--text-muted); margin-top: 4px;">Agrega preguntas para que los estudiantes puedan evaluar este nivel.</p>
    </div>
<?php else: ?>
    <?php
    $colors = ['#E21B3C', '#1368CE', '#D89E00', '#26890C'];
    foreach ($preguntas as $i => $p):
    ?>
    <div class="card animate-in" style="animation-delay: <?= $i*0.08 ?>s; opacity: 0; margin-bottom: 12px; padding: 20px;">
        <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 12px;">
            <div style="flex: 1;">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                    <span class="badge badge-purple">#<?= $i + 1 ?></span>
                    <span class="badge badge-yellow">🪙 <?= $p['puntos'] ?> pts</span>
                </div>
                <h4 style="font-size: 15px; font-weight: 700; margin-bottom: 12px;"><?= e($p['enunciado']) ?></h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                    <?php foreach ($p['opciones'] as $j => $opt): ?>
                    <div style="padding: 10px 14px; border-radius: 10px; font-size: 13px; font-weight: 600;
                                background: <?= $opt['es_correcta'] ? 'rgba(34,197,94,0.15)' : 'rgba(255,255,255,0.05)' ?>;
                                border: 1px solid <?= $opt['es_correcta'] ? 'rgba(34,197,94,0.3)' : 'var(--border-color)' ?>;
                                color: <?= $opt['es_correcta'] ? '#4ADE80' : 'var(--text-secondary)' ?>;">
                        <span style="display: inline-block; width: 24px; height: 24px; border-radius: 6px; background: <?= $colors[$j % 4] ?>; color: #fff; text-align: center; line-height: 24px; font-size: 12px; margin-right: 8px;">
                            <?= ['▲','◆','●','■'][$j % 4] ?>
                        </span>
                        <?= e($opt['texto']) ?>
                        <?= $opt['es_correcta'] ? ' ✅' : '' ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div style="display: flex; gap: 6px; flex-shrink: 0;">
                <button class="btn btn-secondary btn-sm" onclick='editPregunta(<?= json_encode($p) ?>)'>✏️</button>
                <button class="btn btn-danger btn-sm" onclick="deletePregunta(<?= $p['id'] ?>)">🗑</button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Modal Pregunta -->
<div class="modal-overlay" id="preguntaModal">
    <div class="modal" style="max-width: 640px;">
        <div class="modal-header">
            <h2 id="preguntaModalTitle">Nueva Pregunta</h2>
            <button class="modal-close" onclick="closePreguntaModal()">✕</button>
        </div>
        <form id="preguntaForm" onsubmit="savePregunta(event)">
            <input type="hidden" name="id" id="preg_id" value="0">
            <input type="hidden" name="nivel_id" value="<?= $nivel['id'] ?>">

            <div class="form-group">
                <label>Enunciado de la Pregunta</label>
                <textarea name="enunciado" id="preg_enunciado" class="form-control" rows="3" required placeholder="Escribe la pregunta aquí..."></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Puntos</label>
                    <input type="number" name="puntos" id="preg_puntos" class="form-control" value="10" min="1">
                </div>
                <div class="form-group">
                    <label>Orden</label>
                    <input type="number" name="orden" id="preg_orden" class="form-control" value="<?= count($preguntas) + 1 ?>" min="0">
                </div>
            </div>

            <div class="form-group">
                <label>Opciones de Respuesta</label>
                <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 12px;">Selecciona el radio de la respuesta correcta</p>

                <?php for ($o = 0; $o < 4; $o++):
                    $color = $colors[$o];
                ?>
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                    <input type="radio" name="correcta" value="<?= $o ?>" <?= $o == 0 ? 'checked' : '' ?> id="radio_<?= $o ?>"
                           style="width: 20px; height: 20px; accent-color: #22C55E;">
                    <span style="width: 32px; height: 32px; border-radius: 8px; background: <?= $color ?>; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 14px; flex-shrink: 0;">
                        <?= ['▲','◆','●','■'][$o] ?>
                    </span>
                    <input type="text" name="opcion_<?= $o ?>" id="opcion_<?= $o ?>" class="form-control" style="margin-bottom: 0;"
                           placeholder="Opción <?= $o + 1 ?>" <?= $o < 2 ? 'required' : '' ?>>
                </div>
                <?php endfor; ?>
            </div>

            <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 24px;">
                <button type="button" class="btn btn-secondary" onclick="closePreguntaModal()">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar Pregunta</button>
            </div>
        </form>
    </div>
</div>

<script>
const CSRF = '<?= $csrfToken ?>';

function openPreguntaModal() {
    document.getElementById('preguntaModalTitle').textContent = 'Nueva Pregunta';
    document.getElementById('preguntaForm').reset();
    document.getElementById('preg_id').value = 0;
    document.getElementById('preg_puntos').value = 10;
    document.getElementById('radio_0').checked = true;
    document.getElementById('preguntaModal').classList.add('active');
}

function editPregunta(p) {
    document.getElementById('preguntaModalTitle').textContent = 'Editar Pregunta';
    document.getElementById('preg_id').value = p.id;
    document.getElementById('preg_enunciado').value = p.enunciado;
    document.getElementById('preg_puntos').value = p.puntos;
    document.getElementById('preg_orden').value = p.orden;

    if (p.opciones) {
        p.opciones.forEach(function(opt, idx) {
            const input = document.getElementById('opcion_' + idx);
            if (input) input.value = opt.texto;
            if (opt.es_correcta == 1) {
                document.getElementById('radio_' + idx).checked = true;
            }
        });
    }
    document.getElementById('preguntaModal').classList.add('active');
}

function closePreguntaModal() {
    document.getElementById('preguntaModal').classList.remove('active');
}

function savePregunta(e) {
    e.preventDefault();
    const form = document.getElementById('preguntaForm');
    const fd = new FormData(form);
    fd.append('_csrf_token', CSRF);

    fetch('<?= url('teacher/preguntas/save') ?>', {
        method: 'POST', body: fd,
        headers: {'X-Requested-With': 'XMLHttpRequest'}
    }).then(r => r.json()).then(d => {
        if (d.success) location.reload();
        else alert(d.message);
    }).catch(() => alert('Error de conexión'));
}

function deletePregunta(id) {
    if (!confirm('¿Eliminar esta pregunta?')) return;
    const fd = new FormData();
    fd.append('id', id);
    fd.append('_csrf_token', CSRF);
    fetch('<?= url('teacher/preguntas/delete') ?>', {
        method: 'POST', body: fd,
        headers: {'X-Requested-With': 'XMLHttpRequest'}
    }).then(r => r.json()).then(d => {
        if (d.success) location.reload();
        else alert(d.message);
    });
}
</script>
