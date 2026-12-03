<?php

require_once dirname(__DIR__, 2) . '/bootstrap.php';
$context = pelaksanaanKPContext();
$context['controller']->tampilDaftarMahasiswa($context['identity']['idInstansi']);
