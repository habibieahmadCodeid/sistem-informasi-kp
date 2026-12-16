<?php

require_once __DIR__ . '/../../controllers/PenetapanDPController.php';

$controller = new PenetapanDPController(); // cek token + koneksi DB ada di dalam controller

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo $controller->metodeSalah();
} elseif (!isset($_GET['nim']) || trim($_GET['nim']) === '') {
    http_response_code(422);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status' => false, 'pesan' => 'Data harus dilengkapi.', 'data' => null, 'errors' => ['nim' => 'Wajib diisi']]);
} else {
    echo $controller->cekMahasiswa($_GET["nim"]);
}