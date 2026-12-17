<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../helpers/Autentikasi.php';
require_once __DIR__ . '/../models/PenetapanDP.php';

class PenetapanDPController {
    private $penetapanDP;

    public function __construct($db = null) {
        Autentikasi::pengguna();                // cek token: 401 / 403 otomatis
        $db = $db ?: $this->koneksi();          // koneksi database
        $this->penetapanDP = new PenetapanDP($db);
    }

    // Koneksi database milik kelompok (config/Database.php)
    private function koneksi() {
        try {
            return Database::connect();
        } catch (Throwable $e) {
            echo $this->respond(false, "Koneksi database gagal.", null, 500);
            exit;
        }
    }

    // Membaca body JSON / form dari request
    public function input() {
        return Autentikasi::input();
    }

    // Jawaban jika metode HTTP tidak sesuai
    public function metodeSalah() {
        return $this->respond(false, "Metode tidak diizinkan untuk alamat ini.", null, 405);
    }

    // Daftar penugasan yang sudah ada
    public function daftarPenugasan() {
        $data = $this->penetapanDP->getAll();
        return $this->respond(true, $data ? "Daftar penugasan berhasil diambil." : "Belum ada penugasan dosen pembimbing.", $data, 200);
    }

    // Menampilkan daftar mahasiswa yang belum memiliki DP
    public function daftarMahasiswaTanpaDP() {
        $data = $this->penetapanDP->getMahasiswaTanpaDP();
        $pesan = $data ? "Daftar mahasiswa tanpa DP berhasil diambil." : "Semua mahasiswa sudah memiliki dosen pembimbing.";
        return $this->respond(true, $pesan, $data, 200);
    }

    // Menampilkan daftar DP yang tersedia
    public function daftarDPTersedia() {
        $data = $this->penetapanDP->getDPTersedia();
        $pesan = $data ? "Daftar DP tersedia berhasil diambil." : "Belum ada dosen pembimbing yang tersedia.";
        return $this->respond(true, $pesan, $data, 200);
    }

    // Cek apakah seorang mahasiswa sudah punya DP
    public function cekMahasiswa($nim) {
        if (!$this->penetapanDP->mahasiswaAda($nim)) {
            return $this->respond(false, "Mahasiswa tidak ditemukan.", null, 404);
        }
        $ada = $this->penetapanDP->getByNim($nim);
        return $this->respond(true, $ada ? "Mahasiswa sudah memiliki dosen pembimbing." : "Mahasiswa belum memiliki dosen pembimbing.", $ada, 200);
    }

    // Menyimpan penugasan DP ke mahasiswa
    public function simpanPenugasan($input) {
        $errors = $this->kosong($input, ['nim', 'nidn']);
        if ($errors) {
            return $this->respond(false, "Data harus dilengkapi.", null, 422, $errors);
        }
        $nim     = trim($input['nim']);
        $nidn    = trim($input['nidn']);
        $tanggal = isset($input['tgl_penetapan']) && trim($input['tgl_penetapan']) !== '' ? trim($input['tgl_penetapan']) : date('Y-m-d');

        if (!$this->penetapanDP->mahasiswaAda($nim)) {
            $errors['nim'] = 'Mahasiswa tidak ditemukan';
        }
        if (!$this->penetapanDP->dosenAda($nidn)) {
            $errors['nidn'] = 'Dosen tidak ditemukan';
        }
        if (!$this->tanggalValid($tanggal)) {
            $errors['tgl_penetapan'] = 'Gunakan format tanggal YYYY-MM-DD';
        }
        if ($errors) {
            return $this->respond(false, "Format data tidak sesuai.", null, 422, $errors);
        }

        // Aturan use case: satu mahasiswa hanya punya satu dosen pembimbing
        $ada = $this->penetapanDP->getByNim($nim);
        if ($ada) {
            return $this->respond(false, "Mahasiswa sudah memiliki dosen pembimbing.", $ada, 409);
        }

        try {
            $this->penetapanDP->simpanPenugasan($nim, $nidn, $tanggal);
        } catch (PDOException $e) {
            return $this->respond(false, "Penetapan dosen pembimbing gagal disimpan.", null, 500);
        }
        return $this->respond(true, "Dosen pembimbing berhasil ditetapkan.", $this->penetapanDP->getByNim($nim), 201);
    }

    // Mengatur format response JSON
    private function respond($success, $message, $data, $httpCode, $errors = []) {
        http_response_code($httpCode);
        header('Content-Type: application/json; charset=utf-8');
        // Format respons sama dengan Response::json() milik kelompok: status, pesan, data, (errors)
        $body = ['status' => (bool) $success, 'pesan' => $message, 'data' => $data];
        if ($errors) {
            $body['errors'] = $errors;
        }
        return json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    // Kolom wajib: kembalikan daftar kolom yang kosong ([] jika lengkap)
    private function kosong(array $input, array $wajib) {
        $errors = [];
        foreach ($wajib as $field) {
            if (!isset($input[$field]) || trim((string) $input[$field]) === '') {
                $errors[$field] = 'Wajib diisi';
            }
        }
        return $errors;
    }

    private function tanggalValid($tgl) {
        $d = DateTime::createFromFormat('Y-m-d', (string) $tgl);
        return $d !== false && $d->format('Y-m-d') === $tgl;
    }
}
