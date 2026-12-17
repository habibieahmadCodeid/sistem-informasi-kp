$(function () {
    const WARNA = { 'Menunggu Pemeriksaan': 'text-bg-warning', 'Perlu Perbaikan': 'text-bg-danger', 'Memenuhi Persyaratan': 'text-bg-success' };
    const STATUS_DOKUMEN = ['Belum Diperiksa', 'Lengkap', 'Perlu Perbaikan'];
    const $baris = $('#baris-pengajuan');
    let terpilih = null; // detail pengajuan yang sedang diperiksa

    function tanggal(nilai) {
        if (!nilai) return '—';
        const [y, m, d] = nilai.split('-');
        return d + '/' + m + '/' + y;
    }

    function bersihkanError(form) {
        $(form).find('.is-invalid').removeClass('is-invalid');
        $(form).find('.invalid-feedback').text('');
    }

    function tampilkanError(errors) {
        Object.keys(errors || {}).forEach(function (kolom) {
            $('#' + kolom).addClass('is-invalid');
            $('#error-' + kolom).text(errors[kolom]);
        });
    }

    function tampilkanGagal(xhr) {
        const respons = xhr && xhr.responseJSON ? xhr.responseJSON : {};
        if (xhr && xhr.status === 401) return; // Api.ajax mengarahkan pengguna ke halaman token.
        tampilkanError(respons.errors);
        Api.tampilkanPesan(respons.pesan || 'Permintaan gagal. Periksa koneksi lalu coba lagi.', false);
    }

    function muatDaftar() {
        const data = {};
        if ($('#filter-status').val()) data.status = $('#filter-status').val();
        Api.ajax({ url: API_BASE + '/pengajuan/daftar.php', method: 'GET', data: data })
            .done(function (respons) {
                $baris.empty();
                const daftar = Array.isArray(respons.data) ? respons.data : [];
                if (!daftar.length) {
                    $baris.append($('<tr>').append($('<td colspan="7" class="text-secondary"></td>').text(respons.pesan || 'Belum ada pengajuan KP')));
                    return;
                }
                daftar.forEach(function (p) {
                    const $tr = $('<tr>');
                    $tr.append($('<td>').text(p.nama_mahasiswa).append($('<div class="small text-secondary"></div>').text(p.nim + ' · ' + (p.program_studi || ''))));
                    $tr.append($('<td>').text(p.nama_instansi));
                    $tr.append($('<td>').text(tanggal(p.tgl_pengajuan)));
                    $tr.append($('<td>').text(p.dokumen_lengkap + '/' + p.jumlah_dokumen + ' lengkap'));
                    $tr.append($('<td>').append($('<span class="badge"></span>').addClass(WARNA[p.status] || 'text-bg-secondary').text(p.status)));
                    $tr.append($('<td>').text(p.nomor_surat || '—'));
                    const label = p.status === 'Memenuhi Persyaratan' && !p.nomor_surat ? 'Terbitkan surat' : 'Periksa';
                    $tr.append($('<td class="text-end">').append($('<button type="button" class="btn btn-sm btn-primary periksa-pengajuan"></button>').text(label).attr('data-id', p.id_pengajuan)));
                    $baris.append($tr);
                });
            })
            .fail(function (xhr) {
                $baris.empty().append($('<tr>').append($('<td colspan="7" class="text-danger"></td>').text('Data pengajuan gagal dimuat.')));
                tampilkanGagal(xhr);
            });
    }

    function tampilkanDetail(p) {
        terpilih = p;
        bersihkanError('#form-status');
        bersihkanError('#form-surat');
        $('#bagian-detail').removeClass('d-none');

        const $dl = $('#info-pengajuan').empty();
        [['Mahasiswa', p.nama_mahasiswa + ' (' + p.nim + ')'], ['Program studi', p.program_studi],
         ['Instansi tujuan', p.nama_instansi], ['Alamat instansi', p.alamat_instansi], ['Tanggal pengajuan', tanggal(p.tgl_pengajuan)]]
            .forEach(function (baris) {
                $dl.append($('<dt class="col-sm-3"></dt>').text(baris[0]));
                $dl.append($('<dd class="col-sm-9"></dd>').text(baris[1] || '—'));
            });

        const $dok = $('#baris-dokumen').empty();
        if (!p.dokumen.length) {
            $dok.append($('<tr>').append($('<td colspan="3" class="text-secondary"></td>').text('Belum ada dokumen yang diunggah')));
        }
        p.dokumen.forEach(function (d) {
            const $pilih = $('<select class="form-select form-select-sm status-dokumen"></select>').attr('data-id', d.id_dokumen)
                .attr('aria-label', 'Hasil pemeriksaan ' + d.jenis_dokumen);
            STATUS_DOKUMEN.forEach(function (s) { $pilih.append($('<option>').text(s)); });
            $pilih.val(d.status_pemeriksaan);
            $dok.append($('<tr>').append($('<td>').text(d.jenis_dokumen)).append($('<td>').text(d.nama_file)).append($('<td>').append($pilih)));
        });

        $('#badge-status').attr('class', 'badge ms-1 ' + (WARNA[p.status] || 'text-bg-secondary')).text(p.status);
        $('#status').val(p.status === 'Perlu Perbaikan' ? 'Perlu Perbaikan' : 'Memenuhi Persyaratan');
        $('#catatan').val(p.catatan || '');
        muatBagianSurat(p);
        $('#bagian-detail')[0].scrollIntoView({ behavior: 'smooth' });
    }

    function muatBagianSurat(p) {
        const $info = $('#info-surat').removeClass('text-success text-secondary');
        const $form = $('#form-surat').addClass('d-none');
        if (p.surat) {
            $info.addClass('text-success').text('Surat pengantar sudah diterbitkan: ' + p.surat.nomor_surat + ' (' + tanggal(p.surat.tgl_terbit) + ')');
            return;
        }
        if (p.status !== 'Memenuhi Persyaratan') {
            $info.addClass('text-secondary').text('Surat pengantar dapat diterbitkan setelah pengajuan dinyatakan memenuhi persyaratan.');
            return;
        }
        $info.text('');
        Api.ajax({ url: API_BASE + '/surat_pengantar/formulir.php', method: 'GET', data: { id_pengajuan: p.id_pengajuan } })
            .done(function (respons) {
                const data = respons.data || {};
                $('#nomor_surat').val(data.usulan_nomor || '');
                $('#tgl_terbit').val(data.usulan_tanggal || '');
                $form.removeClass('d-none');
            })
            .fail(tampilkanGagal);
    }

    function bukaPengajuan(id) {
        Api.ajax({ url: API_BASE + '/pengajuan/detail.php', method: 'GET', data: { id: id } })
            .done(function (respons) { tampilkanDetail(respons.data); })
            .fail(tampilkanGagal);
    }

    $baris.on('click', '.periksa-pengajuan', function () { bukaPengajuan($(this).attr('data-id')); });
    $('#filter-status').on('change', muatDaftar);

    $('#baris-dokumen').on('change', '.status-dokumen', function () {
        const $pilih = $(this);
        Api.ajax({
            url: API_BASE + '/pengajuan/periksa-dokumen.php?id=' + encodeURIComponent($pilih.attr('data-id')),
            method: 'PUT',
            contentType: 'application/json',
            data: JSON.stringify({ status_pemeriksaan: $pilih.val() })
        }).done(function (respons) {
            Api.tampilkanPesan(respons.pesan || 'Status dokumen berhasil disimpan.', true);
            muatDaftar();
        }).fail(tampilkanGagal);
    });

    $('#form-status').on('submit', function (event) {
        event.preventDefault();
        bersihkanError(this);
        const $tombol = $('#tombol-status').prop('disabled', true);
        Api.ajax({
            url: API_BASE + '/pengajuan/simpan-status.php?id=' + encodeURIComponent(terpilih.id_pengajuan),
            method: 'PUT',
            contentType: 'application/json',
            data: JSON.stringify({ status: $('#status').val(), catatan: $('#catatan').val() })
        }).done(function (respons) {
            Api.tampilkanPesan(respons.pesan || 'Hasil pemeriksaan berhasil disimpan.', true);
            tampilkanDetail(respons.data);
            muatDaftar();
        }).fail(tampilkanGagal).always(function () { $tombol.prop('disabled', false); });
    });

    $('#form-surat').on('submit', function (event) {
        event.preventDefault();
        bersihkanError(this);
        const $tombol = $('#tombol-surat').prop('disabled', true);
        Api.ajax({
            url: API_BASE + '/surat_pengantar/terbitkan.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ id_pengajuan: terpilih.id_pengajuan, nomor_surat: $('#nomor_surat').val(), tgl_terbit: $('#tgl_terbit').val() })
        }).done(function (respons) {
            Api.tampilkanPesan(respons.pesan || 'Surat pengantar berhasil diterbitkan.', true);
            bukaPengajuan(terpilih.id_pengajuan);
            muatDaftar();
        }).fail(tampilkanGagal).always(function () { $tombol.prop('disabled', false); });
    });

    muatDaftar();
    const awal = new URLSearchParams(location.search).get('id');
    if (awal) bukaPengajuan(awal);
});

<script src="../assets/js/pengajuan.js"></script>