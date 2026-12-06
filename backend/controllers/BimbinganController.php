<?php

class BimbinganController
{
    private $idPembimbing;
    private $mahasiswa;
    private $catatanBimbingan;

    public function __construct(PDO $db, $idPembimbing)
    {
        $this->idPembimbing = (int) $idPembimbing;
        $this->mahasiswa = new Mahasiswa($db);
        $this->catatanBimbingan = new CatatanBimbingan($db);
    }

    public function tampilDaftarMahasiswa($idPembimbing)
    {
        try {
            $daftar = $this->mahasiswa->getDaftarByPembimbing($idPembimbing);
            Response::json(true, 'Daftar mahasiswa berhasil diambil.', $daftar, 200);
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal mengambil daftar mahasiswa.', null, 500);
        }
    }

    public function pilihMahasiswa($idMahasiswa)
    {
        if (!$this->isPositiveInteger($idMahasiswa)) {
            Response::json(false, 'Mahasiswa belum terdaftar.', null, 404);
        }

        try {
            if (!$this->mahasiswa->terdaftarByPembimbing($idMahasiswa, $this->idPembimbing)) {
                Response::json(false, 'Mahasiswa belum terdaftar.', null, 404);
            }

            $mahasiswa = $this->mahasiswa->cariById($idMahasiswa);
            if ($mahasiswa === null) {
                Response::json(false, 'Mahasiswa belum terdaftar.', null, 404);
            }

            unset($mahasiswa['idInstansi']);
            Response::json(true, 'Data mahasiswa berhasil diambil.', $mahasiswa, 200);
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal mengambil data mahasiswa.', null, 500);
        }
    }

    public function validasiCatatan($dataCatatan)
    {
        $errors = $this->validateCatatan($dataCatatan);
        if ($errors) {
            Response::json(false, 'Perbaiki informasi bimbingan.', null, 422, $errors);
        }

        Response::json(true, 'Catatan bimbingan valid.', ['valid' => true], 200);
    }

    public function simpanCatatan($dataCatatan)
    {
        $errors = $this->validateCatatan($dataCatatan);
        if ($errors) {
            Response::json(false, 'Perbaiki informasi bimbingan.', null, 422, $errors);
        }

        $dataCatatan['idPembimbing'] = $this->idPembimbing;
        try {
            if (!$this->catatanBimbingan->simpan($dataCatatan)) {
                Response::json(false, 'Bimbingan gagal disimpan.', null, 500);
            }

            Response::json(true, 'Bimbingan berhasil disimpan.', null, 201);
        } catch (Throwable $exception) {
            Response::json(false, 'Bimbingan gagal disimpan.', null, 500);
        }
    }

    private function validateCatatan($dataCatatan)
    {
        $errors = [];
        $idMahasiswa = is_array($dataCatatan) && isset($dataCatatan['idMahasiswa'])
            ? $dataCatatan['idMahasiswa']
            : null;
        $tanggal = is_array($dataCatatan) && isset($dataCatatan['tanggal'])
            ? $dataCatatan['tanggal']
            : null;
        $isiCatatan = is_array($dataCatatan) && isset($dataCatatan['isiCatatan'])
            ? $dataCatatan['isiCatatan']
            : null;

        if (!$this->isPositiveInteger($idMahasiswa)) {
            $errors['idMahasiswa'] = 'Mahasiswa wajib dipilih.';
        } else {
            try {
                if (!$this->mahasiswa->terdaftarByPembimbing($idMahasiswa, $this->idPembimbing)) {
                    $errors['idMahasiswa'] = 'Mahasiswa harus merupakan mahasiswa bimbingan Anda.';
                }
            } catch (Throwable $exception) {
                Response::json(false, 'Gagal memvalidasi mahasiswa.', null, 500);
            }
        }

        if ($tanggal === null || $tanggal === '') {
            $errors['tanggal'] = 'Tanggal wajib diisi dengan format YYYY-MM-DD.';
        } elseif (!$this->catatanBimbingan->validasiTanggal($tanggal)) {
            $errors['tanggal'] = 'Tanggal harus valid dan berformat YYYY-MM-DD.';
        }

        if (!is_string($isiCatatan) || trim($isiCatatan) === '') {
            $errors['isiCatatan'] = 'Isi catatan wajib diisi.';
        }

        if (!$errors && !$this->catatanBimbingan->validasi($dataCatatan)) {
            $errors['dataCatatan'] = 'Informasi bimbingan tidak valid.';
        }

        return $errors;
    }

    private function isPositiveInteger($value)
    {
        return filter_var($value, FILTER_VALIDATE_INT) !== false && (int) $value > 0;
    }
}
