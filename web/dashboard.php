
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Sistem KP</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="wrapper">

    <!-- SIDEBAR -->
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
            <a href="dashboard.php" class="active">
                <span>▦</span>
                <span class="menu-text">Dashboard</span>
            </a>

            <a href="pages/pengajuan.php">
                <span>📄</span>
                <span class="menu-text">Pengajuan KP</span>
            </a>

            <a href="pages/penerimaan.php">
                <span>🏢</span>
                <span class="menu-text">Penerimaan KP</span>
            </a>

            <a href="pages/kegiatan.php">
                <span>📅</span>
                <span class="menu-text">Kegiatan Harian</span>
            </a>

            <a href="pages/bimbingan.php">
                <span>👨‍🏫</span>
                <span class="menu-text">Bimbingan</span>
            </a>

            <a href="pages/pemantauan.php">
                <span>📊</span>
                <span class="menu-text">Pemantauan</span>
            </a>
        </nav>

        <div class="menu-title">Akademik</div>

        <nav class="menu">
            <a href="pages/penilaian.php">
                <span>⭐</span>
                <span class="menu-text">Penilaian</span>
            </a>

            <a href="pages/sidang.php">
                <span>🎓</span>
                <span class="menu-text">Sidang KP</span>
            </a>

            <a href="pages/berita-acara.php">
                <span>📋</span>
                <span class="menu-text">Berita Acara Sidang</span>
            </a>

            <a href="pages/laporan.php">
                <span>📚</span>
                <span class="menu-text">Laporan KP</span>
            </a>

            <a href="pages/ketentuan.php">
                <span>📋</span>
                <span class="menu-text">Ketentuan KP</span>
            </a>

            <a href="pages/hasil-sidang.php">
                <span>📊</span>
                <span class="menu-text">Hasil Sidang</span>
            </a>
        </nav>

        <div class="menu-title">Pengaturan</div>

        <nav class="menu">
            <a href="#">
                <span>⚙️</span>
                <span class="menu-text">Pengaturan</span>
            </a>

            <a href="login.php">
                <span>↪</span>
                <span class="menu-text">Keluar</span>
            </a>
        </nav>

    </aside>

    <!-- MAIN -->
    <main class="main">

        <header class="topbar">
            <div>
                <h3>Dashboard</h3>
                <p>Sistem Informasi Kerja Profesi</p>
            </div>

            <div class="profile">
                <div class="avatar">AD</div>
                <div>
                    <strong>Administrator</strong>
                    <small>Admin Sistem</small>
                </div>
            </div>
        </header>

        <div class="content">

            <div class="welcome">
                <h1>Selamat Datang! 👋</h1>
                <p>Berikut ringkasan aktivitas Sistem Kerja Profesi.</p>
            </div>

            <!-- STATISTIK -->
            <div class="stats">

                <div class="stat-card">
                    <div class="stat-top">
                        <p>Total Mahasiswa</p>
                        <div class="stat-icon blue">👨‍🎓</div>
                    </div>
                    <h2>120</h2>
                    <p>Mahasiswa terdaftar</p>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <p>Pengajuan KP</p>
                        <div class="stat-icon orange">📄</div>
                    </div>
                    <h2>24</h2>
                    <p>Pengajuan masuk</p>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <p>Sedang Melaksanakan KP</p>
                        <div class="stat-icon green">💼</div>
                    </div>
                    <h2>38</h2>
                    <p>Mahasiswa aktif KP</p>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <p>Laporan Menunggu</p>
                        <div class="stat-icon purple">📚</div>
                    </div>
                    <h2>12</h2>
                    <p>Perlu pemeriksaan</p>
                </div>

            </div>

            <!-- CONTENT GRID -->
            <div class="section-grid">

                <section class="panel">

                    <div class="panel-header">
                        <h3>Pengajuan KP Terbaru</h3>
                        <a href="pages/pengajuan.php">Lihat Semua</a>
                    </div>

                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Mahasiswa</th>
                                    <th>Instansi</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td>Andi Pratama</td>
                                    <td>PT Teknologi</td>
                                    <td>02/12/2026</td>
                                    <td><span class="status pending">Menunggu</span></td>
                                </tr>

                                <tr>
                                    <td>Budi Santoso</td>
                                    <td>CV Digital</td>
                                    <td>03/12/2026</td>
                                    <td><span class="status approved">Disetujui</span></td>
                                </tr>

                                <tr>
                                    <td>Citra Amelia</td>
                                    <td>PT Informatika</td>
                                    <td>04/12/2026</td>
                                    <td><span class="status rejected">Ditolak</span></td>
                                </tr>

                                <tr>
                                    <td>Deni Saputra</td>
                                    <td>PT Solusi Data</td>
                                    <td>05/12/2026</td>
                                    <td><span class="status pending">Menunggu</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </section>

                <section class="panel">

                    <div class="panel-header">
                        <h3>Akses Cepat</h3>
                    </div>

                    <div class="quick-menu">

                        <a href="pages/pengajuan.php" class="quick-item">
                            <span>📄</span>
                            <h4>Pengajuan KP</h4>
                            <p>Kelola pengajuan</p>
                        </a>

                        <a href="pages/kegiatan.php" class="quick-item">
                            <span>📅</span>
                            <h4>Kegiatan</h4>
                            <p>Aktivitas harian</p>
                        </a>

                        <a href="pages/bimbingan.php" class="quick-item">
                            <span>👨‍🏫</span>
                            <h4>Bimbingan</h4>
                            <p>Riwayat bimbingan</p>
                        </a>

                        <a href="pages/laporan.php" class="quick-item">
                            <span>📚</span>
                            <h4>Laporan</h4>
                            <p>Dokumen KP</p>
                        </a>

                    </div>

                </section>

            </div>

        </div>

    </main>

</div>

</body>
</html>
