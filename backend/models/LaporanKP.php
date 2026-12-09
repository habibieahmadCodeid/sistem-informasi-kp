<?php

class LaporanKP
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getTerbaruByMahasiswa($idMahasiswa)
    {
        $sql = 'SELECT id_laporan_kp, judul_laporan, file_laporan, tgl_unggah
                FROM laporan_kp
                WHERE id_mahasiswa = :id_mahasiswa
                ORDER BY id_laporan_kp DESC
                LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_mahasiswa', (int) $idMahasiswa, PDO::PARAM_INT);
        $statement->execute();
        $row = $statement->fetch();

        if (!$row) {
            return null;
        }

        return [
            'idLaporanKp' => (int) $row['id_laporan_kp'],
            'judulLaporan' => $row['judul_laporan'],
            'fileLaporan' => $row['file_laporan'],
            'tglUnggah' => $row['tgl_unggah'],
        ];
    }

    public function getPembimbingKerja($idMahasiswa)
    {
        $sql = 'SELECT pb.id_pembimbing, pb.nama, pb.jabatan, pb.email,
                       ip.nama_instansi, pk.tgl_mulai, pk.tgl_selesai
                FROM pelaksanaan_kp pk
                INNER JOIN pembimbing_kerja pb ON pb.id_pembimbing = pk.id_pembimbing
                INNER JOIN instansi_perusahaan ip ON ip.id_instansi = pb.id_instansi
                WHERE pk.id_mahasiswa = :id_mahasiswa
                ORDER BY pk.tgl_mulai DESC, pk.id_pelaksanaan DESC
                LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_mahasiswa', (int) $idMahasiswa, PDO::PARAM_INT);
        $statement->execute();
        $row = $statement->fetch();

        if (!$row) {
            return null;
        }

        return [
            'idPembimbing' => (int) $row['id_pembimbing'],
            'nama' => $row['nama'],
            'jabatan' => $row['jabatan'],
            'email' => $row['email'],
            'namaInstansi' => $row['nama_instansi'],
            'tglMulai' => $row['tgl_mulai'],
            'tglSelesai' => $row['tgl_selesai'],
        ];
    }
}