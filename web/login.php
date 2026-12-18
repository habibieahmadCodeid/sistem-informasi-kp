
<?php
session_start();
 
/*
 * Daftar akun. Satu baris = satu akun. Tinggal tambah blok untuk peran lain.
 *  - username, password : kredensial login
 *  - role, nama         : disimpan di sesi
 *  - tujuan             : halaman setelah login berhasil
 *  - klaim (opsional)   : isi token API. Hanya perlu kalau halaman tujuan memanggil API.
 */
$daftarAkun = [
    [
        'username' => 'username',
        'password' => 'password',
        'role'     => 'admin',
        'nama'     => 'Administrator',
        'tujuan'   => 'dashboard.php',
    ],
    [
        'username' => 'dosenpenguji',
        'password' => 'penguji321',
        'role'     => 'penguji',
        'nama'     => 'Dosen Penguji',
        'tujuan'   => 'dashboardpenguji.php',
        'klaim'    => ['role' => 'penguji', 'idPenguji' => 1],
    ],
];
 
/** Membuat token API (JWT HS256, berlaku 8 jam). Mengembalikan null kalau konfigurasi belum ada. */
function buatTokenApi(array $klaim)
{
    $fileConfig = __DIR__ . '/../backend/config/config.php';
    $config = is_file($fileConfig) ? (require $fileConfig) : [];
    $secret = isset($config['token']['secret']) ? $config['token']['secret'] : '';
    if ($secret === '') {
        return null;
    }
 
    $b64 = function ($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    };
    $klaim['exp'] = time() + 28800;
    $header = $b64(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
    $payload = $b64(json_encode($klaim));
    return $header . '.' . $payload . '.' . $b64(hash_hmac('sha256', $header . '.' . $payload, $secret, true));
}
 
$pesan = '';
 
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = (isset($_POST['username']) && is_string($_POST['username'])) ? trim($_POST['username']) : '';
    $password = (isset($_POST['password']) && is_string($_POST['password'])) ? $_POST['password'] : '';
 
    $cocok = null;
    foreach ($daftarAkun as $akun) {
        if (hash_equals($akun['username'], $username) && hash_equals($akun['password'], $password)) {
            $cocok = $akun;
            break;
        }
    }
 
    if ($cocok === null) {
        $pesan = 'Username atau password salah.';
    } else {
        $token = null;
        if (isset($cocok['klaim'])) {
            $klaim = $cocok['klaim'];
            $klaim['nama'] = $cocok['nama'];
            $token = buatTokenApi($klaim);
        }
 
        if (isset($cocok['klaim']) && $token === null) {
            $pesan = 'Konfigurasi token belum tersedia. Pastikan backend/config/config.php ada.';
        } else {
            session_regenerate_id(true);
            $_SESSION['u'] = [
                'role'  => $cocok['role'],
                'nama'  => $cocok['nama'],
                'token' => $token,
            ];
            header('Location: ' . $cocok['tujuan']);
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem KP</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
 
<div class="login-container">
 
    <div class="login-card">
 
        <div class="login-logo">KP</div>
 
        <h1>Selamat Datang</h1>
        <p class="login-subtitle">
            Sistem Informasi Kerja Profesi
        </p>
 
        <?php if ($pesan !== ''): ?>
            <div role="alert" style="color:#d94848; margin-bottom:12px;"><?= htmlspecialchars($pesan) ?></div>
        <?php endif; ?>
 
        <form action="login.php" method="POST">
 
            <div class="form-group">
                <label for="username">Username atau Email</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Masukkan username atau email"
                    value="<?= htmlspecialchars(isset($_POST['username']) && is_string($_POST['username']) ? $_POST['username'] : '') ?>"
                    required
                >
            </div>
 
            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>
 
            <button type="submit" class="login-button">
                Masuk
            </button>
 
        </form>
 
        <p class="login-footer">
            Sistem Kerja Profesi © 2026
        </p>
 
    </div>
 
</div>
 
</body>
</html>
 