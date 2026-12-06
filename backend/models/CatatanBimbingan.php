<?php

class CatatanBimbingan
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function validasi($dataCatatan)
    {
        return is_array($dataCatatan)
            && $this->validasiTanggal(isset($dataCatatan['tanggal']) ? $dataCatatan['tanggal'] : null)
            && isset($dataCatatan['isiCatatan'])
            && is_string($dataCatatan['isiCatatan'])
            && trim($dataCatatan['isiCatatan']) !== '';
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

    public function simpan($dataCatatan)
    {
        $sql = 'INSERT INTO catatan_bimbingan (id_mahasiswa, id_pembimbing, tanggal, isi_catatan)
                VALUES (:id_mahasiswa, :id_pembimbing, :tanggal, :isi_catatan)';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_mahasiswa', (int) $dataCatatan['idMahasiswa'], PDO::PARAM_INT);
        $statement->bindValue(':id_pembimbing', (int) $dataCatatan['idPembimbing'], PDO::PARAM_INT);
        $statement->bindValue(':tanggal', $dataCatatan['tanggal']);
        $statement->bindValue(':isi_catatan', $dataCatatan['isiCatatan']);

        return $statement->execute();
    }
}
