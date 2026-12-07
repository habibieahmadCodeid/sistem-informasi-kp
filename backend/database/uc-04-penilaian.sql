CREATE DATABASE IF NOT EXISTS sistem_informasi_kp CHARACTER SET utf8mb4;
USE sistem_informasi_kp;

CREATE TABLE IF NOT EXISTS penilaian (
  id_penilaian INT AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT NOT NULL,
  jenis_penilai VARCHAR(20) NOT NULL,
  id_penilai INT NOT NULL,
  aspek_nilai VARCHAR(100) NOT NULL,
  nilai INT NOT NULL,
  tanggal DATE NOT NULL,
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa)
);

INSERT IGNORE INTO penilaian
  (id_penilaian, id_mahasiswa, jenis_penilai, id_penilai, aspek_nilai, nilai, tanggal)
VALUES
  (701, 101, 'pembimbing', 1, 'Disiplin', 90, '2026-03-01'),
  (702, 101, 'pembimbing', 1, 'Kemampuan Teknis', 85, '2026-03-01'),
  (703, 101, 'pembimbing', 1, 'Komunikasi', 88, '2026-03-01'),
  (704, 101, 'pembimbing', 1, 'Kerja Sama', 92, '2026-03-01'),
  (705, 101, 'pembimbing', 1, 'Inisiatif', 87, '2026-03-01');
