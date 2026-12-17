<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../helpers/Autentikasi.php';
require_once __DIR__ . '/../models/PengajuanKP.php';
require_once __DIR__ . '/../models/Suratpengantar.php';

class SuratpengantarController {
    private $pengajuan;
    private $surat;

    public function __construct($db = null) {
        Autentikasi::pengguna();                // cek token: 401 / 403 otomatis
        $db = $db ?: $this->koneksi();          // koneksi database
        $this->pengajuan = new Pengajuan($db);
        $this->surat     = new SuratPengantar($db);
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

    // Data untuk formulir surat pengantar (+ usulan nomor)
    public function formulir($idPengajuan) {
        $data = $this->pengajuan->getById($idPengajuan);
        if (!$data) {
            return $this->respond(false, "Pengajuan KP tidak ditemukan.", null, 404);
        }
        if ($data['status'] !== 'Memenuhi Persyaratan') {
            return $this->respond(false, "Surat hanya dapat diterbitkan untuk pengajuan yang memenuhi persyaratan.", null, 422);
        }
        $romawi = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $urut   = $this->surat->jumlahSuratTahun(date('Y')) + 1;
        return $this->respond(true, $data['surat'] ? "Surat pengantar sudah diterbitkan." : "Formulir surat pengantar siap diisi.", [
            'pengajuan'      => $data,
            'surat'          => $data['surat'],
            'usulan_nomor'   => $data['surat'] ? null : sprintf('%03d/SP-KP/%s/%s', $urut, $romawi[(int) date('n')], date('Y')),
            'usulan_tanggal' => date('Y-m-d'),
        ], 200);
    }

    // Menerbitkan surat pengantar
    public function terbitkan($input) {
        $errors = $this->kosong($input, ['id_pengajuan', 'nomor_surat', 'tgl_terbit']);
        if ($errors) {
            return $this->respond(false, "Data harus dilengkapi.", null, 422, $errors);
        }
        $id    = (int) $input['id_pengajuan'];
        $nomor = trim($input['nomor_surat']);
        $tgl   = trim($input['tgl_terbit']);
        $data  = $this->pengajuan->getById($id);

        if (!$data) {
            return $this->respond(false, "Pengajuan KP tidak ditemukan.", null, 404);
        }
        if ($data['status'] !== 'Memenuhi Persyaratan') {
            return $this->respond(false, "Surat hanya dapat diterbitkan untuk pengajuan yang memenuhi persyaratan.", null, 422);
        }
        if (!$this->tanggalValid($tgl)) {
            return $this->respond(false, "Format data tidak sesuai.", null, 422, ['tgl_terbit' => 'Gunakan format tanggal YYYY-MM-DD']);
        }
        if ($data['surat']) {
            return $this->respond(false, "Surat pengantar untuk pengajuan ini sudah diterbitkan.", $data['surat'], 409);
        }
        if ($this->surat->nomorSuratAda($nomor)) {
            return $this->respond(false, "Format data tidak sesuai.", null, 422, ['nomor_surat' => 'Nomor surat sudah dipakai']);
        }
        try {
            $this->surat->insert($nomor, $id, $tgl);
        } catch (PDOException $e) {
            return $this->respond(false, "Surat pengantar gagal disimpan.", null, 500);
        }
        return $this->respond(true, "Surat pengantar berhasil diterbitkan.",
            ['nomor_surat' => $nomor, 'id_pengajuan' => $id, 'tgl_terbit' => $tgl], 201);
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
