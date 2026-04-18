<?php
/**
 * Modelo Appointment - AppSalon
 * Gestiona todas las operaciones de citas en la base de datos
 */

require_once CONFIG_PATH . '/database.php';

class Appointment {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Buscar cita por ID
     */
    public function findById($id) {
        $stmt = $this->db->prepare("
            SELECT c.*, u.nombre as usuario_nombre, u.apellido as usuario_apellido, u.email as usuario_email
            FROM citas c
            JOIN usuarios u ON c.usuario_id = u.id
            WHERE c.id = :id LIMIT 1
        ");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Obtener citas de un usuario
     */
    public function getByUser($userId, $limit = 20, $offset = 0) {
        $stmt = $this->db->prepare("
            SELECT c.* FROM citas c
            WHERE c.usuario_id = :user_id
            ORDER BY c.fecha DESC, c.hora DESC
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue('user_id', (int)$userId, PDO::PARAM_INT);
        $stmt->bindValue('limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue('offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Contar citas de un usuario
     */
    public function countByUser($userId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM citas WHERE usuario_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetch()['total'];
    }

    /**
     * Obtener todas las citas (para admin) con filtros
     */
    public function getAll($filters = [], $limit = 20, $offset = 0) {
        $where = "1=1";
        $params = [];

        if (!empty($filters['fecha'])) {
            $where .= " AND c.fecha = :fecha";
            $params['fecha'] = $filters['fecha'];
        }
        if (!empty($filters['estado'])) {
            $where .= " AND c.estado = :estado";
            $params['estado'] = $filters['estado'];
        }
        if (!empty($filters['usuario_id'])) {
            $where .= " AND c.usuario_id = :usuario_id";
            $params['usuario_id'] = $filters['usuario_id'];
        }
        if (!empty($filters['fecha_desde'])) {
            $where .= " AND c.fecha >= :fecha_desde";
            $params['fecha_desde'] = $filters['fecha_desde'];
        }
        if (!empty($filters['fecha_hasta'])) {
            $where .= " AND c.fecha <= :fecha_hasta";
            $params['fecha_hasta'] = $filters['fecha_hasta'];
        }

        $stmt = $this->db->prepare("
            SELECT c.*, u.nombre as usuario_nombre, u.apellido as usuario_apellido, u.email as usuario_email
            FROM citas c
            JOIN usuarios u ON c.usuario_id = u.id
            WHERE $where
            ORDER BY c.fecha DESC, c.hora DESC
            LIMIT :limit OFFSET :offset
        ");
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue('limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue('offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Contar todas las citas con filtros
     */
    public function countAll($filters = []) {
        $where = "1=1";
        $params = [];

        if (!empty($filters['fecha'])) {
            $where .= " AND fecha = :fecha";
            $params['fecha'] = $filters['fecha'];
        }
        if (!empty($filters['estado'])) {
            $where .= " AND estado = :estado";
            $params['estado'] = $filters['estado'];
        }
        if (!empty($filters['usuario_id'])) {
            $where .= " AND usuario_id = :usuario_id";
            $params['usuario_id'] = $filters['usuario_id'];
        }
        if (!empty($filters['fecha_desde'])) {
            $where .= " AND fecha >= :fecha_desde";
            $params['fecha_desde'] = $filters['fecha_desde'];
        }
        if (!empty($filters['fecha_hasta'])) {
            $where .= " AND fecha <= :fecha_hasta";
            $params['fecha_hasta'] = $filters['fecha_hasta'];
        }

        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM citas WHERE $where");
        $stmt->execute($params);
        return $stmt->fetch()['total'];
    }

    /**
     * Crear nueva cita
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO citas (usuario_id, fecha, hora, total, estado, notas)
            VALUES (:usuario_id, :fecha, :hora, :total, :estado, :notas)
        ");
        $stmt->execute([
            'usuario_id' => $data['usuario_id'],
            'fecha' => $data['fecha'],
            'hora' => $data['hora'],
            'total' => $data['total'] ?? 0,
            'estado' => $data['estado'] ?? 'pendiente',
            'notas' => $data['notas'] ?? null
        ]);
        return $this->db->lastInsertId();
    }

    /**
     * Actualizar cita
     */
    public function update($id, $data) {
        $fields = [];
        $params = ['id' => $id];
        
        foreach ($data as $key => $value) {
            $fields[] = "$key = :$key";
            $params[$key] = $value;
        }
        
        $fieldsStr = implode(', ', $fields);
        $stmt = $this->db->prepare("UPDATE citas SET $fieldsStr WHERE id = :id");
        return $stmt->execute($params);
    }

    /**
     * Actualizar estado de cita
     */
    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE citas SET estado = :estado WHERE id = :id");
        return $stmt->execute(['estado' => $status, 'id' => $id]);
    }

    /**
     * Eliminar cita
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM citas WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Verificar disponibilidad de horario
     * Retorna true si el horario está disponible
     */
    public function isAvailable($fecha, $hora, $excludeId = null) {
        $sql = "SELECT COUNT(*) as total FROM citas WHERE fecha = :fecha AND hora = :hora AND estado != 'cancelada'";
        $params = ['fecha' => $fecha, 'hora' => $hora];
        
        if ($excludeId) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch()['total'] == 0;
    }

    /**
     * Obtener horas ocupadas para una fecha
     */
    public function getOccupiedHours($fecha) {
        $stmt = $this->db->prepare("
            SELECT hora FROM citas 
            WHERE fecha = :fecha AND estado != 'cancelada'
            ORDER BY hora
        ");
        $stmt->execute(['fecha' => $fecha]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Obtener citas del día actual
     */
    public function getToday() {
        $stmt = $this->db->prepare("
            SELECT c.*, u.nombre as usuario_nombre, u.apellido as usuario_apellido
            FROM citas c
            JOIN usuarios u ON c.usuario_id = u.id
            WHERE c.fecha = CURDATE()
            ORDER BY c.hora ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Contar citas del día
     */
    public function countToday() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM citas WHERE fecha = CURDATE() AND estado != 'cancelada'");
        return $stmt->fetch()['total'];
    }

    /**
     * Calcular ingresos totales
     */
    public function getTotalRevenue($filters = []) {
        $where = "estado = 'completada'";
        $params = [];

        if (!empty($filters['fecha_desde'])) {
            $where .= " AND fecha >= :fecha_desde";
            $params['fecha_desde'] = $filters['fecha_desde'];
        }
        if (!empty($filters['fecha_hasta'])) {
            $where .= " AND fecha <= :fecha_hasta";
            $params['fecha_hasta'] = $filters['fecha_hasta'];
        }

        $stmt = $this->db->prepare("SELECT COALESCE(SUM(total), 0) as total FROM citas WHERE $where");
        $stmt->execute($params);
        return $stmt->fetch()['total'];
    }

    /**
     * Obtener ingresos por mes (para gráficas)
     */
    public function getRevenueByMonth($year = null) {
        $year = $year ?? date('Y');
        $stmt = $this->db->prepare("
            SELECT MONTH(fecha) as mes, COALESCE(SUM(total), 0) as ingresos, COUNT(*) as total_citas
            FROM citas
            WHERE YEAR(fecha) = :year AND estado = 'completada'
            GROUP BY MONTH(fecha)
            ORDER BY mes
        ");
        $stmt->execute(['year' => $year]);
        return $stmt->fetchAll();
    }

    /**
     * Obtener citas por estado (para gráficas)
     */
    public function getCountByStatus() {
        $stmt = $this->db->query("
            SELECT estado, COUNT(*) as total
            FROM citas
            GROUP BY estado
        ");
        return $stmt->fetchAll();
    }

    /**
     * Obtener servicios más populares
     */
    public function getPopularServices($limit = 5) {
        $stmt = $this->db->prepare("
            SELECT s.nombre, COUNT(cs.id) as total
            FROM citas_servicios cs
            JOIN servicios s ON cs.servicio_id = s.id
            GROUP BY s.id, s.nombre
            ORDER BY total DESC
            LIMIT :limit
        ");
        $stmt->bindValue('limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtener ingresos por día (para rango de fechas)
     */
    public function getRevenueByDay($fechaDesde, $fechaHasta) {
        $stmt = $this->db->prepare("
            SELECT fecha, COALESCE(SUM(total), 0) as ingresos, COUNT(*) as total_citas
            FROM citas
            WHERE fecha BETWEEN :desde AND :hasta AND estado = 'completada'
            GROUP BY fecha
            ORDER BY fecha
        ");
        $stmt->execute(['desde' => $fechaDesde, 'hasta' => $fechaHasta]);
        return $stmt->fetchAll();
    }
}
