<?php

require_once dirname(__DIR__, 2) . '/bootstrap.php';
$context = kunjunganContext();
$context['controller']->tampilTempatKP(isset($_GET['idMahasiswa']) ? $_GET['idMahasiswa'] : null);