<?php
// models/SuratPengantar.php - akses tabel surat_pengantar (PDO)
class SuratPengantar {
    private $db;

    public function __construct(PDO $db) { $this->db = $db; }

    public function getByPengajuan($idPengajuan) {
        $stmt = $this->db->prepare("SELECT * FROM surat_pengantar WHERE id_pengajuan = ?");
        $stmt->execute([$idPengajuan]);
        return $stmt->fetch() ?: null;
    }

    public function nomorSuratAda($nomor) {
        $stmt = $this->db->prepare("SELECT 1 FROM surat_pengantar WHERE nomor_surat = ?");
        $stmt->execute([$nomor]);
        return (bool) $stmt->fetch();
    }

    public function jumlahSuratTahun($tahun) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM surat_pengantar WHERE tgl_terbit >= ? AND tgl_terbit <= ?");
        $stmt->execute(["$tahun-01-01", "$tahun-12-31"]);
        return (int) $stmt->fetchColumn();
    }

    public function insert($nomor, $idPengajuan, $tanggal) {
        $stmt = $this->db->prepare("INSERT INTO surat_pengantar (nomor_surat, id_pengajuan, tgl_terbit) VALUES (?,?,?)");
        return $stmt->execute([$nomor, $idPengajuan, $tanggal]);
    }
}
