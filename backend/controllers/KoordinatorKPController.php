<?php

require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../models/KoordinatorKP.php';

class KoordinatorKPController
{
    private $db;
    private $data;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->data = new KoordinatorKP($db);
    }

    public function tampilMahasiswa()
    {
        $this->tampilkanDaftar(
            function () {
                return $this->data->daftarMahasiswa();
            },
            'Daftar mahasiswa berhasil diambil.',
            'Belum ada data mahasiswa.',
            'Gagal mengambil daftar mahasiswa.'
        );
    }

    public function tampilDosen()
    {
        $this->tampilkanDaftar(
            function () {
                return $this->data->daftarDosen();
            },
            'Daftar dosen berhasil diambil.',
            'Belum ada data dosen.',
            'Gagal mengambil daftar dosen.'
        );
    }

    public function tampilInstansi()
    {
        $this->tampilkanDaftar(
            function () {
                return $this->data->daftarInstansi();
            },
            'Daftar instansi berhasil diambil.',
            'Belum ada data instansi.',
            'Gagal mengambil daftar instansi.'
        );
    }

    public function tampilPelaksanaan()
    {
        $this->tampilkanDaftar(
            function () {
                return $this->data->daftarPelaksanaan();
            },
            'Daftar pelaksanaan KP berhasil diambil.',
            'Belum ada pelaksanaan KP.',
            'Gagal mengambil daftar pelaksanaan KP.'
        );
    }

    public function detailPelaksanaan($idPelaksanaan)
    {
        if (!$this->isPositiveInteger($idPelaksanaan)) {
            Response::json(false, 'Data pelaksanaan tidak tersedia.', null, 404);
        }

        try {
            $data = $this->data->detailPelaksanaan($idPelaksanaan);

            if ($data === false) {
                Response::json(false, 'Data pelaksanaan tidak ditemukan.', null, 404);
            }

            Response::json(true, 'Detail pelaksanaan berhasil diambil.', $data, 200);
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal mengambil detail pelaksanaan.', null, 500);
        }
    }

    public function tampilDokumen($idPelaksanaan)
    {
        if (!$this->isPositiveInteger($idPelaksanaan)) {
            Response::json(false, 'Data pelaksanaan tidak tersedia.', null, 404);
        }

        $this->tampilkanDaftar(
            function () use ($idPelaksanaan) {
                return $this->data->daftarDokumen($idPelaksanaan);
            },
            'Daftar dokumen berhasil diambil.',
            'Belum ada dokumen untuk pelaksanaan ini.',
            'Gagal mengambil daftar dokumen.'
        );
    }

    public function tampilSidang()
    {
        $this->tampilkanDaftar(
            function () {
                return $this->data->daftarSidang();
            },
            'Daftar sidang berhasil diambil.',
            'Belum ada jadwal sidang.',
            'Gagal mengambil daftar sidang.'
        );
    }

    public function cekPelaksanaanMahasiswa($nim)
    {
        if (!is_string($nim) || trim($nim) === '' || strlen($nim) > 20) {
            Response::json(false, 'NIM tidak valid.', null, 422);
        }

        $this->tampilkanDaftar(
            function () use ($nim) {
                return $this->data->pelaksanaanMahasiswa(trim($nim));
            },
            'Data persyaratan mahasiswa berhasil diambil.',
            'Data pelaksanaan mahasiswa belum tersedia.',
            'Gagal mengambil data persyaratan mahasiswa.'
        );
    }

    public function ubahPelaksanaan($idPelaksanaan, array $data)
    {
        if (!$this->isPositiveInteger($idPelaksanaan)) {
            Response::json(false, 'Data pelaksanaan tidak ditemukan.', null, 404);
        }

        $tglMulai = isset($data['tglMulai']) ? $data['tglMulai'] : null;
        $tglSelesai = isset($data['tglSelesai']) ? $data['tglSelesai'] : null;
        $status = isset($data['status']) ? $data['status'] : null;

        $errors = [];

        if (!$this->isValidDate($tglMulai)) {
            $errors['tglMulai'] = 'Tanggal mulai wajib diisi dengan format YYYY-MM-DD.';
        }

        if (!$this->isValidDate($tglSelesai)) {
            $errors['tglSelesai'] = 'Tanggal selesai wajib diisi dengan format YYYY-MM-DD.';
        } elseif ($this->isValidDate($tglMulai) && $tglSelesai < $tglMulai) {
            $errors['tglSelesai'] = 'Tanggal selesai tidak boleh sebelum tanggal mulai.';
        }

        if (!in_array($status, ['Berlangsung', 'Selesai'], true)) {
            $errors['status'] = 'Status pelaksanaan tidak valid.';
        }

        if ($errors) {
            Response::json(false, 'Periksa kembali data pelaksanaan.', null, 422, $errors);
        }

        try {
            $check = $this->db->prepare(
                'SELECT id_pelaksanaan
                 FROM pelaksanaan_kp
                 WHERE id_pelaksanaan = :id
                 LIMIT 1'
            );
            $check->execute([':id' => (int) $idPelaksanaan]);

            if (!$check->fetch()) {
                Response::json(false, 'Data pelaksanaan tidak ditemukan.', null, 404);
            }

            $update = $this->db->prepare(
                'UPDATE pelaksanaan_kp
                 SET tgl_mulai = :tgl_mulai,
                     tgl_selesai = :tgl_selesai,
                     status = :status
                 WHERE id_pelaksanaan = :id'
            );
            $update->execute([
                ':tgl_mulai' => $tglMulai,
                ':tgl_selesai' => $tglSelesai,
                ':status' => $status,
                ':id' => (int) $idPelaksanaan,
            ]);

            Response::json(true, 'Pelaksanaan KP berhasil diperbarui.', ['tersimpan' => true], 200);
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal memperbarui pelaksanaan KP.', null, 500);
        }
    }

    public function ubahStatusDokumen($idDokumen, array $data)
    {
        $status = isset($data['status']) ? $data['status'] : null;
        $statusValid = ['Belum Diperiksa', 'Diterima', 'Perlu Perbaikan'];

        if (!is_string($idDokumen) || trim($idDokumen) === '' || strlen($idDokumen) > 20) {
            Response::json(false, 'Data dokumen tidak ditemukan.', null, 404);
        }

        if (!in_array($status, $statusValid, true)) {
            Response::json(false, 'Status dokumen tidak valid.', null, 422);
        }

        try {
            $check = $this->db->prepare(
                'SELECT id_dokumen_kp
                 FROM dokumen_kp
                 WHERE id_dokumen_kp = :id
                 LIMIT 1'
            );
            $check->execute([':id' => trim($idDokumen)]);

            if (!$check->fetch()) {
                Response::json(false, 'Dokumen tidak ditemukan.', null, 404);
            }

            $update = $this->db->prepare(
                'UPDATE dokumen_kp
                 SET status = :status
                 WHERE id_dokumen_kp = :id'
            );
            $update->execute([
                ':status' => $status,
                ':id' => trim($idDokumen),
            ]);

            Response::json(true, 'Status dokumen berhasil diperbarui.', ['tersimpan' => true], 200);
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal memperbarui status dokumen.', null, 500);
        }
    }

    public function jadwalkanSidang(array $data)
    {
        $idPelaksanaan = isset($data['idPelaksanaan']) ? $data['idPelaksanaan'] : null;
        $tglSidang = isset($data['tglSidang']) ? $data['tglSidang'] : null;
        $waktu = isset($data['waktu']) ? $data['waktu'] : null;
        $ruang = isset($data['ruang']) ? trim($data['ruang']) : '';

        $errors = [];

        if (!$this->isPositiveInteger($idPelaksanaan)) {
            $errors['idPelaksanaan'] = 'Pelaksanaan KP wajib dipilih.';
        }

        if (!$this->isValidDate($tglSidang) || $tglSidang < date('Y-m-d')) {
            $errors['tglSidang'] = 'Tanggal sidang tidak valid atau sudah lewat.';
        }

        if (!$this->isValidTime($waktu)) {
            $errors['waktu'] = 'Waktu sidang wajib menggunakan format HH:MM.';
        }

        if ($ruang === '' || strlen($ruang) > 50) {
            $errors['ruang'] = 'Ruang sidang wajib diisi, maksimal 50 karakter.';
        }

        if ($errors) {
            Response::json(false, 'Periksa kembali jadwal sidang.', null, 422, $errors);
        }

        try {
            $check = $this->db->prepare(
                'SELECT status
                 FROM pelaksanaan_kp
                 WHERE id_pelaksanaan = :id
                 LIMIT 1'
            );
            $check->execute([':id' => (int) $idPelaksanaan]);
            $pelaksanaan = $check->fetch();

            if (!$pelaksanaan) {
                Response::json(false, 'Data pelaksanaan tidak ditemukan.', null, 404);
            }

            if ($pelaksanaan['status'] !== 'Selesai') {
                Response::json(false, 'Sidang hanya dapat dijadwalkan setelah KP selesai.', null, 422);
            }

            $dokumen = $this->db->prepare(
                'SELECT COUNT(*) AS jumlah,
                        COALESCE(SUM(status = \'Diterima\'), 0) AS diterima
                 FROM dokumen_kp
                 WHERE id_pelaksanaan = :id'
            );
            $dokumen->execute([':id' => (int) $idPelaksanaan]);
            $jumlahDokumen = $dokumen->fetch();

            if ((int) $jumlahDokumen['jumlah'] === 0
                || (int) $jumlahDokumen['jumlah'] !== (int) $jumlahDokumen['diterima']) {
                Response::json(false, 'Dokumen KP belum lengkap atau belum semua diterima.', null, 422);
            }

            $existing = $this->db->prepare(
                'SELECT id_sidang
                 FROM sidang_kp
                 WHERE id_pelaksanaan = :id
                 LIMIT 1'
            );
            $existing->execute([':id' => (int) $idPelaksanaan]);

            if ($existing->fetch()) {
                Response::json(false, 'Sidang untuk pelaksanaan ini sudah dijadwalkan.', null, 409);
            }

            $idSidang = 'SID' . strtoupper(bin2hex(random_bytes(5)));
            $waktuDatabase = strlen($waktu) === 5 ? $waktu . ':00' : $waktu;

            $insert = $this->db->prepare(
                'INSERT INTO sidang_kp
                    (id_sidang, id_pelaksanaan, tgl_sidang, waktu, ruang)
                 VALUES
                    (:id_sidang, :id_pelaksanaan, :tgl_sidang, :waktu, :ruang)'
            );
            $insert->execute([
                ':id_sidang' => $idSidang,
                ':id_pelaksanaan' => (int) $idPelaksanaan,
                ':tgl_sidang' => $tglSidang,
                ':waktu' => $waktuDatabase,
                ':ruang' => $ruang,
            ]);

            Response::json(true, 'Jadwal sidang berhasil disimpan.', ['idSidang' => $idSidang], 201);
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal menyimpan jadwal sidang.', null, 500);
        }
    }

    public function simpanBeritaAcara($idSidang, array $data)
    {
        $beritaAcara = isset($data['beritaAcara']) ? trim($data['beritaAcara']) : '';
        $hasil = isset($data['hasil']) ? $data['hasil'] : null;
        $hasilValid = ['Lulus', 'Lulus Revisi', 'Tidak Lulus'];

        if (!is_string($idSidang) || trim($idSidang) === '' || strlen($idSidang) > 20) {
            Response::json(false, 'Data sidang tidak ditemukan.', null, 404);
        }

        if ($beritaAcara === '') {
            Response::json(false, 'Berita acara wajib diisi.', null, 422);
        }

        if (!in_array($hasil, $hasilValid, true)) {
            Response::json(false, 'Hasil sidang tidak valid.', null, 422);
        }

        try {
            $check = $this->db->prepare(
                'SELECT tgl_sidang, waktu, status
                 FROM sidang_kp
                 WHERE id_sidang = :id
                 LIMIT 1'
            );
            $check->execute([':id' => trim($idSidang)]);
            $sidang = $check->fetch();

            if (!$sidang) {
                Response::json(false, 'Data sidang tidak ditemukan.', null, 404);
            }

            if (new DateTimeImmutable($sidang['tgl_sidang'] . ' ' . $sidang['waktu']) > new DateTimeImmutable()) {
                Response::json(false, 'Berita acara belum dapat diisi sebelum sidang dilaksanakan.', null, 422);
            }

            $update = $this->db->prepare(
                'UPDATE sidang_kp
                 SET berita_acara = :berita_acara,
                     hasil = :hasil,
                     status = \'Selesai\'
                 WHERE id_sidang = :id'
            );
            $update->execute([
                ':berita_acara' => $beritaAcara,
                ':hasil' => $hasil,
                ':id' => trim($idSidang),
            ]);

            Response::json(true, 'Berita acara berhasil disimpan.', ['tersimpan' => true], 200);
        } catch (Throwable $exception) {
            Response::json(false, 'Gagal menyimpan berita acara.', null, 500);
        }
    }

    private function tampilkanDaftar($callback, $pesanBerhasil, $pesanKosong, $pesanGagal)
    {
        try {
            $data = $callback();
            $pesan = count($data) > 0 ? $pesanBerhasil : $pesanKosong;
            Response::json(true, $pesan, $data, 200);
        } catch (Throwable $exception) {
            Response::json(false, $pesanGagal, null, 500);
        }
    }

    private function isPositiveInteger($value)
    {
        return filter_var($value, FILTER_VALIDATE_INT) !== false && (int) $value > 0;
    }

    private function isValidDate($value)
    {
        if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return false;
        }

        $date = DateTime::createFromFormat('!Y-m-d', $value);
        $errors = DateTime::getLastErrors();

        return $date !== false
            && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))
            && $date->format('Y-m-d') === $value;
    }

    private function isValidTime($value)
    {
        if (!is_string($value) || !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $value)) {
            return false;
        }

        $format = strlen($value) === 5 ? '!H:i' : '!H:i:s';
        $time = DateTime::createFromFormat($format, $value);
        $errors = DateTime::getLastErrors();

        return $time !== false
            && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0));
    }
}