<?php

class Autentikasi {
    // Peran (klaim "role" di JWT) yang boleh memakai modul ini. UBAH jika namanya lain.
    const PERAN = ['koordinator', 'prodi'];
    // informasi_kp.username berelasi ke tabel pengguna; dipakai jika token tidak membawa username.
    const USERNAME_BAWAAN = 'koordinator';

    private static $pengguna = null;

    // Mengembalikan klaim token. Jika token tidak ada / salah / peran tidak sesuai -> jawab 401 / 403 lalu berhenti.
    public static function pengguna() {
        if (self::$pengguna !== null) return self::$pengguna;

        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
        if ($header === '' && function_exists('getallheaders')) {
            foreach (getallheaders() as $k => $v) {
                if (strtolower($k) === 'authorization') $header = $v;
            }
        }
        if (!preg_match('/^Bearer\s+(\S+)$/i', $header, $m)) {
            self::tolak('Silakan login terlebih dahulu', 401);
        }
        $bagian = explode('.', $m[1]);
        if (count($bagian) !== 3) self::tolak('Token tidak valid', 401);

        $secret = self::secret();
        if ($secret === '') self::tolak('Konfigurasi autentikasi belum tersedia.', 500);

        $head   = json_decode(self::dekode($bagian[0]), true);
        $klaim  = json_decode(self::dekode($bagian[1]), true);
        $tanda  = hash_hmac('sha256', $bagian[0] . '.' . $bagian[1], $secret, true);
        if (!is_array($head) || !is_array($klaim) || ($head['alg'] ?? '') !== 'HS256'
            || !hash_equals($tanda, self::dekode($bagian[2]))) {
            self::tolak('Token tidak valid', 401);
        }
        if (isset($klaim['exp']) && $klaim['exp'] < time()) self::tolak('Token sudah kedaluwarsa', 401);

        $peran = $klaim['role'] ?? ($klaim['peran'] ?? '');
        if (!in_array($peran, self::PERAN, true)) {
            self::tolak('Anda tidak memiliki akses ke fitur ini', 403);
        }
        $klaim['username'] = $klaim['username'] ?? ($klaim['sub'] ?? self::USERNAME_BAWAAN);
        return self::$pengguna = $klaim;
    }

    // Isi body request: JSON, atau form biasa jika bukan JSON.
    public static function input() {
        $json = json_decode(file_get_contents('php://input'), true);
        return is_array($json) ? $json : $_POST;
    }

    private static function secret() {
        $file = __DIR__ . '/../config/config.php';
        if (!is_file($file)) return '';
        $config = require $file;
        return isset($config['token']['secret']) ? $config['token']['secret'] : '';
    }

    private static function dekode($s) {
        return base64_decode(strtr($s, '-_', '+/') . str_repeat('=', (4 - strlen($s) % 4) % 4));
    }

    private static function tolak($pesan, $kode) {
        http_response_code($kode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => false, 'pesan' => $pesan, 'data' => null], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}
