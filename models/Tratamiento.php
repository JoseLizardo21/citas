<?php
require_once __DIR__ . '/../config/database.php';

class Tratamiento {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConn();
    }

    public function getAll() {
        $result = $this->db->query("SELECT TraNumero, TraNombre, TraCosto FROM tratamientos ORDER BY TraNombre");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
