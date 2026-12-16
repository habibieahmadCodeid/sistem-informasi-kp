$(function () {
    let mahasiswaTerpilih = null;
    let penilaianValid = false;
    let urutanValidasi = 0;
    const $baris = $('#baris-mahasiswa');
    const $simpan = $('#tombol-simpan');

    function loading(area, aktif) {
        $(area).toggleClass('d-none', !aktif).toggleClass('d-flex', aktif);
    }

    function setelTombol() {
        $simpan.prop('disabled', !(mahasiswaTerpilih && penilaianValid));
    }

    function pesanGagal(xhr, pesan404) {
        const respons = (xhr && xhr.responseJSON) || {};
        if (xhr && xhr.status === 401) return; // Api.ajax mengarahkan ke token.html.
        if (xhr && xhr.status === 403) {
            Api.tampilkanPesan(respons.pesan || 'Anda tidak memiliki akses ke fitur ini.', false);
        } else if (xhr && xhr.status === 404) {
            Api.tampilkanPesan(pesan404 || respons.pesan || 'Data tidak ditemukan.', false);
        } else if (xhr && xhr.status >= 500) {
            Api.tampilkanPesan(respons.pesan || 'Terjadi kesalahan pada server. Silakan coba lagi.', false);
        } else {
            Api.tampilkanPesan(respons.pesan || 'Permintaan gagal. Periksa koneksi lalu coba lagi.', false);
        }
    }

    function pesanGagalDaftar(xhr) {
        let pesan;
        if (xhr && xhr.status === 401) pesan = 'Sesi berakhir. Anda akan diarahkan ke halaman token.';
        else if (xhr && xhr.status === 403) pesan = (xhr.responseJSON || {}).pesan || 'Akses ditolak. Periksa peran akun Anda.';
        else if (xhr && xhr.status === 404) pesan = (xhr.responseJSON || {}).pesan || 'Endpoint daftar mahasiswa tidak ditemukan.';
        else if (xhr && xhr.status >= 500) pesan = (xhr.responseJSON || {}).pesan || 'Server gagal memuat daftar mahasiswa. Silakan coba lagi.';
        else pesan = (xhr && xhr.responseJSON && xhr.responseJSON.pesan) || 'Gagal memuat daftar mahasiswa. Periksa koneksi lalu coba lagi.';

        $baris.empty().append($('<tr>').append($('<td colspan="4" class="text-danger"></td>').text(pesan)));
        pesanGagal(xhr);
    }

    function ambilDaftarAspek(data) {
        if (Array.isArray(data.aspekPenilaian)) return data.aspekPenilaian;
        if (Array.isArray(data.daftarAspekPenilaian)) return data.daftarAspekPenilaian;
        if (Array.isArray(data.aspek)) return data.aspek;
        return [];
    }

    function tampilkanInfo(mahasiswa) {
        const $dl = $('<dl class="row mb-0"></dl>');
        [['NIM', mahasiswa.nim], ['Nama', mahasiswa.nama], ['Program studi', mahasiswa.programStudi]].forEach(function (item) {
            $dl.append($('<dt class="col-sm-3"></dt>').text(item[0]));
            $dl.append($('<dd class="col-sm-9"></dd>').text(item[1] || '—'));
        });
        $('#info-mahasiswa').empty().append($dl);
    }

    function gambarForm(aspek) {
        const $tbody = $('#baris-aspek').empty();
        aspek.forEach(function (item, index) {
            const nama = typeof item === 'string' ? item : (item.aspekNilai || item.namaAspek || item.nama || '');
            const id = 'nilai-' + index;
            const $tr = $('<tr>');
            const $label = $('<label class="form-label mb-0"></label>').attr('for', id).text(nama);
            const $input = $('<input class="form-control nilai-aspek" type="number" required inputmode="numeric">')
                .attr({ id: id, 'data-aspek': nama, 'aria-describedby': 'error-' + index, placeholder: 'Masukkan nilai' });
            if (item && typeof item === 'object') {
                const min = item.min !== undefined ? item.min : item.nilaiMinimum;
                const max = item.max !== undefined ? item.max : item.nilaiMaksimum;
                if (min !== undefined && min !== null) $input.attr('min', min);
                if (max !== undefined && max !== null) $input.attr('max', max);
            }
            const $field = $('<td>');
            $field.append($input).append($('<div class="invalid-feedback"></div>').attr('id', 'error-' + index));
            $tr.append($('<td>').append($label)).append($field);
            $tbody.append($tr);
        });
        $('#bagian-form').toggleClass('d-none', aspek.length === 0);
        if (!aspek.length) Api.tampilkanPesan('Formulir penilaian tidak memiliki aspek yang dapat diisi.', false);
    }

    function tampilkanDaftar() {
        loading('#loading-daftar', true);
        Api.ajax({ url: API_BASE + '/penilaian/daftar-mahasiswa.php', method: 'GET' })
            .done(function (respons) {
                $baris.empty();
                if (!respons.status) {
                    $baris.append($('<tr>').append($('<td colspan="4" class="text-danger"></td>').text(respons.pesan || 'Daftar mahasiswa gagal dimuat.')));
                    Api.tampilkanPesan(respons.pesan || 'Daftar mahasiswa gagal dimuat.', false);
                    return;
                }
                const daftar = Array.isArray(respons.data) ? respons.data : [];
                if (!daftar.length) {
                    $baris.append($('<tr>').append($('<td colspan="4" class="text-secondary"></td>').text('Belum ada data')));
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
            .fail(pesanGagalDaftar)
            .always(function () { loading('#loading-daftar', false); });
    }

    $baris.on('click', '.pilih-mahasiswa', function () {
        const id = $(this).attr('data-id');
        mahasiswaTerpilih = null;
        penilaianValid = false;
        urutanValidasi++;
        setelTombol();
        $('#bagian-form').addClass('d-none');
        $('#info-mahasiswa').text('Memuat data mahasiswa...');
        loading('#loading-mahasiswa', true);
        Api.ajax({ url: API_BASE + '/penilaian/mahasiswa.php', method: 'GET', data: { idMahasiswa: id } })
            .done(function (respons) {
                if (!respons.status || !respons.data) {
                    const pesan = respons.pesan || 'Mahasiswa tidak tersedia';
                    $('#info-mahasiswa').text(pesan);
                    Api.tampilkanPesan(pesan, false);
                    return;
                }
                // API dapat mengembalikan objek mahasiswa langsung atau di bawah properti mahasiswa.
                const data = respons.data;
                const detail = data.mahasiswa && typeof data.mahasiswa === 'object' ? data.mahasiswa : data;
                mahasiswaTerpilih = Object.assign({}, detail, { idMahasiswa: detail.idMahasiswa || id });
                tampilkanInfo(mahasiswaTerpilih);
                gambarForm(ambilDaftarAspek(data));
                Api.tampilkanPesan('Informasi mahasiswa berhasil dimuat.', true);
            })
            .fail(function (xhr) {
                const pesan = xhr.status === 404 ? 'Mahasiswa tidak tersedia' : ((xhr.responseJSON || {}).pesan || 'Data mahasiswa gagal dimuat.');
                $('#info-mahasiswa').text(pesan);
                pesanGagal(xhr, 'Mahasiswa tidak tersedia');
            })
            .always(function () { loading('#loading-mahasiswa', false); });
    });

    function dataPenilaian() {
        const hasil = [];
        let lengkap = true;
        $('.nilai-aspek').each(function () {
            const $input = $(this);
            const nilai = $input.val();
            $input.removeClass('is-invalid');
            $input.next('.invalid-feedback').text('');
            if (nilai === '' || !Number.isFinite(Number(nilai)) || !$input[0].checkValidity()) {
                lengkap = false;
                $input.addClass('is-invalid');
                $input.next('.invalid-feedback').text('Lengkapi bagian wajib dengan nilai yang valid.');
            }
            hasil.push({ aspekNilai: $input.attr('data-aspek'), nilai: nilai === '' ? '' : Number(nilai) });
        });
        return lengkap ? { idMahasiswa: mahasiswaTerpilih.idMahasiswa, penilaian: hasil } : null;
    }

    function tampilkanErrorValidasi(respons) {
        let adaError = false;
        const errors = respons.errors || {};
        $('.nilai-aspek').each(function () {
            const $input = $(this);
            const nama = $input.attr('data-aspek');
            let pesan = errors[nama] || errors['penilaian.' + nama];
            const index = $input.closest('tr').index();
            if (!pesan) pesan = errors['penilaian.' + index + '.nilai'] || errors['penilaian.' + index + '.aspekNilai'];
            if (Array.isArray(pesan)) pesan = pesan.join(' ');
            if (pesan) {
                adaError = true;
                $input.addClass('is-invalid');
                $input.next('.invalid-feedback').text(pesan);
            }
        });
        if (!adaError) $('.nilai-aspek').addClass('is-invalid').next('.invalid-feedback').text('Lengkapi bagian wajib.');
        Api.tampilkanPesan(respons.pesan || 'Lengkapi bagian wajib', false);
    }

    $('#form-penilaian').on('input change', '.nilai-aspek', function () {
        penilaianValid = false;
        urutanValidasi++;
        $(this).removeClass('is-invalid').next('.invalid-feedback').text('');
        setelTombol();
    });

    $('#form-penilaian').on('submit', function (event) {
        event.preventDefault();
        const payload = dataPenilaian();
        penilaianValid = false;
        setelTombol();
        if (!payload) {
            Api.tampilkanPesan('Lengkapi bagian wajib', false);
            return;
        }
        const giliran = ++urutanValidasi;
        loading('#loading-global', true);
        Api.ajax({
            url: API_BASE + '/penilaian/validasi.php', method: 'POST', contentType: 'application/json', data: JSON.stringify(payload)
        }).done(function (respons) {
            if (giliran !== urutanValidasi) return;
            if (!respons.status) {
                tampilkanErrorValidasi(respons);
                return;
            }
            penilaianValid = true;
            setelTombol();
            Api.tampilkanPesan(respons.pesan || 'Data penilaian valid. Silakan simpan.', true);
        }).fail(function (xhr) {
            if (giliran !== urutanValidasi) return;
            if (xhr.status === 422) tampilkanErrorValidasi(xhr.responseJSON || {});
            else pesanGagal(xhr);
        }).always(function () {
            if (giliran === urutanValidasi) loading('#loading-global', false);
        });
    });

    $simpan.on('click', function () {
        if (!mahasiswaTerpilih || !penilaianValid) return;
        const payload = dataPenilaian();
        if (!payload) {
            penilaianValid = false;
            setelTombol();
            Api.tampilkanPesan('Lengkapi bagian wajib', false);
            return;
        }
        $simpan.prop('disabled', true);
        loading('#loading-global', true);
        Api.ajax({
            url: API_BASE + '/penilaian/simpan.php', method: 'POST', contentType: 'application/json', data: JSON.stringify(payload)
        }).done(function (respons) {
            if (!respons.status) {
                Api.tampilkanPesan(respons.pesan || 'Penilaian gagal disimpan', false);
                return;
            }
            Api.tampilkanPesan(respons.pesan || 'Penilaian berhasil disimpan', true);
            penilaianValid = false;
            setelTombol();
        }).fail(function (xhr) {
            if (xhr.status === 422) tampilkanErrorValidasi(xhr.responseJSON || {});
            else if (xhr.status >= 500) Api.tampilkanPesan((xhr.responseJSON || {}).pesan || 'Penilaian gagal disimpan', false);
            else pesanGagal(xhr);
            penilaianValid = false;
        }).always(function () {
            loading('#loading-global', false);
            setelTombol();
        });
    });

    tampilkanDaftar();
});
