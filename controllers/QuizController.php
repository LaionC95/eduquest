<?php
require_once __DIR__ . '/../models/NivelModel.php';
require_once __DIR__ . '/../models/PreguntaModel.php';
require_once __DIR__ . '/../models/IntentoModel.php';
require_once __DIR__ . '/../models/MateriaModel.php';

/**
 * QuizController - Motor del juego de evaluación
 * Maneja el flujo completo: inicio → preguntas → respuestas → finalización
 */
class QuizController extends Controller
{
    private $nivelModel;
    private $preguntaModel;
    private $intentoModel;
    private $materiaModel;

    public function __construct()
    {
        parent::__construct();
        $this->nivelModel = new NivelModel();
        $this->preguntaModel = new PreguntaModel();
        $this->intentoModel = new IntentoModel();
        $this->materiaModel = new MateriaModel();
    }

    /**
     * Iniciar un quiz/evaluación
     */
    public function start()
    {
        $nivelId = (int) $this->input('nivel_id', $this->query('nivel_id'));
        $userId = Session::userId();

        if (!$nivelId) {
            $this->json(['success' => false, 'message' => 'Nivel no especificado']);
            return;
        }

        $nivel = $this->nivelModel->find($nivelId);
        if (!$nivel || !$nivel['activo']) {
            $this->json(['success' => false, 'message' => 'Nivel no disponible']);
            return;
        }

        // Verificar desbloqueo
        if (!$this->nivelModel->isUnlocked($nivelId, $userId)) {
            $this->json(['success' => false, 'message' => 'Nivel bloqueado']);
            return;
        }

        // Verificar intentos máximos
        $maxIntentos = $this->app['evaluacion']['intentos_maximos'] ?? 3;
        $intentosRealizados = $this->intentoModel->contarIntentos($userId, $nivelId);
        if ($intentosRealizados >= $maxIntentos) {
            $this->json(['success' => false, 'message' => "Máximo de intentos alcanzado ($maxIntentos)"]);
            return;
        }

        // Verificar si hay intento en progreso
        $intentoActivo = $this->nivelModel->getIntentoEnProgreso($nivelId, $userId);
        if ($intentoActivo) {
            // Verificar si ya expiró por tiempo
            $tiempoTranscurrido = time() - strtotime($intentoActivo['fecha_inicio']);
            if ($tiempoTranscurrido >= $nivel['tiempo_limite']) {
                // Cerrar el intento anterior
                $this->intentoModel->finalizarIntento($intentoActivo['id'], true);
            } else {
                // Continuar intento existente
                $preguntas = $this->preguntaModel->getPreguntasConOpciones($nivelId);
                $respondidas = $this->intentoModel->getPreguntasRespondidas($intentoActivo['id']);
                $respondidasIds = array_column($respondidas, 'pregunta_id');

                $tiempoRestante = $nivel['tiempo_limite'] - $tiempoTranscurrido;

                $this->json([
                    'success'         => true,
                    'intento_id'      => $intentoActivo['id'],
                    'nivel'           => $nivel,
                    'total_preguntas' => count($preguntas),
                    'respondidas'     => count($respondidasIds),
                    'tiempo_restante' => max(0, $tiempoRestante),
                    'continuar'       => true
                ]);
                return;
            }
        }

        // Obtener preguntas
        $preguntas = $this->preguntaModel->getPreguntasConOpciones($nivelId);
        if (empty($preguntas)) {
            $this->json(['success' => false, 'message' => 'No hay preguntas en este nivel']);
            return;
        }

        // Crear nuevo intento
        $intentoId = $this->intentoModel->iniciarIntento($userId, $nivelId, count($preguntas));

        // Guardar en sesión el orden de preguntas
        Session::set('quiz_intento_id', $intentoId);
        Session::set('quiz_nivel_id', $nivelId);
        Session::set('quiz_pregunta_actual', 0);
        Session::set('quiz_inicio', time());

        $materia = $this->materiaModel->find($nivel['materia_id']);

        $this->logActivity('quiz_inicio', "Nivel: {$nivel['titulo']} (ID: $nivelId)");

        $this->json([
            'success'         => true,
            'intento_id'      => $intentoId,
            'nivel'           => [
                'id'              => $nivel['id'],
                'titulo'          => $nivel['titulo'],
                'tiempo_limite'   => $nivel['tiempo_limite'],
                'imagen_fondo'    => $nivel['imagen_fondo'],
                'color_fondo'     => $nivel['color_fondo'],
            ],
            'materia'         => [
                'nombre' => $materia['nombre'],
                'color'  => $materia['color'],
            ],
            'total_preguntas' => count($preguntas),
            'respondidas'     => 0,
            'tiempo_restante' => $nivel['tiempo_limite'],
            'continuar'       => false,
        ]);
    }

    /**
     * Obtener pregunta actual (AJAX)
     */
    public function getQuestion()
    {
        $intentoId = (int) $this->query('intento_id');
        $index = (int) $this->query('index');
        $userId = Session::userId();

        if (!$intentoId) {
            $this->json(['success' => false, 'message' => 'Intento no especificado']);
            return;
        }

        $intento = $this->intentoModel->find($intentoId);
        if (!$intento || $intento['estudiante_id'] != $userId || $intento['estado'] !== 'en_progreso') {
            $this->json(['success' => false, 'message' => 'Intento no válido']);
            return;
        }

        // Verificar tiempo
        $nivel = $this->nivelModel->find($intento['nivel_id']);
        $tiempoTranscurrido = time() - strtotime($intento['fecha_inicio']);
        if ($tiempoTranscurrido >= $nivel['tiempo_limite']) {
            $resultado = $this->intentoModel->finalizarIntento($intentoId, true);
            $this->json([
                'success'   => false,
                'timeout'   => true,
                'message'   => 'Tiempo agotado',
                'resultado' => $resultado
            ]);
            return;
        }

        // Obtener preguntas del nivel
        $preguntas = $this->preguntaModel->getPreguntasConOpciones($intento['nivel_id']);

        if ($index >= count($preguntas)) {
            $this->json(['success' => false, 'message' => 'No hay más preguntas', 'finished' => true]);
            return;
        }

        $pregunta = $preguntas[$index];

        // Verificar si ya fue respondida
        $respondidas = $this->intentoModel->getPreguntasRespondidas($intentoId);
        $respondidasIds = array_column($respondidas, 'pregunta_id');
        $yaRespondida = in_array($pregunta['id'], $respondidasIds);

        // Preparar opciones (sin revelar la correcta)
        $opciones = array_map(function ($opt) {
            return [
                'id'    => $opt['id'],
                'texto' => $opt['texto'],
                'orden' => $opt['orden'],
            ];
        }, $pregunta['opciones']);

        $tiempoRestante = $nivel['tiempo_limite'] - $tiempoTranscurrido;

        $this->json([
            'success'          => true,
            'pregunta'         => [
                'id'        => $pregunta['id'],
                'enunciado' => $pregunta['enunciado'],
                'tipo'      => $pregunta['tipo'],
                'imagen'    => $pregunta['imagen'],
                'puntos'    => $pregunta['puntos'],
                'orden'     => $index + 1,
            ],
            'opciones'         => $opciones,
            'index'            => $index,
            'total'            => count($preguntas),
            'ya_respondida'    => $yaRespondida,
            'tiempo_restante'  => max(0, $tiempoRestante),
        ]);
    }

    /**
     * Enviar respuesta (AJAX)
     */
    public function submitAnswer()
    {
        if (!$this->isPost()) {
            $this->json(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $intentoId = (int) $this->input('intento_id');
        $preguntaId = (int) $this->input('pregunta_id');
        $opcionId = (int) $this->input('opcion_id');
        $tiempoRespuesta = (int) $this->input('tiempo_respuesta', 0);
        $userId = Session::userId();

        // Validar intento
        $intento = $this->intentoModel->find($intentoId);
        if (!$intento || $intento['estudiante_id'] != $userId || $intento['estado'] !== 'en_progreso') {
            $this->json(['success' => false, 'message' => 'Intento no válido']);
            return;
        }

        // Verificar tiempo
        $nivel = $this->nivelModel->find($intento['nivel_id']);
        $tiempoTranscurrido = time() - strtotime($intento['fecha_inicio']);
        if ($tiempoTranscurrido >= $nivel['tiempo_limite']) {
            $resultado = $this->intentoModel->finalizarIntento($intentoId, true);
            $this->json([
                'success'   => false,
                'timeout'   => true,
                'message'   => 'Tiempo agotado',
                'resultado' => $resultado
            ]);
            return;
        }

        // Verificar respuesta
        $pregunta = $this->preguntaModel->find($preguntaId);
        if (!$pregunta) {
            $this->json(['success' => false, 'message' => 'Pregunta no válida']);
            return;
        }

        $esCorrecta = $this->preguntaModel->verificarRespuesta($preguntaId, $opcionId);
        $puntosGanados = $esCorrecta ? $pregunta['puntos'] : 0;

        // Registrar respuesta
        $registrado = $this->intentoModel->registrarRespuesta(
            $intentoId, $preguntaId, $opcionId,
            $esCorrecta, $puntosGanados, $tiempoRespuesta
        );

        if (!$registrado) {
            $this->json(['success' => false, 'message' => 'Esta pregunta ya fue respondida']);
            return;
        }

        // Obtener respuesta correcta para retroalimentación
        $correcta = $this->preguntaModel->getRespuestaCorrecta($preguntaId);

        $this->json([
            'success'         => true,
            'es_correcta'     => $esCorrecta,
            'puntos_ganados'  => $puntosGanados,
            'correcta_id'     => $correcta['id'],
            'correcta_texto'  => $correcta['texto'],
        ]);
    }

    /**
     * Finalizar quiz manualmente
     */
    public function finish()
    {
        $intentoId = (int) $this->input('intento_id', $this->query('intento_id'));
        $userId = Session::userId();

        if (!$intentoId) {
            $this->json(['success' => false, 'message' => 'Intento no especificado']);
            return;
        }

        $intento = $this->intentoModel->find($intentoId);
        if (!$intento || $intento['estudiante_id'] != $userId) {
            $this->json(['success' => false, 'message' => 'Intento no válido']);
            return;
        }

        if ($intento['estado'] !== 'en_progreso') {
            // Ya finalizado, devolver resultados
            $detalle = $this->intentoModel->getDetalle($intentoId);
            $this->json([
                'success'   => true,
                'resultado' => [
                    'nota'               => $intento['nota'],
                    'puntos_obtenidos'   => $intento['puntos_obtenidos'],
                    'correctas'          => $intento['respuestas_correctas'],
                    'incorrectas'        => $intento['respuestas_incorrectas'],
                    'total'              => $intento['total_preguntas'],
                    'tiempo_usado'       => $intento['tiempo_usado'],
                    'cerrado_por_tiempo' => $intento['cerrado_por_tiempo'],
                ],
                'detalle' => $detalle,
            ]);
            return;
        }

        $resultado = $this->intentoModel->finalizarIntento($intentoId, false);
        $detalle = $this->intentoModel->getDetalle($intentoId);

        $this->logActivity('quiz_fin', "Nota: {$resultado['nota']}/10 - Puntos: {$resultado['puntos_obtenidos']}");

        $this->json([
            'success'   => true,
            'resultado' => $resultado,
            'detalle'   => $detalle,
        ]);
    }

    /**
     * Timeout - Cerrar por tiempo agotado (AJAX)
     */
    public function timeout()
    {
        $intentoId = (int) $this->input('intento_id', $this->query('intento_id'));
        $userId = Session::userId();

        $intento = $this->intentoModel->find($intentoId);
        if (!$intento || $intento['estudiante_id'] != $userId) {
            $this->json(['success' => false, 'message' => 'Intento no válido']);
            return;
        }

        if ($intento['estado'] !== 'en_progreso') {
            $this->json(['success' => true, 'message' => 'Intento ya finalizado']);
            return;
        }

        $resultado = $this->intentoModel->finalizarIntento($intentoId, true);
        $detalle = $this->intentoModel->getDetalle($intentoId);

        $this->logActivity('quiz_timeout', "Cerrado por tiempo - Nota: {$resultado['nota']}/10");

        $this->json([
            'success'   => true,
            'resultado' => $resultado,
            'detalle'   => $detalle,
        ]);
    }

    /**
     * Ver resultados
     */
    public function results()
    {
        $intentoId = (int) $this->query('id');
        $userId = Session::userId();

        $intento = $this->intentoModel->find($intentoId);
        if (!$intento || $intento['estudiante_id'] != $userId) {
            Session::flash('error', 'Intento no encontrado');
            $this->redirect('student/dashboard');
            return;
        }

        $nivel = $this->nivelModel->find($intento['nivel_id']);
        $materia = $this->materiaModel->find($nivel['materia_id']);
        $detalle = $this->intentoModel->getDetalle($intentoId);

        $this->view('student/results', [
            'intento'   => $intento,
            'nivel'     => $nivel,
            'materia'   => $materia,
            'detalle'   => $detalle,
            'pageTitle' => 'Resultados'
        ], 'student');
    }
}
