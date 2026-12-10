USE sistem_informasi_kp;

CREATE TABLE IF NOT EXISTS dosen_penguji (
  id_penguji INT AUTO_INCREMENT PRIMARY KEY,
  nip VARCHAR(30) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS penugasan_penguji (
  id_penugasan INT AUTO_INCREMENT PRIMARY KEY,
  id_penguji INT NOT NULL,
  id_mahasiswa INT NOT NULL,
  tgl_sidang DATE NULL,
  UNIQUE KEY uq_penugasan (id_penguji, id_mahasiswa),
  FOREIGN KEY (id_penguji) REFERENCES dosen_penguji(id_penguji),
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa)
);

CREATE TABLE IF NOT EXISTS laporan_kp (
  id_laporan_kp INT AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT NOT NULL,
  judul_laporan VARCHAR(200) NOT NULL,
  file_laporan VARCHAR(255) NOT NULL,
  tgl_unggah DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa)
);

CREATE TABLE IF NOT EXISTS masukan_penguji (
  id_masukan INT AUTO_INCREMENT PRIMARY KEY,
  id_penguji INT NOT NULL,
  id_mahasiswa INT NOT NULL,
  id_laporan_kp INT NOT NULL,
  isi_masukan TEXT NOT NULL,
  dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_penguji) REFERENCES dosen_penguji(id_penguji),
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa),
  FOREIGN KEY (id_laporan_kp) REFERENCES laporan_kp(id_laporan_kp)
);

-- ===== Data contoh =====
INSERT IGNORE INTO dosen_penguji (id_penguji, nip, nama, email) VALUES
(1, '198501012010011001', 'Dr. Bambang Wicaksono', 'bambang.w@kampus.example');

-- Semua mahasiswa yang ada ditugaskan ke penguji 1
INSERT IGNORE INTO penugasan_penguji (id_penguji, id_mahasiswa, tgl_sidang)
SELECT 1, id_mahasiswa, '2026-12-20' FROM mahasiswa;

-- Laporan KP hanya untuk mahasiswa id 1,2,3 (id 4 sengaja kosong
-- untuk tes alur "laporan belum diunggah")
INSERT INTO laporan_kp (id_mahasiswa, judul_laporan, file_laporan)
SELECT m.id_mahasiswa, CONCAT('Laporan KP ', m.nama), CONCAT('laporan/kp-', m.id_mahasiswa, '.pdf')
FROM mahasiswa m
WHERE m.id_mahasiswa IN (1, 2, 3)
  AND NOT EXISTS (SELECT 1 FROM laporan_kp l WHERE l.id_mahasiswa = m.id_mahasiswa);