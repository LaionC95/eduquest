<?php
require_once __DIR__ . '/../core/Model.php';

/**
 * Modelo Pregunta
 */
class PreguntaModel extends Model
{
    protected $table = 'preguntas';

    /**
     * Obtener preguntas de un nivel con opciones
     */
    public function getPreguntasConOpciones($nivelId)
    {
        $preguntas = $this->raw(
            "SELECT * FROM preguntas WHERE nivel_id = ? AND activa = 1 ORDER BY orden ASC",
            [$nivelId]
        );

        foreach ($preguntas as &$pregunta) {
            $pregunta['opciones'] = $this->raw(
                "SELECT * FROM opciones WHERE pregunta_id = ? ORDER BY orden ASC",
                [$pregunta['id']]
            );
        }

        return $preguntas;
    }

    /**
     * Obtener una pregunta con opciones
     */
    public function getPreguntaConOpciones($preguntaId)
    {
        $pregunta = $this->find($preguntaId);
        if (!$pregunta) return null;

        $pregunta['opciones'] = $this->raw(
            "SELECT * FROM opciones WHERE pregunta_id = ? ORDER BY orden ASC",
            [$preguntaId]
        );

        return $pregunta;
    }

    /**
     * Crear pregunta con opciones
     */
    public function crearConOpciones($data, $opciones)
    {
        $this->db->beginTransaction();
        try {
            $preguntaId = $this->create($data);

            foreach ($opciones as $orden => $opcion) {
                $this->db->query(
                    "INSERT INTO opciones (pregunta_id, texto, es_correcta, orden)
                     VALUES (?, ?, ?, ?)",
                    [$preguntaId, $opcion['texto'], $opcion['es_correcta'] ? 1 : 0, $orden + 1]
                );
            }

            $this->db->commit();
            return $preguntaId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Actualizar pregunta con opciones
     */
    public function actualizarConOpciones($preguntaId, $data, $opciones)
    {
        $this->db->beginTransaction();
        try {
            $this->update($preguntaId, $data);

            // Eliminar opciones anteriores
            $this->db->query("DELETE FROM opciones WHERE pregunta_id = ?", [$preguntaId]);

            // Insertar nuevas
            foreach ($opciones as $orden => $opcion) {
                $this->db->query(
                    "INSERT INTO opciones (pregunta_id, texto, es_correcta, orden)
                     VALUES (?, ?, ?, ?)",
                    [$preguntaId, $opcion['texto'], $opcion['es_correcta'] ? 1 : 0, $orden + 1]
                );
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Verificar respuesta correcta
     */
    public function verificarRespuesta($preguntaId, $opcionId)
    {
        $opcion = $this->rawOne(
            "SELECT * FROM opciones WHERE id = ? AND pregunta_id = ?",
            [$opcionId, $preguntaId]
        );

        if (!$opcion) return false;
        return (bool) $opcion['es_correcta'];
    }

    /**
     * Obtener respuesta correcta
     */
    public function getRespuestaCorrecta($preguntaId)
    {
        return $this->rawOne(
            "SELECT * FROM opciones WHERE pregunta_id = ? AND es_correcta = 1 LIMIT 1",
            [$preguntaId]
        );
    }
}
