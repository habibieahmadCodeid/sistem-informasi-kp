<?php

class KoordinatorKP
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function daftarMahasiswa()
    {
        $sql = 'SELECT id_mahasiswa, nim, nama, program_studi, email, no_hp
                FROM mahasiswa
                ORDER BY nama';
        return $this->db->query($sql)->fetchAll();
    }

    public function daftarDosen()
    {
        $sql = 'SELECT nip, nama, email, no_hp
                FROM dosen_pembimbing
                ORDER BY nama';
        return $this->db->query($sql)->fetchAll();
    }

    public function daftarInstansi()
    {
        $sql = 'SELECT id_instansi, nama_instansi, alamat, email, no_hp
                FROM instansi_perusahaan
                ORDER BY nama_instansi';
        return $this->db->query($sql)->fetchAll();
    }

    public function daftarPelaksanaan()
    {
        $sql = 'SELECT
                    pk.id_pelaksanaan,
                    m.nim,
                    m.nama AS nama_mahasiswa,
                    m.program_studi,
                    i.nama_instansi,
                    pb.nama AS nama_pembimbing_perusahaan,
                    pk.status,
                    pk.tgl_mulai,
                    pk.tgl_selesai
                FROM pelaksanaan_kp pk
                INNER JOIN mahasiswa m ON m.id_mahasiswa = pk.id_mahasiswa
                INNER JOIN instansi_perusahaan i ON i.id_instansi = m.id_instansi
                INNER JOIN pembimbing_kerja pb ON pb.id_pembimbing = pk.id_pembimbing
                ORDER BY pk.tgl_mulai DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function detailPelaksanaan($idPelaksanaan)
    {
        $sql = 'SELECT
                    pk.id_pelaksanaan,
                    m.id_mahasiswa,
                    m.nim,
                    m.nama AS nama_mahasiswa,
                    m.program_studi,
                    i.id_instansi,
                    i.nama_instansi,
                    pb.nama AS nama_pembimbing_perusahaan,
                    pk.status,
                    pk.tgl_mulai,
                    pk.tgl_selesai
                FROM pelaksanaan_kp pk
                INNER JOIN mahasiswa m ON m.id_mahasiswa = pk.id_mahasiswa
                INNER JOIN instansi_perusahaan i ON i.id_instansi = m.id_instansi
                INNER JOIN pembimbing_kerja pb ON pb.id_pembimbing = pk.id_pembimbing
                WHERE pk.id_pelaksanaan = :id_pelaksanaan
                LIMIT 1';

        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_pelaksanaan', (int) $idPelaksanaan, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetch();
    }

    public function daftarDokumen($idPelaksanaan)
    {
        $sql = 'SELECT id_dokumen_kp, id_pelaksanaan, jenis_dokumen, nama_file, status
                FROM dokumen_kp
                WHERE id_pelaksanaan = :id_pelaksanaan
                ORDER BY id_dokumen_kp';

        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_pelaksanaan', (int) $idPelaksanaan, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function daftarSidang()
    {
        $sql = 'SELECT
                    sk.id_sidang,
                    sk.id_pelaksanaan,
                    m.nim,
                    m.nama AS nama_mahasiswa,
                    sk.tgl_sidang,
                    sk.waktu,
                    sk.ruang,
                    sk.status,
                    sk.berita_acara,
                    sk.hasil
                FROM sidang_kp sk
                INNER JOIN pelaksanaan_kp pk ON pk.id_pelaksanaan = sk.id_pelaksanaan
                INNER JOIN mahasiswa m ON m.id_mahasiswa = pk.id_mahasiswa
                ORDER BY sk.tgl_sidang, sk.waktu';

        return $this->db->query($sql)->fetchAll();
    }

    public function pelaksanaanMahasiswa($nim)
    {
        $sql = 'SELECT
                    pk.id_pelaksanaan,
                    m.nim,
                    m.nama AS nama_mahasiswa,
                    pk.status AS status_pelaksanaan,
                    pk.tgl_mulai,
                    pk.tgl_selesai,
                    (
                        SELECT COUNT(*)
                        FROM dokumen_kp d
                        WHERE d.id_pelaksanaan = pk.id_pelaksanaan
                    ) AS jumlah_dokumen,
                    (
                        SELECT COUNT(*)
                        FROM dokumen_kp d
                        WHERE d.id_pelaksanaan = pk.id_pelaksanaan
                          AND d.status = \'Diterima\'
                    ) AS jumlah_dokumen_diterima
                FROM pelaksanaan_kp pk
                INNER JOIN mahasiswa m ON m.id_mahasiswa = pk.id_mahasiswa
                WHERE m.nim = :nim
                ORDER BY pk.tgl_mulai DESC';

        $statement = $this->db->prepare($sql);
        $statement->bindValue(':nim', $nim, PDO::PARAM_STR);
        $statement->execute();

        return $statement->fetchAll();
    }
}