USE sistem_informasi_kp;

-- Tambahkan kontak mahasiswa tanpa menghapus kolom lama.
ALTER TABLE mahasiswa
  ADD COLUMN email VARCHAR(100) NULL,
  ADD COLUMN no_hp VARCHAR(15) NULL,
  ADD UNIQUE KEY uq_mahasiswa_email (email);

ALTER TABLE instansi_perusahaan
  ADD COLUMN no_hp VARCHAR(15) NULL;

-- Tambahkan status, kolom lama tetap dipertahankan.
ALTER TABLE pelaksanaan_kp
  ADD COLUMN status ENUM('Berlangsung', 'Selesai')
    NOT NULL DEFAULT 'Berlangsung';

UPDATE pelaksanaan_kp
SET status = IF(tgl_selesai < CURDATE(), 'Selesai', 'Berlangsung');

-- Dosen akademik; berbeda dari pembimbing kerja di perusahaan.
CREATE TABLE IF NOT EXISTS dosen_pembimbing (
  nip VARCHAR(20) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  no_hp VARCHAR(15) NOT NULL,
  PRIMARY KEY (nip),
  UNIQUE KEY uq_dosen_pembimbing_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS dokumen_kp (
  id_dokumen_kp VARCHAR(20) NOT NULL,
  id_pelaksanaan INT NOT NULL,
  jenis_dokumen VARCHAR(50) NOT NULL,
  nama_file VARCHAR(255) NOT NULL,
  status ENUM('Belum Diperiksa', 'Diterima', 'Perlu Perbaikan')
    NOT NULL DEFAULT 'Belum Diperiksa',
  PRIMARY KEY (id_dokumen_kp),
  KEY idx_dokumen_pelaksanaan (id_pelaksanaan),
  CONSTRAINT fk_dokumen_pelaksanaan
    FOREIGN KEY (id_pelaksanaan)
    REFERENCES pelaksanaan_kp (id_pelaksanaan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS sidang_kp (
  id_sidang VARCHAR(20) NOT NULL,
  id_pelaksanaan INT NOT NULL,
  tgl_sidang DATE NOT NULL,
  waktu TIME NOT NULL,
  ruang VARCHAR(50) NOT NULL,
  status ENUM('Dijadwalkan', 'Selesai')
    NOT NULL DEFAULT 'Dijadwalkan',
  berita_acara TEXT NULL,
  hasil ENUM('Lulus', 'Lulus Revisi', 'Tidak Lulus') NULL,
  PRIMARY KEY (id_sidang),
  UNIQUE KEY uq_sidang_pelaksanaan (id_pelaksanaan),
  CONSTRAINT fk_sidang_pelaksanaan
    FOREIGN KEY (id_pelaksanaan)
    REFERENCES pelaksanaan_kp (id_pelaksanaan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Isi contoh kontak untuk mahasiswa yang sudah ada.
UPDATE mahasiswa
SET email = CONCAT(nim, '@mahasiswa.example')
WHERE email IS NULL OR email = '';

UPDATE mahasiswa
SET no_hp = CONCAT('081200000', LPAD(id_mahasiswa, 4, '0'))
WHERE no_hp IS NULL OR no_hp = '';

UPDATE instansi_perusahaan
SET no_hp = CASE id_instansi
  WHEN 1 THEN '0215550101'
  WHEN 2 THEN '0225550102'
  WHEN 3 THEN '0251550103'
END
WHERE id_instansi IN (1, 2, 3)
  AND (no_hp IS NULL OR no_hp = '');

-- Tambah mahasiswa contoh kelima jika belum ada.
INSERT INTO mahasiswa
  (nim, nama, program_studi, id_instansi, email, no_hp)
SELECT
  '2025081042',
  'Nabila Putri',
  'Sistem Informasi',
  1,
  'nabila.putri@example.com',
  '081234567805'
WHERE NOT EXISTS (
  SELECT 1 FROM mahasiswa WHERE nim = '2025081042'
);

-- Tiga contoh dosen pembimbing.
INSERT IGNORE INTO dosen_pembimbing (nip, nama, email, no_hp) VALUES
  ('198501012010011001', 'Dr. Rina Wulandari', 'rina.wulandari@example.com', '081234568101'),
  ('198604152011011002', 'Budi Santoso, M.Kom.', 'budi.santoso@example.com', '081234568102'),
  ('197911202008121003', 'Dewi Anggraini, M.T.', 'dewi.anggraini@example.com', '081234568103');

-- Contoh pelaksanaan KP pertama.
INSERT INTO pelaksanaan_kp
  (id_mahasiswa, id_pembimbing, tgl_mulai, tgl_selesai, status)
SELECT
  m.id_mahasiswa,
  pb.id_pembimbing,
  '2026-10-01',
  '2027-01-31',
  'Berlangsung'
FROM mahasiswa m
JOIN pembimbing_kerja pb ON pb.id_instansi = m.id_instansi
WHERE m.nim = '2025081041'
  AND NOT EXISTS (
    SELECT 1
    FROM pelaksanaan_kp pk
    WHERE pk.id_mahasiswa = m.id_mahasiswa
  )
LIMIT 1;

-- Contoh pelaksanaan KP kedua yang sudah selesai.
INSERT INTO pelaksanaan_kp
  (id_mahasiswa, id_pembimbing, tgl_mulai, tgl_selesai, status)
SELECT
  m.id_mahasiswa,
  pb.id_pembimbing,
  '2026-06-01',
  '2026-09-01',
  'Selesai'
FROM mahasiswa m
JOIN pembimbing_kerja pb ON pb.id_instansi = m.id_instansi
WHERE m.nim = '2025081039'
  AND NOT EXISTS (
    SELECT 1
    FROM pelaksanaan_kp pk
    WHERE pk.id_mahasiswa = m.id_mahasiswa
  )
LIMIT 1;

-- Contoh dokumen KP.
INSERT INTO dokumen_kp
  (id_dokumen_kp, id_pelaksanaan, jenis_dokumen, nama_file, status)
SELECT
  'DKP001',
  pk.id_pelaksanaan,
  'Logbook',
  'dokumen/logbook-mahasiswa-1.pdf',
  'Belum Diperiksa'
FROM pelaksanaan_kp pk
JOIN mahasiswa m ON m.id_mahasiswa = pk.id_mahasiswa
WHERE m.nim = '2025081041'
  AND NOT EXISTS (
    SELECT 1 FROM dokumen_kp WHERE id_dokumen_kp = 'DKP001'
  );

INSERT INTO dokumen_kp
  (id_dokumen_kp, id_pelaksanaan, jenis_dokumen, nama_file, status)
SELECT
  'DKP002',
  pk.id_pelaksanaan,
  'Laporan Akhir',
  'dokumen/laporan-akhir-mahasiswa-2.pdf',
  'Diterima'
FROM pelaksanaan_kp pk
JOIN mahasiswa m ON m.id_mahasiswa = pk.id_mahasiswa
WHERE m.nim = '2025081039'
  AND NOT EXISTS (
    SELECT 1 FROM dokumen_kp WHERE id_dokumen_kp = 'DKP002'
  );

-- Contoh jadwal sidang untuk pelaksanaan yang selesai.
INSERT INTO sidang_kp
  (id_sidang, id_pelaksanaan, tgl_sidang, waktu, ruang, status)
SELECT
  'SDK001',
  pk.id_pelaksanaan,
  '2026-12-20',
  '09:00:00',
  'Ruang Sidang 1',
  'Dijadwalkan'
FROM pelaksanaan_kp pk
JOIN mahasiswa m ON m.id_mahasiswa = pk.id_mahasiswa
WHERE m.nim = '2025081039'
  AND NOT EXISTS (
    SELECT 1
    FROM sidang_kp
    WHERE id_pelaksanaan = pk.id_pelaksanaan
  );