<?php

require_once dirname(__DIR__, 2) . '/bootstrap.php';
$context = laporanContext();
$data = pelaksanaanKPRequestBody();
$context['controller']->simpanVerifikasi(
    isset($data['idLaporan']) ? $data['idLaporan'] : null,
    isset($data['status']) ? $data['status'] : null,
    isset($data['catatan']) ? $data['catatan'] : null
);
