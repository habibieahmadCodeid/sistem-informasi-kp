<?php

class PelaksanaanKPController
{
    private $idInstansi;
    private $mahasiswa;
    private $pembimbingKerja;
    private $pelaksanaanKP;

    public function __construct(PDO $db, $idInstansi)
    {
        $this->idInstansi = (int) $idInstansi;
        $this->mahasiswa = new Mahasiswa($db);
        $this->pembimbingKerja = new PembimbingKerja($db);
        $this->pelaksanaanKP = new PelaksanaanKP($db);
    }

    public function tampilDaftarMahasiswa($idInstansi)
    {
        try {
            $daftar = $this->mahasiswa->getDaftarByInstansi($idInstansi);
            Response::json(true, count($daftar) > 0 ? 'Daftar mahasiswa berhasil diambil.' : 'Belum ada mahasiswa calon peserta KP.', $daftar, 200);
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
            if ($mahasiswa === null || $mahasiswa['idInstansi'] !== $this->idInstansi) {
                Response::json(false, 'Data mahasiswa tidak tersedia.', null, 404);
            }

            Response::json(true, 'Data mahasiswa berhasil diambil.', $mahasiswa, 200);
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal mengambil data mahasiswa.', null, 500);
        }
    }

    public function pilihPembimbing($idPembimbing)
    {
        if (!$this->isPositiveInteger($idPembimbing)) {
            Response::json(false, 'Pembimbing belum tersedia.', null, 404);
        }

        try {
            $pembimbing = $this->pembimbingKerja->cariById($idPembimbing);
            if ($pembimbing === null || $pembimbing['idInstansi'] !== $this->idInstansi) {
                Response::json(false, 'Pembimbing belum tersedia.', null, 404);
            }

            Response::json(true, 'Data pembimbing kerja berhasil diambil.', $pembimbing, 200);
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal mengambil data pembimbing kerja.', null, 500);
        }
    }

    public function validasiPeriode($tglMulai, $tglSelesai)
    {
        $errors = [];
        if ($tglMulai === null || $tglMulai === '') {
            $errors['tglMulai'] = 'Tanggal mulai wajib diisi dengan format YYYY-MM-DD.';
        }
        if ($tglSelesai === null || $tglSelesai === '') {
            $errors['tglSelesai'] = 'Tanggal selesai wajib diisi dengan format YYYY-MM-DD.';
        }

        if (!$errors && !$this->pelaksanaanKP->validasiPeriode($tglMulai, $tglSelesai)) {
            $errors['tglMulai'] = 'Tanggal harus valid dan berformat YYYY-MM-DD.';
            $errors['tglSelesai'] = 'Tanggal selesai harus sama dengan atau setelah tanggal mulai.';
        }

        if ($errors) {
            $message = ($tglMulai === null || $tglMulai === '' || $tglSelesai === null || $tglSelesai === '')
                ? 'Lengkapi informasi periode.'
                : 'Periode tidak valid.';
            Response::json(false, $message, null, 422, $errors);
        }

        Response::json(true, 'Periode valid.', ['valid' => true], 200);
    }

    public function simpanPengaturan($dataPelaksanaan)
    {
        $errors = [];
        $idMahasiswa = isset($dataPelaksanaan['idMahasiswa']) ? $dataPelaksanaan['idMahasiswa'] : null;
        $idPembimbing = isset($dataPelaksanaan['idPembimbing']) ? $dataPelaksanaan['idPembimbing'] : null;
        $tglMulai = isset($dataPelaksanaan['tglMulai']) ? $dataPelaksanaan['tglMulai'] : null;
        $tglSelesai = isset($dataPelaksanaan['tglSelesai']) ? $dataPelaksanaan['tglSelesai'] : null;

        if (!$this->isPositiveInteger($idMahasiswa)) {
            $errors['idMahasiswa'] = 'Mahasiswa wajib dipilih.';
        }
        if (!$this->isPositiveInteger($idPembimbing)) {
            $errors['idPembimbing'] = 'Pembimbing kerja wajib dipilih.';
        }
        if ($tglMulai === null || $tglMulai === '' || $tglSelesai === null || $tglSelesai === '') {
            if ($tglMulai === null || $tglMulai === '') {
                $errors['tglMulai'] = 'Tanggal mulai wajib diisi dengan format YYYY-MM-DD.';
            }
            if ($tglSelesai === null || $tglSelesai === '') {
                $errors['tglSelesai'] = 'Tanggal selesai wajib diisi dengan format YYYY-MM-DD.';
            }
        } elseif (!$this->pelaksanaanKP->validasiPeriode($tglMulai, $tglSelesai)) {
            $errors['tglMulai'] = 'Tanggal harus valid dan berformat YYYY-MM-DD.';
            $errors['tglSelesai'] = 'Tanggal selesai harus sama dengan atau setelah tanggal mulai.';
        }

        if ($errors) {
            $message = isset($errors['tglMulai']) || isset($errors['tglSelesai'])
                ? 'Lengkapi informasi periode atau perbaiki tanggal yang tidak valid.'
                : 'Lengkapi informasi pengaturan KP.';
            Response::json(false, $message, null, 422, $errors);
        }

        try {
            $mahasiswa = $this->mahasiswa->cariById($idMahasiswa);
            if ($mahasiswa === null || $mahasiswa['idInstansi'] !== $this->idInstansi) {
                Response::json(false, 'Data mahasiswa tidak tersedia.', null, 404);
            }

            $pembimbing = $this->pembimbingKerja->cariById($idPembimbing);
            if ($pembimbing === null || $pembimbing['idInstansi'] !== $this->idInstansi) {
                Response::json(false, 'Pembimbing belum tersedia.', null, 404);
            }

            $saved = $this->pelaksanaanKP->simpan([
                'idMahasiswa' => (int) $idMahasiswa,
                'idPembimbing' => (int) $idPembimbing,
                'tglMulai' => $tglMulai,
                'tglSelesai' => $tglSelesai,
            ]);

            if (!$saved) {
                Response::json(false, 'Pengaturan KP gagal disimpan.', null, 500);
            }

            Response::json(true, 'Pengaturan KP berhasil disimpan.', ['tersimpan' => true], 201);
        } catch (Throwable $exception) {
            Response::json(false, 'Pengaturan KP gagal disimpan.', null, 500);
        }
    }

    private function isPositiveInteger($value)
    {
        return filter_var($value, FILTER_VALIDATE_INT) !== false && (int) $value > 0;
    }

}
