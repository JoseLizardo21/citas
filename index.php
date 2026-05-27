<?php
require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/CitaController.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

switch ($page) {
    case 'asignar':
        (new CitaController())->asignar();
        break;
    case 'consultar':
        (new CitaController())->consultar();
        break;
    case 'cancelar':
        (new CitaController())->cancelar();
        break;
    default:
        (new HomeController())->index();
        break;
}
