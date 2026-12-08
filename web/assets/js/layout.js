$(function () {
    const judul = $('body').data('judul') || 'Sistem Informasi Kerja Profesi';
    $('#judul-halaman').text(judul);
    $('#navigasi-modul').addClass('navbar-nav me-auto mb-2 mb-lg-0 flex-wrap');
});
