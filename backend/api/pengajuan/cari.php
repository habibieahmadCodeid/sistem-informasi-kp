

<?php

require_once __DIR__ . '/../../controllers/pengajuanController.php';

$controller = new PengajuanController();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo $controller->metodeSalah();
} elseif (!isset($_GET['keyword']) || trim($_GET['keyword']) === '') {
    http_response_code(422);
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'status' => false,
        'pesan' => 'Kata pencarian harus diisi.',
        'data' => null
    ]);
} else {
    echo $controller->cari($_GET['keyword']);
}
