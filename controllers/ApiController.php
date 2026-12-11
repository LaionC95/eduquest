<?php
/**
 * ApiController - Endpoints para gráficas y datos
 */
class ApiController extends Controller
{
    public function stats()
    {
        $type = $this->query('type', 'rendimiento');

        switch ($type) {
            case 'rendimiento':
                $data = $this->db->fetchAll(
                    "SELECT DATE(fecha_inicio) as fecha, COUNT(*) as intentos, ROUND(AVG(nota), 2) as promedio
                     FROM intentos WHERE estado != 'en_progreso' AND fecha_inicio >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                     GROUP BY DATE(fecha_inicio) ORDER BY fecha ASC"
                );
                break;
            case 'materias':
                $data = $this->db->fetchAll(
                    "SELECT m.nombre, COUNT(i.id) as intentos, ROUND(AVG(i.nota), 2) as promedio
                     FROM materias m
                     JOIN niveles n ON n.materia_id = m.id
                     JOIN intentos i ON i.nivel_id = n.id AND i.estado != 'en_progreso'
                     GROUP BY m.id ORDER BY promedio DESC"
                );
                break;
            case 'actividad':
                $data = $this->db->fetchAll(
                    "SELECT HOUR(fecha_inicio) as hora, COUNT(*) as cantidad
                     FROM intentos WHERE fecha_inicio >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                     GROUP BY HOUR(fecha_inicio) ORDER BY hora"
                );
                break;
            default:
                $data = [];
        }

        $this->json(['success' => true, 'data' => $data]);
    }
}
