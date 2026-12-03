<?php

require_once dirname(__DIR__, 2) . '/bootstrap.php';
$context = pelaksanaanKPContext();
$context['controller']->pilihMahasiswa(isset($_GET['idMahasiswa']) ? $_GET['idMahasiswa'] : null);
