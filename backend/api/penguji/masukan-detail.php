<?php

require_once dirname(__DIR__, 2) . '/bootstrap.php';
$context = pengujiContext();
$context['controller']->tampilDetailMasukan(isset($_GET['idMahasiswa']) ? $_GET['idMahasiswa'] : null);