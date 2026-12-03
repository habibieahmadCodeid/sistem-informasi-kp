<?php

require_once dirname(__DIR__, 2) . '/bootstrap.php';
$context = pelaksanaanKPContext();
$context['controller']->pilihPembimbing(isset($_GET['idPembimbing']) ? $_GET['idPembimbing'] : null);
