<?php

require_once dirname(__DIR__, 2) . '/bootstrap.php';
$context = tugasContext(['instansi']);
$context['controller']->pilihMahasiswa(isset($_GET['idMahasiswa']) ? $_GET['idMahasiswa'] : null);
