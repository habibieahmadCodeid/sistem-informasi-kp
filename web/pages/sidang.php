<?php
$pageTitle = "Sidang KP";
$activeMenu = "sidang";

$pageContent = <<<'HTML'
<div class="card">
    <div class="card-header">
        <h4 class="mb-0">Sidang KP</h4>
    </div>
    <div class="card-body">
        <div id="pesan-sidang" class="alert alert-info">
            Memuat jadwal sidang...
        </div>

        <h5>Jadwal Sidang</h5>
        <div class="table-responsive mb-4">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Ruang</th>
                        <th>Status</th>
                        <th>Hasil</th>
                        <th>Berita Acara</th>
                    </tr>
                </thead>
                <tbody id="daftar-sidang"></tbody>
            </table>
        </div>

        <h5>Jadwalkan Sidang</h5>
        <div id="pesan-persyaratan" class="alert alert-secondary">
            Pilih pelaksanaan KP untuk melihat dokumen yang diterima.
        </div>

        <form id="form-jadwal-sidang">
            <div class="mb-3">
                <label for="pelaksanaan" class="form-label">Mahasiswa / Pelaksanaan KP</label>
                <select id="pelaksanaan" class="form-select" required>
                    <option value="">Pilih pelaksanaan KP</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="tgl-sidang" class="form-label">Tanggal Sidang</label>
                <input id="tgl-sidang" type="date" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="waktu-sidang" class="form-label">Waktu Sidang</label>
                <input id="waktu-sidang" type="time" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="ruang-sidang" class="form-label">Ruang</label>
                <input id="ruang-sidang" type="text" maxlength="50" class="form-control" required>
            </div>

            <button id="tombol-jadwalkan" type="submit" class="btn btn-primary">
                Simpan Jadwal
            </button>
        </form>
    </div>
</div>

<script>
(function () {
    var pesan = document.getElementById('pesan-sidang');
    var pesanPersyaratan = document.getElementById('pesan-persyaratan');
    var daftarSidang = document.getElementById('daftar-sidang');
    var pilihanPelaksanaan = document.getElementById('pelaksanaan');
    var tombolJadwalkan = document.getElementById('tombol-jadwalkan');
    var dataPelaksanaan = [];

    function ambilJson(url, options) {
        return fetch(url, options).then(function (response) {
            return response.json().then(function (hasil) {
                if (!response.ok || !hasil.status) {
                    throw new Error(hasil.pesan || 'Permintaan gagal.');
                }
                return hasil;
            });
        });
    }

    function tambahKolom(baris, isi) {
        var kolom = document.createElement('td');
        kolom.textContent = isi || '-';
        baris.appendChild(kolom);
    }

    function tampilkanSidang(data) {
        daftarSidang.textContent = '';

        if (data.length === 0) {
            var barisKosong = document.createElement('tr');
            var kolomKosong = document.createElement('td');
            kolomKosong.colSpan = 8;
            kolomKosong.textContent = 'Belum ada jadwal sidang.';
            barisKosong.appendChild(kolomKosong);
            daftarSidang.appendChild(barisKosong);
            return;
        }

        data.forEach(function (item) {
            var baris = document.createElement('tr');
            tambahKolom(baris, item.nim);
            tambahKolom(baris, item.nama_mahasiswa);
            tambahKolom(baris, item.tgl_sidang);
            tambahKolom(baris, item.waktu);
            tambahKolom(baris, item.ruang);
            tambahKolom(baris, item.status);
            tambahKolom(baris, item.hasil);
            tambahKolom(baris, item.berita_acara);
            daftarSidang.appendChild(baris);
        });
    }

    function tampilkanPilihan(pelaksanaan, sidang) {
        pilihanPelaksanaan.textContent = '';
        var awal = document.createElement('option');
        awal.value = '';
        awal.textContent = 'Pilih pelaksanaan KP';
        pilihanPelaksanaan.appendChild(awal);

        var sudahAdaSidang = {};
        sidang.forEach(function (item) {
            sudahAdaSidang[String(item.id_pelaksanaan)] = true;
        });

        dataPelaksanaan = pelaksanaan.filter(function (item) {
            return item.status === 'Selesai'
                && !sudahAdaSidang[String(item.id_pelaksanaan)];
        });

        dataPelaksanaan.forEach(function (item) {
            var opsi = document.createElement('option');
            opsi.value = item.id_pelaksanaan;
            opsi.textContent = item.nim + ' - ' + item.nama_mahasiswa;
            pilihanPelaksanaan.appendChild(opsi);
        });

        if (dataPelaksanaan.length === 0) {
            var tidakAda = document.createElement('option');
            tidakAda.value = '';
            tidakAda.textContent = 'Tidak ada pelaksanaan selesai yang belum dijadwalkan';
            pilihanPelaksanaan.appendChild(tidakAda);
            tombolJadwalkan.disabled = true;
        } else {
            tombolJadwalkan.disabled = false;
        }
    }

    function muatData() {
        Promise.all([
            ambilJson('../../backend/api/koordinator/pelaksanaan.php'),
            ambilJson('../../backend/api/koordinator/sidang.php')
        ]).then(function (hasil) {
            var pelaksanaan = hasil[0].data || [];
            var sidang = hasil[1].data || [];

            tampilkanSidang(sidang);
            tampilkanPilihan(pelaksanaan, sidang);

            pesan.className = 'alert alert-success';
            pesan.textContent = 'Data sidang berhasil dimuat.';
        }).catch(function (error) {
            pesan.className = 'alert alert-danger';
            pesan.textContent = error.message;
        });
    }

    pilihanPelaksanaan.addEventListener('change', function () {
        var dipilih = dataPelaksanaan.find(function (item) {
            return String(item.id_pelaksanaan) === pilihanPelaksanaan.value;
        });

        if (!dipilih) {
            pesanPersyaratan.className = 'alert alert-secondary';
            pesanPersyaratan.textContent =
                'Pilih pelaksanaan KP untuk melihat dokumen yang diterima.';
            return;
        }

        ambilJson(
            '../../backend/api/koordinator/sidang.php?nim='
            + encodeURIComponent(dipilih.nim)
        ).then(function (hasil) {
            var pelaksanaanMahasiswa = hasil.data || [];
            var dataDipilih = pelaksanaanMahasiswa.find(function (item) {
                return String(item.id_pelaksanaan) === String(dipilih.id_pelaksanaan);
            });

            if (!dataDipilih) {
                throw new Error('Data persyaratan mahasiswa belum tersedia.');
            }

            var jumlah = Number(dataDipilih.jumlah_dokumen);
            var diterima = Number(dataDipilih.jumlah_dokumen_diterima);

            pesanPersyaratan.className = jumlah > 0 && jumlah === diterima
                ? 'alert alert-success'
                : 'alert alert-warning';
            pesanPersyaratan.textContent =
                'Dokumen diterima: ' + diterima + ' dari ' + jumlah
                + '. Semua dokumen harus diterima sebelum sidang dijadwalkan.';
        }).catch(function (error) {
            pesanPersyaratan.className = 'alert alert-danger';
            pesanPersyaratan.textContent = error.message;
        });
    });

    document.getElementById('form-jadwal-sidang')
        .addEventListener('submit', function (event) {
            event.preventDefault();

            ambilJson('../../backend/api/koordinator/sidang.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    idPelaksanaan: pilihanPelaksanaan.value,
                    tglSidang: document.getElementById('tgl-sidang').value,
                    waktu: document.getElementById('waktu-sidang').value,
                    ruang: document.getElementById('ruang-sidang').value
                })
            }).then(function (hasil) {
                pesan.className = 'alert alert-success';
                pesan.textContent = hasil.pesan;
                muatData();
            }).catch(function (error) {
                pesan.className = 'alert alert-danger';
                pesan.textContent = error.message;
            });
        });

    muatData();
})();
</script>
HTML;

include "../config/page-layout.php";
?>