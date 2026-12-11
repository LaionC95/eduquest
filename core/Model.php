<?php
/**
 * Clase Model - Modelo base
 * Todos los modelos heredan de esta clase
 */
class Model
{
    protected $db;
    protected $table;
    protected $primaryKey = 'id';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Buscar por ID
     */
    public function find($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
        return $this->db->fetch($sql, [$id]);
    }

    /**
     * Obtener todos los registros
     */
    public function all($orderBy = 'id ASC')
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY {$orderBy}";
        return $this->db->fetchAll($sql);
    }

    /**
     * Buscar por condición
     */
    public function where($conditions, $params = [], $orderBy = null)
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$conditions}";
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Buscar uno por condición
     */
    public function findWhere($conditions, $params = [])
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$conditions} LIMIT 1";
        return $this->db->fetch($sql, $params);
    }

    /**
     * Insertar registro
     */
    public function create($data)
    {
        $fields = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));

        $sql = "INSERT INTO {$this->table} ({$fields}) VALUES ({$placeholders})";
        $this->db->query($sql, array_values($data));

        return $this->db->lastInsertId();
    }

    /**
     * Actualizar registro
     */
    public function update($id, $data)
    {
        $fields = implode(' = ?, ', array_keys($data)) . ' = ?';
        $sql = "UPDATE {$this->table} SET {$fields} WHERE {$this->primaryKey} = ?";

        $params = array_values($data);
        $params[] = $id;

        return $this->db->query($sql, $params);
    }

    /**
     * Eliminar registro
     */
    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
        return $this->db->query($sql, [$id]);
    }

    /**
     * Contar registros
     */
    public function count($conditions = '1=1', $params = [])
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE {$conditions}";
        $result = $this->db->fetch($sql, $params);
        return $result['total'] ?? 0;
    }

    /**
     * Consulta personalizada
     */
    public function raw($sql, $params = [])
    {
        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Consulta personalizada - un registro
     */
    public function rawOne($sql, $params = [])
    {
        return $this->db->fetch($sql, $params);
    }
}
