<?php

class PengujiController
{
    private $idPenguji;
    private $dosenPenguji;
    private $laporanKP;
    private $penilaian;
    private $masukan;

    public function __construct(PDO $db, $idPenguji)
    {
        $this->idPenguji = (int) $idPenguji;
        $this->dosenPenguji = new DosenPenguji($db, $idPenguji);
        $this->laporanKP = new LaporanKP($db);
        $this->penilaian = new PenilaianPenguji($db);
        $this->masukan = new MasukanPenguji($db);
    }

    // ===================== UC-01 Melihat Laporan KP =====================

    public function tampilDaftarLaporan()
    {
        $this->kirimDaftar(
            ['idMahasiswa', 'nim', 'nama', 'programStudi', 'laporanTersedia', 'judulLaporan', 'tglUnggah'],
            'Daftar laporan KP berhasil diambil.',
            'Belum ada mahasiswa yang akan diuji.',
            'Gagal mengambil daftar laporan KP.'
        );
    }

    public function tampilDetailLaporan($idMahasiswa)
    {
        $mahasiswa = $this->cariMahasiswaAtauHentikan($idMahasiswa);

        try {
            $laporan = $this->laporanKP->getTerbaruByMahasiswa($idMahasiswa);
            $pembimbingKerja = $this->laporanKP->getPembimbingKerja($idMahasiswa);
        } catch (Throwable $exception) {
            Response::json(false, 'Laporan KP gagal ditampilkan.', null, 500);
        }

        $informasi = [];
        if ($laporan === null) {
            $informasi[] = 'Laporan KP belum diunggah.';
        }
        if ($pembimbingKerja === null) {
            $informasi[] = 'Pembimbing kerja belum dapat ditetapkan.';
        }

        Response::json(true, $laporan === null ? 'Laporan KP belum diunggah.' : 'Laporan KP berhasil diambil.', [
            'mahasiswa' => $mahasiswa,
            'laporan' => $laporan,
            'pembimbingKerja' => $pembimbingKerja,
            'informasi' => $informasi,
        ], 200);
    }

    // ===================== UC-02 Melakukan Penilaian KP =====================

    public function tampilDaftarMahasiswaPenilaian()
    {
        $this->kirimDaftar(
            ['idMahasiswa', 'nim', 'nama', 'programStudi', 'tglSidang', 'sudahDinilai'],
            'Daftar mahasiswa berhasil diambil.',
            'Belum ada mahasiswa yang akan dinilai.',
            'Gagal mengambil daftar mahasiswa.'
        );
    }

    /** Formulir penilaian: data mahasiswa + 4 aspek + nilai tersimpan (jika ada). */
    public function pilihMahasiswaPenilaian($idMahasiswa)
    {
        $mahasiswa = $this->cariMahasiswaAtauHentikan($idMahasiswa);

        try {
            Response::json(true, 'Formulir penilaian berhasil diambil.', [
                'mahasiswa' => $mahasiswa,
                'aspek' => $this->penilaian->getDaftarAspek(),
                'nilaiTersimpan' => $this->penilaian->getByMahasiswa($this->idPenguji, $idMahasiswa),
            ], 200);
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal mengambil formulir penilaian.', null, 500);
        }
    }

    public function validasiPenilaian($dataPenilaian)
    {
        $errors = $this->validatePenilaian($dataPenilaian);
        if ($errors) {
            Response::json(false, 'Lengkapi bagian wajib.', null, 422, $errors);
        }

        Response::json(true, 'Penilaian valid.', ['valid' => true], 200);
    }

    public function simpanPenilaian($dataPenilaian)
    {
        $errors = $this->validatePenilaian($dataPenilaian);
        if ($errors) {
            Response::json(false, 'Lengkapi bagian wajib.', null, 422, $errors);
        }

        try {
            $this->penilaian->simpan($this->idPenguji, (int) $dataPenilaian['idMahasiswa'], $dataPenilaian['penilaian']);
        } catch (Throwable $exception) {
            Response::json(false, 'Penilaian belum berhasil disimpan.', null, 500);
        }

        $total = 0;
        foreach ($dataPenilaian['penilaian'] as $item) {
            $total += (int) $item['nilai'];
        }

        Response::json(true, 'Penilaian berhasil disimpan.', [
            'nilaiAkhir' => round($total / count($dataPenilaian['penilaian']), 2),
        ], 201);
    }

    // ===================== UC-03 Memberikan Masukan =====================

    public function tampilDaftarMahasiswaMasukan()
    {
        $this->kirimDaftar(
            ['idMahasiswa', 'nim', 'nama', 'programStudi', 'laporanTersedia', 'jumlahMasukan'],
            'Daftar mahasiswa berhasil diambil.',
            'Belum ada mahasiswa yang akan diuji.',
            'Gagal mengambil daftar mahasiswa.'
        );
    }

    public function tampilDetailMasukan($idMahasiswa)
    {
        $mahasiswa = $this->cariMahasiswaAtauHentikan($idMahasiswa);

        try {
            $laporan = $this->laporanKP->getTerbaruByMahasiswa($idMahasiswa);
            $riwayat = $this->masukan->getRiwayat($this->idPenguji, $idMahasiswa);
        } catch (Throwable $exception) {
            Response::json(false, 'Detail laporan KP gagal diambil.', null, 500);
        }

        Response::json(true, $laporan === null ? 'Laporan KP belum diunggah.' : 'Detail laporan KP berhasil diambil.', [
            'mahasiswa' => $mahasiswa,
            'laporan' => $laporan,
            'riwayatMasukan' => $riwayat,
        ], 200);
    }

    public function validasiMasukan($dataMasukan)
    {
        $errors = $this->validateMasukan($dataMasukan);
        if ($errors) {
            Response::json(false, 'Lengkapi bagian wajib.', null, 422, $errors);
        }

        Response::json(true, 'Masukan valid.', ['valid' => true], 200);
    }

    public function simpanMasukan($dataMasukan)
    {
        $errors = $this->validateMasukan($dataMasukan);
        if ($errors) {
            Response::json(false, 'Lengkapi bagian wajib.', null, 422, $errors);
        }

        try {
            $idMahasiswa = (int) $dataMasukan['idMahasiswa'];
            $laporan = $this->laporanKP->getTerbaruByMahasiswa($idMahasiswa);
            $idMasukan = $this->masukan->simpan(
                $this->idPenguji,
                $idMahasiswa,
                $laporan['idLaporanKp'],
                trim($dataMasukan['isiMasukan'])
            );
        } catch (Throwable $exception) {
            Response::json(false, 'Masukan belum berhasil disimpan.', null, 500);
        }

        Response::json(true, 'Masukan berhasil disimpan.', ['idMasukan' => $idMasukan], 201);
    }

    // ===================== Helper & validasi =====================

    private function kirimDaftar(array $kolom, $pesanBerhasil, $pesanKosong, $pesanGagal)
    {
        try {
            $kunci = array_flip($kolom);
            $daftar = array_map(function ($m) use ($kunci) {
                return array_intersect_key($m, $kunci);
            }, $this->dosenPenguji->getDaftarMahasiswa());
        } catch (Throwable $exception) {
            Response::json(false, $pesanGagal, null, 500);
        }

        Response::json(true, $daftar ? $pesanBerhasil : $pesanKosong, $daftar, 200);
    }

    private function cariMahasiswaAtauHentikan($idMahasiswa)
    {
        if (!$this->isPositiveInteger($idMahasiswa)) {
            Response::json(false, 'Mahasiswa tidak tersedia.', null, 404);
        }

        try {
            $mahasiswa = $this->dosenPenguji->cariMahasiswa($idMahasiswa);
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal mengambil data mahasiswa.', null, 500);
        }

        if ($mahasiswa === null) {
            Response::json(false, 'Mahasiswa tidak tersedia.', null, 404);
        }

        return $mahasiswa;
    }

    private function validatePenilaian($dataPenilaian)
    {
        $errors = [];
        $dataPenilaian = is_array($dataPenilaian) ? $dataPenilaian : [];
        $idMahasiswa = isset($dataPenilaian['idMahasiswa']) ? $dataPenilaian['idMahasiswa'] : null;
        $daftarNilai = isset($dataPenilaian['penilaian']) ? $dataPenilaian['penilaian'] : null;

        if (!$this->isPositiveInteger($idMahasiswa)) {
            $errors['idMahasiswa'] = 'Mahasiswa wajib dipilih.';
        } else {
            try {
                if ($this->dosenPenguji->cariMahasiswa($idMahasiswa) === null) {
                    $errors['idMahasiswa'] = 'Mahasiswa tidak tersedia untuk penguji ini.';
                }
            } catch (Throwable $exception) {
                Response::json(false, 'Gagal memvalidasi mahasiswa.', null, 500);
            }
        }

        if (!is_array($daftarNilai)) {
            $errors['penilaian'] = 'Semua aspek penilaian wajib diisi.';
            return $errors;
        }

        $aspekDitemukan = [];
        foreach ($daftarNilai as $index => $item) {
            if (!is_array($item)) {
                $errors['penilaian.' . $index] = 'Data aspek penilaian tidak valid.';
                continue;
            }

            $aspek = isset($item['aspekNilai']) && is_string($item['aspekNilai']) ? $item['aspekNilai'] : null;
            if ($aspek === null || !in_array($aspek, PenilaianPenguji::ASPEK_PENILAIAN, true)) {
                $errors['penilaian.' . $index . '.aspekNilai'] = 'Aspek penilaian tidak dikenal.';
                continue;
            }
            if (isset($aspekDitemukan[$aspek])) {
                $errors['penilaian.' . $index . '.aspekNilai'] = 'Aspek penilaian tidak boleh berulang.';
            }
            $aspekDitemukan[$aspek] = true;

            if (!array_key_exists('nilai', $item) || filter_var($item['nilai'], FILTER_VALIDATE_INT) === false) {
                $errors['penilaian.' . $index . '.nilai'] = 'Nilai harus berupa bilangan bulat.';
            } elseif ((int) $item['nilai'] < PenilaianPenguji::NILAI_MINIMUM
                || (int) $item['nilai'] > PenilaianPenguji::NILAI_MAKSIMUM) {
                $errors['penilaian.' . $index . '.nilai'] = 'Nilai harus berada pada rentang '
                    . PenilaianPenguji::NILAI_MINIMUM . ' sampai ' . PenilaianPenguji::NILAI_MAKSIMUM . '.';
            }
        }

        foreach (PenilaianPenguji::ASPEK_PENILAIAN as $aspek) {
            if (!isset($aspekDitemukan[$aspek])) {
                $errors['penilaian.' . $aspek] = 'Aspek wajib diisi.';
            }
        }

        return $errors;
    }

    private function validateMasukan($dataMasukan)
    {
        $errors = [];
        $dataMasukan = is_array($dataMasukan) ? $dataMasukan : [];
        $idMahasiswa = isset($dataMasukan['idMahasiswa']) ? $dataMasukan['idMahasiswa'] : null;
        $isi = isset($dataMasukan['isiMasukan']) && is_string($dataMasukan['isiMasukan'])
            ? trim($dataMasukan['isiMasukan'])
            : '';

        if (!$this->isPositiveInteger($idMahasiswa)) {
            $errors['idMahasiswa'] = 'Mahasiswa wajib dipilih.';
        } else {
            try {
                if ($this->dosenPenguji->cariMahasiswa($idMahasiswa) === null) {
                    $errors['idMahasiswa'] = 'Mahasiswa tidak tersedia untuk penguji ini.';
                } elseif ($this->laporanKP->getTerbaruByMahasiswa($idMahasiswa) === null) {
                    $errors['laporan'] = 'Laporan KP mahasiswa belum diunggah.';
                }
            } catch (Throwable $exception) {
                Response::json(false, 'Gagal memvalidasi masukan.', null, 500);
            }
        }

        $panjang = function_exists('mb_strlen') ? mb_strlen($isi, 'UTF-8') : strlen($isi);
        if ($isi === '') {
            $errors['isiMasukan'] = 'Masukan wajib diisi.';
        } elseif ($panjang > MasukanPenguji::PANJANG_MAKSIMUM) {
            $errors['isiMasukan'] = 'Masukan maksimal ' . MasukanPenguji::PANJANG_MAKSIMUM . ' karakter.';
        }

        return $errors;
    }

    private function isPositiveInteger($value)
    {
        return filter_var($value, FILTER_VALIDATE_INT) !== false && (int) $value > 0;
    }
}