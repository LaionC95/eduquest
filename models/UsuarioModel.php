<?php
require_once __DIR__ . '/../core/Model.php';

/**
 * Modelo Usuario
 */
class UsuarioModel extends Model
{
    protected $table = 'usuarios';

    /**
     * Buscar por cédula
     */
    public function findByCedula($cedula)
    {
        return $this->rawOne(
            "SELECT u.*, r.nombre as rol_nombre
             FROM usuarios u
             JOIN roles r ON r.id = u.rol_id
             WHERE u.cedula = ? AND u.activo = 1",
            [$cedula]
        );
    }

    /**
     * Autenticar usuario
     */
    public function authenticate($cedula, $password)
    {
        $user = $this->findByCedula($cedula);
        if (!$user) return false;

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        // Actualizar último acceso
        $this->update($user['id'], ['ultimo_acceso' => date('Y-m-d H:i:s')]);

        return $user;
    }

    /**
     * Crear usuario con hash de password
     */
    public function createUser($data)
    {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->create($data);
    }

    /**
     * Obtener usuarios por rol
     */
    public function getByRol($rolNombre)
    {
        return $this->raw(
            "SELECT u.*, r.nombre as rol_nombre
             FROM usuarios u
             JOIN roles r ON r.id = u.rol_id
             WHERE r.nombre = ? AND u.activo = 1
             ORDER BY u.apellidos, u.nombres",
            [$rolNombre]
        );
    }

    /**
     * Obtener todos con rol
     */
    public function getAllWithRole()
    {
        return $this->raw(
            "SELECT u.*, r.nombre as rol_nombre
             FROM usuarios u
             JOIN roles r ON r.id = u.rol_id
             ORDER BY r.nombre, u.apellidos, u.nombres"
        );
    }

    /**
     * Obtener estudiantes de un curso
     */
    public function getEstudiantesByCurso($cursoId, $anioLectivo)
    {
        return $this->raw(
            "SELECT u.*, ec.id as matricula_id,
                    COALESCE(pe.puntos_totales, 0) as puntos_totales,
                    COALESCE(pe.puntos_disponibles, 0) as puntos_disponibles
             FROM usuarios u
             JOIN estudiantes_cursos ec ON ec.estudiante_id = u.id
             LEFT JOIN puntos_estudiante pe ON pe.estudiante_id = u.id
             WHERE ec.curso_id = ? AND ec.anio_lectivo = ? AND u.activo = 1
             ORDER BY u.apellidos, u.nombres",
            [$cursoId, $anioLectivo]
        );
    }
}
