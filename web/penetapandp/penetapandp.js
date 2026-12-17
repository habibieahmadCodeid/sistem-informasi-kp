$(function () {
    const $form = $('#form-penetapan');

    function tanggal(nilai) {
        if (!nilai) return '—';
        const [y, m, d] = nilai.split('-');
        return d + '/' + m + '/' + y;
    }

    function bersihkanError() {
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.invalid-feedback').text('');
        $('#info-sudah-ada').addClass('d-none').text('');
    }

    function tampilkanGagal(xhr) {
        const respons = xhr && xhr.responseJSON ? xhr.responseJSON : {};
        if (xhr && xhr.status === 401) return; // Api.ajax mengarahkan pengguna ke halaman token.
        Object.keys(respons.errors || {}).forEach(function (kolom) {
            $('#' + kolom).addClass('is-invalid');
            $('#error-' + kolom).text(respons.errors[kolom]);
        });
        if (xhr && xhr.status === 409 && respons.data) {
            $('#info-sudah-ada').removeClass('d-none')
                .text(respons.data.nama_mahasiswa + ' sudah dibimbing oleh ' + respons.data.nama_dosen + ' sejak ' + tanggal(respons.data.tgl_penetapan) + '.');
        }
        Api.tampilkanPesan(respons.pesan || 'Permintaan gagal. Periksa koneksi lalu coba lagi.', false);
    }

    function muatMahasiswa() {
        Api.ajax({ url: API_BASE + '/penetapanDP/mahasiswa-tanpa-dp.php', method: 'GET' })
            .done(function (respons) {
                const $pilih = $('#nim').empty();
                const daftar = Array.isArray(respons.data) ? respons.data : [];
                if (!daftar.length) {
                    $pilih.append($('<option value="">').text(respons.pesan || 'Semua mahasiswa sudah memiliki dosen pembimbing'));
                    return;
                }
                daftar.forEach(function (m) { $pilih.append($('<option>').val(m.nim).text(m.nama + ' (' + m.nim + ')')); });
            }).fail(tampilkanGagal);
    }

    function muatDosen() {
        Api.ajax({ url: API_BASE + '/penetapanDP/dosen-tersedia.php', method: 'GET' })
            .done(function (respons) {
                const $pilih = $('#nidn').empty();
                const daftar = Array.isArray(respons.data) ? respons.data : [];
                if (!daftar.length) {
                    $pilih.append($('<option value="">').text(respons.pesan || 'Belum ada dosen pembimbing yang tersedia'));
                    return;
                }
                daftar.forEach(function (d) { $pilih.append($('<option>').val(d.nidn).text(d.nama + ' — ' + d.jumlah_bimbingan + ' mahasiswa')); });
            }).fail(tampilkanGagal);
    }

    function muatPenugasan() {
        Api.ajax({ url: API_BASE + '/penetapanDP/daftar.php', method: 'GET' })
            .done(function (respons) {
                const $baris = $('#baris-penugasan').empty();
                const daftar = Array.isArray(respons.data) ? respons.data : [];
                if (!daftar.length) {
                    $baris.append($('<tr>').append($('<td colspan="3" class="text-secondary"></td>').text(respons.pesan || 'Belum ada penugasan dosen pembimbing')));
                    return;
                }
                daftar.forEach(function (p) {
                    $baris.append($('<tr>')
                        .append($('<td>').text(p.nama_mahasiswa).append($('<div class="small text-secondary"></div>').text(p.nim)))
                        .append($('<td>').text(p.nama_dosen))
                        .append($('<td>').text(tanggal(p.tgl_penetapan))));
                });
            }).fail(tampilkanGagal);
    }

    $form.on('submit', function (event) {
        event.preventDefault();
        bersihkanError();
        const $simpan = $('#tombol-simpan').prop('disabled', true);
        Api.ajax({
            url: API_BASE + '/penetapanDP/simpan.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ nim: $('#nim').val(), nidn: $('#nidn').val(), tgl_penetapan: $('#tgl_penetapan').val() })
        }).done(function (respons) {
            Api.tampilkanPesan(respons.pesan || 'Dosen pembimbing berhasil ditetapkan.', true);
            muatMahasiswa(); muatDosen(); muatPenugasan();
        }).fail(tampilkanGagal).always(function () { $simpan.prop('disabled', false); });
    });

    $('#tgl_penetapan').val(new Date().toISOString().slice(0, 10));
    muatMahasiswa(); muatDosen(); muatPenugasan();
});