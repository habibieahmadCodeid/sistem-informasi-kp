<?php
$pageTitle = "Pemantauan";
$activeMenu = "pemantauan";

$pageContent = <<<'HTML'
<div class="card">
    <div class="card-header">
        <h4 class="mb-0">Daftar Pelaksanaan KP</h4>
    </div>
    <div class="card-body">
        <div id="pesan-pelaksanaan" class="alert alert-info">
            Memuat data pelaksanaan KP...
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Program Studi</th>
                        <th>Instansi</th>
                        <th>Pembimbing Instansi</th>
                        <th>Status</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                    </tr>
                </thead>
                <tbody id="daftar-pelaksanaan"></tbody>
            </table>
        </div>
    </div>
</div>

<script>
(function () {
    var pesan = document.getElementById('pesan-pelaksanaan');
    var tabel = document.getElementById('daftar-pelaksanaan');

    fetch('../../backend/api/koordinator/pelaksanaan.php')
        .then(function (response) {
            if (!response.ok) {
                throw new Error('Server gagal mengambil data.');
            }
            return response.json();
        })
        .then(function (hasil) {
            if (!hasil.status) {
                throw new Error(hasil.pesan || 'Data gagal dimuat.');
            }

            var daftar = hasil.data || [];
            tabel.textContent = '';

            if (daftar.length === 0) {
                pesan.className = 'alert alert-info';
                pesan.textContent = 'Belum ada data pelaksanaan KP.';
                return;
            }

            daftar.forEach(function (item) {
                var baris = document.createElement('tr');
                var nilai = [
                    item.nim,
                    item.nama_mahasiswa,
                    item.program_studi,
                    item.nama_instansi,
                    item.nama_pembimbing_perusahaan,
                    item.status,
                    item.tgl_mulai,
                    item.tgl_selesai
                ];

                nilai.forEach(function (teks) {
                    var kolom = document.createElement('td');
                    kolom.textContent = teks || '-';
                    baris.appendChild(kolom);
                });

                tabel.appendChild(baris);
            });

            pesan.className = 'alert alert-success';
            pesan.textContent = 'Data pelaksanaan KP berhasil dimuat.';
        })
        .catch(function (error) {
            pesan.className = 'alert alert-danger';
            pesan.textContent = error.message;
        });
})();
</script>
<hr class="my-4">

<div class="card">
    <div class="card-header">
        <h4 class="mb-0">Detail Pelaksanaan dan Dokumen</h4>
    </div>
    <div class="card-body">
        <div id="pesan-detail" class="alert alert-info">
            Memuat pelaksanaan KP...
        </div>

        <div class="mb-3">
            <label for="pilih-pelaksanaan" class="form-label">Pilih mahasiswa</label>
            <select id="pilih-pelaksanaan" class="form-select">
                <option value="">Pilih pelaksanaan KP</option>
            </select>
        </div>

        <div id="detail-pelaksanaan"></div>

        <form id="form-ubah-pelaksanaan" class="row g-3 mb-4">
            <div class="col-md-4">
                <label for="detail-tgl-mulai" class="form-label">Tanggal Mulai</label>
                <input id="detail-tgl-mulai" type="date" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label for="detail-tgl-selesai" class="form-label">Tanggal Selesai</label>
                <input id="detail-tgl-selesai" type="date" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label for="detail-status" class="form-label">Status</label>
                <select id="detail-status" class="form-select" required>
                    <option value="Berlangsung">Berlangsung</option>
                    <option value="Selesai">Selesai</option>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>

        <h5>Dokumen KP</h5>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Jenis Dokumen</th>
                        <th>Nama File</th>
                        <th>Status Pemeriksaan</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody id="daftar-dokumen"></tbody>
            </table>
        </div>
    </div>
</div>

<script>
(function () {
    var pilihan = document.getElementById('pilih-pelaksanaan');
    var pesan = document.getElementById('pesan-detail');
    var detail = document.getElementById('detail-pelaksanaan');
    var daftarDokumen = document.getElementById('daftar-dokumen');
    var idAktif = '';

    function mintaJson(url, options) {
        return fetch(url, options).then(function (response) {
            return response.json().then(function (hasil) {
                if (!response.ok || !hasil.status) {
                    throw new Error(hasil.pesan || 'Permintaan gagal.');
                }
                return hasil;
            });
        });
    }

    function tampilkanDokumen(dokumen) {
        daftarDokumen.textContent = '';

        if (dokumen.length === 0) {
            var barisKosong = document.createElement('tr');
            var kolomKosong = document.createElement('td');
            kolomKosong.colSpan = 4;
            kolomKosong.textContent = 'Belum ada dokumen untuk pelaksanaan ini.';
            barisKosong.appendChild(kolomKosong);
            daftarDokumen.appendChild(barisKosong);
            return;
        }

        dokumen.forEach(function (item) {
            var baris = document.createElement('tr');

            [item.jenis_dokumen, item.nama_file].forEach(function (teks) {
                var kolom = document.createElement('td');
                kolom.textContent = teks || '-';
                baris.appendChild(kolom);
            });

            var kolomStatus = document.createElement('td');
            var pilihStatus = document.createElement('select');
            pilihStatus.className = 'form-select';
            [
                'Belum Diperiksa',
                'Diterima',
                'Perlu Perbaikan'
            ].forEach(function (status) {
                var opsi = document.createElement('option');
                opsi.value = status;
                opsi.textContent = status;
                pilihStatus.appendChild(opsi);
            });
            pilihStatus.value = item.status;
            kolomStatus.appendChild(pilihStatus);
            baris.appendChild(kolomStatus);

            var kolomTindakan = document.createElement('td');
            var tombol = document.createElement('button');
            tombol.type = 'button';
            tombol.className = 'btn btn-sm btn-outline-primary';
            tombol.textContent = 'Simpan Status';
            tombol.addEventListener('click', function () {
                mintaJson(
                    '../../backend/api/koordinator/dokumen.php?id='
                        + encodeURIComponent(item.id_dokumen_kp),
                    {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ status: pilihStatus.value })
                    }
                ).then(function (hasil) {
                    pesan.className = 'alert alert-success';
                    pesan.textContent = hasil.pesan;
                    muatDetail();
                }).catch(function (error) {
                    pesan.className = 'alert alert-danger';
                    pesan.textContent = error.message;
                });
            });
            kolomTindakan.appendChild(tombol);
            baris.appendChild(kolomTindakan);
            daftarDokumen.appendChild(baris);
        });
    }

    function muatDetail() {
        idAktif = pilihan.value;

        if (!idAktif) {
            return;
        }

        Promise.all([
            mintaJson('../../backend/api/koordinator/pelaksanaan.php?id=' + encodeURIComponent(idAktif)),
            mintaJson('../../backend/api/koordinator/dokumen.php?idPelaksanaan=' + encodeURIComponent(idAktif))
        ]).then(function (hasil) {
            var data = hasil[0].data;

            detail.textContent = data.nama_mahasiswa
                + ' (' + data.nim + ') — ' + data.nama_instansi
                + ' — Pembimbing instansi: ' + data.nama_pembimbing_perusahaan;

            document.getElementById('detail-tgl-mulai').value = data.tgl_mulai;
            document.getElementById('detail-tgl-selesai').value = data.tgl_selesai;
            document.getElementById('detail-status').value = data.status;

            tampilkanDokumen(hasil[1].data || []);
            pesan.className = 'alert alert-success';
            pesan.textContent = 'Detail pelaksanaan dan dokumen berhasil dimuat.';
        }).catch(function (error) {
            pesan.className = 'alert alert-danger';
            pesan.textContent = error.message;
        });
    }

    mintaJson('../../backend/api/koordinator/pelaksanaan.php')
        .then(function (hasil) {
            (hasil.data || []).forEach(function (item) {
                var opsi = document.createElement('option');
                opsi.value = item.id_pelaksanaan;
                opsi.textContent = item.nim + ' - ' + item.nama_mahasiswa;
                pilihan.appendChild(opsi);
            });

            if (pilihan.options.length > 1) {
                pilihan.selectedIndex = 1;
                muatDetail();
            } else {
                pesan.textContent = 'Belum ada data pelaksanaan KP.';
            }
        }).catch(function (error) {
            pesan.className = 'alert alert-danger';
            pesan.textContent = error.message;
        });

    pilihan.addEventListener('change', muatDetail);

    document.getElementById('form-ubah-pelaksanaan')
        .addEventListener('submit', function (event) {
            event.preventDefault();

            if (!idAktif) {
                return;
            }

            mintaJson(
                '../../backend/api/koordinator/pelaksanaan.php?id='
                    + encodeURIComponent(idAktif),
                {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        tglMulai: document.getElementById('detail-tgl-mulai').value,
                        tglSelesai: document.getElementById('detail-tgl-selesai').value,
                        status: document.getElementById('detail-status').value
                    })
                }
            ).then(function (hasil) {
                pesan.className = 'alert alert-success';
                pesan.textContent = hasil.pesan;
                muatDetail();
            }).catch(function (error) {
                pesan.className = 'alert alert-danger';
                pesan.textContent = error.message;
            });
        });
})();
</script>
HTML;

include "../config/page-layout.php";
?>