<?php
/**
 * Modelo AppointmentService - AppSalon
 * Gestiona la relación pivote entre citas y servicios
 */

require_once CONFIG_PATH . '/database.php';

class AppointmentService {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Asociar servicios a una cita
     */
    public function addServices($citaId, $servicioIds) {
        $stmt = $this->db->prepare("
            INSERT INTO citas_servicios (cita_id, servicio_id) VALUES (:cita_id, :servicio_id)
        ");
        
        foreach ($servicioIds as $servicioId) {
            $stmt->execute([
                'cita_id' => $citaId,
                'servicio_id' => $servicioId
            ]);
        }
        return true;
    }

    /**
     * Obtener servicios de una cita
     */
    public function getServicesByAppointment($citaId) {
        $stmt = $this->db->prepare("
            SELECT s.* FROM servicios s
            JOIN citas_servicios cs ON s.id = cs.servicio_id
            WHERE cs.cita_id = :cita_id
        ");
        $stmt->execute(['cita_id' => $citaId]);
        return $stmt->fetchAll();
    }

    /**
     * Obtener IDs de servicios de una cita
     */
    public function getServiceIdsByAppointment($citaId) {
        $stmt = $this->db->prepare("
            SELECT servicio_id FROM citas_servicios WHERE cita_id = :cita_id
        ");
        $stmt->execute(['cita_id' => $citaId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Eliminar todos los servicios de una cita
     */
    public function removeAllServices($citaId) {
        $stmt = $this->db->prepare("DELETE FROM citas_servicios WHERE cita_id = :cita_id");
        return $stmt->execute(['cita_id' => $citaId]);
    }

    /**
     * Actualizar servicios de una cita (elimina y vuelve a insertar)
     */
    public function updateServices($citaId, $servicioIds) {
        $this->removeAllServices($citaId);
        if (!empty($servicioIds)) {
            $this->addServices($citaId, $servicioIds);
        }
        return true;
    }

    /**
     * Contar cuántas citas tiene un servicio
     */
    public function countAppointmentsByService($servicioId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as total FROM citas_servicios WHERE servicio_id = :servicio_id
        ");
        $stmt->execute(['servicio_id' => $servicioId]);
        return $stmt->fetch()['total'];
    }
}
