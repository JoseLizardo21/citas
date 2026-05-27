<?php
require_once __DIR__ . '/../config/database.php';

class Cita {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConn();
    }

    public function crear($data) {
        $stmt = $this->db->prepare(
            "SELECT CitNumero FROM citas WHERE CitFecha=? AND CitHora=? AND CitMedico=? AND CitEstado != 'Cancelada'"
        );
        $stmt->bind_param('sss', $data['fecha'], $data['hora'], $data['medico']);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            return array('ok' => false, 'msg' => 'El médico ya tiene una cita en ese horario.');
        }

        $stmt = $this->db->prepare(
            "INSERT INTO citas (CitFecha,CitHora,CitPaciente,CitMedico,CitConsultorio,CitTratamiento,CitEstado,CitObservaciones)
             VALUES (?,?,?,?,?,?,?,?)"
        );
        $estado = 'Solicitada';
        $stmt->bind_param(
            'sssssiis',
            $data['fecha'], $data['hora'], $data['paciente'],
            $data['medico'], $data['consultorio'], $data['tratamiento'],
            $estado, $data['observaciones']
        );
        $stmt->execute();
        return array('ok' => true, 'msg' => 'Cita asignada correctamente.', 'id' => $this->db->insert_id);
    }

    public function buscarPorPaciente($idPaciente) {
        $stmt = $this->db->prepare(
            "SELECT c.CitNumero, c.CitFecha, c.CitHora,
                    CONCAT(p.PacNombres,' ',p.PacApellidos) AS paciente,
                    CONCAT(m.MedNombres,' ',m.MedApellidos) AS medico,
                    m.MedEspecialidad,
                    co.ConNombre AS consultorio,
                    t.TraNombre AS tratamiento,
                    c.CitEstado, c.CitObservaciones
             FROM citas c
             JOIN pacientes p ON c.CitPaciente = p.PacIdentificacion
             JOIN medicos m   ON c.CitMedico   = m.MedIdentificacion
             JOIN consultorios co ON c.CitConsultorio = co.ConNumero
             LEFT JOIN tratamientos t ON c.CitTratamiento = t.TraNumero
             WHERE c.CitPaciente = ?
             ORDER BY c.CitFecha DESC, c.CitHora DESC"
        );
        $stmt->bind_param('s', $idPaciente);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function cancelar($id) {
        $stmt = $this->db->prepare(
            "UPDATE citas SET CitEstado='Cancelada' WHERE CitNumero=? AND CitEstado != 'Cancelada'"
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        if ($stmt->affected_rows > 0) {
            return array('ok' => true, 'msg' => 'Cita cancelada correctamente.');
        }
        return array('ok' => false, 'msg' => 'No se pudo cancelar. La cita ya fue cancelada o no existe.');
    }

    public function getById($id) {
        $stmt = $this->db->prepare(
            "SELECT c.*, CONCAT(p.PacNombres,' ',p.PacApellidos) AS paciente
             FROM citas c
             JOIN pacientes p ON c.CitPaciente = p.PacIdentificacion
             WHERE c.CitNumero = ?"
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ? $row : null;
    }
}
