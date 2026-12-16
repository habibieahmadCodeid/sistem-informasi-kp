<?php

require_once __DIR__ . '/helpers/Response.php';
require_once __DIR__ . '/helpers/Request.php';
require_once __DIR__ . '/helpers/Token.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Mahasiswa.php';
require_once __DIR__ . '/models/PembimbingKerja.php';
require_once __DIR__ . '/models/PelaksanaanKP.php';
require_once __DIR__ . '/models/CatatanBimbingan.php';
require_once __DIR__ . '/models/Tugas.php';
require_once __DIR__ . '/models/PerkembanganTugas.php';
require_once __DIR__ . '/models/LaporanHarian.php';
require_once __DIR__ . '/models/Penilaian.php';
require_once __DIR__ . '/models/KerjaSama.php';
require_once __DIR__ . '/models/DosenPenguji.php';
require_once __DIR__ . '/models/DosenPenguji.php';
require_once __DIR__ . '/models/LaporanKP.php';
require_once __DIR__ . '/models/PenilaianPenguji.php';
require_once __DIR__ . '/models/MasukanPenguji.php';
require_once __DIR__ . '/models/KunjunganInstansi.php';
require_once __DIR__ . '/controllers/PelaksanaanKPController.php';
require_once __DIR__ . '/controllers/BimbinganController.php';
require_once __DIR__ . '/controllers/TugasController.php';
require_once __DIR__ . '/controllers/LaporanController.php';
require_once __DIR__ . '/controllers/PenilaianController.php';
require_once __DIR__ . '/controllers/KerjaSamaController.php';
require_once __DIR__ . '/controllers/PengujiController.php';
require_once __DIR__ . '/controllers/KunjunganController.php';
/** Autentikasi untuk endpoint yang menentukan satu atau beberapa peran. */
function identityContext($allowedRoles)
{
    $identity = Token::requireIdentity($allowedRoles);
    return [
        'identity' => $identity,
        'role' => Token::role($identity),
        'idPengguna' => Token::idPengguna($identity),
    ];
}

function pelaksanaanKPContext()
{
    $auth = identityContext(['instansi']);
    $identity = $auth['identity'];

    try {
        $controller = new PelaksanaanKPController(Database::connect(), $identity['idInstansi']);
    } catch (Throwable $exception) {
        Response::json(false, 'Koneksi database gagal.', null, 500);
    }

    return [
        'controller' => $controller,
        'identity' => $identity,
        'role' => $auth['role'],
        'idPengguna' => $auth['idPengguna'],
    ];
}

function bimbinganContext()
{
    $auth = identityContext(['pembimbing']);

    try {
        $controller = new BimbinganController(Database::connect(), $auth['idPengguna']);
    } catch (Throwable $exception) {
        Response::json(false, 'Koneksi database gagal.', null, 500);
    }

    return [
        'controller' => $controller,
        'identity' => $auth['identity'],
        'idPembimbing' => $auth['idPengguna'],
    ];
}

function tugasContext($allowedRoles)
{
    $auth = identityContext($allowedRoles);

    try {
        $controller = new TugasController(Database::connect(), $auth['role'], $auth['idPengguna']);
    } catch (Throwable $exception) {
        Response::json(false, 'Koneksi database gagal.', null, 500);
    }

    return [
        'controller' => $controller,
        'identity' => $auth['identity'],
        'role' => $auth['role'],
        'idPengguna' => $auth['idPengguna'],
    ];
}

function laporanContext()
{
    $auth = identityContext(['pembimbing']);

    try {
        $controller = new LaporanController(Database::connect(), $auth['idPengguna']);
    } catch (Throwable $exception) {
        Response::json(false, 'Koneksi database gagal.', null, 500);
    }

    return [
        'controller' => $controller,
        'identity' => $auth['identity'],
        'idPembimbing' => $auth['idPengguna'],
    ];
}

function penilaianContext()
{
    $auth = identityContext(['pembimbing', 'instansi']);

    try {
        $controller = new PenilaianController(Database::connect(), $auth['role'], $auth['idPengguna']);
    } catch (Throwable $exception) {
        Response::json(false, 'Koneksi database gagal.', null, 500);
    }

    return [
        'controller' => $controller,
        'identity' => $auth['identity'],
        'role' => $auth['role'],
        'idPengguna' => $auth['idPengguna'],
    ];
}

function kerjaSamaContext()
{
    $auth = identityContext(['instansi']);

    try {
        $controller = new KerjaSamaController(Database::connect(), $auth['idPengguna']);
    } catch (Throwable $exception) {
        Response::json(false, 'Koneksi database gagal.', null, 500);
    }

    return [
        'controller' => $controller,
        'identity' => $auth['identity'],
        'idInstansi' => $auth['idPengguna'],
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

function pengujiContext()
{
    $auth = identityContext(['penguji']);

    try {
        $controller = new PengujiController(Database::connect(), $auth['idPengguna']);
    } catch (Throwable $exception) {
        Response::json(false, 'Koneksi database gagal.', null, 500);
    }

    return [
        'controller' => $controller,
        'identity' => $auth['identity'],
        'idPenguji' => $auth['idPengguna'],
    ];
}

function kunjunganContext()
{
    $auth = identityContext(['pembimbing']);

    try {
        $controller = new KunjunganController(Database::connect(), $auth['idPengguna']);
    } catch (Throwable $exception) {
        Response::json(false, 'Koneksi database gagal.', null, 500);
    }

    return [
        'controller' => $controller,
        'identity' => $auth['identity'],
        'idPembimbing' => $auth['idPengguna'],
    ];
}