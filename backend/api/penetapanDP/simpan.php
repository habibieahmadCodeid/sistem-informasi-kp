<?php

require_once __DIR__ . '/../../controllers/PenetapanDPController.php';


$controller = new PenetapanDPController(); // cek token + koneksi DB ada di dalam controller

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo $controller->metodeSalah();
} else {
    echo $controller->simpanPenugasan($controller->input());
}