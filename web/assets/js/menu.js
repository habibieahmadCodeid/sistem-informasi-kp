(function (global, $) {
    global.DAFTAR_MENU = [
        { judul: 'Bimbingan', url: 'bimbingan/index.html', peran: ['pembimbing'] },
        { judul: 'Tugas', url: 'tugas/index.html', peran: ['instansi', 'pembimbing'] },
        { judul: 'Laporan', url: 'laporan/index.html', peran: ['pembimbing'] },
        { judul: 'Penilaian', url: 'penilaian/index.html', peran: ['pembimbing', 'instansi'] },
        { judul: 'Pelaksanaan', url: 'pelaksanaan/index.html', peran: ['instansi'] },
        { judul: 'Kerja Sama', url: 'kerjasama/index.html', peran: ['instansi'] },
        { judul: 'Informasi KP', url: 'informasi/index.html', peran: ['koordinator'] },
        { judul: 'Pengajuan KP', url: 'pengajuan/index.html', peran: ['koordinator'] },
        { judul: 'Dosen Pembimbing', url: 'penetapandp/index.html', peran: ['koordinator'] }
    ];
    
    $(function () {
        const nav = $('#navigasi-modul');
        if (!nav.length) return;
        const peran = global.Auth.ambilPeran();
        const saatIni = location.pathname.replace(/^.*\/web\//, '');
        global.DAFTAR_MENU.filter(item => item.peran.includes(peran)).forEach(item => {
            const aktif = saatIni === item.url ? ' active' : '';
            nav.append($('<a>', { class: 'nav-link' + aktif, href: '/web/' + item.url, text: item.judul }));
        });
        $('#tombol-keluar').on('click', global.Auth.logout);
    });
})(window, jQuery);
