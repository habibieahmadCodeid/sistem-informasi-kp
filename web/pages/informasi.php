<?php
$pageTitle = "Informasi KP";
$activeMenu = "informasi";

ob_start();
?>
        <div id="pesan-global" class="alert d-none" role="alert" aria-live="polite"></div>

        <div class="row g-4">
            <section class="col-12 col-lg-7" aria-labelledby="judul-daftar">
                <div class="card"><div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h2 id="judul-daftar" class="h5 mb-0">Daftar informasi KP</h2>
                        <div>
                            <label class="visually-hidden" for="filter-jenis">Filter jenis</label>
                            <select class="form-select form-select-sm" id="filter-jenis"><option value="">Semua jenis</option></select>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead><tr><th scope="col">Jenis</th><th scope="col">Judul</th><th scope="col">Dibuat</th><th scope="col"><span class="visually-hidden">Aksi</span></th></tr></thead>
                            <tbody id="baris-informasi"><tr><td colspan="4" class="text-secondary">Memuat data informasi...</td></tr></tbody>
                        </table>
                    </div>
                </div></div>
            </section>

            <section class="col-12 col-lg-5" aria-labelledby="judul-form">
                <div class="card"><div class="card-body">
                    <h2 id="judul-form" class="h5">Tambah informasi</h2>
                    <form id="form-informasi" novalidate>
                        <input type="hidden" id="id-informasi">
                        <div class="mb-3">
                            <label class="form-label" for="jenis">Jenis informasi</label>
                            <select class="form-select" id="jenis" required></select>
                            <div id="error-jenis" class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="judul">Judul</label>
                            <input class="form-control" type="text" id="judul" maxlength="150" required>
                            <div id="error-judul" class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="isi">Isi informasi</label>
                            <textarea class="form-control" id="isi" rows="6" required></textarea>
                            <div id="error-isi" class="invalid-feedback"></div>
                        </div>
                        <button class="btn btn-primary" id="tombol-simpan" type="submit">Simpan informasi</button>
                        <button class="btn btn-outline-secondary d-none" id="tombol-batal" type="button">Batal ubah</button>
                    </form>
                </div></div>
            </section>
        </div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="../assets/js/config.js"></script>
<script src="../assets/js/auth.js"></script>
<script src="../assets/js/api.js"></script>
<script src="../informasi/informasi.js"></script>

<?php
$pageContent = ob_get_clean();
include "../config/page-layout.php";