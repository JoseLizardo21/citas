<?php
class Database {
    private static $instance = null;
    private $conn;

    private $host = 'localhost';
    private $user = 'root';
    private $pass = '';
    private $db   = 'gestion_odontologica';

    private function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db);
        $this->conn->set_charset('utf8');
        if ($this->conn->connect_error) {
            die(json_encode(array('error' => 'Conexión fallida: ' . $this->conn->connect_error)));
        }
    }

    public static function getInstance() {
        if (!self::$instance) self::$instance = new Database();
        return self::$instance;
    }

    public function getConn() {
        return $this->conn;
    }
}
