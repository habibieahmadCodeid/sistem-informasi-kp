<?php

require_once dirname(__DIR__, 2) . '/bootstrap.php';
$context = bimbinganContext();
$context['controller']->tampilDaftarMahasiswa($context['idPembimbing']);
