<?php

class KerjaSama
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getDaftar($idInstansi)
    {
        $sql = 'SELECT id_kerja_sama, id_instansi, nama_perguruan_tinggi, nomor_perjanjian,
                       tgl_mulai, tgl_berakhir, keterangan
                FROM kerja_sama
                WHERE id_instansi = :id_instansi
                ORDER BY tgl_mulai DESC, id_kerja_sama DESC';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_instansi', (int) $idInstansi, PDO::PARAM_INT);
        $statement->execute();

        return array_map([$this, 'toApiData'], $statement->fetchAll());
    }

    public function getDetail($idKerjaSama)
    {
        $sql = 'SELECT id_kerja_sama, id_instansi, nama_perguruan_tinggi, nomor_perjanjian,
                       tgl_mulai, tgl_berakhir, keterangan
                FROM kerja_sama
                WHERE id_kerja_sama = :id_kerja_sama
                LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_kerja_sama', (int) $idKerjaSama, PDO::PARAM_INT);
        $statement->execute();
        $row = $statement->fetch();

        return $row ? $this->toApiData($row) : null;
    }

    public function validasi($dataKerjaSama)
    {
        if (!is_array($dataKerjaSama)
            || !isset($dataKerjaSama['namaPerguruanTinggi'])
            || !is_string($dataKerjaSama['namaPerguruanTinggi'])
            || trim($dataKerjaSama['namaPerguruanTinggi']) === ''
            || !isset($dataKerjaSama['nomorPerjanjian'])
            || !is_string($dataKerjaSama['nomorPerjanjian'])
            || trim($dataKerjaSama['nomorPerjanjian']) === ''
            || !$this->validasiTanggal(isset($dataKerjaSama['tglMulai']) ? $dataKerjaSama['tglMulai'] : null)
            || !$this->validasiTanggal(isset($dataKerjaSama['tglBerakhir']) ? $dataKerjaSama['tglBerakhir'] : null)
            || $dataKerjaSama['tglBerakhir'] < $dataKerjaSama['tglMulai']) {
            return false;
        }

        return !isset($dataKerjaSama['keterangan'])
            || $dataKerjaSama['keterangan'] === null
            || is_string($dataKerjaSama['keterangan']);
    }

    public function simpan($dataKerjaSama)
    {
        if (isset($dataKerjaSama['idKerjaSama'])) {
            $sql = 'UPDATE kerja_sama
                    SET nama_perguruan_tinggi = :nama_perguruan_tinggi,
                        nomor_perjanjian = :nomor_perjanjian,
                        tgl_mulai = :tgl_mulai,
                        tgl_berakhir = :tgl_berakhir,
                        keterangan = :keterangan
                    WHERE id_kerja_sama = :id_kerja_sama AND id_instansi = :id_instansi';
            $statement = $this->db->prepare($sql);
            $statement->bindValue(':id_kerja_sama', (int) $dataKerjaSama['idKerjaSama'], PDO::PARAM_INT);
        } else {
            $sql = 'INSERT INTO kerja_sama
                        (id_instansi, nama_perguruan_tinggi, nomor_perjanjian, tgl_mulai, tgl_berakhir, keterangan)
                    VALUES
                        (:id_instansi, :nama_perguruan_tinggi, :nomor_perjanjian, :tgl_mulai, :tgl_berakhir, :keterangan)';
            $statement = $this->db->prepare($sql);
        }

        $statement->bindValue(':id_instansi', (int) $dataKerjaSama['idInstansi'], PDO::PARAM_INT);
        $statement->bindValue(':nama_perguruan_tinggi', $dataKerjaSama['namaPerguruanTinggi']);
        $statement->bindValue(':nomor_perjanjian', $dataKerjaSama['nomorPerjanjian']);
        $statement->bindValue(':tgl_mulai', $dataKerjaSama['tglMulai']);
        $statement->bindValue(':tgl_berakhir', $dataKerjaSama['tglBerakhir']);
        $statement->bindValue(':keterangan', isset($dataKerjaSama['keterangan']) ? $dataKerjaSama['keterangan'] : null);

        return $statement->execute();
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

    private function toApiData(array $row)
    {
        return [
            'idKerjaSama' => (int) $row['id_kerja_sama'],
            'idInstansi' => (int) $row['id_instansi'],
            'namaPerguruanTinggi' => $row['nama_perguruan_tinggi'],
            'nomorPerjanjian' => $row['nomor_perjanjian'],
            'tglMulai' => $row['tgl_mulai'],
            'tglBerakhir' => $row['tgl_berakhir'],
            'keterangan' => $row['keterangan'],
        ];
    }
}
