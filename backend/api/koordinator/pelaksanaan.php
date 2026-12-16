<?php

require_once dirname(__DIR__, 2) . '/helpers/KoordinatorApi.php';

$method = KoordinatorApi::requireMethod(['GET', 'PUT']);
$controller = KoordinatorApi::controller();

if ($method === 'GET') {
    if (isset($_GET['id'])) {
        $controller->detailPelaksanaan($_GET['id']);
    }

    $controller->tampilPelaksanaan();
}

$controller->ubahPelaksanaan(
    isset($_GET['id']) ? $_GET['id'] : null,
    KoordinatorApi::body()
);