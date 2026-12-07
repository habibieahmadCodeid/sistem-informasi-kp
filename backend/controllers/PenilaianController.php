<?php

class PenilaianController
{
    private $db;
    private $jenisPenilai;
    private $idPenilai;
    private $mahasiswa;
    private $penilaian;

    public function __construct(PDO $db, $jenisPenilai, $idPenilai)
    {
        $this->db = $db;
        $this->jenisPenilai = $jenisPenilai;
        $this->idPenilai = (int) $idPenilai;
        $this->mahasiswa = new Mahasiswa($db, null, $jenisPenilai);
        $this->penilaian = new Penilaian($db);
    }

    public function tampilDaftarMahasiswa($idPenilai)
    {
        try {
            $daftar = $this->mahasiswa->getDaftarPeserta($idPenilai);
            Response::json(true, 'Daftar mahasiswa berhasil diambil.', $daftar, 200);
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal mengambil daftar mahasiswa.', null, 500);
        }
    }

    public function pilihMahasiswa($idMahasiswa)
    {
        if (!$this->isPositiveInteger($idMahasiswa)) {
            Response::json(false, 'Mahasiswa tidak tersedia.', null, 404);
        }

        try {
            $mahasiswa = $this->mahasiswa->cariById($idMahasiswa);
            if (!$this->isMahasiswaYangDapatDinilai($idMahasiswa, $mahasiswa)) {
                Response::json(false, 'Mahasiswa tidak tersedia.', null, 404);
            }

            Response::json(true, 'Data mahasiswa berhasil diambil.', [
                'mahasiswa' => $mahasiswa,
                'aspek' => $this->penilaian->getDaftarAspek(),
            ], 200);
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal mengambil data mahasiswa.', null, 500);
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

        $tanggal = (new DateTime('now', new DateTimeZone('Asia/Jakarta')))->format('Y-m-d');
        try {
            $this->db->beginTransaction();
            foreach ($dataPenilaian['penilaian'] as $item) {
                $baris = [
                    'idMahasiswa' => (int) $dataPenilaian['idMahasiswa'],
                    'jenisPenilai' => $this->jenisPenilai,
                    'idPenilai' => $this->idPenilai,
                    'aspekNilai' => $item['aspekNilai'],
                    'nilai' => (int) $item['nilai'],
                    'tanggal' => $tanggal,
                ];
                if (!$this->penilaian->simpan($baris)) {
                    throw new RuntimeException('Penilaian gagal disimpan.');
                }
            }
            $this->db->commit();

            Response::json(true, 'Penilaian berhasil disimpan.', null, 201);
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            Response::json(false, 'Penilaian gagal disimpan.', null, 500);
        }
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
                $mahasiswa = $this->mahasiswa->cariById($idMahasiswa);
                if (!$this->isMahasiswaYangDapatDinilai($idMahasiswa, $mahasiswa)) {
                    $errors['idMahasiswa'] = 'Mahasiswa tidak tersedia untuk penilai ini.';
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
            if ($aspek === null || !in_array($aspek, Penilaian::ASPEK_PENILAIAN, true)) {
                $errors['penilaian.' . $index . '.aspekNilai'] = 'Aspek penilaian tidak dikenal.';
                continue;
            }
            if (isset($aspekDitemukan[$aspek])) {
                $errors['penilaian.' . $index . '.aspekNilai'] = 'Aspek penilaian tidak boleh berulang.';
            }
            $aspekDitemukan[$aspek] = true;

            if (!array_key_exists('nilai', $item) || filter_var($item['nilai'], FILTER_VALIDATE_INT) === false) {
                $errors['penilaian.' . $index . '.nilai'] = 'Nilai harus berupa bilangan bulat.';
            } elseif ((int) $item['nilai'] < Penilaian::NILAI_MINIMUM
                || (int) $item['nilai'] > Penilaian::NILAI_MAKSIMUM) {
                $errors['penilaian.' . $index . '.nilai'] = 'Nilai harus berada pada rentang '
                    . Penilaian::NILAI_MINIMUM . ' sampai ' . Penilaian::NILAI_MAKSIMUM . '.';
            }
        }

        foreach (Penilaian::ASPEK_PENILAIAN as $aspek) {
            if (!isset($aspekDitemukan[$aspek])) {
                $errors['penilaian.' . $aspek] = 'Aspek wajib diisi.';
            }
        }

        if (!$errors && !$this->penilaian->validasi($dataPenilaian)) {
            $errors['penilaian'] = 'Data penilaian tidak valid.';
        }

        return $errors;
    }

    private function isMahasiswaYangDapatDinilai($idMahasiswa, $mahasiswa)
    {
        if ($mahasiswa === null) {
            return false;
        }

        if ($this->jenisPenilai === 'instansi') {
            return isset($mahasiswa['idInstansi']) && $mahasiswa['idInstansi'] === $this->idPenilai;
        }

        if ($this->jenisPenilai === 'pembimbing') {
            return $this->mahasiswa->terdaftarByPembimbing($idMahasiswa, $this->idPenilai);
        }

        return false;
    }

    private function isPositiveInteger($value)
    {
        return filter_var($value, FILTER_VALIDATE_INT) !== false && (int) $value > 0;
    }
}
