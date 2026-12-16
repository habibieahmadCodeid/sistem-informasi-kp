<?php
require_once __DIR__ . '/../../controllers/InformasiController.php';

$controller = new InformasiController(); // cek token + koneksi DB ada di dalam controller

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo $controller->metodeSalah();
} else {
    echo $controller->tambah($controller->input());
}