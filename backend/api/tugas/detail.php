<?php

require_once dirname(__DIR__, 2) . '/bootstrap.php';
$context = tugasContext(['pembimbing']);
$context['controller']->tampilDetailTugas(isset($_GET['idTugas']) ? $_GET['idTugas'] : null);
