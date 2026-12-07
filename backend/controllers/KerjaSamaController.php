<?php

class KerjaSamaController
{
    private $idInstansi;
    private $kerjaSama;

    public function __construct(PDO $db, $idInstansi)
    {
        $this->idInstansi = (int) $idInstansi;
        $this->kerjaSama = new KerjaSama($db);
    }

    public function tampilDaftarKerjaSama($idInstansi)
    {
        try {
            $daftar = $this->kerjaSama->getDaftar($idInstansi);
            Response::json(true, 'Daftar kerja sama berhasil diambil.', $daftar, 200);
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal mengambil daftar kerja sama.', null, 500);
        }
    }

    public function pilihKerjaSama($idKerjaSama)
    {
        if (!$this->isPositiveInteger($idKerjaSama)) {
            Response::json(false, 'Belum terdapat data kerja sama.', null, 404);
        }

        try {
            $detail = $this->kerjaSama->getDetail($idKerjaSama);
            if ($detail === null || $detail['idInstansi'] !== $this->idInstansi) {
                Response::json(false, 'Belum terdapat data kerja sama.', null, 404);
            }

            Response::json(true, 'Detail kerja sama berhasil diambil.', $detail, 200);
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal mengambil detail kerja sama.', null, 500);
        }
    }

    public function validasiKerjaSama($dataKerjaSama)
    {
        $errors = $this->validateData($dataKerjaSama);
        if ($errors) {
            Response::json(false, 'Lengkapi data kerja sama.', null, 422, $errors);
        }

        Response::json(true, 'Data kerja sama valid.', ['valid' => true], 200);
    }

    public function simpanKerjaSama($dataKerjaSama)
    {
        $dataKerjaSama = is_array($dataKerjaSama) ? $dataKerjaSama : [];
        $idKerjaSama = array_key_exists('idKerjaSama', $dataKerjaSama) ? $dataKerjaSama['idKerjaSama'] : null;
        $errors = $this->validateData($dataKerjaSama);
        if ($idKerjaSama !== null && !$this->isPositiveInteger($idKerjaSama)) {
            $errors['idKerjaSama'] = 'ID kerja sama tidak valid.';
        }
        if ($errors) {
            Response::json(false, 'Lengkapi data kerja sama.', null, 422, $errors);
        }

        $isUpdate = $idKerjaSama !== null;
        try {
            if ($isUpdate) {
                $existing = $this->kerjaSama->getDetail($idKerjaSama);
                if ($existing === null || $existing['idInstansi'] !== $this->idInstansi) {
                    Response::json(false, 'Belum terdapat data kerja sama.', null, 404);
                }
                $dataKerjaSama['idKerjaSama'] = (int) $idKerjaSama;
            }

            $dataKerjaSama['idInstansi'] = $this->idInstansi;
            if (!$this->kerjaSama->simpan($dataKerjaSama)) {
                Response::json(false, 'Kerja sama gagal disimpan.', null, 500);
            }

            Response::json(true, 'Kerja sama berhasil disimpan.', null, $isUpdate ? 200 : 201);
        } catch (Throwable $exception) {
            Response::json(false, 'Kerja sama gagal disimpan.', null, 500);
        }
    }

    private function validateData($dataKerjaSama)
    {
        $dataKerjaSama = is_array($dataKerjaSama) ? $dataKerjaSama : [];
        $errors = [];
        $namaPerguruanTinggi = isset($dataKerjaSama['namaPerguruanTinggi']) ? $dataKerjaSama['namaPerguruanTinggi'] : null;
        $nomorPerjanjian = isset($dataKerjaSama['nomorPerjanjian']) ? $dataKerjaSama['nomorPerjanjian'] : null;
        $tglMulai = isset($dataKerjaSama['tglMulai']) ? $dataKerjaSama['tglMulai'] : null;
        $tglBerakhir = isset($dataKerjaSama['tglBerakhir']) ? $dataKerjaSama['tglBerakhir'] : null;
        $keterangan = isset($dataKerjaSama['keterangan']) ? $dataKerjaSama['keterangan'] : null;

        if (!is_string($namaPerguruanTinggi) || trim($namaPerguruanTinggi) === '') {
            $errors['namaPerguruanTinggi'] = 'Nama perguruan tinggi wajib diisi.';
        }
        if (!is_string($nomorPerjanjian) || trim($nomorPerjanjian) === '') {
            $errors['nomorPerjanjian'] = 'Nomor perjanjian wajib diisi.';
        }
        if ($tglMulai === null || $tglMulai === '') {
            $errors['tglMulai'] = 'Tanggal mulai wajib diisi dengan format YYYY-MM-DD.';
        } elseif (!$this->kerjaSama->validasiTanggal($tglMulai)) {
            $errors['tglMulai'] = 'Tanggal mulai harus valid dan berformat YYYY-MM-DD.';
        }
        if ($tglBerakhir === null || $tglBerakhir === '') {
            $errors['tglBerakhir'] = 'Tanggal berakhir wajib diisi dengan format YYYY-MM-DD.';
        } elseif (!$this->kerjaSama->validasiTanggal($tglBerakhir)) {
            $errors['tglBerakhir'] = 'Tanggal berakhir harus valid dan berformat YYYY-MM-DD.';
        } elseif ($this->kerjaSama->validasiTanggal($tglMulai) && $tglBerakhir < $tglMulai) {
            $errors['tglBerakhir'] = 'Tanggal berakhir tidak boleh sebelum tanggal mulai.';
        }
        if ($keterangan !== null && !is_string($keterangan)) {
            $errors['keterangan'] = 'Keterangan harus berupa teks.';
        }

        if (!$errors && !$this->kerjaSama->validasi($dataKerjaSama)) {
            $errors['dataKerjaSama'] = 'Informasi kerja sama tidak valid.';
        }

        return $errors;
    }

    private function isPositiveInteger($value)
    {
        return filter_var($value, FILTER_VALIDATE_INT) !== false && (int) $value > 0;
    }
}
