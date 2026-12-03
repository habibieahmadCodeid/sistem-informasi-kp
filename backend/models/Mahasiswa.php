<?php

class Mahasiswa
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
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
