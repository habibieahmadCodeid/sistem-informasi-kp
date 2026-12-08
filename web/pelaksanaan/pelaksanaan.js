$(function () {
    const $mahasiswa = $('#daftar-mahasiswa');
    function gagal(xhr) { const r = xhr.responseJSON || {}; Api.tampilkanPesan(r.pesan || 'Permintaan gagal. Periksa koneksi API.', false); }
    Api.ajax({ url: API_BASE + '/pelaksanaan/daftar-mahasiswa.php', method: 'GET' }).done(function (r) {
        if (!r.status) { Api.tampilkanPesan(r.pesan, false); return; }
        $mahasiswa.empty().append($('<option>', { value: '', text: 'Pilih mahasiswa' }));
        (r.data || []).forEach(m => $mahasiswa.append($('<option>', { value: m.idMahasiswa, text: (m.nim ? m.nim + ' - ' : '') + m.nama })));
        if (!(r.data || []).length) Api.tampilkanPesan(r.pesan || 'Belum ada mahasiswa yang dapat dipilih.', true);
    }).fail(gagal);
    $mahasiswa.on('change', function () {
        const id = $(this).val(); $('#info-mahasiswa').empty(); $('#pembimbing').empty().append($('<option>', { value: '', text: 'Memuat pembimbing...' }));
        if (!id) return;
        Api.ajax({ url: API_BASE + '/pelaksanaan/mahasiswa.php', method: 'GET', data: { idMahasiswa: id } }).done(r => {
            if (!r.status) { Api.tampilkanPesan(r.pesan, false); return; }
            const m = r.data || {}; $('#info-mahasiswa').text([m.nim, m.nama, m.programStudi].filter(Boolean).join(' | '));
        }).fail(gagal);
        $('#pembimbing').val(''); $('#nama-pembimbing').text('Periksa ID pembimbing sebelum memilihnya.');
    });
    $('#id-pembimbing').on('input', function () { $('#pembimbing').val(''); $('#nama-pembimbing').text('Periksa ID pembimbing sebelum memilihnya.'); });
    $('#periksa-pembimbing').on('click', function () {
        const id = $('#id-pembimbing').val();
        if (!id) { Api.tampilkanPesan('Masukkan ID pembimbing kerja.', false); return; }
        Api.ajax({ url: API_BASE + '/pelaksanaan/pembimbing.php', method: 'GET', data: { idPembimbing: id } }).done(r => {
            if (!r.status) { $('#pembimbing').val(''); Api.tampilkanPesan(r.pesan, false); return; }
            $('#pembimbing').val(r.data.idPembimbing); $('#nama-pembimbing').text('Pembimbing terpilih: ' + r.data.nama);
            Api.tampilkanPesan('Data pembimbing berhasil diperiksa.', true);
        }).fail(gagal);
    });
    $('#form-pelaksanaan').on('submit', function (e) {
        e.preventDefault(); const data = { idMahasiswa: $mahasiswa.val(), idPembimbing: $('#pembimbing').val(), tglMulai: $('#tglMulai').val(), tglSelesai: $('#tglSelesai').val() };
        if (!data.idMahasiswa || !data.idPembimbing) { Api.tampilkanPesan('Pilih mahasiswa dan periksa pembimbing kerja terlebih dahulu.', false); return; }
        Api.ajax({ url: API_BASE + '/pelaksanaan/validasi-periode.php', method: 'POST', contentType: 'application/json', data: JSON.stringify({ tglMulai: data.tglMulai, tglSelesai: data.tglSelesai }) }).done(v => {
            if (!v.status) { Api.tampilkanPesan(v.pesan || 'Periode tidak valid.', false); return; }
            Api.ajax({ url: API_BASE + '/pelaksanaan/simpan.php', method: 'POST', contentType: 'application/json', data: JSON.stringify(data) }).done(s => Api.tampilkanPesan(s.pesan || (s.status ? 'Pengaturan KP berhasil disimpan.' : 'Pengaturan KP gagal disimpan.'), !!s.status)).fail(gagal);
        }).fail(gagal);
    });
});
