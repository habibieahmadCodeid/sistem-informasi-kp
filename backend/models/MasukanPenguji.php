<?php

class MasukanPenguji
{
    const PANJANG_MAKSIMUM = 5000;

    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function simpan($idPenguji, $idMahasiswa, $idLaporanKp, $isiMasukan)
    {
        $sql = 'INSERT INTO masukan_penguji (id_penguji, id_mahasiswa, id_laporan_kp, isi_masukan)
                VALUES (:id_penguji, :id_mahasiswa, :id_laporan_kp, :isi_masukan)';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_penguji', (int) $idPenguji, PDO::PARAM_INT);
        $statement->bindValue(':id_mahasiswa', (int) $idMahasiswa, PDO::PARAM_INT);
        $statement->bindValue(':id_laporan_kp', (int) $idLaporanKp, PDO::PARAM_INT);
        $statement->bindValue(':isi_masukan', $isiMasukan);
        $statement->execute();

        return (int) $this->db->lastInsertId();
    }

    public function getRiwayat($idPenguji, $idMahasiswa)
    {
        $sql = 'SELECT id_masukan, isi_masukan, dibuat_pada
                FROM masukan_penguji
                WHERE id_penguji = :id_penguji AND id_mahasiswa = :id_mahasiswa
                ORDER BY id_masukan DESC';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_penguji', (int) $idPenguji, PDO::PARAM_INT);
        $statement->bindValue(':id_mahasiswa', (int) $idMahasiswa, PDO::PARAM_INT);
        $statement->execute();

        return array_map(function ($row) {
            return [
                'idMasukan' => (int) $row['id_masukan'],
                'isiMasukan' => $row['isi_masukan'],
                'dibuatPada' => $row['dibuat_pada'],
            ];
        }, $statement->fetchAll());
    }
}