<?php

require_once __DIR__ . '/../../controllers/Suratpengantar.php';

$controller = new SuratpengantarController();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo $controller->metodeSalah();
} elseif (!isset($_GET['id_pengajuan']) || trim($_GET['id_pengajuan']) === '') {
    http_response_code(422);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status' => false, 'pesan' => 'Data harus dilengkapi.', 'data' => null, 'errors' => ['id_pengajuan' => 'Wajib diisi']]);
} else {
    echo $controller->formulir((int) $_GET["id_pengajuan"]);
}