<?php

class PembimbingKerja
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function cariById($idPembimbing)
    {
        $sql = 'SELECT id_pembimbing, nama, jabatan, email, id_instansi
                FROM pembimbing_kerja
                WHERE id_pembimbing = :id_pembimbing
                LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_pembimbing', (int) $idPembimbing, PDO::PARAM_INT);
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
            'idInstansi' => (int) $row['id_instansi'],
        ];
    }
}
