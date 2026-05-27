<?php
require_once __DIR__ . '/../models/Paciente.php';
require_once __DIR__ . '/../models/Medico.php';
require_once __DIR__ . '/../models/Tratamiento.php';
require_once __DIR__ . '/../models/Consultorio.php';

class CitaController {
    private $pacienteModel;
    private $medicoModel;
    private $tratamientoModel;
    private $consultorioModel;

    public function __construct() {
        $this->pacienteModel    = new Paciente();
        $this->medicoModel      = new Medico();
        $this->tratamientoModel = new Tratamiento();
        $this->consultorioModel = new Consultorio();
    }

    public function asignar() {
        $title        = 'Asignar Cita';
        $view         = 'citas/asignar';
        $pacientes    = $this->pacienteModel->getAll();
        $medicos      = $this->medicoModel->getAll();
        $tratamientos = $this->tratamientoModel->getAll();
        $consultorios = $this->consultorioModel->getAll();
        require_once __DIR__ . '/../views/layout/main.php';
    }

    public function consultar() {
        $title = 'Consultar Cita';
        $view  = 'citas/consultar';
        require_once __DIR__ . '/../views/layout/main.php';
    }

    public function cancelar() {
        $title = 'Cancelar Cita';
        $view  = 'citas/cancelar';
        require_once __DIR__ . '/../views/layout/main.php';
    }
}
