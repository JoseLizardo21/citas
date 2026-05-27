<?php
require_once __DIR__ . '/../config/database.php';

class Paciente {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConn();
    }

    public function getAll() {
        $result = $this->db->query("SELECT PacIdentificacion, CONCAT(PacNombres,' ',PacApellidos) AS nombre FROM pacientes ORDER BY PacApellidos");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM pacientes WHERE PacIdentificacion = ?");
        $stmt->bind_param('s', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ? $row : null;
    }
}
