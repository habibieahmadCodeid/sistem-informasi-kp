CREATE DATABASE IF NOT EXISTS sistem_informasi_kp CHARACTER SET utf8mb4;
USE sistem_informasi_kp;

CREATE TABLE IF NOT EXISTS laporan_harian (
  id_laporan INT AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT NOT NULL,
  tanggal DATE NOT NULL,
  uraian_kegiatan TEXT NOT NULL,
  dokumen VARCHAR(255),
  status_verifikasi VARCHAR(20) NOT NULL DEFAULT 'Menunggu',
  catatan_verifikasi TEXT,
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa)
);

CREATE TABLE IF NOT EXISTS notifikasi (
  id_notifikasi INT AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT NOT NULL,
  pesan VARCHAR(255) NOT NULL,
  dibaca TINYINT(1) NOT NULL DEFAULT 0,
  dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa)
);

INSERT IGNORE INTO laporan_harian
  (id_laporan, id_mahasiswa, tanggal, uraian_kegiatan, dokumen, status_verifikasi, catatan_verifikasi)
VALUES
  (501, 101, '2026-02-03', 'Menyusun rancangan basis data dan memeriksa relasi antartabel.', 'laporan/uc03-mahasiswa-101.pdf', 'Menunggu', NULL),
  (502, 102, '2026-02-04', 'Membuat struktur awal halaman dashboard dan navigasi.', 'laporan/uc03-mahasiswa-102.pdf', 'Menunggu', NULL),
  (503, 103, '2026-02-05', 'Menyusun skenario pengujian untuk alur pengajuan layanan.', 'laporan/uc03-mahasiswa-103.pdf', 'Menunggu', NULL);
