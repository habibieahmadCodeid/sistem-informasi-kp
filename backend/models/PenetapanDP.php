<?php
// models/PenetapanDP.php - akses tabel penugasan_pembimbing (PDO)
class PenetapanDP {
    private $db;

    public function __construct(PDO $db) { $this->db = $db; }

    public function getAll() {
        return $this->db->query("SELECT p.*, m.nama AS nama_mahasiswa, m.program_studi, d.nama AS nama_dosen
            FROM penugasan_pembimbing p
            JOIN mahasiswa m ON m.nim = p.nim
            JOIN dosen_pembimbing d ON d.nidn = p.nidn
            ORDER BY p.tgl_penetapan DESC, p.id_penugasan DESC")->fetchAll();
    }

    // Mahasiswa yang belum punya pembimbing
    public function getMahasiswaTanpaDP() {
        return $this->db->query("SELECT m.nim, m.nama, m.program_studi FROM mahasiswa m
            WHERE NOT EXISTS (SELECT 1 FROM penugasan_pembimbing p WHERE p.nim = m.nim)
            ORDER BY m.nama")->fetchAll();
    }

    // Daftar dosen + jumlah mahasiswa yang dibimbing
    public function getDPTersedia() {
        return $this->db->query("SELECT d.nidn, d.nama,
            (SELECT COUNT(*) FROM penugasan_pembimbing p WHERE p.nidn = d.nidn) AS jumlah_bimbingan
            FROM dosen_pembimbing d ORDER BY d.nama")->fetchAll();
    }

    public function mahasiswaAda($nim) {
        $stmt = $this->db->prepare("SELECT 1 FROM mahasiswa WHERE nim = ?");
        $stmt->execute([$nim]);
        return (bool) $stmt->fetch();
    }

    public function dosenAda($nidn) {
        $stmt = $this->db->prepare("SELECT 1 FROM dosen_pembimbing WHERE nidn = ?");
        $stmt->execute([$nidn]);
        return (bool) $stmt->fetch();
    }

    // Penugasan milik mahasiswa (null jika belum punya pembimbing)
    public function getByNim($nim) {
        $stmt = $this->db->prepare("SELECT p.*, m.nama AS nama_mahasiswa, d.nama AS nama_dosen
            FROM penugasan_pembimbing p
            JOIN mahasiswa m ON m.nim = p.nim
            JOIN dosen_pembimbing d ON d.nidn = p.nidn
            WHERE p.nim = ?");
        $stmt->execute([$nim]);
        return $stmt->fetch() ?: null;
    }

    public function simpanPenugasan($nim, $nidn, $tanggal) {
        $stmt = $this->db->prepare("INSERT INTO penugasan_pembimbing (nidn, nim, tgl_penetapan) VALUES (?,?,?)");
        return $stmt->execute([$nidn, $nim, $tanggal]);
    }
}