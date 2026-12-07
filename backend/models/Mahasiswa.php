<?php

class Mahasiswa
{
    private $db;
    private $idMahasiswa;
    private $jenisPenilai;

    public function __construct(PDO $db, $idMahasiswa = null, $jenisPenilai = null)
    {
        $this->db = $db;
        $this->idMahasiswa = $idMahasiswa === null ? null : (int) $idMahasiswa;
        $this->jenisPenilai = $jenisPenilai;
    }

    public function getDaftarByInstansi($idInstansi)
    {
        $sql = 'SELECT id_mahasiswa, nim, nama, program_studi
                FROM mahasiswa
                WHERE id_instansi = :id_instansi
                ORDER BY nama';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_instansi', (int) $idInstansi, PDO::PARAM_INT);
        $statement->execute();

        return array_map([$this, 'toApiData'], $statement->fetchAll());
    }

    public function getDaftarByPembimbing($idPembimbing)
    {
        $sql = 'SELECT DISTINCT m.id_mahasiswa, m.nim, m.nama, m.program_studi
                FROM mahasiswa m
                INNER JOIN pelaksanaan_kp pk ON pk.id_mahasiswa = m.id_mahasiswa
                WHERE pk.id_pembimbing = :id_pembimbing
                ORDER BY m.nama';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_pembimbing', (int) $idPembimbing, PDO::PARAM_INT);
        $statement->execute();

        return array_map([$this, 'toApiData'], $statement->fetchAll());
    }

    public function getDaftarPeserta($idPenilai)
    {
        if ($this->jenisPenilai === 'pembimbing') {
            return $this->getDaftarByPembimbing($idPenilai);
        }
        if ($this->jenisPenilai === 'instansi') {
            return $this->getDaftarByInstansi($idPenilai);
        }

        return [];
    }

    public function terdaftarByPembimbing($idMahasiswa, $idPembimbing)
    {
        $sql = 'SELECT 1
                FROM pelaksanaan_kp
                WHERE id_mahasiswa = :id_mahasiswa AND id_pembimbing = :id_pembimbing
                LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_mahasiswa', (int) $idMahasiswa, PDO::PARAM_INT);
        $statement->bindValue(':id_pembimbing', (int) $idPembimbing, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchColumn() !== false;
    }

    public function terimaNotifikasi($pesanPerbaikan)
    {
        if ($this->idMahasiswa === null || $this->idMahasiswa < 1 || !is_string($pesanPerbaikan) || trim($pesanPerbaikan) === '') {
            return false;
        }

        $sql = 'INSERT INTO notifikasi (id_mahasiswa, pesan) VALUES (:id_mahasiswa, :pesan)';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_mahasiswa', $this->idMahasiswa, PDO::PARAM_INT);
        $statement->bindValue(':pesan', $pesanPerbaikan);

        return $statement->execute();
    }

    public function cariById($idMahasiswa)
    {
        $sql = 'SELECT id_mahasiswa, nim, nama, program_studi, id_instansi
                FROM mahasiswa
                WHERE id_mahasiswa = :id_mahasiswa
                LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_mahasiswa', (int) $idMahasiswa, PDO::PARAM_INT);
        $statement->execute();
        $mahasiswa = $statement->fetch();

        if (!$mahasiswa) {
            return null;
        }

        $mahasiswa['idInstansi'] = $mahasiswa['id_instansi'] === null ? null : (int) $mahasiswa['id_instansi'];
        return $this->toApiData($mahasiswa);
    }

    private function toApiData(array $row)
    {
        $data = [
            'idMahasiswa' => (int) $row['id_mahasiswa'],
            'nim' => $row['nim'],
            'nama' => $row['nama'],
            'programStudi' => $row['program_studi'],
        ];

        if (array_key_exists('idInstansi', $row)) {
            $data['idInstansi'] = $row['idInstansi'];
        }

        return $data;
    }
}
