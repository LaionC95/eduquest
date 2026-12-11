<?php
require_once __DIR__ . '/../core/Model.php';

/**
 * Modelo Materia
 */
class MateriaModel extends Model
{
    protected $table = 'materias';

    /**
     * Obtener materias del estudiante por curso
     */
    public function getMateriasEstudiante($estudianteId, $anioLectivo)
    {
        return $this->raw(
            "SELECT DISTINCT m.*, d.docente_id,
                    CONCAT(u.nombres, ' ', u.apellidos) as docente_nombre
             FROM materias m
             JOIN distributivo d ON d.materia_id = m.id AND d.anio_lectivo = ?
             JOIN estudiantes_cursos ec ON ec.curso_id = d.curso_id AND ec.anio_lectivo = d.anio_lectivo
             JOIN usuarios u ON u.id = d.docente_id
             WHERE ec.estudiante_id = ? AND m.activa = 1 AND d.activo = 1
             ORDER BY m.nombre",
            [$anioLectivo, $estudianteId]
        );
    }

    /**
     * Obtener materias del docente
     */
    public function getMateriasDocente($docenteId, $anioLectivo)
    {
        return $this->raw(
            "SELECT DISTINCT m.*, d.id as distributivo_id,
                    c.nombre as curso_nombre, c.paralelo, c.id as curso_id,
                    (SELECT COUNT(*) FROM niveles n WHERE n.materia_id = m.id AND n.activo = 1) as total_niveles,
                    (SELECT COUNT(*) FROM preguntas p
                     JOIN niveles n ON n.id = p.nivel_id
                     WHERE n.materia_id = m.id AND p.activa = 1) as total_preguntas
             FROM materias m
             JOIN distributivo d ON d.materia_id = m.id
             JOIN cursos c ON c.id = d.curso_id
             WHERE d.docente_id = ? AND d.anio_lectivo = ? AND d.activo = 1
             ORDER BY m.nombre, c.nombre, c.paralelo",
            [$docenteId, $anioLectivo]
        );
    }

    /**
     * Obtener todas las activas
     */
    public function getActivas()
    {
        return $this->where('activa = 1', [], 'nombre ASC');
    }
}
