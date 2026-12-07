
<?php
$pageTitle = $pageTitle ?? "Halaman";
$activeMenu = $activeMenu ?? "";

$menus = [
    ["Dashboard", "../dashboard.php", "dashboard"],
    ["Pengajuan KP", "pengajuan.php", "pengajuan"],
    ["Penerimaan KP", "penerimaan.php", "penerimaan"],
    ["Kegiatan Harian", "kegiatan.php", "kegiatan"],
    ["Bimbingan", "bimbingan.php", "bimbingan"],
    ["Pemantauan", "pemantauan.php", "pemantauan"],
    ["Penilaian", "penilaian.php", "penilaian"],
    ["Sidang KP", "sidang.php", "sidang"],
    ["Berita Acara Sidang", "berita-acara.php", "berita-acara"],
    ["Laporan KP", "laporan.php", "laporan"],
    ["Ketentuan KP", "ketentuan.php", "ketentuan"],
    ["Hasil Sidang", "hasil-sidang.php", "hasil-sidang"]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - Sistem KP</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="wrapper">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">KP</div>
            <div class="brand-text">
                <h2>Sistem KP</h2>
                <p>Kerja Profesi</p>
            </div>
        </div>

        <div class="menu-title">Menu Utama</div>

        <nav class="menu">
            <?php foreach ($menus as $menu): ?>
                <?php if ($menu[2] === "dashboard") continue; ?>
                <a href="<?= htmlspecialchars($menu[1]) ?>"
                   class="<?= $activeMenu === $menu[2] ? 'active' : '' ?>">
                    <span>▦</span>
                    <span class="menu-text">
                        <?= htmlspecialchars($menu[0]) ?>
                    </span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="menu-title">Pengaturan</div>
        <nav class="menu">
            <a href="../login.php">
                <span>↪</span>
                <span class="menu-text">Keluar</span>
            </a>
        </nav>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <h3><?= htmlspecialchars($pageTitle) ?></h3>
                <p>Sistem Informasi Kerja Profesi</p>
            </div>

            <div class="profile">
                <div class="avatar">KP</div>
                <div>
                    <strong>Pengguna</strong>
                    <small>Sistem Kerja Profesi</small>
                </div>
            </div>
        </header>

        <div class="content">
            <!-- AREA KONTEN DIISI OLEH KELOMPOK -->
        </div>
    </main>

</div>

</body>
</html>
