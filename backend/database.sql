CREATE DATABASE IF NOT EXISTS sistem_informasi_kp CHARACTER SET utf8mb4;
USE sistem_informasi_kp;

CREATE TABLE instansi_perusahaan (
  id_instansi INT AUTO_INCREMENT PRIMARY KEY,
  nama_instansi VARCHAR(150) NOT NULL,
  alamat VARCHAR(255),
  email VARCHAR(100)
);

CREATE TABLE pembimbing_kerja (
  id_pembimbing INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  jabatan VARCHAR(100),
  email VARCHAR(100),
  id_instansi INT NOT NULL,
  FOREIGN KEY (id_instansi) REFERENCES instansi_perusahaan(id_instansi)
);

CREATE TABLE mahasiswa (
  id_mahasiswa INT AUTO_INCREMENT PRIMARY KEY,
  nim VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  program_studi VARCHAR(100),
  id_instansi INT NULL,
  FOREIGN KEY (id_instansi) REFERENCES instansi_perusahaan(id_instansi)
);

CREATE TABLE pelaksanaan_kp (
  id_pelaksanaan INT AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT NOT NULL,
  id_pembimbing INT NOT NULL,
  tgl_mulai DATE NOT NULL,
  tgl_selesai DATE NOT NULL,
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa),
  FOREIGN KEY (id_pembimbing) REFERENCES pembimbing_kerja(id_pembimbing),
  CHECK (tgl_selesai >= tgl_mulai)
);

CREATE TABLE catatan_bimbingan (
  id_bimbingan INT AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT NOT NULL,
  id_pembimbing INT NOT NULL,
  tanggal DATE NOT NULL,
  isi_catatan TEXT NOT NULL,
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa),
  FOREIGN KEY (id_pembimbing) REFERENCES pembimbing_kerja(id_pembimbing)
);

CREATE TABLE tugas (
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

CREATE TABLE perkembangan_tugas (
  id_perkembangan INT AUTO_INCREMENT PRIMARY KEY,
  id_tugas INT NOT NULL,
  tanggal DATE NOT NULL,
  keterangan TEXT,
  persentase INT DEFAULT 0,
  FOREIGN KEY (id_tugas) REFERENCES tugas(id_tugas)
);

CREATE TABLE laporan_harian (
  id_laporan INT AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT NOT NULL,
  tanggal DATE NOT NULL,
  uraian_kegiatan TEXT NOT NULL,
  dokumen VARCHAR(255),
  status_verifikasi VARCHAR(20) NOT NULL DEFAULT 'Menunggu',
  catatan_verifikasi TEXT,
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa)
);

CREATE TABLE penilaian (
  id_penilaian INT AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT NOT NULL,
  jenis_penilai VARCHAR(20) NOT NULL,
  id_penilai INT NOT NULL,
  aspek_nilai VARCHAR(100) NOT NULL,
  nilai INT NOT NULL,
  tanggal DATE NOT NULL,
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa)
);

CREATE TABLE kerja_sama (
  id_kerja_sama INT AUTO_INCREMENT PRIMARY KEY,
  id_instansi INT NOT NULL,
  nama_perguruan_tinggi VARCHAR(150) NOT NULL,
  nomor_perjanjian VARCHAR(100),
  tgl_mulai DATE,
  tgl_berakhir DATE,
  keterangan TEXT,
  FOREIGN KEY (id_instansi) REFERENCES instansi_perusahaan(id_instansi)
);

CREATE TABLE notifikasi (
  id_notifikasi INT AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT NOT NULL,
  pesan VARCHAR(255) NOT NULL,
  dibaca TINYINT(1) NOT NULL DEFAULT 0,
  dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa)
);

INSERT INTO instansi_perusahaan (id_instansi, nama_instansi, alamat, email) VALUES
(1, 'PT Nusantara Digital', 'Jl. Merdeka No. 10, Jakarta', 'kontak@nusantaradigital.example'),
(2, 'CV Kreasi Teknologi', 'Jl. Melati No. 8, Bandung', 'halo@kreasiteknologi.example'),
(3, 'Dinas Komunikasi dan Informatika Kota Bogor', 'Jl. Ir. H. Juanda No. 10, Bogor', 'diskominfo@bogorkota.example');

INSERT INTO pembimbing_kerja (id_pembimbing, nama, jabatan, email, id_instansi) VALUES
(1, 'Andi Pratama', 'Software Engineer', 'andi.pratama@nusantaradigital.example', 1),
(2, 'Siti Rahmawati', 'Analis Sistem', 'siti.rahmawati@kreasiteknologi.example', 2),
(3, 'Budi Santoso', 'Pranata Komputer', 'budi.santoso@bogorkota.example', 3);

INSERT INTO mahasiswa (id_mahasiswa, nim, nama, program_studi, id_instansi) VALUES
(1, '2025081041', 'Habibie Ahmad', 'Sistem Informasi', 1),
(2, '2025081039', 'Rara Rasya Ramanda', 'Sistem Informasi', 2),
(3, '2025081040', 'Neva Oktavia Ramadhina', 'Sistem Informasi', 1),
(4, '2025081026', 'Salmaa Aulia Fatimah Herlambang', 'Sistem Informasi', 3);
