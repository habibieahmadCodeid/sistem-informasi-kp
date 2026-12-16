<?php
$pageTitle = "Berita Acara Sidang";
$activeMenu = "berita-acara";

$pageContent = <<<'HTML'
<div class="card">
    <div class="card-header">
        <h4 class="mb-0">Berita Acara Sidang</h4>
    </div>
    <div class="card-body">
        <div id="pesan-berita-acara" class="alert alert-info">
            Memuat data sidang...
        </div>

        <div class="table-responsive">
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
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody id="daftar-berita-acara"></tbody>
            </table>
        </div>
    </div>
</div>

<script>
(function () {
    var pesan = document.getElementById('pesan-berita-acara');
    var tabel = document.getElementById('daftar-berita-acara');

    function buatKolom(baris, isi) {
        var kolom = document.createElement('td');
        kolom.textContent = isi || '-';
        baris.appendChild(kolom);
        return kolom;
    }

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

    function muatSidang() {
        ambilJson('../../backend/api/koordinator/sidang.php')
            .then(function (hasil) {
                var daftar = hasil.data || [];
                tabel.textContent = '';

                if (daftar.length === 0) {
                    pesan.className = 'alert alert-info';
                    pesan.textContent = 'Belum ada jadwal sidang.';
                    return;
                }

                daftar.forEach(function (item) {
                    var baris = document.createElement('tr');
                    tambahDataBaris(baris, item);
                    tabel.appendChild(baris);
                });

                pesan.className = 'alert alert-success';
                pesan.textContent = 'Data sidang berhasil dimuat.';
            })
            .catch(function (error) {
                pesan.className = 'alert alert-danger';
                pesan.textContent = error.message;
            });
    }

    function tambahDataBaris(baris, item) {
        buatKolom(baris, item.nim);
        buatKolom(baris, item.nama_mahasiswa);
        buatKolom(baris, item.tgl_sidang);
        buatKolom(baris, item.waktu);
        buatKolom(baris, item.ruang);
        buatKolom(baris, item.status);
        buatKolom(baris, item.hasil);
        buatKolom(baris, item.berita_acara);

        var tindakan = document.createElement('td');

        if (item.status === 'Selesai') {
            tindakan.textContent = 'Berita acara sudah disimpan.';
        } else {
            var waktuSidang = new Date(item.tgl_sidang + 'T' + item.waktu);

            if (waktuSidang > new Date()) {
                tindakan.textContent =
                    'Berita acara bisa diisi setelah sidang dilaksanakan.';
            } else {
                buatFormBeritaAcara(tindakan, item.id_sidang);
            }
        }

        baris.appendChild(tindakan);
    }

    function buatFormBeritaAcara(kolom, idSidang) {
        var form = document.createElement('form');

        var textarea = document.createElement('textarea');
        textarea.className = 'form-control mb-2';
        textarea.placeholder = 'Isi berita acara';
        textarea.required = true;

        var hasil = document.createElement('select');
        hasil.className = 'form-select mb-2';
        hasil.required = true;

        [
            ['', 'Pilih hasil'],
            ['Lulus', 'Lulus'],
            ['Lulus Revisi', 'Lulus Revisi'],
            ['Tidak Lulus', 'Tidak Lulus']
        ].forEach(function (pilihan) {
            var opsi = document.createElement('option');
            opsi.value = pilihan[0];
            opsi.textContent = pilihan[1];
            hasil.appendChild(opsi);
        });

        var tombol = document.createElement('button');
        tombol.type = 'submit';
        tombol.className = 'btn btn-primary btn-sm';
        tombol.textContent = 'Simpan Berita Acara';

        form.appendChild(textarea);
        form.appendChild(hasil);
        form.appendChild(tombol);

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            ambilJson(
                '../../backend/api/koordinator/sidang_berita_acara.php?id='
                    + encodeURIComponent(idSidang),
                {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        beritaAcara: textarea.value,
                        hasil: hasil.value
                    })
                }
            ).then(function (response) {
                pesan.className = 'alert alert-success';
                pesan.textContent = response.pesan;
                muatSidang();
            }).catch(function (error) {
                pesan.className = 'alert alert-danger';
                pesan.textContent = error.message;
            });
        });

        kolom.appendChild(form);
    }

    muatSidang();
})();
</script>
HTML;

include "../config/page-layout.php";
?>