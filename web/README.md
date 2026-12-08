# Kerangka web Sistem Informasi KP

## Menjalankan

Jalankan Apache/IIS agar halaman dan API memakai **origin yang sama**. Buat alias `/web` yang menunjuk ke `C:\SIF_KP\web` dan alias `/backend` yang menunjuk ke `C:\SIF_KP\backend`. Dengan susunan ini, `web/assets/js/config.js` memakai `/backend/api` tanpa domain atau port tambahan. Contoh URL: `http://localhost/web/pelaksanaan/` dan API `http://localhost/backend/api/...`. Jika konfigurasi server menggunakan document root yang berbeda, sesuaikan alias agar URL contoh tersebut berlaku. Membuka HTML langsung lewat `file://` tidak didukung.

Untuk mencoba halaman, buka `http://localhost/web/token.html`, tempel JWT uji yang memiliki klaim `role` bernilai `instansi` atau `pembimbing`, lalu lanjutkan. Token disimpan di `sessionStorage` untuk tab/sesi saat ini. Decoder di browser hanya membaca klaim, bukan memverifikasi tanda tangan; backend tetap menjadi otoritas autentikasi dan otorisasi. API pelaksanaan saat ini menerima ID pembimbing, sehingga halaman contoh meminta ID lalu memeriksanya lewat endpoint pembimbing.

## Pola dan penamaan

Setiap modul memakai folder huruf kecil tanpa spasi, `index.html` untuk halaman, dan `<nama-modul>.js` untuk logika. Gunakan teks antarmuka berbahasa Indonesia. Halaman memuat Bootstrap 5, jQuery, lalu berkas bersama `config.js`, `auth.js`, `api.js`, `menu.js`, dan `layout.js`. Panggil endpoint melalui `Api.ajax({url: API_BASE + '/modul/endpoint.php', method: 'GET'|'POST', ...})` dan tampilkan respons dengan `Api.tampilkanPesan(pesan, sukses)`.

## Menambah modul

1. Buat `web/<modul>/index.html` dan `web/<modul>/<modul>.js` dengan pola dari modul kerangka.
2. Tambahkan satu objek `{judul, url, peran: [...]}` pada array `DAFTAR_MENU` di `web/assets/js/menu.js`.
3. Gunakan alamat endpoint relatif terhadap `API_BASE`; jangan duplikasi URL host atau port.
4. Beri tata letak Bootstrap responsif, viewport, label formulir, dan komentar TODO untuk bagian yang belum dikerjakan.

Jangan menyimpan token, kata sandi, kunci API, atau secret lain dalam Git, source code, URL, maupun contoh commit. Jangan commit token uji; gunakan sesi browser lokal.
