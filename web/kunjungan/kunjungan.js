$(function () {

    let mahasiswaTerpilih = null;

    function tampilkanDaftarMahasiswa() {
        Api.ajax({
            url: API_BASE + '/bimbingan/daftar-mahasiswa.php',
            method: 'GET'
        }).done(function (respons) {

            const baris = $('#baris-mahasiswa');
            baris.empty();

            if (!respons.status || !respons.data || respons.data.length === 0) {
                baris.html(`
                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada mahasiswa bimbingan.
                        </td>
                    </tr>
                `);
                return;
            }

            respons.data.forEach(function (mahasiswa, index) {
                const tr = $('<tr>');

                tr.append($('<td>').text(index + 1));
                tr.append($('<td>').text(mahasiswa.nim));
                tr.append($('<td>').text(mahasiswa.nama));
                tr.append($('<td>').text(mahasiswa.programStudi));

                const tombol = $('<button>')
                    .addClass('btn btn-primary btn-sm tombol-pilih')
                    .attr('data-id', mahasiswa.idMahasiswa)
                    .attr('data-nama', mahasiswa.nama)
                    .text('Pilih');

                tr.append($('<td>').append(tombol));
                baris.append(tr);
            });

        }).fail(function (xhr) {
            const pesan = xhr.responseJSON?.pesan || 'Gagal mengambil data mahasiswa.';
            Api.tampilkanPesan(pesan, false);
        });
    }

    $(document).on('click', '.tombol-pilih', function () {
        const idMahasiswa = $(this).attr('data-id');
        const namaMahasiswa = $(this).attr('data-nama');

        mahasiswaTerpilih = null;
        $('#detail-mahasiswa').addClass('d-none');

        Api.ajax({
            url: API_BASE + '/kunjungan/mahasiswa.php',
            method: 'GET',
            data: { idMahasiswa: idMahasiswa }
        }).done(function (respons) {

            if (!respons.status || !respons.data) {
                Api.tampilkanPesan(
                    respons.pesan || 'Informasi tempat pelaksanaan KP belum tersedia.',
                    false
                );
                return;
            }

            mahasiswaTerpilih = idMahasiswa;

            $('#detail-nama').text(namaMahasiswa);
            $('#detail-instansi').text(respons.data.namaInstansi);
            $('#detail-alamat').text(respons.data.alamat || '-');
            $('#detail-email').text(respons.data.email || '-');

            $('#form-kunjungan')[0].reset();
            $('#detail-mahasiswa').removeClass('d-none');

        }).fail(function (xhr) {
            const pesan = xhr.responseJSON?.pesan || 'Gagal mengambil data tempat KP.';
            Api.tampilkanPesan(pesan, false);
        });
    });

    $('#form-kunjungan').on('submit', function (e) {
        e.preventDefault();

        if (!mahasiswaTerpilih) {
            Api.tampilkanPesan('Pilih mahasiswa terlebih dahulu.', false);
            return;
        }

        const dataKunjungan = {
            idMahasiswa: Number(mahasiswaTerpilih),
            tanggal: $('#tanggal').val(),
            keterangan: $('#keterangan').val()
        };

        Api.ajax({
            url: API_BASE + '/kunjungan/validasi.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(dataKunjungan)
        }).done(function (respons) {

            if (!respons.status) {
                Api.tampilkanPesan(respons.pesan || 'Data kunjungan harus dilengkapi.', false);
                return;
            }

            Api.ajax({
                url: API_BASE + '/kunjungan/simpan.php',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(dataKunjungan)
            }).done(function (hasil) {

                if (hasil.status) {
                    Api.tampilkanPesan(hasil.pesan || 'Data kunjungan berhasil disimpan.', true);
                    $('#form-kunjungan')[0].reset();
                } else {
                    Api.tampilkanPesan(hasil.pesan || 'Data kunjungan gagal disimpan.', false);
                }

            }).fail(function (xhr) {
                const pesan = xhr.responseJSON?.pesan || 'Data kunjungan gagal disimpan.';
                Api.tampilkanPesan(pesan, false);
            });

        }).fail(function (xhr) {
            const pesan = xhr.responseJSON?.pesan || 'Data kunjungan harus dilengkapi.';
            Api.tampilkanPesan(pesan, false);
        });
    });

    tampilkanDaftarMahasiswa();

});