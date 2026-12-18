<?php
session_start();

// Hanya dosen penguji yang boleh membuka halaman ini.
$u = isset($_SESSION['u']) ? $_SESSION['u'] : null;
if (!$u || $u['role'] !== 'penguji') {
    header('Location: login.php');
    exit;
}

$namaInisial = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $u['nama']), 0, 2)) ?: 'KP';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dosen Penguji - Sistem KP</title>

    <link rel="stylesheet" href="assets/css/style.css">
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
            <a href="dashboardpenguji.php" class="active">
                <span>▦</span>
                <span class="menu-text">Dashboard</span>
            </a>
        </nav>

        <div class="menu-title">Pengaturan</div>

        <nav class="menu">
            <a href="logout.php">
                <span>↪</span>
                <span class="menu-text">Keluar</span>
            </a>
        </nav>

    </aside>

    <main class="main">

        <header class="topbar">

            <div>
                <h3>Dashboard</h3>
                <p>Sistem Informasi Kerja Profesi</p>
            </div>

            <div class="profile">
                <div class="avatar"><?= htmlspecialchars($namaInisial) ?></div>

                <div>
                    <strong><?= htmlspecialchars($u['nama']) ?></strong>
                    <small>Dosen Penguji</small>
                </div>
            </div>

        </header>

        <div class="content">

            <div id="pesan-global" class="alert d-none" role="alert" aria-live="polite"></div>

            <div class="dashboard-heading">
                <div>
                    <h1>Selamat Datang, <?= htmlspecialchars($u['nama']) ?>!</h1>
                    <p>Berikut ringkasan mahasiswa yang akan Anda uji.</p>
                </div>
                <div class="date-info">
                    <span>📅</span>
                    <span>Dashboard Dosen Penguji</span>
                </div>
            </div>

            <!-- STATISTIK -->
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-top">
                        <p>Mahasiswa Diuji</p>
                        <div class="stat-icon blue">👨‍🎓</div>
                    </div>
                    <h2 id="stat-total">-</h2>
                    <p>Total mahasiswa</p>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <p>Sudah Dinilai</p>
                        <div class="stat-icon green">⭐</div>
                    </div>
                    <h2 id="stat-dinilai">-</h2>
                    <p>Penilaian selesai</p>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <p>Belum Dinilai</p>
                        <div class="stat-icon orange">📝</div>
                    </div>
                    <h2 id="stat-belum">-</h2>
                    <p>Perlu dinilai</p>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <p>Laporan Belum Diunggah</p>
                        <div class="stat-icon purple">📚</div>
                    </div>
                    <h2 id="stat-laporan-kosong">-</h2>
                    <p>Menunggu mahasiswa</p>
                </div>
            </div>

            <!-- TABEL DAN INFO -->
            <div class="section-grid">

                <section class="panel">
                    <div class="panel-header">
                        <div>
                            <h3>Mahasiswa yang Diuji</h3>
                            <p>Lihat laporan, beri nilai, dan berikan masukan</p>
                        </div>
                    </div>

                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Mahasiswa</th>
                                    <th>Program Studi</th>
                                    <th>Laporan KP</th>
                                    <th>Penilaian</th>
                                    <th>Masukan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="baris-mahasiswa"></tbody>
                        </table>
                    </div>
                </section>

                <section class="panel">
                    <div class="panel-header">
                        <div>
                            <h3>Aspek Penilaian</h3>
                            <p>Setiap mahasiswa dinilai pada empat aspek</p>
                        </div>
                    </div>
                    <ol style="padding-left:20px; line-height:2;">
                        <li>Sikap</li>
                        <li>Pengetahuan</li>
                        <li>Keterampilan Umum</li>
                        <li>Keterampilan Khusus</li>
                    </ol>
                    <p style="margin-top:12px;">Rentang nilai 0 sampai 100.</p>
                </section>

            </div>

        </div>

    </main>

</div>

<!-- UC-01 Melihat Laporan KP -->
<div class="modal fade" id="modal-laporan" tabindex="-1" aria-labelledby="judul-modal-laporan" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="judul-modal-laporan">Laporan KP</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body" id="detail-laporan" aria-live="polite"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- UC-02 Melakukan Penilaian KP -->
<div class="modal fade" id="modal-penilaian" tabindex="-1" aria-labelledby="judul-modal-penilaian" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="judul-modal-penilaian">Penilaian KP</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div id="info-penilaian" class="mb-3" aria-live="polite"></div>
                <div id="pesan-penilaian" class="alert d-none" role="alert"></div>
                <form id="form-penilaian" class="d-none" novalidate>
                    <div id="kolom-aspek" class="row g-3"></div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" form="form-penilaian" id="tombol-simpan-penilaian" class="btn btn-primary" disabled>Simpan penilaian</button>
            </div>
        </div>
    </div>
</div>

<!-- UC-03 Memberikan Masukan -->
<div class="modal fade" id="modal-masukan" tabindex="-1" aria-labelledby="judul-modal-masukan" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="judul-modal-masukan">Masukan untuk Laporan KP</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div id="detail-masukan" aria-live="polite"></div>
                <div id="riwayat-masukan"></div>
                <hr>
                <form id="form-masukan" novalidate>
                    <label class="form-label" for="isi-masukan">Masukan atau catatan perbaikan</label>
                    <textarea class="form-control" id="isi-masukan" rows="5" maxlength="5000" required disabled aria-describedby="error-masukan"></textarea>
                    <div id="error-masukan" class="invalid-feedback"></div>
                </form>
                <div id="pesan-masukan" class="alert d-none mt-3" role="alert"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" form="form-masukan" id="tombol-simpan-masukan" class="btn btn-primary" disabled>Simpan masukan</button>
            </div>
        </div>
    </div>
</div>

<script>
window.DASHBOARD_PENGUJI = {
    apiBase: '../backend/api',
    token: <?= json_encode($u['token'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
};
</script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/dashboard-penguji.js"></script>

</body>
</html>