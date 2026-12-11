<a href="<?= url('student/materia?id=' . $materia['id']) ?>" style="color: var(--text-muted); font-size: 14px; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 24px;">
    ← Volver a <?= e($materia['nombre']) ?>
</a>

<div class="card" style="margin-bottom: 24px; background: linear-gradient(135deg, <?= e($nivel['color_fondo']) ?>33, transparent); border-color: <?= e($nivel['color_fondo']) ?>55;">
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
        <div>
            <h2 style="font-size: 24px; font-weight: 900;"><?= e($nivel['titulo']) ?></h2>
            <p style="color: var(--text-muted); margin-top: 4px;"><?= e($nivel['descripcion'] ?? '') ?></p>

            <div style="display: flex; gap: 20px; margin-top: 16px; font-size: 14px; color: var(--text-secondary);">
                <span>⏱ Tiempo: <strong><?= formatTime($nivel['tiempo_limite']) ?></strong></span>
                <span>❓ Preguntas: <strong><?= $totalPreguntas ?></strong></span>
                <span>📊 Nota mínima: <strong><?= $nivel['nota_minima'] ?>/10</strong></span>
            </div>
        </div>

        <?php if ($totalPreguntas > 0): ?>
            <button onclick="iniciarQuiz(<?= $nivel['id'] ?>)" class="btn btn-primary btn-lg" id="btnStart">
                <?php if ($intentoActivo): ?>
                    ▶ Continuar Evaluación
                <?php else: ?>
                    🎮 Iniciar Evaluación
                <?php endif; ?>
            </button>
        <?php else: ?>
            <span class="badge badge-yellow">Sin preguntas disponibles</span>
        <?php endif; ?>
    </div>
</div>

<!-- Historial de intentos -->
<?php if (!empty($historial)): ?>
<h3 style="font-size: 18px; font-weight: 800; margin-bottom: 16px;">📋 Historial de Intentos</h3>
<div class="table-container" style="margin-bottom: 24px;">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Fecha</th>
                <th>Nota</th>
                <th>Correctas</th>
                <th>Puntos</th>
                <th>Tiempo</th>
                <th>Estado</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($historial as $i => $intento): ?>
            <tr>
                <td><?= count($historial) - $i ?></td>
                <td><?= formatDate($intento['fecha_inicio']) ?></td>
                <td>
                    <strong style="color: <?= notaColor($intento['nota']) ?>; font-size: 16px;">
                        <?= number_format($intento['nota'], 1) ?>/10
                    </strong>
                </td>
                <td><?= $intento['respuestas_correctas'] ?>/<?= $intento['total_preguntas'] ?></td>
                <td><span style="color: var(--accent-yellow);">🪙 <?= $intento['puntos_obtenidos'] ?></span></td>
                <td><?= formatTime($intento['tiempo_usado']) ?></td>
                <td>
                    <?php if ($intento['estado'] == 'completado'): ?>
                        <span class="badge badge-green">Completado</span>
                    <?php elseif ($intento['estado'] == 'cerrado_tiempo'): ?>
                        <span class="badge badge-yellow">⏱ Tiempo</span>
                    <?php else: ?>
                        <span class="badge badge-red"><?= e($intento['estado']) ?></span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="<?= url('student/quiz/results?id=' . $intento['id']) ?>" class="btn btn-secondary btn-sm">Ver</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<!-- QUIZ FULLSCREEN OVERLAY -->
<div id="quizOverlay" style="display:none; position:fixed; inset:0; z-index:9999; background: var(--bg-primary);">
    <!-- Se llena dinámicamente por JS -->
</div>

<script src="<?= asset('js/quiz.js') ?>"></script>
<script>
const BASE_URL = '<?= rtrim($basePath, "/") ?>';
const NIVEL_ID = <?= $nivel['id'] ?>;
const CSRF_TOKEN = '<?= $csrfToken ?>';

function iniciarQuiz(nivelId) {
    document.getElementById('btnStart').disabled = true;
    document.getElementById('btnStart').textContent = 'Preparando...';
    startQuiz(nivelId);
}
</script>
