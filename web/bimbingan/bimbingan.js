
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
                    .addClass('btn btn-primary btn-sm tombol-detail')
                    .attr('data-id', mahasiswa.idMahasiswa)
                    .text('Detail');

                tr.append($('<td>').append(tombol));
                baris.append(tr);
            });

        }).fail(function (xhr) {
            const pesan = xhr.responseJSON?.pesan || 'Gagal mengambil data mahasiswa.';
            Api.tampilkanPesan(pesan, false);
        });
    }

    $(document).on('click', '.tombol-detail', function () {
        const idMahasiswa = $(this).attr('data-id');

        Api.ajax({
            url: API_BASE + '/bimbingan/mahasiswa.php',
            method: 'GET',
            data: { idMahasiswa: idMahasiswa }
        }).done(function (respons) {

            if (!respons.status || !respons.data) {
                Api.tampilkanPesan('Data mahasiswa tidak ditemukan.', false);
                return;
            }

            mahasiswaTerpilih = respons.data.idMahasiswa;

            $('#detail-nim').text(respons.data.nim);
            $('#detail-nama').text(respons.data.nama);
            $('#detail-prodi').text(respons.data.programStudi);

            $('#form-bimbingan')[0].reset();
            $('#detail-mahasiswa').removeClass('d-none');

        }).fail(function (xhr) {
            const pesan = xhr.responseJSON?.pesan || 'Gagal mengambil detail mahasiswa.';
            Api.tampilkanPesan(pesan, false);
        });
    });

    $('#form-bimbingan').on('submit', function (e) {
        e.preventDefault();

        if (!mahasiswaTerpilih) {
            Api.tampilkanPesan('Pilih mahasiswa terlebih dahulu.', false);
            return;
        }

        const dataBimbingan = {
            idMahasiswa: mahasiswaTerpilih,
            tanggal: $('#tanggal').val(),
            isiCatatan: $('#isiCatatan').val()
        };

        Api.ajax({
            url: API_BASE + '/bimbingan/validasi.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(dataBimbingan)
        }).done(function (respons) {

            if (!respons.status) {
                Api.tampilkanPesan(respons.pesan || 'Validasi gagal.', false);
                return;
            }

            Api.ajax({
                url: API_BASE + '/bimbingan/simpan.php',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(dataBimbingan)
            }).done(function (hasil) {

                if (hasil.status) {
                    Api.tampilkanPesan('Catatan bimbingan berhasil disimpan.', true);
                    $('#form-bimbingan')[0].reset();
                } else {
                    Api.tampilkanPesan(hasil.pesan || 'Catatan gagal disimpan.', false);
                }

            }).fail(function (xhr) {
                const pesan = xhr.responseJSON?.pesan || 'Gagal menyimpan catatan bimbingan.';
                Api.tampilkanPesan(pesan, false);
            });

        }).fail(function (xhr) {
            const pesan = xhr.responseJSON?.pesan || 'Validasi catatan gagal.';
            Api.tampilkanPesan(pesan, false);
        });
    });

    tampilkanDaftarMahasiswa();

});
