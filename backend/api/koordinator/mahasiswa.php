<?php

require_once dirname(__DIR__, 2) . '/helpers/KoordinatorApi.php';
KoordinatorApi::requireMethod(['GET']);
KoordinatorApi::controller()->tampilMahasiswa();