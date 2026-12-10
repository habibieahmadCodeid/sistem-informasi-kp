$(function () {
    let mahasiswaTerpilih = null;
    let pembimbingTerpilih = null;
    let periodeValid = false;
    let urutanValidasi = 0;

    const $baris = $('#baris-mahasiswa');
    const $simpan = $('#tombol-simpan');

    function perbaruiTombol() {
        $simpan.prop('disabled', !(mahasiswaTerpilih && pembimbingTerpilih && periodeValid));
    }

    function mulaiLoading(area) {
        $(area).removeClass('d-none').addClass('d-flex');
    }

    function selesaiLoading(area) {
        $(area).removeClass('d-flex').addClass('d-none');
    }

    function tampilkanGagal(xhr) {
        const respons = xhr && xhr.responseJSON ? xhr.responseJSON : {};
        if (xhr && xhr.status === 401) return; // Api.ajax mengarahkan pengguna ke halaman token.
        if (xhr && xhr.status === 403) {
            Api.tampilkanPesan(respons.pesan || 'Akses ditolak. Fitur ini hanya tersedia untuk peran instansi.', false);
            return;
        }
        if (xhr && xhr.status >= 500) {
            Api.tampilkanPesan(respons.pesan || 'Terjadi kesalahan pada server. Silakan coba lagi.', false);
            return;
        }
        Api.tampilkanPesan(respons.pesan || 'Permintaan gagal. Periksa koneksi lalu coba lagi.', false);
    }

    function tampilkanDataMahasiswa(mahasiswa) {
        const baris = [
            ['NIM', mahasiswa.nim],
            ['Nama', mahasiswa.nama],
            ['Program studi', mahasiswa.programStudi]
        ];
        const $dl = $('<dl class="row mb-0"></dl>');
        baris.forEach(([label, nilai]) => {
            $dl.append($('<dt class="col-sm-4"></dt>').text(label));
            $dl.append($('<dd class="col-sm-8"></dd>').text(nilai || '—'));
        });
        $('#info-mahasiswa').empty().append($dl);
    }

    function muatDaftarMahasiswa() {
        mulaiLoading('#loading-daftar');
        Api.ajax({ url: API_BASE + '/pelaksanaan/daftar-mahasiswa.php', method: 'GET' })
            .done(function (respons) {
                $baris.empty();
                if (!respons.status) {
                    $baris.append($('<tr>').append($('<td colspan="4" class="text-danger"></td>').text(respons.pesan || 'Daftar mahasiswa gagal dimuat.')));
                    Api.tampilkanPesan(respons.pesan || 'Daftar mahasiswa gagal dimuat.', false);
                    return;
                }
                const daftar = Array.isArray(respons.data) ? respons.data : [];
                if (!daftar.length) {
                    $baris.append($('<tr>').append($('<td colspan="4" class="text-secondary"></td>').text('Belum ada data mahasiswa')));
                    return;
                }
                daftar.forEach(function (mahasiswa) {
                    const $tr = $('<tr>');
                    $tr.append($('<td>').text(mahasiswa.nim || '—'));
                    $tr.append($('<td>').text(mahasiswa.nama || '—'));
                    $tr.append($('<td>').text(mahasiswa.programStudi || '—'));
                    const $aksi = $('<td class="text-end">');
                    $aksi.append($('<button type="button" class="btn btn-sm btn-outline-primary pilih-mahasiswa">Pilih</button>')
                        .attr('data-id', mahasiswa.idMahasiswa));
                    $tr.append($aksi);
                    $baris.append($tr);
                });
            })
            .fail(tampilkanGagal)
            .always(function () { selesaiLoading('#loading-daftar'); });
    }

    $baris.on('click', '.pilih-mahasiswa', function () {
        const id = $(this).attr('data-id');
        mahasiswaTerpilih = null;
        perbaruiTombol();
        $('#info-mahasiswa').text('Memuat data mahasiswa...');
        mulaiLoading('#loading-mahasiswa');
        Api.ajax({ url: API_BASE + '/pelaksanaan/mahasiswa.php', method: 'GET', data: { idMahasiswa: id } })
            .done(function (respons) {
                if (!respons.status || !respons.data) {
                    const pesan = respons.pesan || 'Data mahasiswa tidak tersedia';
                    $('#info-mahasiswa').text(pesan);
                    Api.tampilkanPesan(pesan, false);
                    return;
                }
                mahasiswaTerpilih = Object.assign({ idMahasiswa: id }, respons.data);
                tampilkanDataMahasiswa(mahasiswaTerpilih);
                perbaruiTombol();
                Api.tampilkanPesan('Data mahasiswa berhasil dimuat.', true);
            })
            .fail(function (xhr) {
                const pesan = xhr.status === 404 ? 'Data mahasiswa tidak tersedia' : ((xhr.responseJSON || {}).pesan || 'Data mahasiswa gagal dimuat.');
                $('#info-mahasiswa').text(pesan);
                tampilkanGagal(xhr);
            })
            .always(function () { selesaiLoading('#loading-mahasiswa'); });
    });

    $('#id-pembimbing').on('input', function () {
        pembimbingTerpilih = null;
        $('#status-pembimbing').text('ID berubah. Cek kembali pembimbing sebelum menyimpan.').removeClass('text-danger text-success');
        perbaruiTombol();
    });

    $('#periksa-pembimbing').on('click', function () {
        const id = $('#id-pembimbing').val();
        pembimbingTerpilih = null;
        perbaruiTombol();
        if (!id || Number(id) < 1) {
            $('#status-pembimbing').text('Masukkan ID pembimbing yang valid.').addClass('text-danger');
            return;
        }
        const $tombol = $(this).prop('disabled', true);
        mulaiLoading('#loading-global');
        Api.ajax({ url: API_BASE + '/pelaksanaan/pembimbing.php', method: 'GET', data: { idPembimbing: id } })
            .done(function (respons) {
                if (!respons.status || !respons.data) {
                    const pesan = respons.pesan || 'Pembimbing belum tersedia';
                    $('#status-pembimbing').text(pesan).removeClass('text-success').addClass('text-danger');
                    Api.tampilkanPesan(pesan, false);
                    return;
                }
                pembimbingTerpilih = Object.assign({ idPembimbing: id }, respons.data);
                const p = pembimbingTerpilih;
                $('#status-pembimbing').text('Pembimbing: ' + (p.nama || '—') + ' · Jabatan: ' + (p.jabatan || '—'))
                    .removeClass('text-danger').addClass('text-success');
                perbaruiTombol();
            })
            .fail(function (xhr) {
                const pesan = xhr.status === 404 ? 'Pembimbing belum tersedia' : ((xhr.responseJSON || {}).pesan || 'Data pembimbing gagal diperiksa.');
                $('#status-pembimbing').text(pesan).removeClass('text-success').addClass('text-danger');
                tampilkanGagal(xhr);
            })
            .always(function () { $tombol.prop('disabled', false); selesaiLoading('#loading-global'); });
    });

    function setelErrorPeriode(pesan) {
        const $mulai = $('#tglMulai');
        const $selesai = $('#tglSelesai');
        $mulai.removeClass('is-invalid');
        $selesai.removeClass('is-invalid');
        $('#error-mulai, #error-selesai').text('');
        if (!pesan) return;

        const errors = pesan.errors || {};
        const pesanMulai = errors.tglMulai || errors.tanggalMulai;
        const pesanSelesai = errors.tglSelesai || errors.tanggalSelesai;
        if (pesanMulai || pesanSelesai) {
            if (pesanMulai) $mulai.addClass('is-invalid'), $('#error-mulai').text(pesanMulai);
            if (pesanSelesai) $selesai.addClass('is-invalid'), $('#error-selesai').text(pesanSelesai);
        } else {
            $mulai.addClass('is-invalid');
            $selesai.addClass('is-invalid');
            $('#error-mulai, #error-selesai').text(pesan.pesan || 'Periode tidak valid');
        }
    }

    function validasiPeriode() {
        const giliran = ++urutanValidasi;
        periodeValid = false;
        perbaruiTombol();
        setelErrorPeriode(null);
        const tglMulai = $('#tglMulai').val();
        const tglSelesai = $('#tglSelesai').val();
        mulaiLoading('#loading-global');
        Api.ajax({
            url: API_BASE + '/pelaksanaan/validasi-periode.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ tglMulai, tglSelesai })
        }).done(function (respons) {
            if (giliran !== urutanValidasi) return;
            if (!respons.status) {
                setelErrorPeriode(respons);
                return;
            }
            periodeValid = true;
            perbaruiTombol();
        }).fail(function (xhr) {
            if (giliran !== urutanValidasi) return;
            const respons = xhr.responseJSON || {};
            setelErrorPeriode({ pesan: respons.pesan || 'Periode tidak dapat divalidasi. Coba lagi.' });
            tampilkanGagal(xhr);
        }).always(function () {
            if (giliran === urutanValidasi) selesaiLoading('#loading-global');
        });
    }

    $('#tglMulai, #tglSelesai').on('change', validasiPeriode);

    $('#form-pelaksanaan').on('submit', function (event) {
        event.preventDefault();
        if (!(mahasiswaTerpilih && pembimbingTerpilih && periodeValid)) {
            Api.tampilkanPesan('Pilih mahasiswa, cek pembimbing, dan pastikan periode valid sebelum menyimpan.', false);
            return;
        }
        const data = {
            idMahasiswa: mahasiswaTerpilih.idMahasiswa,
            idPembimbing: pembimbingTerpilih.idPembimbing,
            tglMulai: $('#tglMulai').val(),
            tglSelesai: $('#tglSelesai').val()
        };
        $simpan.prop('disabled', true);
        mulaiLoading('#loading-global');
        Api.ajax({
            url: API_BASE + '/pelaksanaan/simpan.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data)
        }).done(function (respons) {
            if (!respons.status) {
                Api.tampilkanPesan(respons.pesan || 'Pengaturan KP gagal disimpan.', false);
                return;
            }
            Api.tampilkanPesan(respons.pesan || 'Pengaturan KP berhasil disimpan.', true);
            $('#form-pelaksanaan')[0].reset();
            mahasiswaTerpilih = null;
            pembimbingTerpilih = null;
            periodeValid = false;
            urutanValidasi++;
            $('#info-mahasiswa').text('Pilih mahasiswa dari tabel untuk melihat informasinya.');
            $('#status-pembimbing').text('Masukkan ID, lalu cek ketersediaan pembimbing.').removeClass('text-danger text-success');
            setelErrorPeriode(null);
            perbaruiTombol();
        }).fail(tampilkanGagal).always(function () {
            selesaiLoading('#loading-global');
            perbaruiTombol();
        });
    });

    muatDaftarMahasiswa();
});
