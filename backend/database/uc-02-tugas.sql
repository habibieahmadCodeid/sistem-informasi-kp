CREATE DATABASE IF NOT EXISTS sistem_informasi_kp CHARACTER SET utf8mb4;
USE sistem_informasi_kp;

CREATE TABLE IF NOT EXISTS tugas (
  id_tugas INT AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT NOT NULL,
  id_instansi INT NOT NULL,
  judul_tugas VARCHAR(200) NOT NULL,
  deskripsi TEXT,
  tgl_diberikan DATE NOT NULL,
  tenggat DATE,
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa),
  FOREIGN KEY (id_instansi) REFERENCES instansi_perusahaan(id_instansi)
);

CREATE TABLE IF NOT EXISTS perkembangan_tugas (
  id_perkembangan INT AUTO_INCREMENT PRIMARY KEY,
  id_tugas INT NOT NULL,
  tanggal DATE NOT NULL,
  keterangan TEXT,
  persentase INT DEFAULT 0,
  FOREIGN KEY (id_tugas) REFERENCES tugas(id_tugas)
);

INSERT IGNORE INTO tugas
  (id_tugas, id_mahasiswa, id_instansi, judul_tugas, deskripsi, tgl_diberikan, tenggat)
VALUES
  (201, 101, 1, 'Membuat rancangan basis data', 'Menyusun ERD dan rancangan tabel aplikasi.', '2026-01-12', '2026-02-15'),
  (202, 102, 1, 'Membangun halaman dashboard', 'Membuat tampilan dashboard untuk aplikasi internal.', '2026-01-15', '2026-02-28'),
  (203, 103, 1, 'Menguji alur pengajuan layanan', 'Menyusun dan menjalankan skenario pengujian.', '2026-01-20', '2026-03-05');

INSERT IGNORE INTO perkembangan_tugas
  (id_perkembangan, id_tugas, tanggal, keterangan, persentase)
VALUES
  (401, 201, '2026-01-19', 'Rancangan entitas dan relasi selesai dibuat.', 35),
  (402, 201, '2026-02-02', 'Rancangan tabel telah ditinjau pembimbing.', 70),
  (403, 202, '2026-01-25', 'Struktur halaman dan navigasi selesai.', 45),
  (404, 203, '2026-02-01', 'Kasus uji utama telah disusun.', 30);
