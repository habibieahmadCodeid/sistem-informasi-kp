<?php

class KunjunganController
{
    private $idPembimbing;
    private $mahasiswa;
    private $kunjungan;

    public function __construct(PDO $db, $idPembimbing)
    {
        $this->idPembimbing = (int) $idPembimbing;
        $this->mahasiswa = new Mahasiswa($db);
        $this->kunjungan = new KunjunganInstansi($db);
    }

    public function tampilTempatKP($idMahasiswa)
    {
        $tempat = $this->ambilTempatKP($idMahasiswa);
        Response::json(true, 'Data tempat pelaksanaan KP berhasil diambil.', $tempat, 200);
    }

    public function validasiKunjungan($data)
    {
        $errors = $this->validateKunjungan($data);
        if ($errors) {
            Response::json(false, 'Data kunjungan harus dilengkapi.', null, 422, $errors);
        }

        Response::json(true, 'Data kunjungan valid.', ['valid' => true], 200);
    }

    public function simpanKunjungan($data)
    {
        $errors = $this->validateKunjungan($data);
        if ($errors) {
            Response::json(false, 'Data kunjungan harus dilengkapi.', null, 422, $errors);
        }

        $tempat = $this->ambilTempatKP($data['idMahasiswa']);

        $data['idPembimbing'] = $this->idPembimbing;
        $data['idInstansi'] = $tempat['idInstansi'];
        try {
            if (!$this->kunjungan->simpan($data)) {
                Response::json(false, 'Data kunjungan gagal disimpan.', null, 500);
            }

            Response::json(true, 'Data kunjungan berhasil disimpan.', null, 201);
        } catch (Throwable $exception) {
            Response::json(false, 'Data kunjungan gagal disimpan.', null, 500);
        }
    }

    // Mengembalikan data tempat KP, atau langsung mengirim pesan gagal.
    private function ambilTempatKP($idMahasiswa)
    {
        if (!$this->isPositiveInteger($idMahasiswa)) {
            Response::json(false, 'Mahasiswa belum terdaftar.', null, 404);
        }

        try {
            if (!$this->mahasiswa->terdaftarByPembimbing($idMahasiswa, $this->idPembimbing)) {
                Response::json(false, 'Mahasiswa belum terdaftar.', null, 404);
            }

            $mahasiswa = $this->mahasiswa->cariById($idMahasiswa);
            $tempat = $mahasiswa === null
                ? null
                : $this->kunjungan->getTempatKP($mahasiswa['idInstansi']);

            if ($tempat === null) {
                Response::json(false, 'Informasi tempat pelaksanaan KP belum tersedia.', null, 404);
            }

            return $tempat;
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal mengambil data tempat KP.', null, 500);
        }
    }

    private function validateKunjungan($data)
    {
        $errors = [];
        $tanggal = is_array($data) && isset($data['tanggal']) ? $data['tanggal'] : null;
        $keterangan = is_array($data) && isset($data['keterangan']) ? $data['keterangan'] : null;
        $idMahasiswa = is_array($data) && isset($data['idMahasiswa']) ? $data['idMahasiswa'] : null;

        if (!$this->isPositiveInteger($idMahasiswa)) {
            $errors['idMahasiswa'] = 'Mahasiswa wajib dipilih.';
        }

        if ($tanggal === null || $tanggal === '') {
            $errors['tanggal'] = 'Tanggal kunjungan wajib diisi dengan format YYYY-MM-DD.';
        } elseif (!$this->kunjungan->validasiTanggal($tanggal)) {
            $errors['tanggal'] = 'Tanggal harus valid dan berformat YYYY-MM-DD.';
        }

        if (!is_string($keterangan) || trim($keterangan) === '') {
            $errors['keterangan'] = 'Keterangan kunjungan wajib diisi.';
        }

        return $errors;
    }

    private function isPositiveInteger($value)
    {
        return filter_var($value, FILTER_VALIDATE_INT) !== false && (int) $value > 0;
    }
}