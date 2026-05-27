<?php
class HomeController {
    public function index() {
        $view  = 'home/index';
        $title = 'Inicio';
        require_once __DIR__ . '/../views/layout/main.php';
    }
}
