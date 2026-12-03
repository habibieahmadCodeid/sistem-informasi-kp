<?php

require_once __DIR__ . '/helpers/Response.php';
require_once __DIR__ . '/helpers/Request.php';
require_once __DIR__ . '/helpers/Token.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Mahasiswa.php';
require_once __DIR__ . '/models/PembimbingKerja.php';
require_once __DIR__ . '/models/PelaksanaanKP.php';
require_once __DIR__ . '/controllers/PelaksanaanKPController.php';

function pelaksanaanKPContext()
{
    $identity = Token::requireIdentity('instansi');

    try {
        $controller = new PelaksanaanKPController(Database::connect(), $identity['idInstansi']);
    } catch (Throwable $exception) {
        Response::json(false, 'Koneksi database gagal.', null, 500);
    }

    return [
        'controller' => $controller,
        'identity' => $identity,
    ];
}

function pelaksanaanKPRequestBody()
{
    try {
        return Request::json();
    } catch (InvalidArgumentException $exception) {
        Response::json(false, 'Body request harus berupa JSON yang valid.', null, 422, [
            'request' => $exception->getMessage(),
        ]);
    }
}
