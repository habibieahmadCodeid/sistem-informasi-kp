<?php

class TugasController
{
    private $role;
    private $idPengguna;
    private $mahasiswa;
    private $tugas;
    private $perkembanganTugas;

    public function __construct(PDO $db, $role, $idPengguna)
    {
        $this->role = $role;
        $this->idPengguna = (int) $idPengguna;
        $this->mahasiswa = new Mahasiswa($db);
        $this->tugas = new Tugas($db);
        $this->perkembanganTugas = new PerkembanganTugas($db);
    }

    public function tampilDaftarMahasiswa($idInstansi)
    {
        try {
            $daftar = $this->mahasiswa->getDaftarByInstansi($idInstansi);
            Response::json(true, 'Daftar mahasiswa berhasil diambil.', $daftar, 200);
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal mengambil daftar mahasiswa.', null, 500);
        }
    }

    public function pilihMahasiswa($idMahasiswa)
    {
        if (!$this->isPositiveInteger($idMahasiswa)) {
            Response::json(false, 'Data mahasiswa tidak tersedia.', null, 404);
        }

        try {
            $mahasiswa = $this->mahasiswa->cariById($idMahasiswa);
            if ($mahasiswa === null || $mahasiswa['idInstansi'] !== $this->idPengguna) {
                Response::json(false, 'Data mahasiswa tidak tersedia.', null, 404);
            }

            Response::json(true, 'Data mahasiswa berhasil diambil.', $mahasiswa, 200);
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal mengambil data mahasiswa.', null, 500);
        }
    }

    public function validasiTugas($dataTugas)
    {
        $errors = $this->validateTugas($dataTugas);
        if ($errors) {
            Response::json(false, 'Lengkapi data tugas.', null, 422, $errors);
        }

        Response::json(true, 'Data tugas valid.', ['valid' => true], 200);
    }

    public function simpanTugas($dataTugas)
    {
        $errors = $this->validateTugas($dataTugas);
        if ($errors) {
            Response::json(false, 'Lengkapi data tugas.', null, 422, $errors);
        }

        $dataTugas['idInstansi'] = $this->idPengguna;
        try {
            if (!$this->tugas->simpan($dataTugas)) {
                Response::json(false, 'Tugas gagal disimpan.', null, 500);
            }

            Response::json(true, 'Tugas berhasil disimpan.', null, 201);
        } catch (Throwable $exception) {
            Response::json(false, 'Tugas gagal disimpan.', null, 500);
        }
    }

    public function tampilDaftarTugas($idPembimbing)
    {
        try {
            $daftar = $this->tugas->getDaftarByPembimbing($idPembimbing);
            $pesan = count($daftar) > 0 ? 'Daftar tugas berhasil diambil.' : 'Belum terdapat tugas mahasiswa';
            Response::json(true, $pesan, $daftar, 200);
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal mengambil daftar tugas.', null, 500);
        }
    }

    public function tampilDetailTugas($idTugas)
    {
        if (!$this->isPositiveInteger($idTugas)) {
            Response::json(false, 'Tugas tidak tersedia.', null, 404);
        }

        try {
            $tugas = $this->tugas->getDetail($idTugas);
            if ($tugas === null || !$this->mahasiswa->terdaftarByPembimbing($tugas['idMahasiswa'], $this->idPengguna)) {
                Response::json(false, 'Tugas tidak tersedia.', null, 404);
            }

            $perkembangan = $this->perkembanganTugas->getByTugas($idTugas);
            $pesan = count($perkembangan) > 0 ? 'Detail tugas berhasil diambil.' : 'Belum ada perkembangan tugas';
            Response::json(true, $pesan, [
                'tugas' => $tugas,
                'perkembangan' => $perkembangan,
            ], 200);
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal mengambil detail tugas.', null, 500);
        }
    }

    private function validateTugas($dataTugas)
    {
        $errors = [];
        $dataTugas = is_array($dataTugas) ? $dataTugas : [];
        $idMahasiswa = isset($dataTugas['idMahasiswa']) ? $dataTugas['idMahasiswa'] : null;
        $judulTugas = isset($dataTugas['judulTugas']) ? $dataTugas['judulTugas'] : null;
        $tglDiberikan = isset($dataTugas['tglDiberikan']) ? $dataTugas['tglDiberikan'] : null;
        $tenggat = isset($dataTugas['tenggat']) ? $dataTugas['tenggat'] : null;

        if (!$this->isPositiveInteger($idMahasiswa)) {
            $errors['idMahasiswa'] = 'Mahasiswa wajib dipilih.';
        } else {
            try {
                $mahasiswa = $this->mahasiswa->cariById($idMahasiswa);
                if ($mahasiswa === null || $mahasiswa['idInstansi'] !== $this->idPengguna) {
                    $errors['idMahasiswa'] = 'Data mahasiswa tidak tersedia untuk instansi ini.';
                }
            } catch (Throwable $exception) {
                Response::json(false, 'Gagal memvalidasi mahasiswa.', null, 500);
            }
        }

        if (!is_string($judulTugas) || trim($judulTugas) === '') {
            $errors['judulTugas'] = 'Judul tugas wajib diisi.';
        }

        if ($tglDiberikan === null || $tglDiberikan === '') {
            $errors['tglDiberikan'] = 'Tanggal diberikan wajib diisi dengan format YYYY-MM-DD.';
        } elseif (!$this->tugas->validasiTanggal($tglDiberikan)) {
            $errors['tglDiberikan'] = 'Tanggal diberikan harus valid dan berformat YYYY-MM-DD.';
        }

        if ($tenggat !== null && $tenggat !== '') {
            if (!$this->tugas->validasiTanggal($tenggat)) {
                $errors['tenggat'] = 'Tenggat harus valid dan berformat YYYY-MM-DD.';
            } elseif ($this->tugas->validasiTanggal($tglDiberikan) && $tenggat < $tglDiberikan) {
                $errors['tenggat'] = 'Tenggat tidak boleh sebelum tanggal diberikan.';
            }
        }

        if (!$errors && !$this->tugas->validasi($dataTugas)) {
            $errors['dataTugas'] = 'Informasi tugas tidak valid.';
        }

        return $errors;
    }

    private function isPositiveInteger($value)
    {
        return filter_var($value, FILTER_VALIDATE_INT) !== false && (int) $value > 0;
    }
}
