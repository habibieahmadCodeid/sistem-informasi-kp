<?php

class Penilaian
{
    const ASPEK_PENILAIAN = [
        'Disiplin',
        'Kemampuan Teknis',
        'Komunikasi',
        'Kerja Sama',
        'Inisiatif',
    ];
    const NILAI_MINIMUM = 0;
    const NILAI_MAKSIMUM = 100;

    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function validasi($dataPenilaian)
    {
        if (!is_array($dataPenilaian)
            || !isset($dataPenilaian['idMahasiswa'])
            || filter_var($dataPenilaian['idMahasiswa'], FILTER_VALIDATE_INT) === false
            || (int) $dataPenilaian['idMahasiswa'] < 1
            || !isset($dataPenilaian['penilaian'])
            || !is_array($dataPenilaian['penilaian'])) {
            return false;
        }

        $nilaiByAspek = [];
        foreach ($dataPenilaian['penilaian'] as $item) {
            if (!is_array($item)
                || !isset($item['aspekNilai'])
                || !is_string($item['aspekNilai'])
                || !in_array($item['aspekNilai'], self::ASPEK_PENILAIAN, true)
                || !array_key_exists('nilai', $item)
                || filter_var($item['nilai'], FILTER_VALIDATE_INT) === false) {
                return false;
            }

            $aspek = $item['aspekNilai'];
            if (array_key_exists($aspek, $nilaiByAspek)
                || (int) $item['nilai'] < self::NILAI_MINIMUM
                || (int) $item['nilai'] > self::NILAI_MAKSIMUM) {
                return false;
            }
            $nilaiByAspek[$aspek] = (int) $item['nilai'];
        }

        return count($nilaiByAspek) === count(self::ASPEK_PENILAIAN);
    }

    public function simpan($dataPenilaian)
    {
        $sql = 'INSERT INTO penilaian
                    (id_mahasiswa, jenis_penilai, id_penilai, aspek_nilai, nilai, tanggal)
                VALUES
                    (:id_mahasiswa, :jenis_penilai, :id_penilai, :aspek_nilai, :nilai, :tanggal)';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id_mahasiswa', (int) $dataPenilaian['idMahasiswa'], PDO::PARAM_INT);
        $statement->bindValue(':jenis_penilai', $dataPenilaian['jenisPenilai']);
        $statement->bindValue(':id_penilai', (int) $dataPenilaian['idPenilai'], PDO::PARAM_INT);
        $statement->bindValue(':aspek_nilai', $dataPenilaian['aspekNilai']);
        $statement->bindValue(':nilai', (int) $dataPenilaian['nilai'], PDO::PARAM_INT);
        $statement->bindValue(':tanggal', $dataPenilaian['tanggal']);

        return $statement->execute();
    }

    public function getDaftarAspek()
    {
        return array_map(function ($aspek) {
            return [
                'aspekNilai' => $aspek,
                'nilaiMinimum' => self::NILAI_MINIMUM,
                'nilaiMaksimum' => self::NILAI_MAKSIMUM,
            ];
        }, self::ASPEK_PENILAIAN);
    }
}
