<?php
require_once __DIR__ . '/../../controllers/Suratpengantar.php';

$controller = new SuratpengantarController();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo $controller->metodeSalah();
} else {
    echo $controller->terbitkan($controller->input());
}