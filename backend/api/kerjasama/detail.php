<?php

require_once dirname(__DIR__, 2) . '/bootstrap.php';
$context = kerjaSamaContext();
$context['controller']->pilihKerjaSama(isset($_GET['idKerjaSama']) ? $_GET['idKerjaSama'] : null);
