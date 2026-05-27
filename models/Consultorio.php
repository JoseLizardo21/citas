<?php
require_once __DIR__ . '/../config/database.php';

class Consultorio {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConn();
    }

    public function getAll() {
        $result = $this->db->query("SELECT ConNumero, ConNombre, ConUbicacion FROM consultorios ORDER BY ConNombre");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
