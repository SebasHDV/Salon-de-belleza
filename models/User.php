<?php
/**
 * Modelo User - AppSalon
 * Gestiona todas las operaciones de usuarios en la base de datos
 */

require_once CONFIG_PATH . '/database.php';

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Buscar usuario por ID
     */
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Buscar usuario por email
     */
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    /**
     * Buscar usuario por token
     */
    public function findByToken($token) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE token = :token LIMIT 1");
        $stmt->execute(['token' => $token]);
        return $stmt->fetch();
    }

    /**
     * Crear nuevo usuario
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO usuarios (nombre, apellido, email, password, telefono, token, confirmado, admin)
            VALUES (:nombre, :apellido, :email, :password, :telefono, :token, :confirmado, :admin)
        ");
        return $stmt->execute([
            'nombre' => $data['nombre'],
            'apellido' => $data['apellido'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'telefono' => $data['telefono'] ?? null,
            'token' => $data['token'] ?? null,
            'confirmado' => $data['confirmado'] ?? 0,
            'admin' => $data['admin'] ?? 0
        ]);
    }

    /**
     * Actualizar usuario
     */
    public function update($id, $data) {
        $fields = [];
        $params = ['id' => $id];
        
        foreach ($data as $key => $value) {
            if ($key === 'password') {
                $fields[] = "$key = :$key";
                $params[$key] = password_hash($value, PASSWORD_DEFAULT);
            } else {
                $fields[] = "$key = :$key";
                $params[$key] = $value;
            }
        }
        
        $fieldsStr = implode(', ', $fields);
        $stmt = $this->db->prepare("UPDATE usuarios SET $fieldsStr WHERE id = :id");
        return $stmt->execute($params);
    }

    /**
     * Confirmar cuenta de usuario
     */
    public function confirm($token) {
        $stmt = $this->db->prepare("
            UPDATE usuarios SET confirmado = 1, token = NULL WHERE token = :token
        ");
        return $stmt->execute(['token' => $token]);
    }

    /**
     * Verificar contraseña
     */
    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }

    /**
     * Obtener todos los usuarios con paginación
     */
    public function getAll($limit = 10, $offset = 0) {
        $stmt = $this->db->prepare("
            SELECT id, nombre, apellido, email, telefono, admin, activo, confirmado, created_at
            FROM usuarios ORDER BY created_at DESC LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue('limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue('offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Contar total de usuarios
     */
    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM usuarios");
        return $stmt->fetch()['total'];
    }

    /**
     * Contar total de clientes activos (no admin)
     */
    public function countClients() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM usuarios WHERE admin = 0 AND activo = 1");
        return $stmt->fetch()['total'];
    }

    /**
     * Alternar estado activo/inactivo
     */
    public function toggleActive($id) {
        $stmt = $this->db->prepare("UPDATE usuarios SET activo = NOT activo WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Alternar rol admin/cliente
     */
    public function toggleAdmin($id) {
        $stmt = $this->db->prepare("UPDATE usuarios SET admin = NOT admin WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Buscar usuarios por nombre o email
     */
    public function search($query) {
        $stmt = $this->db->prepare("
            SELECT id, nombre, apellido, email, telefono, admin, activo, created_at
            FROM usuarios
            WHERE nombre LIKE :query OR apellido LIKE :query2 OR email LIKE :query3
            ORDER BY created_at DESC
        ");
        $search = "%$query%";
        $stmt->execute(['query' => $search, 'query2' => $search, 'query3' => $search]);
        return $stmt->fetchAll();
    }

    /**
     * Eliminar usuario
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
