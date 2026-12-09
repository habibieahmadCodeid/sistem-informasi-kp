<?php

require_once dirname(__DIR__, 2) . '/bootstrap.php';
$context = pengujiContext();
$context['controller']->validasiPenilaian(pelaksanaanKPRequestBody());