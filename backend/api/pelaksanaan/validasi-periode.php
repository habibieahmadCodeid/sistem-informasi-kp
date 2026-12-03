<?php

require_once dirname(__DIR__, 2) . '/bootstrap.php';
$context = pelaksanaanKPContext();
$data = pelaksanaanKPRequestBody();
$context['controller']->validasiPeriode(
    isset($data['tglMulai']) ? $data['tglMulai'] : null,
    isset($data['tglSelesai']) ? $data['tglSelesai'] : null
);
