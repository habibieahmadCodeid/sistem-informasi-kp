<?php
// models/InformasiKP.php - akses tabel informasi_kp (PDO)
class InformasiKP {
    public const JENIS = ['Persyaratan', 'Prosedur', 'Penerimaan KP', 'Kritik dan Saran', 'Kerja Sama'];
    private $db;

    public function __construct(PDO $db) { $this->db = $db; }

    // Semua informasi, boleh difilter berdasarkan jenis
    public function getAll($jenis = null) {
        $sql = "SELECT i.*, p.nama AS nama_pembuat FROM informasi_kp i
                LEFT JOIN pengguna p ON p.username = i.username";
        $args = [];
        if ($jenis !== null) {
            $sql .= " WHERE i.jenis = ?";
            $args[] = $jenis;
        }
        $sql .= " ORDER BY i.tgl_dibuat DESC, i.id_informasi DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($args);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT i.*, p.nama AS nama_pembuat FROM informasi_kp i
                                    LEFT JOIN pengguna p ON p.username = i.username
                                    WHERE i.id_informasi = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function insert($data, $username) {
        $stmt = $this->db->prepare("INSERT INTO informasi_kp (username, jenis, judul, isi, tgl_dibuat) VALUES (?,?,?,?,?)");
        $stmt->execute([$username, $data['jenis'], $data['judul'], $data['isi'], date('Y-m-d')]);
        return (int) $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE informasi_kp SET jenis = ?, judul = ?, isi = ? WHERE id_informasi = ?");
        return $stmt->execute([$data['jenis'], $data['judul'], $data['isi'], $id]);
    }
}