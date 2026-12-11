<div class="stats-grid" style="grid-template-columns: repeat(4, 1fr);">
    <div class="stat-card animate-in animate-delay-1">
        <div class="stat-icon">👨‍🎓</div>
        <div class="stat-value"><?= $stats['total_estudiantes'] ?></div>
        <div class="stat-label">Estudiantes</div>
    </div>
    <div class="stat-card animate-in animate-delay-2">
        <div class="stat-icon">👩‍🏫</div>
        <div class="stat-value"><?= $stats['total_docentes'] ?></div>
        <div class="stat-label">Docentes</div>
    </div>
    <div class="stat-card animate-in animate-delay-3">
        <div class="stat-icon">📚</div>
        <div class="stat-value"><?= $stats['total_materias'] ?></div>
        <div class="stat-label">Materias</div>
    </div>
    <div class="stat-card animate-in animate-delay-4">
        <div class="stat-icon">📝</div>
        <div class="stat-value"><?= $stats['intentos_hoy'] ?></div>
        <div class="stat-label">Intentos Hoy</div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 32px;">
    <div class="stat-card">
        <div class="stat-icon">🎯</div>
        <div class="stat-value"><?= $stats['total_niveles'] ?></div>
        <div class="stat-label">Niveles Creados</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📊</div>
        <div class="stat-value"><?= number_format($stats['promedio_general'], 1) ?></div>
        <div class="stat-label">Promedio General</div>
    </div>
</div>

<!-- Gráfica de Rendimiento -->
<div class="card" style="margin-bottom: 24px; padding: 24px;">
    <h3 style="font-size: 16px; font-weight: 800; margin-bottom: 16px;">📈 Rendimiento Últimos 7 Días</h3>
    <canvas id="rendimientoChart" height="200"></canvas>
</div>

<!-- Últimas actividades -->
<div class="card" style="padding: 24px;">
    <h3 style="font-size: 16px; font-weight: 800; margin-bottom: 16px;">🕐 Actividad Reciente</h3>
    <?php if (empty($actividades)): ?>
        <p style="color: var(--text-muted);">No hay actividad registrada.</p>
    <?php else: ?>
    <div style="max-height: 400px; overflow-y: auto;">
        <?php foreach ($actividades as $act): ?>
        <div style="display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid var(--border-color);">
            <div style="width: 36px; height: 36px; border-radius: 10px; background: rgba(124,58,237,0.1); display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0;">
                <?php
                $actIcons = ['login' => '🔑', 'logout' => '🚪', 'quiz_inicio' => '🎮', 'quiz_fin' => '✅', 'quiz_timeout' => '⏱'];
                echo $actIcons[$act['accion']] ?? '📌';
                ?>
            </div>
            <div style="flex: 1; min-width: 0;">
                <div style="font-size: 13px; font-weight: 600;">
                    <strong><?= e(($act['nombres'] ?? '') . ' ' . ($act['apellidos'] ?? '')) ?></strong>
                    — <?= e($act['accion']) ?>
                </div>
                <div style="font-size: 12px; color: var(--text-muted);"><?= e(truncate($act['detalle'] ?? '', 80)) ?></div>
            </div>
            <div style="font-size: 11px; color: var(--text-muted); white-space: nowrap;"><?= formatDate($act['created_at'], 'H:i') ?></div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const rendData = <?= json_encode($rendimiento) ?>;
    const labels = rendData.map(r => r.fecha);
    const intentos = rendData.map(r => r.intentos);
    const promedios = rendData.map(r => parseFloat(r.promedio));

    const ctx = document.getElementById('rendimientoChart');
    if (ctx && rendData.length > 0) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Intentos',
                        data: intentos,
                        backgroundColor: 'rgba(124, 58, 237, 0.5)',
                        borderColor: '#7C3AED',
                        borderWidth: 1,
                        borderRadius: 6,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Promedio',
                        data: promedios,
                        type: 'line',
                        borderColor: '#EC4899',
                        backgroundColor: 'rgba(236, 72, 153, 0.1)',
                        borderWidth: 2,
                        pointBackgroundColor: '#EC4899',
                        tension: 0.3,
                        fill: true,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { labels: { color: '#94A3B8', font: { family: 'Nunito' } } } },
                scales: {
                    x: { ticks: { color: '#64748B' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                    y: { position: 'left', ticks: { color: '#64748B' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                    y1: { position: 'right', min: 0, max: 10, ticks: { color: '#64748B' }, grid: { display: false } }
                }
            }
        });
    }
});
</script>
