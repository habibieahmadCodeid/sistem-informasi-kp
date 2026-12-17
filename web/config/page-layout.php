
<?php
$pageTitle = $pageTitle ?? "Halaman";
$activeMenu = $activeMenu ?? "";

// Menentukan lokasi folder web secara otomatis
$basePath = (strpos($_SERVER['SCRIPT_NAME'], '/pages/') !== false)
    ? '../'
    : '';

$menus = [
    ["Dashboard", "dashboard.php", "dashboard", "▦"],
    ["Pengajuan KP", "pages/pengajuan.php", "pengajuan", "📄"],
    ["Informasi KP", "pages/informasi.php", "informasi", "📢"],
    ["Penetapan DP", "pages/penetapanDP.php", "penetapanDP", "👨‍🏫"],
    ["Penerimaan KP", "pages/penerimaan.php", "penerimaan", "🏢"],
    ["Kegiatan Harian", "pages/kegiatan.php", "kegiatan", "📅"],
    ["Bimbingan", "pages/bimbingan.php", "bimbingan", "👨‍🏫"],
    ["Tugas", "pages/tugas.php", "tugas", "📝"],
    ["Pemantauan", "pages/pemantauan.php", "pemantauan", "📊"],
    ["Penilaian", "pages/penilaian.php", "penilaian", "⭐"],
    ["Sidang KP", "pages/sidang.php", "sidang", "🎓"],
    ["Berita Acara Sidang", "pages/berita-acara.php", "berita-acara", "📋"],
    ["Laporan KP", "pages/laporan.php", "laporan", "📚"],
    ["Ketentuan KP", "pages/ketentuan.php", "ketentuan", "📑"],
    ["Hasil Sidang", "pages/hasil-sidang.php", "hasil-sidang", "🏆"]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - Sistem KP</title>

    <link rel="stylesheet"
          href="<?= $basePath ?>assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
                <a href="<?= $basePath . $menu[1] ?>"
                   class="<?= $activeMenu === $menu[2] ? 'active' : '' ?>">

                    <span><?= $menu[3] ?></span>

                    <span class="menu-text">
                        <?= htmlspecialchars($menu[0]) ?>
                    </span>

                </a>
            <?php endforeach; ?>
        </nav>

        <div class="menu-title">Pengaturan</div>

        <nav class="menu">
            <a href="<?= $basePath ?>login.php">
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
                    <strong>Administrator</strong>
                    <small>Admin Sistem</small>
                </div>
            </div>

        </header>

        <div class="content">
            <?php
            if (isset($pageContent)) {
                echo $pageContent;
            }
            ?>
        </div>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
