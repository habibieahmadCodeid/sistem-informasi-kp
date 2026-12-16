<?php

class KunjunganInstansi
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getTempatKP($idInstansi)
    {
        if ($idInstansi === null || $idInstansi === '') {
            return null;
        }

        $stmt = $this->db->prepare(
            'SELECT id_instansi, nama_instansi, alamat, email
             FROM instansi_perusahaan WHERE id_instansi = :id'
        );
        $stmt->execute([':id' => (int) $idInstansi]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        return [
            'idInstansi'   => (int) $row['id_instansi'],
            'namaInstansi' => $row['nama_instansi'],
            'alamat'       => $row['alamat'],
            'email'        => $row['email'],
        ];
    }

    public function validasiTanggal($tanggal)
    {
        $d = DateTime::createFromFormat('Y-m-d', (string) $tanggal);
        return $d !== false && $d->format('Y-m-d') === $tanggal;
    }

    public function simpan($data)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO kunjungan_instansi
             (id_mahasiswa, id_pembimbing, id_instansi, tgl_kunjungan, keterangan)
             VALUES (:mhs, :pembimbing, :instansi, :tgl, :ket)'
        );
        return $stmt->execute([
            ':mhs'        => (int) $data['idMahasiswa'],
            ':pembimbing' => (int) $data['idPembimbing'],
            ':instansi'   => (int) $data['idInstansi'],
            ':tgl'        => $data['tanggal'],
            ':ket'        => trim($data['keterangan']),
        ]);
    }
}