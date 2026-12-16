<?php
require_once __DIR__ . '/../../controllers/InformasiController.php';
$controller = new InformasiController(); // cek token + koneksi DB ada di dalam controller
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo $controller->metodeSalah();
} else {
    echo $controller->daftarKP($_GET["jenis"] ?? null);
}