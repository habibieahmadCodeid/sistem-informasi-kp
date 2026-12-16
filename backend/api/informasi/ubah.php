<?php
require_once __DIR__ . '/../../controllers/InformasiController.php';

$controller = new InformasiController(); // cek token + koneksi DB ada di dalam controller

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    echo $controller->metodeSalah();
} elseif (!isset($_GET['id']) || trim($_GET['id']) === '') {
    http_response_code(422);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status' => false, 'pesan' => 'Data harus dilengkapi.', 'data' => null, 'errors' => ['id' => 'Wajib diisi']]);
} else {
    echo $controller->ubah($_GET["id"], $controller->input());
}
