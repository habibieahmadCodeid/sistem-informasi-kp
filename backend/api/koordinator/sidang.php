<?php

require_once dirname(__DIR__, 2) . '/helpers/KoordinatorApi.php';

$method = KoordinatorApi::requireMethod(['GET', 'POST']);
$controller = KoordinatorApi::controller();

if ($method === 'GET') {
    if (isset($_GET['nim'])) {
        $controller->cekPelaksanaanMahasiswa($_GET['nim']);
    }

    $controller->tampilSidang();
}

$controller->jadwalkanSidang(KoordinatorApi::body());