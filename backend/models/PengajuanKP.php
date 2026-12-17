<?php
// models/Pengajuan.php - pengajuan_kp dan dokumen_pengajuan (PDO)
class Pengajuan {
    public const STATUS         = ['Menunggu Pemeriksaan', 'Perlu Perbaikan', 'Memenuhi Persyaratan'];
    public const STATUS_DOKUMEN = ['Belum Diperiksa', 'Lengkap', 'Perlu Perbaikan'];
    private $db;

    public function __construct(PDO $db) { $this->db = $db; }

    public function getAll($status = null) {
        $sql = "SELECT p.*, m.nama AS nama_mahasiswa, m.program_studi, i.nama_instansi,
                  (SELECT COUNT(*) FROM dokumen_pengajuan d WHERE d.id_pengajuan = p.id_pengajuan) AS jumlah_dokumen,
                  (SELECT COUNT(*) FROM dokumen_pengajuan d WHERE d.id_pengajuan = p.id_pengajuan
                     AND d.status_pemeriksaan = 'Lengkap') AS dokumen_lengkap,
                  (SELECT s.nomor_surat FROM surat_pengantar s WHERE s.id_pengajuan = p.id_pengajuan) AS nomor_surat
                FROM pengajuan_kp p
                JOIN mahasiswa m ON m.nim = p.nim
                JOIN instansi_perusahaan i ON i.id_instansi = p.id_instansi";
        $args = [];
        if ($status !== null) {
            $sql .= " WHERE p.status = ?";
            $args[] = $status;
        }
        $sql .= " ORDER BY p.tgl_pengajuan DESC, p.id_pengajuan DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($args);
        return $stmt->fetchAll();
    }

    // Detail pengajuan + dokumen + surat pengantar (null jika tidak ada)
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT p.*, m.nama AS nama_mahasiswa, m.program_studi,
                i.nama_instansi, i.alamat AS alamat_instansi
            FROM pengajuan_kp p
            JOIN mahasiswa m ON m.nim = p.nim
            JOIN instansi_perusahaan i ON i.id_instansi = p.id_instansi
            WHERE p.id_pengajuan = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch();
        if (!$data) return null;

        $stmt = $this->db->prepare("SELECT * FROM dokumen_pengajuan WHERE id_pengajuan = ? ORDER BY id_dokumen");
        $stmt->execute([$id]);
        $data['dokumen'] = $stmt->fetchAll();

        $stmt = $this->db->prepare("SELECT * FROM surat_pengantar WHERE id_pengajuan = ?");
        $stmt->execute([$id]);
        $data['surat'] = $stmt->fetch() ?: null;
        return $data;
    }

    public function getDokumen($idDokumen) {
        $stmt = $this->db->prepare("SELECT * FROM dokumen_pengajuan WHERE id_dokumen = ?");
        $stmt->execute([$idDokumen]);
        return $stmt->fetch() ?: null;
    }

    public function updateDokumen($idDokumen, $status) {
        $stmt = $this->db->prepare("UPDATE dokumen_pengajuan SET status_pemeriksaan = ? WHERE id_dokumen = ?");
        return $stmt->execute([$status, $idDokumen]);
    }

    public function updateStatus($id, $status, $catatan) {
        $stmt = $this->db->prepare("UPDATE pengajuan_kp SET status = ?, catatan = ? WHERE id_pengajuan = ?");
        return $stmt->execute([$status, $catatan, $id]);
    
    }


// Mencari pengajuan berdasarkan NIM atau nama mahasiswa
public function cariPengajuan($keyword) {
    $sql = "SELECT p.*,
                m.nama AS nama_mahasiswa,
                m.program_studi,
                i.nama_instansi,
                (SELECT COUNT(*)
                 FROM dokumen_pengajuan d
                 WHERE d.id_pengajuan = p.id_pengajuan) AS jumlah_dokumen,
                (SELECT COUNT(*)
                 FROM dokumen_pengajuan d
                 WHERE d.id_pengajuan = p.id_pengajuan
                 AND d.status_pemeriksaan = 'Lengkap') AS dokumen_lengkap,
                (SELECT s.nomor_surat
                 FROM surat_pengantar s
                 WHERE s.id_pengajuan = p.id_pengajuan) AS nomor_surat
            FROM pengajuan_kp p
            JOIN mahasiswa m ON m.nim = p.nim
            JOIN instansi_perusahaan i ON i.id_instansi = p.id_instansi
            WHERE m.nim LIKE ? OR m.nama LIKE ?
            ORDER BY p.tgl_pengajuan DESC, p.id_pengajuan DESC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        '%' . $keyword . '%',
        '%' . $keyword . '%'
    ]);

    return $stmt->fetchAll();
}

}