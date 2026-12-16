<?php

require_once dirname(__DIR__, 2) . '/helpers/KoordinatorApi.php';

$method = KoordinatorApi::requireMethod(['GET', 'PUT']);
$controller = KoordinatorApi::controller();

if ($method === 'GET') {
    $controller->tampilDokumen(
        isset($_GET['idPelaksanaan']) ? $_GET['idPelaksanaan'] : null
    );
}

$controller->ubahStatusDokumen(
    isset($_GET['id']) ? $_GET['id'] : null,
    KoordinatorApi::body()
);