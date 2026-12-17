<?php


require_once __DIR__ . '/../../controllers/pengajuanController.php';

$controller = new pengajuanController(); // cek token + koneksi DB ada di dalam controller

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo $controller->metodeSalah();
} else {
    echo $controller->daftarPengajuan($_GET["status"] ?? null);
}