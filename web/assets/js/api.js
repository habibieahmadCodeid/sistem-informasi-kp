(function (global, $) {
    function tampilkanPesan(pesan, sukses) {
        const area = $('#pesan-global');
        if (!area.length) { window.alert(pesan || 'Terjadi kesalahan.'); return; }
        area.removeClass('d-none alert-success alert-danger').addClass(sukses ? 'alert-success' : 'alert-danger').text(pesan || 'Terjadi kesalahan.');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    function ajax(opsi) {
        const token = global.Auth && global.Auth.ambilToken();
        const headers = Object.assign({}, opsi.headers || {});
        if (token) headers.Authorization = 'Bearer ' + token;
        return $.ajax(Object.assign({ dataType: 'json', headers }, opsi)).then(function (respons) {
            if (!respons || typeof respons.status === 'undefined') throw { responseJSON: { pesan: 'Format respons API tidak dikenal.' } };
            return respons;
        }).fail(function (xhr) {
            if (xhr.status === 401) { global.location.href = '/web/token.html'; return; }
            if (xhr.status === 403) tampilkanPesan((xhr.responseJSON || {}).pesan || 'Anda tidak memiliki akses ke fitur ini.', false);
        });
    }
    global.Api = { ajax, tampilkanPesan };
    global.tampilkanPesan = tampilkanPesan;
})(window, jQuery);
