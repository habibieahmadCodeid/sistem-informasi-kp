<?php

class DosenPenguji
{
    private $db;
    private $idPenguji;

    public function __construct(PDO $db, $idPenguji)
    {
        $this->db = $db;
        $this->idPenguji = (int) $idPenguji;
    }

    public function getDaftarMahasiswa()
    {
        $sql = "SELECT m.id_mahasiswa, m.nim, m.nama, m.program_studi, pp.tgl_sidang,
                       lk.id_laporan_kp, lk.judul_laporan, lk.tgl_unggah,
                       (SELECT COUNT(*) FROM penilaian n
                         WHERE n.jenis_penilai = 'penguji' AND n.id_penilai = pp.id_penguji
                           AND n.id_mahasiswa = m.id_mahasiswa) AS jumlah_aspek_dinilai,
                       (SELECT COUNT(*) FROM masukan_penguji x
                         WHERE x.id_penguji = pp.id_penguji
                           AND x.id_mahasiswa = m.id_mahasiswa) AS jumlah_masukan
                FROM penugasan_penguji pp
                INNER JOIN mahasiswa m ON m.id_mahasiswa = pp.id_mahasiswa
                LEFT JOIN laporan_kp lk ON lk.id_laporan_kp = (
                    SELECT MAX(l.id_laporan_kp) FROM laporan_kp l WHERE l.id_mahasiswa = m.id_mahasiswa
                )
                WHERE pp.id_penguji = :id_penguji
                ORDER BY m.nama";
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_penguji', $this->idPenguji, PDO::PARAM_INT);
        $statement->execute();

        return array_map(function ($row) {
            return [
                'idMahasiswa' => (int) $row['id_mahasiswa'],
                'nim' => $row['nim'],
                'nama' => $row['nama'],
                'programStudi' => $row['program_studi'],
                'tglSidang' => $row['tgl_sidang'],
                'laporanTersedia' => $row['id_laporan_kp'] !== null,
                'judulLaporan' => $row['judul_laporan'],
                'tglUnggah' => $row['tgl_unggah'],
                'sudahDinilai' => (int) $row['jumlah_aspek_dinilai'] >= count(PenilaianPenguji::ASPEK_PENILAIAN),
                'jumlahMasukan' => (int) $row['jumlah_masukan'],
            ];
        }, $statement->fetchAll());
    }

    /** Data mahasiswa jika memang ditugaskan ke penguji ini, selain itu null. */
    public function cariMahasiswa($idMahasiswa)
    {
        $sql = 'SELECT m.id_mahasiswa, m.nim, m.nama, m.program_studi, pp.tgl_sidang
                FROM penugasan_penguji pp
                INNER JOIN mahasiswa m ON m.id_mahasiswa = pp.id_mahasiswa
                WHERE pp.id_penguji = :id_penguji AND pp.id_mahasiswa = :id_mahasiswa
                LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_penguji', $this->idPenguji, PDO::PARAM_INT);
        $statement->bindValue(':id_mahasiswa', (int) $idMahasiswa, PDO::PARAM_INT);
        $statement->execute();
        $row = $statement->fetch();

        if (!$row) {
            return null;
        }

        return [
            'idMahasiswa' => (int) $row['id_mahasiswa'],
            'nim' => $row['nim'],
            'nama' => $row['nama'],
            'programStudi' => $row['program_studi'],
            'tglSidang' => $row['tgl_sidang'],
        ];
    }
}