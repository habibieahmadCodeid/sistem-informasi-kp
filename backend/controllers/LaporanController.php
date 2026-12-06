<?php

class LaporanController
{
    private $db;
    private $idPembimbing;
    private $laporanHarian;
    private $mahasiswa;

    public function __construct(PDO $db, $idPembimbing)
    {
        $this->db = $db;
        $this->idPembimbing = (int) $idPembimbing;
        $this->laporanHarian = new LaporanHarian($db);
        $this->mahasiswa = new Mahasiswa($db);
    }

    public function tampilDaftarLaporan($idPembimbing)
    {
        try {
            $daftar = $this->laporanHarian->getDaftarByPembimbing($idPembimbing);
            $pesan = count($daftar) > 0 ? 'Daftar laporan berhasil diambil.' : 'Belum ada laporan mahasiswa';
            Response::json(true, $pesan, $daftar, 200);
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal mengambil daftar laporan.', null, 500);
        }
    }

    public function tampilDetailLaporan($idLaporan)
    {
        if (!$this->isPositiveInteger($idLaporan)) {
            Response::json(false, 'Laporan tidak tersedia.', null, 404);
        }

        try {
            $laporan = $this->laporanHarian->getDetail($idLaporan);
            if ($laporan === null || !$this->mahasiswa->terdaftarByPembimbing($laporan['idMahasiswa'], $this->idPembimbing)) {
                Response::json(false, 'Laporan tidak tersedia.', null, 404);
            }

            Response::json(true, 'Detail laporan berhasil diambil.', $laporan, 200);
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal mengambil detail laporan.', null, 500);
        }
    }

    public function validasiPersetujuan($idLaporan, $status)
    {
        $errors = $this->validatePersetujuanFields($idLaporan, $status);
        if ($errors) {
            Response::json(false, 'Persetujuan laporan tidak valid.', null, 422, $errors);
        }

        try {
            $laporan = $this->laporanHarian->getDetail($idLaporan);
            if ($laporan === null || !$this->mahasiswa->terdaftarByPembimbing($laporan['idMahasiswa'], $this->idPembimbing)) {
                Response::json(false, 'Laporan tidak tersedia.', null, 404);
            }
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal memvalidasi laporan.', null, 500);
        }

        Response::json(true, 'Persetujuan laporan valid.', ['valid' => true], 200);
    }

    public function simpanVerifikasi($idLaporan, $status, $catatan)
    {
        $errors = $this->validatePersetujuanFields($idLaporan, $status);
        if ($status === LaporanHarian::STATUS_PERLU_PERBAIKAN
            && (!is_string($catatan) || trim($catatan) === '')) {
            $errors['catatan'] = 'Catatan wajib diisi bila laporan perlu diperbaiki.';
        }
        if ($errors) {
            Response::json(false, 'Persetujuan laporan tidak valid.', null, 422, $errors);
        }

        try {
            $this->db->beginTransaction();

            $laporan = $this->laporanHarian->getDetail($idLaporan);
            if ($laporan === null || !$this->mahasiswa->terdaftarByPembimbing($laporan['idMahasiswa'], $this->idPembimbing)) {
                $this->db->rollBack();
                Response::json(false, 'Laporan tidak tersedia.', null, 404);
            }

            $catatanVerifikasi = $status === LaporanHarian::STATUS_PERLU_PERBAIKAN ? trim($catatan) : null;
            if (!$this->laporanHarian->updateStatus($idLaporan, $status, $catatanVerifikasi)) {
                $this->db->rollBack();
                Response::json(false, 'Verifikasi gagal disimpan.', null, 500);
            }

            if ($status === LaporanHarian::STATUS_PERLU_PERBAIKAN) {
                $mahasiswa = new Mahasiswa($this->db, $laporan['idMahasiswa']);
                $pesanPerbaikan = 'Laporan harian Anda perlu diperbaiki. Silakan periksa catatan verifikasi.';
                if (!$mahasiswa->terimaNotifikasi($pesanPerbaikan)) {
                    $this->db->rollBack();
                    Response::json(false, 'Verifikasi gagal disimpan.', null, 500);
                }
            }

            $this->db->commit();
            $pesan = $status === LaporanHarian::STATUS_DISETUJUI
                ? 'Laporan berhasil diverifikasi'
                : 'Status perbaikan tersimpan';
            Response::json(true, $pesan, null, 200);
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            Response::json(false, 'Verifikasi gagal disimpan.', null, 500);
        }
    }

    private function validatePersetujuanFields($idLaporan, $status)
    {
        $errors = [];
        if (!$this->isPositiveInteger($idLaporan)) {
            $errors['idLaporan'] = 'Laporan wajib dipilih.';
        }
        if (!$this->laporanHarian->validasiPersetujuan($status)) {
            $errors['status'] = 'Status harus Disetujui atau Perlu Perbaikan.';
        }

        return $errors;
    }

    private function isPositiveInteger($value)
    {
        return filter_var($value, FILTER_VALIDATE_INT) !== false && (int) $value > 0;
    }
}
