CREATE DATABASE IF NOT EXISTS sistem_informasi_kp CHARACTER SET utf8mb4;
USE sistem_informasi_kp;

CREATE TABLE IF NOT EXISTS kerja_sama (
  id_kerja_sama INT AUTO_INCREMENT PRIMARY KEY,
  id_instansi INT NOT NULL,
  nama_perguruan_tinggi VARCHAR(150) NOT NULL,
  nomor_perjanjian VARCHAR(100),
  tgl_mulai DATE,
  tgl_berakhir DATE,
  keterangan TEXT,
  FOREIGN KEY (id_instansi) REFERENCES instansi_perusahaan(id_instansi)
);

INSERT IGNORE INTO kerja_sama
  (id_kerja_sama, id_instansi, nama_perguruan_tinggi, nomor_perjanjian, tgl_mulai, tgl_berakhir, keterangan)
VALUES
  (801, 1, 'Universitas Nusantara', 'PKS/UN/2026/001', '2026-01-01', '2027-12-31', 'Kerja sama pelaksanaan program kerja praktik.'),
  (802, 1, 'Institut Teknologi Madani', 'PKS/ITM/2026/014', '2026-03-01', '2027-02-28', 'Kolaborasi kegiatan magang dan pengembangan kompetensi.');
