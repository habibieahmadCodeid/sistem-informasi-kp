<?php

require_once dirname(__DIR__, 2) . '/helpers/KoordinatorApi.php';
KoordinatorApi::requireMethod(['PUT']);

KoordinatorApi::controller()->simpanBeritaAcara(
    isset($_GET['id']) ? $_GET['id'] : null,
    KoordinatorApi::body()
);