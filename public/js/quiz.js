/**
 * EduQuest - Quiz Engine (Kahoot Style)
 * Motor interactivo de evaluación gamificada
 */

let quizState = {
    intentoId: null,
    nivelId: null,
    currentIndex: 0,
    totalPreguntas: 0,
    tiempoRestante: 0,
    timerInterval: null,
    questionStartTime: 0,
    puntosAcumulados: 0,
    correctas: 0,
    nivel: null,
    materia: null,
    finished: false
};

const KAHOOT_COLORS = [
    { bg: '#E21B3C', icon: '▲', hover: '#C4182F' },
    { bg: '#1368CE', icon: '◆', hover: '#1058AB' },
    { bg: '#D89E00', icon: '●', hover: '#B88500' },
    { bg: '#26890C', icon: '■', hover: '#1F700A' },
];

/**
 * Iniciar el quiz
 */
function startQuiz(nivelId) {
    const formData = new FormData();
    formData.append('nivel_id', nivelId);
    formData.append('_csrf_token', CSRF_TOKEN);

    fetch(BASE_URL + '/student/quiz/start', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (!data.success) {
            alert(data.message || 'Error al iniciar');
            location.reload();
            return;
        }

        quizState.intentoId = data.intento_id;
        quizState.totalPreguntas = data.total_preguntas;
        quizState.tiempoRestante = data.tiempo_restante;
        quizState.currentIndex = data.respondidas || 0;
        quizState.nivel = data.nivel;
        quizState.materia = data.materia;
        quizState.puntosAcumulados = 0;
        quizState.correctas = 0;
        quizState.finished = false;

        showQuizOverlay();
        startTimer();
        loadQuestion(quizState.currentIndex);
    })
    .catch(err => {
        console.error(err);
        alert('Error de conexión');
        location.reload();
    });
}

/**
 * Mostrar overlay de quiz a pantalla completa
 */
function showQuizOverlay() {
    const overlay = document.getElementById('quizOverlay');
    overlay.style.display = 'flex';
    overlay.style.flexDirection = 'column';
    overlay.style.fontFamily = "'Nunito', sans-serif";

    const bgColor = quizState.nivel.color_fondo || '#1E293B';

    overlay.innerHTML = `
        <div id="quizContainer" style="display:flex; flex-direction:column; min-height:100vh; background:${bgColor};">
            <!-- HEADER -->
            <div id="quizHeader" style="display:flex; align-items:center; justify-content:space-between; padding:16px 24px; background:rgba(0,0,0,0.3); backdrop-filter:blur(10px);">
                <div style="display:flex; align-items:center; gap:12px;">
                    <span style="font-size:14px; color:rgba(255,255,255,0.6);">${escapeHtml(quizState.materia?.nombre || '')}</span>
                    <span style="font-weight:800; color:#fff; font-size:16px;">${escapeHtml(quizState.nivel.titulo)}</span>
                </div>
                <div style="display:flex; align-items:center; gap:20px;">
                    <div id="quizPoints" style="display:flex; align-items:center; gap:6px; background:rgba(245,158,11,0.2); padding:8px 16px; border-radius:20px; font-weight:800; color:#FCD34D;">
                        🪙 <span id="pointsCount">0</span>
                    </div>
                    <div id="quizTimer" style="display:flex; align-items:center; gap:6px; background:rgba(239,68,68,0.2); padding:8px 16px; border-radius:20px; font-weight:800; color:#FCA5A5; font-size:18px; min-width:80px; justify-content:center;">
                        ⏱ <span id="timerDisplay">${formatTimerDisplay(quizState.tiempoRestante)}</span>
                    </div>
                </div>
            </div>

            <!-- PROGRESS -->
            <div style="padding:0 24px;">
                <div style="height:6px; background:rgba(255,255,255,0.1); border-radius:10px; margin-top:8px; overflow:hidden;">
                    <div id="quizProgress" style="height:100%; background:linear-gradient(90deg, #7C3AED, #EC4899); border-radius:10px; width:0%; transition:width 0.5s ease;"></div>
                </div>
                <div id="questionCounter" style="text-align:center; padding:8px; font-size:13px; color:rgba(255,255,255,0.5); font-weight:700;">
                    Pregunta ${quizState.currentIndex + 1} de ${quizState.totalPreguntas}
                </div>
            </div>

            <!-- QUESTION AREA -->
            <div id="questionArea" style="flex:1; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:20px 24px;">
                <div id="loadingSpinner" style="text-align:center;">
                    <div style="font-size:48px; animation:pulse 1s infinite;">🎮</div>
                    <p style="color:rgba(255,255,255,0.5); margin-top:12px;">Cargando pregunta...</p>
                </div>
            </div>
        </div>
    `;

    // Agregar estilos de animación si no existen
    if (!document.getElementById('quizStyles')) {
        const style = document.createElement('style');
        style.id = 'quizStyles';
        style.textContent = `
            @keyframes pulse { 0%,100%{transform:scale(1)} 50%{transform:scale(1.1)} }
            @keyframes bounceIn { 0%{transform:scale(0.3);opacity:0} 50%{transform:scale(1.05)} 70%{transform:scale(0.95)} 100%{transform:scale(1);opacity:1} }
            @keyframes slideUp { from{transform:translateY(40px);opacity:0} to{transform:translateY(0);opacity:1} }
            @keyframes shakeWrong { 0%,100%{transform:translateX(0)} 25%{transform:translateX(-10px)} 75%{transform:translateX(10px)} }
            @keyframes correctPulse { 0%{box-shadow:0 0 0 0 rgba(34,197,94,0.5)} 70%{box-shadow:0 0 0 20px rgba(34,197,94,0)} }
            @keyframes timerPulse { 0%,100%{transform:scale(1)} 50%{transform:scale(1.1)} }
            @keyframes confetti { 0%{transform:translateY(0) rotate(0)} 100%{transform:translateY(100vh) rotate(720deg)} }
            .kahoot-option {
                width:100%; padding:20px 24px; border:none; border-radius:16px; color:#fff;
                font-family:'Nunito',sans-serif; font-size:18px; font-weight:700; cursor:pointer;
                transition:all 0.2s; display:flex; align-items:center; gap:16px;
                min-height:72px; text-align:left;
            }
            .kahoot-option:hover { transform:scale(1.02); filter:brightness(1.1); }
            .kahoot-option:active { transform:scale(0.98); }
            .kahoot-option:disabled { cursor:not-allowed; opacity:0.7; transform:none; }
            .kahoot-option .opt-icon {
                width:40px; height:40px; border-radius:10px; background:rgba(255,255,255,0.2);
                display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;
            }
            .result-correct { animation: correctPulse 0.5s ease; border: 3px solid #22C55E !important; }
            .result-wrong { animation: shakeWrong 0.4s ease; opacity: 0.5 !important; }
            .timer-warning { animation: timerPulse 0.5s ease infinite; color: #EF4444 !important; }
        `;
        document.head.appendChild(style);
    }
}

/**
 * Cargar pregunta
 */
function loadQuestion(index) {
    fetch(`${BASE_URL}/student/quiz/question?intento_id=${quizState.intentoId}&index=${index}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.timeout) {
            showTimeout(data.resultado);
            return;
        }
        if (data.finished) {
            finishQuiz();
            return;
        }
        if (!data.success) {
            alert(data.message);
            return;
        }

        quizState.tiempoRestante = data.tiempo_restante;
        quizState.questionStartTime = Date.now();

        renderQuestion(data.pregunta, data.opciones, data.index, data.total);
    });
}

/**
 * Renderizar pregunta estilo Kahoot
 */
function renderQuestion(pregunta, opciones, index, total) {
    const area = document.getElementById('questionArea');
    const progress = (index / total) * 100;
    document.getElementById('quizProgress').style.width = progress + '%';
    document.getElementById('questionCounter').textContent = `Pregunta ${index + 1} de ${total}`;

    let opcionesHTML = '';
    opciones.forEach((opt, i) => {
        const color = KAHOOT_COLORS[i] || KAHOOT_COLORS[0];
        opcionesHTML += `
            <button class="kahoot-option" id="opt-${opt.id}"
                    style="background:${color.bg}; animation:slideUp 0.4s ease ${i * 0.1}s both;"
                    onclick="submitAnswer(${quizState.intentoId}, ${pregunta.id}, ${opt.id}, this)">
                <span class="opt-icon">${color.icon}</span>
                <span>${escapeHtml(opt.texto)}</span>
            </button>
        `;
    });

    area.innerHTML = `
        <div style="text-align:center; max-width:800px; width:100%;">
            <!-- Puntos de la pregunta -->
            <div style="margin-bottom:12px;">
                <span style="background:rgba(245,158,11,0.2); color:#FCD34D; padding:6px 16px; border-radius:20px; font-size:14px; font-weight:700;">
                    🪙 ${pregunta.puntos} puntos
                </span>
            </div>

            <!-- Enunciado -->
            <div style="background:rgba(0,0,0,0.3); backdrop-filter:blur(10px); border-radius:20px; padding:32px; margin-bottom:32px; animation:bounceIn 0.5s ease;">
                <h2 style="font-size:24px; font-weight:800; color:#fff; line-height:1.4;">
                    ${escapeHtml(pregunta.enunciado)}
                </h2>
            </div>

            <!-- Opciones -->
            <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:12px;">
                ${opcionesHTML}
            </div>
        </div>
    `;
}

/**
 * Enviar respuesta
 */
function submitAnswer(intentoId, preguntaId, opcionId, btn) {
    // Deshabilitar todas las opciones
    document.querySelectorAll('.kahoot-option').forEach(b => b.disabled = true);

    const tiempoRespuesta = Math.floor((Date.now() - quizState.questionStartTime) / 1000);

    const formData = new FormData();
    formData.append('intento_id', intentoId);
    formData.append('pregunta_id', preguntaId);
    formData.append('opcion_id', opcionId);
    formData.append('tiempo_respuesta', tiempoRespuesta);
    formData.append('_csrf_token', CSRF_TOKEN);

    fetch(BASE_URL + '/student/quiz/answer', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.timeout) {
            showTimeout(data.resultado);
            return;
        }

        if (!data.success) {
            alert(data.message);
            return;
        }

        // Mostrar resultado visual
        const correctBtn = document.getElementById('opt-' + data.correcta_id);
        if (correctBtn) correctBtn.classList.add('result-correct');

        if (data.es_correcta) {
            btn.classList.add('result-correct');
            quizState.puntosAcumulados += data.puntos_ganados;
            quizState.correctas++;
            document.getElementById('pointsCount').textContent = quizState.puntosAcumulados;
            showFeedback(true, data.puntos_ganados);
        } else {
            btn.classList.add('result-wrong');
            showFeedback(false, 0);
        }

        // Siguiente pregunta después de feedback
        setTimeout(() => {
            quizState.currentIndex++;
            if (quizState.currentIndex >= quizState.totalPreguntas) {
                finishQuiz();
            } else {
                loadQuestion(quizState.currentIndex);
            }
        }, 1800);
    });
}

/**
 * Mostrar feedback visual
 */
function showFeedback(isCorrect, puntos) {
    const area = document.getElementById('questionArea');
    const feedbackDiv = document.createElement('div');
    feedbackDiv.style.cssText = 'position:fixed; top:50%; left:50%; transform:translate(-50%,-50%); z-index:100; text-align:center; animation:bounceIn 0.3s ease;';

    if (isCorrect) {
        feedbackDiv.innerHTML = `
            <div style="font-size:72px;">✅</div>
            <div style="font-size:28px; font-weight:900; color:#22C55E; margin-top:8px;">¡Correcto!</div>
            <div style="font-size:18px; color:#FCD34D; font-weight:700; margin-top:4px;">+${puntos} puntos</div>
        `;
    } else {
        feedbackDiv.innerHTML = `
            <div style="font-size:72px;">❌</div>
            <div style="font-size:28px; font-weight:900; color:#EF4444; margin-top:8px;">Incorrecto</div>
        `;
    }

    area.appendChild(feedbackDiv);
    setTimeout(() => feedbackDiv.remove(), 1500);
}

/**
 * Timer global del nivel
 */
function startTimer() {
    updateTimerDisplay();

    quizState.timerInterval = setInterval(() => {
        quizState.tiempoRestante--;

        if (quizState.tiempoRestante <= 0) {
            clearInterval(quizState.timerInterval);
            handleTimeout();
            return;
        }

        updateTimerDisplay();

        // Warning visual cuando queda poco tiempo
        if (quizState.tiempoRestante <= 30) {
            document.getElementById('quizTimer')?.classList.add('timer-warning');
        }
    }, 1000);
}

function updateTimerDisplay() {
    const el = document.getElementById('timerDisplay');
    if (el) el.textContent = formatTimerDisplay(quizState.tiempoRestante);
}

/**
 * Timeout del quiz
 */
function handleTimeout() {
    if (quizState.finished) return;
    quizState.finished = true;

    const formData = new FormData();
    formData.append('intento_id', quizState.intentoId);
    formData.append('_csrf_token', CSRF_TOKEN);

    fetch(BASE_URL + '/student/quiz/timeout', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        showTimeout(data.resultado);
    });
}

function showTimeout(resultado) {
    clearInterval(quizState.timerInterval);
    quizState.finished = true;
    showResults(resultado, true);
}

/**
 * Finalizar quiz normalmente
 */
function finishQuiz() {
    if (quizState.finished) return;
    quizState.finished = true;
    clearInterval(quizState.timerInterval);

    const formData = new FormData();
    formData.append('intento_id', quizState.intentoId);
    formData.append('_csrf_token', CSRF_TOKEN);

    fetch(BASE_URL + '/student/quiz/finish', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        showResults(data.resultado, false);
    });
}

/**
 * Mostrar pantalla de resultados
 */
function showResults(resultado, wasTimeout) {
    const overlay = document.getElementById('quizOverlay');
    const nota = parseFloat(resultado?.nota || 0);
    const aprobado = nota >= 7;

    const notaColor = nota >= 9 ? '#22C55E' : nota >= 7 ? '#3B82F6' : nota >= 5 ? '#F59E0B' : '#EF4444';
    const notaLabel = nota >= 9 ? '¡Excelente!' : nota >= 7 ? '¡Buen trabajo!' : nota >= 5 ? 'Puedes mejorar' : 'Sigue practicando';
    const emoji = nota >= 9 ? '🌟' : nota >= 7 ? '👏' : nota >= 5 ? '💪' : '📚';

    overlay.innerHTML = `
        <div style="min-height:100vh; display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg, #0F172A, #1E293B); padding:20px;">
            <div style="max-width:500px; width:100%; text-align:center;">
                ${wasTimeout ? '<div style="background:rgba(239,68,68,0.15); color:#FCA5A5; padding:12px 20px; border-radius:12px; margin-bottom:24px; font-weight:700;">⏱ Tiempo agotado</div>' : ''}

                <div style="font-size:64px; animation:bounceIn 0.5s ease;">${emoji}</div>
                <h2 style="font-size:28px; font-weight:900; color:#fff; margin:16px 0 8px;">${notaLabel}</h2>

                <!-- NOTA GRANDE -->
                <div style="margin:24px 0; animation:bounceIn 0.6s ease 0.2s both;">
                    <div style="width:160px; height:160px; border-radius:50%; background:rgba(0,0,0,0.3); border:6px solid ${notaColor}; display:inline-flex; align-items:center; justify-content:center; flex-direction:column;">
                        <span style="font-size:52px; font-weight:900; color:${notaColor};">${nota.toFixed(1)}</span>
                        <span style="font-size:14px; color:rgba(255,255,255,0.5); font-weight:700;">/10</span>
                    </div>
                </div>

                <!-- Stats -->
                <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:12px; margin:24px 0;">
                    <div style="background:rgba(34,197,94,0.1); border:1px solid rgba(34,197,94,0.2); border-radius:16px; padding:16px;">
                        <div style="font-size:24px; font-weight:900; color:#22C55E;">${resultado?.correctas || 0}</div>
                        <div style="font-size:12px; color:rgba(255,255,255,0.5); font-weight:700;">Correctas</div>
                    </div>
                    <div style="background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.2); border-radius:16px; padding:16px;">
                        <div style="font-size:24px; font-weight:900; color:#EF4444;">${resultado?.incorrectas || 0}</div>
                        <div style="font-size:12px; color:rgba(255,255,255,0.5); font-weight:700;">Incorrectas</div>
                    </div>
                    <div style="background:rgba(245,158,11,0.1); border:1px solid rgba(245,158,11,0.2); border-radius:16px; padding:16px;">
                        <div style="font-size:24px; font-weight:900; color:#FCD34D;">🪙 ${resultado?.puntos_obtenidos || 0}</div>
                        <div style="font-size:12px; color:rgba(255,255,255,0.5); font-weight:700;">Puntos</div>
                    </div>
                </div>

                <div style="color:rgba(255,255,255,0.4); font-size:13px; margin-bottom:24px;">
                    Tiempo: ${formatTimerDisplay(resultado?.tiempo_usado || 0)} • ${resultado?.total || 0} preguntas
                </div>

                <div style="display:flex; gap:12px; justify-content:center;">
                    <button onclick="location.reload()" style="padding:14px 28px; background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.1); border-radius:14px; color:#fff; font-family:'Nunito'; font-size:15px; font-weight:700; cursor:pointer;">
                        Volver al Nivel
                    </button>
                    <button onclick="window.location.href='${BASE_URL}/student/dashboard'" style="padding:14px 28px; background:linear-gradient(135deg,#7C3AED,#EC4899); border:none; border-radius:14px; color:#fff; font-family:'Nunito'; font-size:15px; font-weight:700; cursor:pointer;">
                        Ir al Inicio
                    </button>
                </div>
            </div>
        </div>
    `;
}

// === Utilidades ===

function formatTimerDisplay(seconds) {
    if (seconds < 0) seconds = 0;
    const m = Math.floor(seconds / 60);
    const s = seconds % 60;
    return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
}

function escapeHtml(text) {
    if (!text) return '';
    const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return text.replace(/[&<>"']/g, m => map[m]);
}
