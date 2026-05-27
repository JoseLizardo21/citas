<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../models/Cita.php';
require_once __DIR__ . '/../models/Paciente.php';

$id = trim(isset($_GET['paciente']) ? $_GET['paciente'] : '');
if (empty($id)) {
    echo json_encode(array('ok' => false, 'msg' => 'Ingrese el ID del paciente.'));
    exit;
}

$pacienteModel = new Paciente();
$paciente = $pacienteModel->findById($id);
if (!$paciente) {
    echo json_encode(array('ok' => false, 'msg' => 'Paciente no encontrado.'));
    exit;
}

$citaModel = new Cita();
$citas = $citaModel->buscarPorPaciente($id);

echo json_encode(array(
    'ok'       => true,
    'paciente' => $paciente['PacNombres'] . ' ' . $paciente['PacApellidos'],
    'citas'    => $citas,
));
