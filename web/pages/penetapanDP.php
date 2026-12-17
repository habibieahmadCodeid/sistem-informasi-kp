<?php
$pageTitle = "Penetapan Dosen Pembimbing";
$activeMenu = "penetapanDP";

ob_start();
?>
        <div id="pesan-global" class="alert d-none" role="alert" aria-live="polite"></div>

        <div class="row g-4">
            <section class="col-12 col-lg-5" aria-labelledby="judul-form">
                <div class="card"><div class="card-body">
                    <h2 id="judul-form" class="h5">Tetapkan dosen pembimbing</h2>
                    <form id="form-penetapan" novalidate>
                        <div class="mb-3">
                            <label class="form-label" for="nim">Mahasiswa (belum punya pembimbing)</label>
                            <select class="form-select" id="nim"></select>
                            <div id="error-nim" class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="nidn">Dosen pembimbing</label>
                            <select class="form-select" id="nidn"></select>
                            <div id="error-nidn" class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="tgl_penetapan">Tanggal penetapan</label>
                            <input class="form-control" type="date" id="tgl_penetapan">
                            <div id="error-tgl_penetapan" class="invalid-feedback"></div>
                        </div>
                        <div id="info-sudah-ada" class="alert alert-warning d-none" role="alert"></div>
                        <button class="btn btn-primary" id="tombol-simpan" type="submit">Simpan penetapan</button>
                    </form>
                </div></div>
            </section>

            <section class="col-12 col-lg-7" aria-labelledby="judul-daftar">
                <div class="card"><div class="card-body">
                    <h2 id="judul-daftar" class="h5">Daftar penugasan</h2>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead><tr><th scope="col">Mahasiswa</th><th scope="col">Dosen pembimbing</th><th scope="col">Tanggal</th></tr></thead>
                            <tbody id="baris-penugasan"><tr><td colspan="3" class="text-secondary">Memuat data penugasan...</td></tr></tbody>
                        </table>
                    </div>
                </div></div>
            </section>
        </div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="../assets/js/config.js"></script>
<script src="../assets/js/auth.js"></script>
<script src="../assets/js/api.js"></script>
<script src="../penetapandp/penetapandp.js"></script>

<?php
$pageContent = ob_get_clean();
include "../config/page-layout.php";