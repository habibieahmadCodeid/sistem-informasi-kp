<?php

require_once dirname(__DIR__, 2) . '/bootstrap.php';
$context = laporanContext();
$data = pelaksanaanKPRequestBody();
$context['controller']->validasiPersetujuan(
    isset($data['idLaporan']) ? $data['idLaporan'] : null,
    isset($data['status']) ? $data['status'] : null
);
