CREATE DATABASE IF NOT EXISTS sistem_informasi_kp CHARACTER SET utf8mb4;
USE sistem_informasi_kp;

CREATE TABLE IF NOT EXISTS instansi_perusahaan (
  id_instansi INT AUTO_INCREMENT PRIMARY KEY,
  nama_instansi VARCHAR(150) NOT NULL,
  alamat VARCHAR(255),
  email VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS pembimbing_kerja (
  id_pembimbing INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  jabatan VARCHAR(100),
  email VARCHAR(100),
  id_instansi INT NOT NULL,
  FOREIGN KEY (id_instansi) REFERENCES instansi_perusahaan(id_instansi)
);

CREATE TABLE IF NOT EXISTS mahasiswa (
  id_mahasiswa INT AUTO_INCREMENT PRIMARY KEY,
  nim VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  program_studi VARCHAR(100),
  id_instansi INT NULL,
  FOREIGN KEY (id_instansi) REFERENCES instansi_perusahaan(id_instansi)
);

CREATE TABLE IF NOT EXISTS pelaksanaan_kp (
  id_pelaksanaan INT AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT NOT NULL,
  id_pembimbing INT NOT NULL,
  tgl_mulai DATE NOT NULL,
  tgl_selesai DATE NOT NULL,
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa),
  FOREIGN KEY (id_pembimbing) REFERENCES pembimbing_kerja(id_pembimbing),
  CHECK (tgl_selesai >= tgl_mulai)
);

CREATE TABLE IF NOT EXISTS catatan_bimbingan (
  id_bimbingan INT AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT NOT NULL,
  id_pembimbing INT NOT NULL,
  tanggal DATE NOT NULL,
  isi_catatan TEXT NOT NULL,
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa),
  FOREIGN KEY (id_pembimbing) REFERENCES pembimbing_kerja(id_pembimbing)
);

INSERT IGNORE INTO instansi_perusahaan (id_instansi, nama_instansi, alamat, email) VALUES
(1, 'PT Nusantara Digital', 'Jl. Merdeka No. 10, Jakarta', 'kontak@nusantaradigital.example');

INSERT IGNORE INTO pembimbing_kerja (id_pembimbing, nama, jabatan, email, id_instansi) VALUES
(1, 'Andi Pratama', 'Software Engineer', 'andi.pratama@nusantaradigital.example', 1);

INSERT IGNORE INTO mahasiswa (id_mahasiswa, nim, nama, program_studi, id_instansi) VALUES
(101, 'UC01-2026-001', 'Alya Putri', 'Sistem Informasi', 1),
(102, 'UC01-2026-002', 'Bagas Ramadhan', 'Teknik Informatika', 1),
(103, 'UC01-2026-003', 'Citra Lestari', 'Sistem Informasi', 1);

INSERT IGNORE INTO pelaksanaan_kp (id_pelaksanaan, id_mahasiswa, id_pembimbing, tgl_mulai, tgl_selesai) VALUES
(101, 101, 1, '2026-01-05', '2026-04-30'),
(102, 102, 1, '2026-01-05', '2026-04-30'),
(103, 103, 1, '2026-01-05', '2026-04-30');
