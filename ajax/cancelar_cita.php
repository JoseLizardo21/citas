<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../models/Cita.php';

$accion = isset($_GET['accion']) ? $_GET['accion'] : (isset($_POST['accion']) ? $_POST['accion'] : '');
$model  = new Cita();

if ($accion === 'verificar') {
    $id = (int) (isset($_GET['id']) ? $_GET['id'] : 0);
    if ($id <= 0) {
        echo json_encode(array('ok' => false, 'msg' => 'Número de cita inválido.'));
        exit;
    }
    $cita = $model->getById($id);
    if (!$cita) {
        echo json_encode(array('ok' => false, 'msg' => 'Cita no encontrada.'));
        exit;
    }
    echo json_encode(array('ok' => true, 'cita' => $cita));
    exit;
}

if ($accion === 'cancelar') {
    $id = (int) (isset($_POST['id']) ? $_POST['id'] : 0);
    if ($id <= 0) {
        echo json_encode(array('ok' => false, 'msg' => 'Número de cita inválido.'));
        exit;
    }
    echo json_encode($model->cancelar($id));
    exit;
}

echo json_encode(array('ok' => false, 'msg' => 'Acción no reconocida.'));
