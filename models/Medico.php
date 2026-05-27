<?php
require_once __DIR__ . '/../config/database.php';

class Medico {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConn();
    }

    public function getAll() {
        $result = $this->db->query("SELECT MedIdentificacion, CONCAT(MedNombres,' ',MedApellidos) AS nombre, MedEspecialidad FROM medicos ORDER BY MedApellidos");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
