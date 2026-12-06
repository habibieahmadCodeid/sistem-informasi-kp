<?php

class Tugas
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function validasi($dataTugas)
    {
        if (!is_array($dataTugas)
            || !isset($dataTugas['idMahasiswa'])
            || filter_var($dataTugas['idMahasiswa'], FILTER_VALIDATE_INT) === false
            || (int) $dataTugas['idMahasiswa'] < 1
            || !isset($dataTugas['judulTugas'])
            || !is_string($dataTugas['judulTugas'])
            || trim($dataTugas['judulTugas']) === ''
            || !$this->validasiTanggal(isset($dataTugas['tglDiberikan']) ? $dataTugas['tglDiberikan'] : null)) {
            return false;
        }

        $tglDiberikan = $dataTugas['tglDiberikan'];
        $tenggat = isset($dataTugas['tenggat']) ? $dataTugas['tenggat'] : null;
        if ($tenggat !== null && $tenggat !== '') {
            if (!$this->validasiTanggal($tenggat) || $tenggat < $tglDiberikan) {
                return false;
            }
        }

        return true;
    }

    public function validasiTanggal($tanggal)
    {
        if (!is_string($tanggal) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            return false;
        }

        $date = DateTime::createFromFormat('!Y-m-d', $tanggal);
        $errors = DateTime::getLastErrors();
        if ($date === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
            return false;
        }

        return $date->format('Y-m-d') === $tanggal;
    }

    public function simpan($dataTugas)
    {
        $sql = 'INSERT INTO tugas (id_mahasiswa, id_instansi, judul_tugas, deskripsi, tgl_diberikan, tenggat)
                VALUES (:id_mahasiswa, :id_instansi, :judul_tugas, :deskripsi, :tgl_diberikan, :tenggat)';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_mahasiswa', (int) $dataTugas['idMahasiswa'], PDO::PARAM_INT);
        $statement->bindValue(':id_instansi', (int) $dataTugas['idInstansi'], PDO::PARAM_INT);
        $statement->bindValue(':judul_tugas', $dataTugas['judulTugas']);
        $statement->bindValue(':deskripsi', isset($dataTugas['deskripsi']) && $dataTugas['deskripsi'] !== '' ? $dataTugas['deskripsi'] : null);
        $statement->bindValue(':tgl_diberikan', $dataTugas['tglDiberikan']);
        $statement->bindValue(':tenggat', isset($dataTugas['tenggat']) && $dataTugas['tenggat'] !== '' ? $dataTugas['tenggat'] : null);

        return $statement->execute();
    }

    public function getDaftarByPembimbing($idPembimbing)
    {
        $sql = 'SELECT DISTINCT t.id_tugas, t.id_mahasiswa, t.id_instansi, t.judul_tugas,
                       t.deskripsi, t.tgl_diberikan, t.tenggat
                FROM tugas t
                INNER JOIN pelaksanaan_kp pk ON pk.id_mahasiswa = t.id_mahasiswa
                WHERE pk.id_pembimbing = :id_pembimbing
                ORDER BY t.tgl_diberikan DESC, t.id_tugas DESC';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_pembimbing', (int) $idPembimbing, PDO::PARAM_INT);
        $statement->execute();

        return array_map([$this, 'toApiData'], $statement->fetchAll());
    }

    public function getDetail($idTugas)
    {
        $sql = 'SELECT id_tugas, id_mahasiswa, id_instansi, judul_tugas, deskripsi, tgl_diberikan, tenggat
                FROM tugas
                WHERE id_tugas = :id_tugas
                LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_tugas', (int) $idTugas, PDO::PARAM_INT);
        $statement->execute();
        $row = $statement->fetch();

        return $row ? $this->toApiData($row) : null;
    }

    private function toApiData(array $row)
    {
        return [
            'idTugas' => (int) $row['id_tugas'],
            'idMahasiswa' => (int) $row['id_mahasiswa'],
            'idInstansi' => (int) $row['id_instansi'],
            'judulTugas' => $row['judul_tugas'],
            'deskripsi' => $row['deskripsi'],
            'tglDiberikan' => $row['tgl_diberikan'],
            'tenggat' => $row['tenggat'],
        ];
    }
}
