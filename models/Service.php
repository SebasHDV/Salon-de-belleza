<?php
/**
 * Modelo Service - AppSalon
 * Gestiona todas las operaciones de servicios en la base de datos
 */

require_once CONFIG_PATH . '/database.php';

class Service {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Buscar servicio por ID
     */
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM servicios WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Obtener todos los servicios activos (para público)
     */
    public function getActive() {
        $stmt = $this->db->query("SELECT * FROM servicios WHERE activo = 1 ORDER BY nombre ASC");
        return $stmt->fetchAll();
    }

    /**
     * Obtener todos los servicios (para admin)
     */
    public function getAll($limit = 10, $offset = 0) {
        $stmt = $this->db->prepare("
            SELECT * FROM servicios ORDER BY created_at DESC LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue('limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue('offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Contar total de servicios
     */
    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM servicios");
        return $stmt->fetch()['total'];
    }

    /**
     * Crear nuevo servicio
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO servicios (nombre, descripcion, precio, duracion, activo)
            VALUES (:nombre, :descripcion, :precio, :duracion, :activo)
        ");
        return $stmt->execute([
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'] ?? '',
            'precio' => $data['precio'],
            'duracion' => $data['duracion'],
            'activo' => $data['activo'] ?? 1
        ]);
    }

    /**
     * Actualizar servicio
     */
    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE servicios SET nombre = :nombre, descripcion = :descripcion,
            precio = :precio, duracion = :duracion, activo = :activo
            WHERE id = :id
        ");
        return $stmt->execute([
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'] ?? '',
            'precio' => $data['precio'],
            'duracion' => $data['duracion'],
            'activo' => $data['activo'] ?? 1,
            'id' => $id
        ]);
    }

    /**
     * Eliminar servicio
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM servicios WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Buscar servicios por nombre
     */
    public function search($query) {
        $stmt = $this->db->prepare("
            SELECT * FROM servicios
            WHERE nombre LIKE :query OR descripcion LIKE :query2
            ORDER BY nombre ASC
        ");
        $search = "%$query%";
        $stmt->execute(['query' => $search, 'query2' => $search]);
        return $stmt->fetchAll();
    }

    /**
     * Obtener servicios por IDs (para selección múltiple)
     */
    public function getByIds($ids) {
        if (empty($ids)) return [];
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("SELECT * FROM servicios WHERE id IN ($placeholders) AND activo = 1");
        $stmt->execute($ids);
        return $stmt->fetchAll();
    }

    /**
     * Calcular total por lista de servicios
     */
    public function calculateTotal($ids) {
        if (empty($ids)) return 0;
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("SELECT SUM(precio) as total FROM servicios WHERE id IN ($placeholders) AND activo = 1");
        $stmt->execute($ids);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
}
