
$(function () {

    // Jenis informasi harus sesuai dengan backend
    const JENIS = [
        'Persyaratan',
        'Prosedur',
        'Penerimaan KP',
        'Kritik dan Saran',
        'Kerja Sama'
    ];

    // Menghubungkan JavaScript dengan elemen HTML
    const $baris = $('#baris-informasi');
    const $form = $('#form-informasi');

    let daftar = [];

    function tanggal(nilai) {
        if (!nilai) return '--';

        const [y, m, d] = nilai.split('-');
        return d + '-' + m + '-' + y;
    }

    function bersihkanError() {
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.invalid-feedback').text('');
    }

    function tampilkanError(errors) {
        Object.keys(errors || {}).forEach(function (kolom) {
            $('#' + kolom).addClass('is-invalid');
            $('#error-' + kolom).text(errors[kolom]);
        });
    }

    function tampilkanGagal(xhr) {
        const respons = xhr && xhr.responseJSON
            ? xhr.responseJSON
            : {};

        if (xhr && xhr.status === 401) return;

        tampilkanError(respons.errors);

        Api.tampilkanPesan(
            respons.pesan || 'Permintaan gagal. Periksa koneksi lalu coba lagi.',
            false
        );
    }

    function resetForm() {
        $form[0].reset();

        $('#id-informasi').val('');
        $('#judul-form').text('Tambah informasi');
        $('#tombol-batal').addClass('d-none');

        bersihkanError();
    }

    // Mengambil data informasi dari database
    function muatDaftar() {

        const data = {};

        if ($('#filter-jenis').val()) {
            data.jenis = $('#filter-jenis').val();
        }

        Api.ajax({
            url: API_BASE + '/informasi/daftar.php',
            method: 'GET',
            data: data
        })

        .done(function (respons) {

            $baris.empty();

            daftar = Array.isArray(respons.data)
                ? respons.data
                : [];

            if (!daftar.length) {
                $baris.append(
                    $('<tr>').append(
                        $('<td colspan="4" class="text-secondary"></td>')
                            .text(respons.pesan || 'Data informasi belum tersedia')
                    )
                );

                return;
            }

            daftar.forEach(function (info) {

                const $tr = $('<tr>');

                $tr.append(
                    $('<td>').append(
                        $('<span class="badge text-bg-info"></span>')
                            .text(info.jenis)
                    )
                );

                const $judul = $('<td>').append(
                    $('<div class="fw-semibold"></div>')
                        .text(info.judul)
                );

                $judul.append(
                    $('<div class="small text-secondary"></div>')
                        .text((info.isi || '').slice(0, 90))
                );

                $tr.append($judul);

                $tr.append(
                    $('<td>')
                        .text(tanggal(info.tgl_dibuat))
                        .append(
                            $('<div class="small text-secondary"></div>')
                                .text(info.nama_pembuat || '')
                        )
                );

                $tr.append(
                    $('<td class="text-end">').append(
                        $('<button type="button" class="btn btn-sm btn-outline-primary ubah-informasi">Ubah</button>')
                            .attr('data-id', info.id_informasi)
                    )
                );

                $baris.append($tr);

            });

        })

        .fail(function (xhr) {

            $baris.empty().append(
                $('<tr>').append(
                    $('<td colspan="4" class="text-danger"></td>')
                        .text('Data informasi gagal dimuat.')
                )
            );

            tampilkanGagal(xhr);
        });
    }

    // Tombol ubah informasi
    $baris.on('click', '.ubah-informasi', function () {

        const id = $(this).attr('data-id');

        const info = daftar.find(function (x) {
            return String(x.id_informasi) === String(id);
        });

        if (!info) return;

        bersihkanError();

        $('#id-informasi').val(info.id_informasi);
        $('#jenis').val(info.jenis);
        $('#judul').val(info.judul);
        $('#isi').val(info.isi);

        $('#judul-form').text('Ubah informasi');
        $('#tombol-batal').removeClass('d-none');

        $('#judul').trigger('focus');
    });

    // Tombol batal
    $('#tombol-batal').on('click', resetForm);

    // Filter jenis informasi
    $('#filter-jenis').on('change', muatDaftar);

    // Simpan dan ubah informasi
    $form.on('submit', function (event) {

        event.preventDefault();

        bersihkanError();

        const id = $('#id-informasi').val();

        const data = {
            jenis: $('#jenis').val(),
            judul: $('#judul').val(),
            isi: $('#isi').val()
        };

        const $simpan = $('#tombol-simpan')
            .prop('disabled', true);

        Api.ajax({

            url: API_BASE + (
                id
                    ? '/informasi/ubah.php?id=' + encodeURIComponent(id)
                    : '/informasi/tambah.php'
            ),

            method: id ? 'PUT' : 'POST',

            contentType: 'application/json',

            data: JSON.stringify(data)

        })

        .done(function (respons) {

            Api.tampilkanPesan(
                respons.pesan || 'Informasi berhasil disimpan.',
                true
            );

            resetForm();
            muatDaftar();

        })

        .fail(tampilkanGagal)

        .always(function () {
            $simpan.prop('disabled', false);
        });

    });

    // Mengisi pilihan jenis informasi
    JENIS.forEach(function (jenis) {

        $('#filter-jenis, #jenis').append(
            $('<option>')
                .val(jenis)
                .text(jenis)
        );

    });

    // Memuat data saat halaman dibuka
    muatDaftar();

});
