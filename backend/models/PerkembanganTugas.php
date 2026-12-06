<?php

class PerkembanganTugas
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getByTugas($idTugas)
    {
        $sql = 'SELECT id_perkembangan, id_tugas, tanggal, keterangan, persentase
                FROM perkembangan_tugas
                WHERE id_tugas = :id_tugas
                ORDER BY tanggal, id_perkembangan';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_tugas', (int) $idTugas, PDO::PARAM_INT);
        $statement->execute();

        return array_map(function (array $row) {
            return [
                'idPerkembangan' => (int) $row['id_perkembangan'],
                'idTugas' => (int) $row['id_tugas'],
                'tanggal' => $row['tanggal'],
                'keterangan' => $row['keterangan'],
                'persentase' => (int) $row['persentase'],
            ];
        }, $statement->fetchAll());
    }
}
