CREATE TABLE IF NOT EXISTS kunjungan_instansi (
  id_kunjungan INT AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT NOT NULL,
  id_pembimbing INT NOT NULL,
  id_instansi INT NOT NULL,
  tgl_kunjungan DATE NOT NULL,
  keterangan TEXT NOT NULL,
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa),
  FOREIGN KEY (id_pembimbing) REFERENCES pembimbing_kerja(id_pembimbing),
  FOREIGN KEY (id_instansi) REFERENCES instansi_perusahaan(id_instansi)
);