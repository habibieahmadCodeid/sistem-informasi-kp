<?php
$pageTitle = "Pengajuan KP";
$activeMenu = "pengajuan";

ob_start();
?>
        <div id="pesan-global" class="alert d-none" role="alert" aria-live="polite"></div>

        <div class="row g-4">
            <section class="col-12" aria-labelledby="judul-daftar">
                <div class="card"><div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h2 id="judul-daftar" class="h5 mb-0">Daftar pengajuan KP</h2>
                        <div>
                            <label class="visually-hidden" for="filter-status">Filter status</label>
                            <select class="form-select form-select-sm" id="filter-status">
                                <option value="">Semua status</option>
                                <option>Menunggu Pemeriksaan</option><option>Perlu Perbaikan</option><option>Memenuhi Persyaratan</option>
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead><tr><th scope="col">Mahasiswa</th><th scope="col">Instansi</th><th scope="col">Tanggal</th><th scope="col">Dokumen</th><th scope="col">Status</th><th scope="col">Surat</th><th scope="col"><span class="visually-hidden">Aksi</span></th></tr></thead>
                            <tbody id="baris-pengajuan"><tr><td colspan="7" class="text-secondary">Memuat data pengajuan...</td></tr></tbody>
                        </table>
                    </div>
                </div></div>
            </section>

            <section class="col-12 d-none" id="bagian-detail" aria-labelledby="judul-detail">
                <div class="card"><div class="card-body">
                    <h2 id="judul-detail" class="h5 mb-3">Pemeriksaan pengajuan</h2>
                    <dl class="row" id="info-pengajuan"></dl>

                    <h3 class="h6">Dokumen persyaratan</h3>
                    <div class="table-responsive mb-4">
                        <table class="table table-sm align-middle mb-0">
                            <thead><tr><th scope="col">Jenis dokumen</th><th scope="col">Nama file</th><th scope="col" style="width:220px">Hasil pemeriksaan</th></tr></thead>
                            <tbody id="baris-dokumen"></tbody>
                        </table>
                    </div>

                    <h3 class="h6">Hasil pemeriksaan pengajuan <span id="badge-status" class="badge ms-1"></span></h3>
                    <form id="form-status" class="mb-4" novalidate>
                        <div class="row g-2">
                            <div class="col-12 col-md-4">
                                <label class="form-label" for="status">Status</label>
                                <select class="form-select" id="status"><option>Memenuhi Persyaratan</option><option>Perlu Perbaikan</option></select>
                                <div id="error-status" class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md-8">
                                <label class="form-label" for="catatan">Catatan (wajib jika perlu perbaikan)</label>
                                <input class="form-control" type="text" id="catatan">
                                <div id="error-catatan" class="invalid-feedback"></div>
                            </div>
                        </div>
                        <button class="btn btn-primary mt-3" id="tombol-status" type="submit">Simpan hasil pemeriksaan</button>
                    </form>

                    <h3 class="h6">Surat pengantar</h3>
                    <div id="info-surat" class="text-secondary"></div>
                    <form id="form-surat" class="d-none" novalidate>
                        <div class="row g-2">
                            <div class="col-12 col-md-7">
                                <label class="form-label" for="nomor_surat">Nomor surat</label>
                                <input class="form-control" type="text" id="nomor_surat" maxlength="50">
                                <div id="error-nomor_surat" class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md-5">
                                <label class="form-label" for="tgl_terbit">Tanggal terbit</label>
                                <input class="form-control" type="date" id="tgl_terbit">
                                <div id="error-tgl_terbit" class="invalid-feedback"></div>
                            </div>
                        </div>
                        <button class="btn btn-success mt-3" id="tombol-surat" type="submit">Terbitkan surat pengantar</button>
                    </form>
                </div></div>
            </section>
        </div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="../assets/js/config.js"></script>
<script src="../assets/js/auth.js"></script>
<script src="../assets/js/api.js"></script>
<script src="../web/pengajuanKP/pengajuan.js"></script>

<?php
$pageContent = ob_get_clean();
include "../config/page-layout.php";
?>