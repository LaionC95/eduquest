<?php
require_once __DIR__ . '/../core/Model.php';

/**
 * Modelo Curso
 */
class CursoModel extends Model
{
    protected $table = 'cursos';

    public function getActivos()
    {
        return $this->where('activo = 1', [], 'nombre ASC, paralelo ASC');
    }

    public function getCursosDocente($docenteId, $anioLectivo)
    {
        return $this->raw(
            "SELECT DISTINCT c.*
             FROM cursos c
             JOIN distributivo d ON d.curso_id = c.id
             WHERE d.docente_id = ? AND d.anio_lectivo = ? AND d.activo = 1
             ORDER BY c.nombre, c.paralelo",
            [$docenteId, $anioLectivo]
        );
    }
}
