<?php

class PelaksanaanKP
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function validasiPeriode($tglMulai, $tglSelesai)
    {
        $mulai = $this->parseTanggal($tglMulai);
        $selesai = $this->parseTanggal($tglSelesai);

        return $mulai !== null && $selesai !== null && $selesai >= $mulai;
    }

    public function simpan($dataPelaksanaan)
    {
        $sql = 'INSERT INTO pelaksanaan_kp (id_mahasiswa, id_pembimbing, tgl_mulai, tgl_selesai)
                VALUES (:id_mahasiswa, :id_pembimbing, :tgl_mulai, :tgl_selesai)';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_mahasiswa', (int) $dataPelaksanaan['idMahasiswa'], PDO::PARAM_INT);
        $statement->bindValue(':id_pembimbing', (int) $dataPelaksanaan['idPembimbing'], PDO::PARAM_INT);
        $statement->bindValue(':tgl_mulai', $dataPelaksanaan['tglMulai']);
        $statement->bindValue(':tgl_selesai', $dataPelaksanaan['tglSelesai']);
        return $statement->execute();
    }

    private function parseTanggal($value)
    {
        if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        $date = DateTime::createFromFormat('!Y-m-d', $value);
        $errors = DateTime::getLastErrors();
        if ($date === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
            return null;
        }

        return $date->format('Y-m-d') === $value ? $date : null;
    }
}
