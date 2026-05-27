<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../models/Cita.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(array('ok' => false, 'msg' => 'Método no permitido.'));
    exit;
}

$campos = array('paciente', 'medico', 'consultorio', 'fecha', 'hora');
foreach ($campos as $c) {
    if (empty($_POST[$c])) {
        echo json_encode(array('ok' => false, 'msg' => "El campo '$c' es requerido."));
        exit;
    }
}

$data = array(
    'paciente'      => trim($_POST['paciente']),
    'medico'        => trim($_POST['medico']),
    'consultorio'   => (int) $_POST['consultorio'],
    'tratamiento'   => !empty($_POST['tratamiento']) ? (int) $_POST['tratamiento'] : null,
    'fecha'         => trim($_POST['fecha']),
    'hora'          => trim($_POST['hora']),
    'observaciones' => trim(isset($_POST['observaciones']) ? $_POST['observaciones'] : ''),
);

$model = new Cita();
echo json_encode($model->crear($data));
