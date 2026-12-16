<?php

require_once dirname(__DIR__, 2) . '/bootstrap.php';
$context = kunjunganContext();
$context['controller']->validasiKunjungan(pelaksanaanKPRequestBody());