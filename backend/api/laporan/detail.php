<?php

require_once dirname(__DIR__, 2) . '/bootstrap.php';
$context = laporanContext();
$context['controller']->tampilDetailLaporan(isset($_GET['idLaporan']) ? $_GET['idLaporan'] : null);
