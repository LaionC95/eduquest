<?php
require_once __DIR__ . '/../core/Model.php';

/**
 * Modelo Puntos - Maneja puntos y tienda
 */
class PuntosModel extends Model
{
    protected $table = 'puntos_estudiante';

    /**
     * Obtener puntos del estudiante
     */
    public function getPuntos($estudianteId)
    {
        $puntos = $this->rawOne(
            "SELECT * FROM puntos_estudiante WHERE estudiante_id = ?",
            [$estudianteId]
        );

        if (!$puntos) {
            $this->db->query(
                "INSERT INTO puntos_estudiante (estudiante_id, puntos_totales, puntos_disponibles, puntos_canjeados) VALUES (?, 0, 0, 0)",
                [$estudianteId]
            );
            return ['puntos_totales' => 0, 'puntos_disponibles' => 0, 'puntos_canjeados' => 0];
        }

        return $puntos;
    }

    /**
     * Obtener historial de puntos
     */
    public function getHistorial($estudianteId, $limit = 20)
    {
        return $this->raw(
            "SELECT * FROM historial_puntos WHERE estudiante_id = ? ORDER BY created_at DESC LIMIT ?",
            [$estudianteId, $limit]
        );
    }

    /**
     * Obtener productos de la tienda
     */
    public function getProductos()
    {
        return $this->raw(
            "SELECT * FROM tienda WHERE activo = 1 ORDER BY costo_puntos ASC"
        );
    }

    /**
     * Canjear producto
     */
    public function canjear($estudianteId, $productoId)
    {
        $this->db->beginTransaction();
        try {
            $producto = $this->rawOne("SELECT * FROM tienda WHERE id = ? AND activo = 1", [$productoId]);
            if (!$producto) throw new Exception('Producto no disponible');

            $puntos = $this->getPuntos($estudianteId);
            if ($puntos['puntos_disponibles'] < $producto['costo_puntos']) {
                throw new Exception('Puntos insuficientes');
            }

            if ($producto['stock'] != -1 && $producto['stock'] <= 0) {
                throw new Exception('Producto agotado');
            }

            // Descontar puntos
            $this->db->query(
                "UPDATE puntos_estudiante SET
                    puntos_disponibles = puntos_disponibles - ?,
                    puntos_canjeados = puntos_canjeados + ?
                 WHERE estudiante_id = ?",
                [$producto['costo_puntos'], $producto['costo_puntos'], $estudianteId]
            );

            // Registrar canje
            $this->db->query(
                "INSERT INTO canjes (estudiante_id, producto_id, puntos_usados, estado) VALUES (?, ?, ?, 'pendiente')",
                [$estudianteId, $productoId, $producto['costo_puntos']]
            );

            // Historial
            $this->db->query(
                "INSERT INTO historial_puntos (estudiante_id, puntos, tipo, descripcion, referencia_id)
                 VALUES (?, ?, 'canjeado', ?, ?)",
                [$estudianteId, -$producto['costo_puntos'], 'Canje: ' . $producto['nombre'], $productoId]
            );

            // Reducir stock
            if ($producto['stock'] != -1) {
                $this->db->query("UPDATE tienda SET stock = stock - 1 WHERE id = ?", [$productoId]);
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Historial de canjes
     */
    public function getCanjes($estudianteId)
    {
        return $this->raw(
            "SELECT c.*, t.nombre as producto_nombre, t.descripcion as producto_desc, t.imagen
             FROM canjes c
             JOIN tienda t ON t.id = c.producto_id
             WHERE c.estudiante_id = ?
             ORDER BY c.created_at DESC",
            [$estudianteId]
        );
    }

    /**
     * Ranking por curso
     */
    public function getRanking($cursoId = null, $anioLectivo = null, $limit = 5)
    {
        $sql = "SELECT u.id, u.nombres, u.apellidos, u.cedula,
                       COALESCE(pe.puntos_totales, 0) as puntos_totales,
                       c.nombre as curso_nombre, c.paralelo
                FROM usuarios u
                JOIN estudiantes_cursos ec ON ec.estudiante_id = u.id
                JOIN cursos c ON c.id = ec.curso_id
                LEFT JOIN puntos_estudiante pe ON pe.estudiante_id = u.id
                WHERE u.activo = 1";
        $params = [];

        if ($cursoId) {
            $sql .= " AND ec.curso_id = ?";
            $params[] = $cursoId;
        }
        if ($anioLectivo) {
            $sql .= " AND ec.anio_lectivo = ?";
            $params[] = $anioLectivo;
        }

        $sql .= " ORDER BY puntos_totales DESC LIMIT ?";
        $params[] = $limit;

        return $this->raw($sql, $params);
    }
}
