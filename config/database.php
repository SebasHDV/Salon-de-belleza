<?php
/**
 * Configuración de Base de Datos - AppSalon
 * Conexión PDO a MySQL
 */

class Database {
    private static $instance = null;
    private $connection;

    // Configuración de conexión (XAMPP por defecto)
    private $host = 'localhost';
    private $dbname = 'appsalon_mvc_php';
    private $username = 'root';
    private $password = '';
    private $charset = 'utf8mb4';

    /**
     * Constructor privado - Patrón Singleton
     */
    private function __construct() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $this->connection = new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $e) {
            die("Error de conexión a la base de datos: " . $e->getMessage());
        }
    }

    /**
     * Obtener instancia única de la conexión (Singleton)
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Obtener la conexión PDO
     */
    public function getConnection() {
        return $this->connection;
    }

    /**
     * Evitar clonación del objeto
     */
    private function __clone() {}

    /**
     * Evitar deserialización del objeto
     */
    public function __wakeup() {
        throw new \Exception("No se puede deserializar singleton");
    }
}
