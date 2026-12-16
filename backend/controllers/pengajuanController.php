<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../helpers/Autentikasi.php';
require_once __DIR__ . '/../models/PengajuanKP.php';

class PengajuanController {
    private $pengajuan;

    public function __construct($db = null) {
        Autentikasi::pengguna();                // cek token: 401 / 403 otomatis
        $db = $db ?: $this->koneksi();          // koneksi database
        $this->pengajuan = new Pengajuan($db);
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

    // Menampilkan semua pengajuan KP (boleh difilter status)
    public function daftarPengajuan($status = null) {
        if ($status !== null && $status !== '' && !in_array($status, Pengajuan::STATUS, true)) {
            return $this->respond(false, "Status tidak dikenal.", [], 422, ['status' => 'Pilih salah satu status yang tersedia']);
        }
        $data = $this->pengajuan->getAll($status ?: null);
        return $this->respond(true, $data ? "Daftar pengajuan KP berhasil diambil." : "Belum ada pengajuan KP.", $data, 200);
    }

    // Menampilkan detail pengajuan KP (beserta dokumen dan surat)
    public function detailPengajuan($id) {
        $data = $this->pengajuan->getById($id);
        if (!$data) {
            return $this->respond(false, "Pengajuan KP tidak ditemukan.", null, 404);
        }
        return $this->respond(true, "Detail pengajuan KP berhasil diambil.", $data, 200);
    }

    // Memeriksa satu dokumen pengajuan
    public function periksaDokumen($idDokumen, $input) {
        $dokumen = $this->pengajuan->getDokumen($idDokumen);
        if (!$dokumen) {
            return $this->respond(false, "Dokumen tidak ditemukan.", null, 404);
        }
        $errors = $this->kosong($input, ['status_pemeriksaan']);
        if ($errors) {
            return $this->respond(false, "Data harus dilengkapi.", null, 422, $errors);
        }
        $status = trim($input['status_pemeriksaan']);
        if (!in_array($status, Pengajuan::STATUS_DOKUMEN, true)) {
            return $this->respond(false, "Format data tidak sesuai.", null, 422, ['status_pemeriksaan' => 'Pilih salah satu status yang tersedia']);
        }
        try {
            $this->pengajuan->updateDokumen($idDokumen, $status);
        } catch (PDOException $e) {
            return $this->respond(false, "Status dokumen gagal disimpan.", null, 500);
        }
        $dokumen['status_pemeriksaan'] = $status;
        return $this->respond(true, "Status dokumen berhasil disimpan.", $dokumen, 200);
    }

    // Menyimpan hasil pemeriksaan pengajuan
    public function simpanStatus($id, $input) {
        $data = $this->pengajuan->getById($id);
        if (!$data) {
            return $this->respond(false, "Pengajuan KP tidak ditemukan.", null, 404);
        }
        $errors = $this->kosong($input, ['status']);
        if ($errors) {
            return $this->respond(false, "Data harus dilengkapi.", null, 422, $errors);
        }
        $status  = trim($input['status']);
        $catatan = isset($input['catatan']) && trim($input['catatan']) !== '' ? trim($input['catatan']) : null;

        if ($status !== 'Perlu Perbaikan' && $status !== 'Memenuhi Persyaratan') {
            return $this->respond(false, "Format data tidak sesuai.", null, 422, ['status' => 'Pilih Perlu Perbaikan atau Memenuhi Persyaratan']);
        }
        if ($status === 'Perlu Perbaikan' && $catatan === null) {
            return $this->respond(false, "Data harus dilengkapi.", null, 422, ['catatan' => 'Tuliskan bagian yang perlu diperbaiki']);
        }
        if ($status === 'Memenuhi Persyaratan') {
            $belumLengkap = 0;
            foreach ($data['dokumen'] as $d) {
                if ($d['status_pemeriksaan'] !== 'Lengkap') $belumLengkap++;
            }
            if (count($data['dokumen']) === 0 || $belumLengkap > 0) {
                return $this->respond(false, "Dokumen belum lengkap, pengajuan belum bisa dinyatakan memenuhi persyaratan.", null, 422,
                    ['status' => 'Semua dokumen harus berstatus Lengkap']);
            }
        }
        try {
            $this->pengajuan->updateStatus($id, $status, $catatan);
        } catch (PDOException $e) {
            return $this->respond(false, "Hasil pemeriksaan gagal disimpan.", null, 500);
        }
        return $this->respond(true, "Hasil pemeriksaan berhasil disimpan.", $this->pengajuan->getById($id), 200);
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

public function cari($keyword) {
    $keyword = trim($keyword);

    if ($keyword === '') {
        return $this->respond(
            false,
            "Kata pencarian harus diisi.",
            null,
            422
        );
    }

    $data = $this->pengajuan->cariPengajuan($keyword);

    return $this->respond(
        true,
        count($data) > 0
            ? "Pengajuan KP berhasil ditemukan."
            : "Pengajuan KP tidak ditemukan.",
        $data,
        200
    );
}

}
