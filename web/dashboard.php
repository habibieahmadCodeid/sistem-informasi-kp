
<?php
$pageTitle = "Dashboard";
$activeMenu = "dashboard";

ob_start();
?>

<div class="dashboard-heading">
    <div>
        <h1>Selamat Datang, Administrator!</h1>
        <p>Berikut ringkasan aktivitas Sistem Informasi Kerja Profesi.</p>
    </div>
    <div class="date-info">
        <span>📅</span>
        <span>Dashboard Administrator</span>
    </div>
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

<!-- TABEL DAN AKSES CEPAT -->
<div class="section-grid">

    <section class="panel">
        <div class="panel-header">
            <div>
                <h3>Pengajuan KP Terbaru</h3>
                <p>Ringkasan pengajuan mahasiswa</p>
            </div>
            <a href="pages/pengajuan.php">Lihat Semua →</a>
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
            <div>
                <h3>Akses Cepat</h3>
                <p>Akses modul sistem dengan mudah</p>
            </div>
        </div>

        <div class="quick-menu">
            <a href="pages/pengajuan.php" class="quick-item">
                <span>📄</span>
                <h4>Pengajuan KP</h4>
                <p>Kelola pengajuan</p>
            </a>

            <a href="pages/kegiatan.php" class="quick-item">
                <span>📅</span>
                <h4>Kegiatan Harian</h4>
                <p>Aktivitas mahasiswa</p>
            </a>

            <a href="pages/bimbingan.php" class="quick-item">
                <span>👨‍🏫</span>
                <h4>Bimbingan</h4>
                <p>Riwayat bimbingan</p>
            </a>

            <a href="pages/laporan.php" class="quick-item">
                <span>📚</span>
                <h4>Laporan KP</h4>
                <p>Dokumen mahasiswa</p>
            </a>

            <a href="pages/informasi.php" class="quick-item">
                <span>📢</span>
                <h4>Informasi KP</h4>
                <p>Kelola informasi</p>
            </a>
            <a href="pages/penetapanDP.php" class="quick-item">
                <span>👨‍🏫</span>
                <h4>Dosen Pembimbing</h4>
                <p>Tetapkan DP</p>
            </a>
        </div>
    </section>

</div>

<?php
$pageContent = ob_get_clean();
include "config/page-layout.php";
?>
