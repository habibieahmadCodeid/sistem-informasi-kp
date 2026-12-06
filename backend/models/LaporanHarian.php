<?php

class LaporanHarian
{
    const STATUS_MENUNGGU = 'Menunggu';
    const STATUS_DISETUJUI = 'Disetujui';
    const STATUS_PERLU_PERBAIKAN = 'Perlu Perbaikan';

    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getDaftarByPembimbing($idPembimbing)
    {
        $sql = 'SELECT DISTINCT l.id_laporan, l.id_mahasiswa, m.nama, l.tanggal, l.status_verifikasi
                FROM laporan_harian l
                INNER JOIN mahasiswa m ON m.id_mahasiswa = l.id_mahasiswa
                INNER JOIN pelaksanaan_kp pk ON pk.id_mahasiswa = l.id_mahasiswa
                WHERE pk.id_pembimbing = :id_pembimbing
                ORDER BY l.tanggal DESC, l.id_laporan DESC';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_pembimbing', (int) $idPembimbing, PDO::PARAM_INT);
        $statement->execute();

        return array_map(function (array $row) {
            return [
                'idLaporan' => (int) $row['id_laporan'],
                'idMahasiswa' => (int) $row['id_mahasiswa'],
                'nama' => $row['nama'],
                'tanggal' => $row['tanggal'],
                'statusVerifikasi' => $row['status_verifikasi'],
            ];
        }, $statement->fetchAll());
    }

    public function getDetail($idLaporan)
    {
        $sql = 'SELECT l.id_laporan, l.id_mahasiswa, l.tanggal, l.uraian_kegiatan,
                       l.dokumen, l.status_verifikasi, l.catatan_verifikasi
                FROM laporan_harian l
                WHERE l.id_laporan = :id_laporan
                LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_laporan', (int) $idLaporan, PDO::PARAM_INT);
        $statement->execute();
        $row = $statement->fetch();

        if (!$row) {
            return null;
        }

        return [
            'idLaporan' => (int) $row['id_laporan'],
            'idMahasiswa' => (int) $row['id_mahasiswa'],
            'tanggal' => $row['tanggal'],
            'uraianKegiatan' => $row['uraian_kegiatan'],
            'dokumen' => $row['dokumen'],
            'statusVerifikasi' => $row['status_verifikasi'],
            'catatanVerifikasi' => $row['catatan_verifikasi'],
        ];
    }

    public function validasiPersetujuan($status)
    {
        return is_string($status)
            && in_array($status, [self::STATUS_DISETUJUI, self::STATUS_PERLU_PERBAIKAN], true);
    }

    public function updateStatus($idLaporan, $status, $catatan)
    {
        if (!$this->validasiPersetujuan($status)) {
            return false;
        }

        $sql = 'UPDATE laporan_harian
                SET status_verifikasi = :status_verifikasi, catatan_verifikasi = :catatan_verifikasi
                WHERE id_laporan = :id_laporan';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':status_verifikasi', $status);
        $statement->bindValue(':catatan_verifikasi', $catatan);
        $statement->bindValue(':id_laporan', (int) $idLaporan, PDO::PARAM_INT);

        return $statement->execute();
    }
}
