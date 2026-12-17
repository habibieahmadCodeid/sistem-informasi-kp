<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../helpers/Autentikasi.php';
require_once __DIR__ . '/../models/InformasiKP.php';

class InformasiController {
    private $informasiKP;

    public function __construct($db = null) {
        Autentikasi::pengguna();                // cek token: 401 / 403 otomatis
        $db = $db ?: $this->koneksi();          // koneksi database
        $this->informasiKP = new InformasiKP($db);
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

    // Menampilkan semua informasi KP (boleh difilter jenis)
    public function daftarKP($jenis = null) {
        if ($jenis !== null && $jenis !== '' && !in_array($jenis, InformasiKP::JENIS, true)) {
            return $this->respond(false, "Jenis informasi tidak dikenal.", [], 422, ['jenis' => 'Pilih salah satu jenis yang tersedia']);
        }
        $data = $this->informasiKP->getAll($jenis ?: null);
        $pesan = $data ? "Daftar informasi KP berhasil diambil." : "Data informasi belum tersedia.";
        return $this->respond(true, $pesan, $data, 200);
    }

    // Menampilkan detail informasi KP
    public function detailKP($id) {
        $data = $this->informasiKP->getById($id);
        if (!$data) {
            return $this->respond(false, "Informasi KP tidak ditemukan.", null, 404);
        }
        return $this->respond(true, "Detail informasi KP berhasil diambil.", $data, 200);
    }

    // Menambahkan informasi KP
    public function tambah($input) {
        if ($error = $this->validasi($input)) {
            return $error;
        }
        try {
            $id = $this->informasiKP->insert($input, Autentikasi::pengguna()['username']);
        } catch (PDOException $e) {
            return $this->respond(false, "Informasi gagal disimpan.", null, 500);
        }
        return $this->respond(true, "Informasi berhasil disimpan.", $this->informasiKP->getById($id), 201);
    }

    // Mengubah informasi KP
    public function ubah($id, $input) {
        if (!$this->informasiKP->getById($id)) {
            return $this->respond(false, "Informasi KP tidak ditemukan.", null, 404);
        }
        if ($error = $this->validasi($input)) {
            return $error;
        }
        try {
            $this->informasiKP->update($id, $input);
        } catch (PDOException $e) {
            return $this->respond(false, "Informasi gagal disimpan.", null, 500);
        }
        return $this->respond(true, "Informasi berhasil diperbarui.", $this->informasiKP->getById($id), 200);
    }

    // Validasi: kembalikan respons galat, atau null jika data sudah benar
    private function validasi($input) {
        $errors = $this->kosong($input, ['jenis', 'judul', 'isi']);
        if ($errors) {
            return $this->respond(false, "Data harus dilengkapi.", null, 422, $errors);
        }
        if (!in_array(trim($input['jenis']), InformasiKP::JENIS, true)) {
            return $this->respond(false, "Format data tidak sesuai.", null, 422, ['jenis' => 'Pilih salah satu jenis yang tersedia']);
        }
        return null;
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
}
