<?php

class PenilaianPenguji
{
    const JENIS_PENILAI = 'penguji';
    const ASPEK_PENILAIAN = [
        'Sikap',
        'Pengetahuan',
        'Keterampilan Umum',
        'Keterampilan Khusus',
    ];
    const NILAI_MINIMUM = 0;
    const NILAI_MAKSIMUM = 100;

    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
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

    /** Nilai penguji yang sudah tersimpan untuk mahasiswa (urut sesuai aspek). */
    public function getByMahasiswa($idPenguji, $idMahasiswa)
    {
        $sql = 'SELECT aspek_nilai, nilai
                FROM penilaian
                WHERE jenis_penilai = :jenis AND id_penilai = :id_penilai AND id_mahasiswa = :id_mahasiswa';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':jenis', self::JENIS_PENILAI);
        $statement->bindValue(':id_penilai', (int) $idPenguji, PDO::PARAM_INT);
        $statement->bindValue(':id_mahasiswa', (int) $idMahasiswa, PDO::PARAM_INT);
        $statement->execute();

        $nilaiByAspek = [];
        foreach ($statement->fetchAll() as $row) {
            $nilaiByAspek[$row['aspek_nilai']] = (int) $row['nilai'];
        }

        $hasil = [];
        foreach (self::ASPEK_PENILAIAN as $aspek) {
            if (isset($nilaiByAspek[$aspek])) {
                $hasil[] = ['aspekNilai' => $aspek, 'nilai' => $nilaiByAspek[$aspek]];
            }
        }
        return $hasil;
    }

    /**
     * Simpan semua aspek sekaligus dalam satu transaksi.
     * Jika penguji sudah pernah menilai mahasiswa ini, nilai lamanya diganti
     * (hanya baris jenis_penilai = 'penguji' milik penguji itu; data pembimbing/instansi tidak tersentuh).
     */
    public function simpan($idPenguji, $idMahasiswa, array $daftarNilai)
    {
        $hapus = $this->db->prepare(
            'DELETE FROM penilaian
             WHERE jenis_penilai = :jenis AND id_penilai = :id_penilai AND id_mahasiswa = :id_mahasiswa'
        );
        $tambah = $this->db->prepare(
            'INSERT INTO penilaian (id_mahasiswa, jenis_penilai, id_penilai, aspek_nilai, nilai, tanggal)
             VALUES (:id_mahasiswa, :jenis, :id_penilai, :aspek_nilai, :nilai, CURDATE())'
        );

        $this->db->beginTransaction();
        try {
            $hapus->bindValue(':jenis', self::JENIS_PENILAI);
            $hapus->bindValue(':id_penilai', (int) $idPenguji, PDO::PARAM_INT);
            $hapus->bindValue(':id_mahasiswa', (int) $idMahasiswa, PDO::PARAM_INT);
            $hapus->execute();

            foreach ($daftarNilai as $item) {
                $tambah->bindValue(':id_mahasiswa', (int) $idMahasiswa, PDO::PARAM_INT);
                $tambah->bindValue(':jenis', self::JENIS_PENILAI);
                $tambah->bindValue(':id_penilai', (int) $idPenguji, PDO::PARAM_INT);
                $tambah->bindValue(':aspek_nilai', $item['aspekNilai']);
                $tambah->bindValue(':nilai', (int) $item['nilai'], PDO::PARAM_INT);
                $tambah->execute();
            }
            $this->db->commit();
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }
}