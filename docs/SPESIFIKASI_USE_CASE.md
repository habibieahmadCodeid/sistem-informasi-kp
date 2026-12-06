# Spesifikasi Use Case — Sistem Informasi Kerja Profesi (KP)

**Cakupan kelompok ini:** Pembimbing Kerja dan Instansi/Perusahaan.

## Anggota Kelompok

| No | NIM | Nama |
|---|---|---|
| 1 | 2025081041 | Habibie Ahmad |
| 2 | 2025081039 | Rara Rasya Ramanda |
| 3 | 2025081040 | Neva Oktavia Ramadhina |
| 4 | 2025081026 | Salmaa Aulia Fatimah Herlambang |

## Cara Membaca Dokumen Ini

Dokumen ini adalah sumber acuan untuk pengembangan (termasuk bila dibaca oleh AI agent). Tiap use case berisi: spesifikasi, class diagram, dan sequence diagram. Diagram ditulis dalam Mermaid sehingga tampil otomatis di GitHub.

- **Tiga jenis class** pada class diagram dan sequence diagram:
  - `<<boundary>>`: halaman/layar antarmuka (web jQuery atau layar Android).
  - `<<control>>`: pengatur alur dan validasi (controller PHP pada backend).
  - `<<entity>>`: data dan aturan data (model).
- **Konsistensi:** lifeline pada sequence diagram adalah class pada class diagram, dan setiap pesan adalah method milik class tujuan.
- **Aktor** tidak digambar sebagai class. Penilai pada UC-04 berarti Pembimbing Kerja atau Instansi/Perusahaan.
- **Atribut class adalah usulan** (spesifikasi belum merinci field). Sesuaikan sebelum dipakai untuk membuat struktur database.
- Login dianggap sudah terjadi (precondition) dan tidak digambar pada sequence diagram.

## Teknologi dan Struktur Proyek

| Bagian | Teknologi | Keterangan |
|---|---|---|
| Backend / API | **PHP native** (tanpa framework) + **MySQL** | Satu file PHP per endpoint; logika di class Controller dan Model; akses database dengan **PDO + prepared statement**. |
| Web | HTML + Bootstrap + **jQuery** (AJAX) | Dibuka dari VS Code. Memanggil API lewat `$.ajax`. |
| Android | Android Studio, Kotlin, Retrofit | Memanggil API yang sama dengan web. |
| Pengujian API | Postman | Simpan koleksinya di `docs/postman/`. |
| Server lokal | XAMPP atau Laragon (Apache + MySQL) | Tiap anggota menjalankan semuanya di laptop sendiri. |

Struktur folder repository:

```
/backend
   /api            endpoint, satu file per aksi, mis. api/bimbingan/simpan.php
   /controllers    class Controller (mis. BimbinganController)
   /models         class entity (mis. CatatanBimbingan) + akses database via PDO
   /config         config.example.php  (config.php TIDAK di-commit)
   /web            halaman HTML + js jQuery
   database.sql    struktur tabel + data contoh
/android          proyek Android Studio
/docs             dokumen ini, gambar, koleksi Postman
```

Alur satu permintaan: `Halaman (web/Android)` → `file endpoint .php` → `Controller` → `Model/entity` → `MySQL`. Nama class dan method pada diagram di bawah dipakai apa adanya pada kode PHP.

## Konvensi API

- **Base URL:** web `http://localhost/backend/api`; emulator Android `http://10.0.2.2/backend/api`. Simpan base URL di satu tempat pada masing-masing klien.
- **Format:** request dan response berupa JSON (`Content-Type: application/json`). Nama field JSON memakai camelCase sama dengan atribut class (mis. `idMahasiswa`). Tanggal berformat `YYYY-MM-DD`.
- **Bentuk response:** `{ "status": true/false, "pesan": "teks untuk pengguna", "data": ..., "errors": {...} }`. `errors` hanya ada saat validasi gagal.
- **Kode HTTP:** `200` berhasil/ambil data (daftar kosong tetap `200` dengan `data: []` dan `pesan` penjelasan), `201` data baru tersimpan, `401` belum login, `403` peran tidak sesuai, `404` data tidak ditemukan, `422` validasi gagal, `500` penyimpanan gagal.
- **Autentikasi:** login dianggap sudah ada (modul bersama). Token dikirim di header `Authorization: Bearer <token>`. ID pengguna (`idPembimbing`, `idInstansi`, `idPenilai`) diambil dari token di server, **tidak** dikirim di body.
- **Keamanan:** wajib prepared statement; password disimpan dengan `password_hash()`; `config.php` dan file rahasia tidak boleh masuk Git.
- **Pemetaan method:** tiap method Controller pada class diagram menjadi satu endpoint. Method `validasi...` memvalidasi tanpa menyimpan; method `simpan...` memvalidasi ulang lalu menyimpan.

## Daftar Use Case

| Kode | Use Case | Aktor |
|---|---|---|
| UC-01 | [Memberikan Bimbingan Mahasiswa](#uc-01-memberikan-bimbingan-mahasiswa) | Pembimbing Kerja |
| UC-02 | [Mengelola Pemberian dan Pemantauan Tugas KP](#uc-02-mengelola-pemberian-dan-pemantauan-tugas-kp) | Pembimbing Kerja, Instansi/Perusahaan |
| UC-03 | [Memverifikasi Laporan Harian KP](#uc-03-memverifikasi-laporan-harian-kp) | Pembimbing Kerja |
| UC-04 | [Memberikan Penilaian Mahasiswa](#uc-04-memberikan-penilaian-mahasiswa) | Pembimbing Kerja, Instansi/Perusahaan |
| UC-05 | [Mengatur Pelaksanaan KP](#uc-05-mengatur-pelaksanaan-kp) | Instansi/Perusahaan |
| UC-06 | [Mengelola Kerja Sama dengan Perguruan Tinggi](#uc-06-mengelola-kerja-sama-dengan-perguruan-tinggi) | Instansi/Perusahaan |

## Use Case Diagram

![Use Case Diagram Pembimbing Kerja dan Instansi/Perusahaan](images/use-case-diagram.png)

---

## UC-01 Memberikan Bimbingan Mahasiswa

### Spesifikasi

| Item | Keterangan |
|---|---|
| Aktor | Pembimbing Kerja |
| Trigger | Pembimbing kerja ingin memberikan arahan dan bimbingan kepada mahasiswa selama pelaksanaan KP. |
| Precondition | Pembimbing kerja telah berhasil login ke sistem dan mahasiswa telah terdaftar sebagai mahasiswa yang dibimbing. |
| Postcondition | Informasi bimbingan dan arahan yang diberikan berhasil dicatat dan tersimpan di sistem. |

**Skenario Sukses**

| No | Aktor | Sistem |
|---|---|---|
| 1 | Pembimbing kerja memilih menu bimbingan KP. | Menampilkan halaman bimbingan mahasiswa. |
| 2 | Pembimbing kerja memilih mahasiswa yang akan dibimbing. | Menampilkan informasi mahasiswa yang dipilih. |
| 3 | Pembimbing kerja memilih tambah catatan bimbingan. | Menampilkan formulir catatan bimbingan. |
| 4 | Pembimbing kerja memasukkan catatan bimbingan. | Memvalidasi informasi bimbingan yang dimasukkan. |
| 5 | Pembimbing kerja menyimpan hasil bimbingan. | Menyimpan catatan bimbingan ke database. |
| 6 | — | Menampilkan pemberitahuan bahwa bimbingan berhasil disimpan. |

**Alur Alternatif**

- Jika data mahasiswa tidak ditemukan, sistem menampilkan pemberitahuan bahwa mahasiswa belum terdaftar.
- Jika catatan bimbingan belum lengkap atau tidak valid, sistem menampilkan pesan kesalahan dan meminta pembimbing kerja memperbaiki informasi.
- Jika penyimpanan gagal, sistem menampilkan pemberitahuan bahwa catatan bimbingan gagal disimpan.

### Class Diagram

```mermaid
classDiagram
    direction TB
    class HalamanBimbingan {
        <<boundary>>
        +pilihMenuBimbingan()
        +tampilkanDaftarMahasiswa(daftar)
        +pilihMahasiswa(idMahasiswa)
        +tampilkanPesan(pesan)
        +tampilkanInfoMahasiswa(mahasiswa)
        +pilihTambahCatatan()
        +tampilkanFormulir()
        +inputCatatan(dataCatatan)
        +simpanBimbingan()
    }
    class BimbinganController {
        <<control>>
        +tampilDaftarMahasiswa(idPembimbing)
        +pilihMahasiswa(idMahasiswa)
        +validasiCatatan(dataCatatan)
        +simpanCatatan(dataCatatan)
    }
    class Mahasiswa {
        <<entity>>
        -idMahasiswa : int
        -nim : String
        -nama : String
        -programStudi : String
        +getDaftarByPembimbing(idPembimbing) List~Mahasiswa~
        +cariById(idMahasiswa) Mahasiswa
    }
    class CatatanBimbingan {
        <<entity>>
        -idBimbingan : int
        -idMahasiswa : int
        -idPembimbing : int
        -tanggal : Date
        -isiCatatan : Text
        +validasi(dataCatatan) boolean
        +simpan(dataCatatan) boolean
    }
    class PembimbingKerja {
        <<entity>>
        -idPembimbing : int
        -nama : String
        -jabatan : String
        -email : String
        -idInstansi : int
    }
    HalamanBimbingan --> BimbinganController
    BimbinganController --> Mahasiswa
    BimbinganController --> CatatanBimbingan
    Mahasiswa "1" --> "*" CatatanBimbingan : menerima
    PembimbingKerja "1" --> "*" CatatanBimbingan : membuat
    style HalamanBimbingan fill:#E3F0FF,stroke:#3B6FB6,color:#0B2545
    style BimbinganController fill:#FFF0D9,stroke:#C9962B,color:#4A3500
    style Mahasiswa fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
    style CatatanBimbingan fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
    style PembimbingKerja fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
```

### Sequence Diagram

```mermaid
sequenceDiagram
    autonumber
    actor PK as Pembimbing Kerja
    participant HB as HalamanBimbingan
    participant BC as BimbinganController
    participant M as Mahasiswa
    participant CB as CatatanBimbingan

    PK->>HB: pilihMenuBimbingan()
    HB->>BC: tampilDaftarMahasiswa(idPembimbing)
    BC->>M: getDaftarByPembimbing(idPembimbing)
    M-->>BC: daftarMahasiswa
    BC-->>HB: daftarMahasiswa
    HB-->>PK: tampilkanDaftarMahasiswa(daftar)
    PK->>HB: pilihMahasiswa(idMahasiswa)
    HB->>BC: pilihMahasiswa(idMahasiswa)
    BC->>M: cariById(idMahasiswa)
    M-->>BC: dataMahasiswa
    alt Data mahasiswa tidak ditemukan
        BC-->>HB: tidak ditemukan
        HB-->>PK: tampilkanPesan("Mahasiswa belum terdaftar")
    else Data mahasiswa ditemukan
        BC-->>HB: dataMahasiswa
        HB-->>PK: tampilkanInfoMahasiswa(mahasiswa)
        PK->>HB: pilihTambahCatatan()
        HB-->>PK: tampilkanFormulir()
        PK->>HB: inputCatatan(dataCatatan)
        HB->>BC: validasiCatatan(dataCatatan)
        BC->>CB: validasi(dataCatatan)
        CB-->>BC: hasilValidasi
        alt Catatan belum lengkap / tidak valid
            BC-->>HB: tidak valid
            HB-->>PK: tampilkanPesan("Perbaiki informasi bimbingan")
        else Catatan valid
            BC-->>HB: valid
            PK->>HB: simpanBimbingan()
            HB->>BC: simpanCatatan(dataCatatan)
            BC->>CB: simpan(dataCatatan)
            alt Penyimpanan gagal
                CB-->>BC: gagal
                BC-->>HB: gagal
                HB-->>PK: tampilkanPesan("Bimbingan gagal disimpan")
            else Penyimpanan berhasil
                CB-->>BC: berhasil
                BC-->>HB: berhasil
                HB-->>PK: tampilkanPesan("Bimbingan berhasil disimpan")
            end
        end
    end
```

### Kontrak API

Peran pemanggil: **Pembimbing Kerja**. Tiap baris = satu method Controller.

| Method Controller | HTTP | Endpoint | Request | Respons sukses | Respons gagal |
|---|---|---|---|---|---|
| `tampilDaftarMahasiswa` | GET | `/api/bimbingan/daftar-mahasiswa.php` | - | `200` data: daftar `{idMahasiswa, nim, nama, programStudi}` | - |
| `pilihMahasiswa` | GET | `/api/bimbingan/mahasiswa.php` | `idMahasiswa` (query) | `200` data: mahasiswa | `404` "Mahasiswa belum terdaftar" |
| `validasiCatatan` | POST | `/api/bimbingan/validasi.php` | `idMahasiswa`, `tanggal`, `isiCatatan` | `200` valid | `422` errors per field |
| `simpanCatatan` | POST | `/api/bimbingan/simpan.php` | sama dengan validasi | `201` "Bimbingan berhasil disimpan" | `422` tidak valid; `500` "Bimbingan gagal disimpan" |

---

## UC-02 Mengelola Pemberian dan Pemantauan Tugas KP

### Spesifikasi

| Item | Keterangan |
|---|---|
| Aktor | Pembimbing Kerja, Instansi/Perusahaan |
| Trigger | Instansi/perusahaan ingin memberikan tugas kepada mahasiswa dan pembimbing kerja ingin memantau pelaksanaan tugas mahasiswa selama kegiatan KP. |
| Precondition | Instansi/perusahaan dan pembimbing kerja telah berhasil login ke sistem serta mahasiswa telah terdaftar sebagai peserta KP. |
| Postcondition | Informasi tugas mahasiswa berhasil disimpan dan perkembangan pelaksanaan tugas dapat dipantau oleh pembimbing kerja. |

**Skenario Sukses**

| No | Aktor | Sistem |
|---|---|---|
| 1 | Instansi/perusahaan memilih menu pengelolaan tugas KP. | Menampilkan halaman pengelolaan tugas mahasiswa. |
| 2 | Instansi/perusahaan memilih mahasiswa yang akan diberikan tugas. | Menampilkan informasi mahasiswa yang dipilih. |
| 3 | Instansi/perusahaan memasukkan tugas sesuai bidang pekerjaan mahasiswa. | Memvalidasi informasi tugas yang dimasukkan. |
| 4 | Instansi/perusahaan menyimpan tugas yang diberikan. | Menyimpan informasi tugas ke database. |
| 5 | — | Menampilkan pemberitahuan bahwa tugas berhasil disimpan. |
| 6 | Pembimbing kerja memilih menu pemantauan tugas KP. | Menampilkan daftar tugas mahasiswa. |
| 7 | Pembimbing kerja memilih tugas mahasiswa yang akan dipantau. | Menampilkan detail tugas dan informasi perkembangannya. |
| 8 | Pembimbing kerja memeriksa perkembangan pelaksanaan tugas. | Menampilkan informasi perkembangan tugas mahasiswa. |

**Alur Alternatif**

- Jika mahasiswa belum terdaftar, sistem menampilkan pemberitahuan bahwa data mahasiswa tidak tersedia.
- Jika informasi tugas belum lengkap, sistem meminta instansi/perusahaan melengkapi data.
- Jika tugas belum diberikan, sistem menampilkan informasi bahwa belum terdapat tugas mahasiswa.
- Jika perkembangan tugas belum tersedia, sistem menampilkan informasi bahwa belum ada perkembangan tugas yang dilaporkan.

### Class Diagram

```mermaid
classDiagram
    direction TB
    class HalamanTugas {
        <<boundary>>
        +pilihMenuTugas()
        +tampilkanDaftarMahasiswa(daftar)
        +pilihMahasiswa(idMahasiswa)
        +tampilkanPesan(pesan)
        +tampilkanInfoMahasiswa(mahasiswa)
        +inputTugas(dataTugas)
        +simpanTugas()
        +pilihMenuPemantauan()
        +tampilkanDaftarTugas(daftar)
        +pilihTugas(idTugas)
        +tampilkanDetailTugas(tugas)
        +periksaPerkembangan()
        +tampilkanPerkembangan(perkembangan)
    }
    class TugasController {
        <<control>>
        +tampilDaftarMahasiswa(idInstansi)
        +pilihMahasiswa(idMahasiswa)
        +validasiTugas(dataTugas)
        +simpanTugas(dataTugas)
        +tampilDaftarTugas(idPembimbing)
        +tampilDetailTugas(idTugas)
    }
    class Mahasiswa {
        <<entity>>
        -idMahasiswa : int
        -nim : String
        -nama : String
        -programStudi : String
        +getDaftarByInstansi(idInstansi) List~Mahasiswa~
        +cariById(idMahasiswa) Mahasiswa
    }
    class Tugas {
        <<entity>>
        -idTugas : int
        -idMahasiswa : int
        -idInstansi : int
        -judulTugas : String
        -deskripsi : Text
        -tglDiberikan : Date
        -tenggat : Date
        +validasi(dataTugas) boolean
        +simpan(dataTugas) boolean
        +getDaftarByPembimbing(idPembimbing) List~Tugas~
        +getDetail(idTugas) Tugas
    }
    class PerkembanganTugas {
        <<entity>>
        -idPerkembangan : int
        -idTugas : int
        -tanggal : Date
        -keterangan : Text
        -persentase : int
        +getByTugas(idTugas) List~PerkembanganTugas~
    }
    class InstansiPerusahaan {
        <<entity>>
        -idInstansi : int
        -namaInstansi : String
        -alamat : String
        -email : String
    }
    HalamanTugas --> TugasController
    TugasController --> Mahasiswa
    TugasController --> Tugas
    TugasController --> PerkembanganTugas
    Mahasiswa "1" --> "*" Tugas : mendapat
    InstansiPerusahaan "1" --> "*" Tugas : memberikan
    Tugas "1" --> "*" PerkembanganTugas : memiliki
    style HalamanTugas fill:#E3F0FF,stroke:#3B6FB6,color:#0B2545
    style TugasController fill:#FFF0D9,stroke:#C9962B,color:#4A3500
    style Mahasiswa fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
    style Tugas fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
    style PerkembanganTugas fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
    style InstansiPerusahaan fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
```

### Sequence Diagram

```mermaid
sequenceDiagram
    autonumber
    actor IP as Instansi/Perusahaan
    actor PK as Pembimbing Kerja
    participant HT as HalamanTugas
    participant TC as TugasController
    participant M as Mahasiswa
    participant T as Tugas
    participant PT as PerkembanganTugas

    rect rgb(235, 243, 252)
    Note over IP,PT: A. Pemberian tugas oleh Instansi/Perusahaan
    IP->>HT: pilihMenuTugas()
    HT->>TC: tampilDaftarMahasiswa(idInstansi)
    TC->>M: getDaftarByInstansi(idInstansi)
    M-->>TC: daftarMahasiswa
    TC-->>HT: daftarMahasiswa
    HT-->>IP: tampilkanDaftarMahasiswa(daftar)
    IP->>HT: pilihMahasiswa(idMahasiswa)
    HT->>TC: pilihMahasiswa(idMahasiswa)
    TC->>M: cariById(idMahasiswa)
    M-->>TC: dataMahasiswa
    alt Mahasiswa belum terdaftar
        TC-->>HT: tidak tersedia
        HT-->>IP: tampilkanPesan("Data mahasiswa tidak tersedia")
    else Mahasiswa terdaftar
        TC-->>HT: dataMahasiswa
        HT-->>IP: tampilkanInfoMahasiswa(mahasiswa)
        IP->>HT: inputTugas(dataTugas)
        HT->>TC: validasiTugas(dataTugas)
        TC->>T: validasi(dataTugas)
        T-->>TC: hasilValidasi
        alt Informasi tugas belum lengkap
            TC-->>HT: tidak valid
            HT-->>IP: tampilkanPesan("Lengkapi data tugas")
        else Informasi tugas valid
            TC-->>HT: valid
            IP->>HT: simpanTugas()
            HT->>TC: simpanTugas(dataTugas)
            TC->>T: simpan(dataTugas)
            T-->>TC: berhasil
            TC-->>HT: berhasil
            HT-->>IP: tampilkanPesan("Tugas berhasil disimpan")
        end
    end
    end
    rect rgb(238, 248, 238)
    Note over IP,PT: B. Pemantauan tugas oleh Pembimbing Kerja
    PK->>HT: pilihMenuPemantauan()
    HT->>TC: tampilDaftarTugas(idPembimbing)
    TC->>T: getDaftarByPembimbing(idPembimbing)
    T-->>TC: daftarTugas
    alt Tugas belum diberikan
        TC-->>HT: kosong
        HT-->>PK: tampilkanPesan("Belum terdapat tugas mahasiswa")
    else Tugas tersedia
        TC-->>HT: daftarTugas
        HT-->>PK: tampilkanDaftarTugas(daftar)
        PK->>HT: pilihTugas(idTugas)
        HT->>TC: tampilDetailTugas(idTugas)
        TC->>T: getDetail(idTugas)
        T-->>TC: detailTugas
        TC->>PT: getByTugas(idTugas)
        PT-->>TC: perkembangan
        alt Perkembangan belum tersedia
            TC-->>HT: kosong
            HT-->>PK: tampilkanPesan("Belum ada perkembangan tugas")
        else Perkembangan tersedia
            TC-->>HT: detail dan perkembangan
            HT-->>PK: tampilkanDetailTugas(tugas)
            PK->>HT: periksaPerkembangan()
            HT-->>PK: tampilkanPerkembangan(perkembangan)
        end
    end
    end
```

### Kontrak API

Peran pemanggil: **Instansi/Perusahaan (A, pemberian tugas) dan Pembimbing Kerja (B, pemantauan)**. Tiap baris = satu method Controller.

| Method Controller | HTTP | Endpoint | Request | Respons sukses | Respons gagal |
|---|---|---|---|---|---|
| `tampilDaftarMahasiswa (Instansi)` | GET | `/api/tugas/daftar-mahasiswa.php` | - | `200` data: daftar mahasiswa peserta KP | - |
| `pilihMahasiswa (Instansi)` | GET | `/api/tugas/mahasiswa.php` | `idMahasiswa` (query) | `200` data: mahasiswa | `404` "Data mahasiswa tidak tersedia" |
| `validasiTugas (Instansi)` | POST | `/api/tugas/validasi.php` | `idMahasiswa`, `judulTugas`, `deskripsi`, `tglDiberikan`, `tenggat` | `200` valid | `422` "Lengkapi data tugas" |
| `simpanTugas (Instansi)` | POST | `/api/tugas/simpan.php` | sama dengan validasi | `201` "Tugas berhasil disimpan" | `422`; `500` gagal simpan |
| `tampilDaftarTugas (Pembimbing)` | GET | `/api/tugas/daftar.php` | - | `200` data: daftar tugas mahasiswa bimbingan | `200` data `[]` "Belum terdapat tugas mahasiswa" |
| `tampilDetailTugas (Pembimbing)` | GET | `/api/tugas/detail.php` | `idTugas` (query) | `200` data: `{tugas, perkembangan: [...]}` | `200` `perkembangan: []` "Belum ada perkembangan tugas"; `404` tugas tidak ada |

---

## UC-03 Memverifikasi Laporan Harian KP

### Spesifikasi

| Item | Keterangan |
|---|---|
| Aktor | Pembimbing Kerja |
| Trigger | Pembimbing kerja ingin memeriksa dan memberikan persetujuan terhadap laporan harian KP yang telah dibuat oleh mahasiswa. |
| Precondition | Pembimbing kerja telah berhasil login ke sistem dan mahasiswa telah mengirimkan laporan harian KP. |
| Postcondition | Laporan harian KP berhasil diverifikasi dan status persetujuannya tersimpan di sistem. |

**Skenario Sukses**

| No | Aktor | Sistem |
|---|---|---|
| 1 | Pembimbing kerja memilih menu laporan harian KP. | Menampilkan daftar laporan harian mahasiswa. |
| 2 | Pembimbing kerja memilih laporan mahasiswa yang akan diperiksa. | Menampilkan detail laporan harian yang dipilih. |
| 3 | Pembimbing kerja memeriksa isi laporan harian KP. | Menampilkan dokumen laporan harian mahasiswa. |
| 4 | Pembimbing kerja memberikan persetujuan terhadap laporan. | Memvalidasi persetujuan laporan harian. |
| 5 | Pembimbing kerja menyimpan hasil verifikasi. | Menyimpan status persetujuan laporan ke database. |
| 6 | — | Menampilkan pemberitahuan bahwa laporan berhasil diverifikasi. |

**Alur Alternatif**

- Jika laporan harian belum tersedia, sistem menampilkan informasi bahwa mahasiswa belum mengirimkan laporan.
- Jika laporan belum sesuai, pembimbing kerja memberikan status perlu perbaikan, lalu sistem menyimpan status tersebut dan memberitahu mahasiswa untuk memperbaiki laporan.
- Jika proses penyimpanan gagal, sistem menampilkan pemberitahuan bahwa verifikasi laporan gagal disimpan.

### Class Diagram

```mermaid
classDiagram
    direction TB
    class HalamanLaporanHarian {
        <<boundary>>
        +pilihMenuLaporan()
        +tampilkanPesan(pesan)
        +tampilkanDaftarLaporan(daftar)
        +pilihLaporan(idLaporan)
        +tampilkanDetailLaporan(laporan)
        +periksaLaporan()
        +tampilkanDokumen(dokumen)
        +setujuiLaporan()
        +simpanVerifikasi()
        +pilihPerluPerbaikan(catatan)
    }
    class LaporanController {
        <<control>>
        +tampilDaftarLaporan(idPembimbing)
        +tampilDetailLaporan(idLaporan)
        +validasiPersetujuan(idLaporan, status)
        +simpanVerifikasi(idLaporan, status, catatan)
    }
    class LaporanHarian {
        <<entity>>
        -idLaporan : int
        -idMahasiswa : int
        -tanggal : Date
        -uraianKegiatan : Text
        -dokumen : String
        -statusVerifikasi : String
        -catatanVerifikasi : Text
        +getDaftarByPembimbing(idPembimbing) List~LaporanHarian~
        +getDetail(idLaporan) LaporanHarian
        +validasiPersetujuan(status) boolean
        +updateStatus(idLaporan, status, catatan) boolean
    }
    class Mahasiswa {
        <<entity>>
        -idMahasiswa : int
        -nim : String
        -nama : String
        -programStudi : String
        +terimaNotifikasi(pesanPerbaikan) boolean
    }
    HalamanLaporanHarian --> LaporanController
    LaporanController --> LaporanHarian
    LaporanController --> Mahasiswa
    Mahasiswa "1" --> "*" LaporanHarian : mengirim
    style HalamanLaporanHarian fill:#E3F0FF,stroke:#3B6FB6,color:#0B2545
    style LaporanController fill:#FFF0D9,stroke:#C9962B,color:#4A3500
    style LaporanHarian fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
    style Mahasiswa fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
```

### Sequence Diagram

```mermaid
sequenceDiagram
    autonumber
    actor PK as Pembimbing Kerja
    participant HL as HalamanLaporanHarian
    participant LC as LaporanController
    participant L as LaporanHarian
    participant M as Mahasiswa

    PK->>HL: pilihMenuLaporan()
    HL->>LC: tampilDaftarLaporan(idPembimbing)
    LC->>L: getDaftarByPembimbing(idPembimbing)
    L-->>LC: daftarLaporan
    alt Laporan belum tersedia
        LC-->>HL: kosong
        HL-->>PK: tampilkanPesan("Belum ada laporan mahasiswa")
    else Laporan tersedia
        LC-->>HL: daftarLaporan
        HL-->>PK: tampilkanDaftarLaporan(daftar)
        PK->>HL: pilihLaporan(idLaporan)
        HL->>LC: tampilDetailLaporan(idLaporan)
        LC->>L: getDetail(idLaporan)
        L-->>LC: detailLaporan
        LC-->>HL: detailLaporan
        HL-->>PK: tampilkanDetailLaporan(laporan)
        PK->>HL: periksaLaporan()
        HL-->>PK: tampilkanDokumen(dokumen)
        alt Laporan sesuai (disetujui)
            PK->>HL: setujuiLaporan()
            HL->>LC: validasiPersetujuan(idLaporan, status)
            LC->>L: validasiPersetujuan(status)
            L-->>LC: hasilValidasi
            PK->>HL: simpanVerifikasi()
            HL->>LC: simpanVerifikasi(idLaporan, status, catatan)
            LC->>L: updateStatus(idLaporan, status, catatan)
            alt Penyimpanan gagal
                L-->>LC: gagal
                LC-->>HL: gagal
                HL-->>PK: tampilkanPesan("Verifikasi gagal disimpan")
            else Penyimpanan berhasil
                L-->>LC: berhasil
                LC-->>HL: berhasil
                HL-->>PK: tampilkanPesan("Laporan berhasil diverifikasi")
            end
        else Laporan belum sesuai
            PK->>HL: pilihPerluPerbaikan(catatan)
            HL->>LC: simpanVerifikasi(idLaporan, status, catatan)
            LC->>L: updateStatus(idLaporan, status, catatan)
            alt Penyimpanan gagal
                L-->>LC: gagal
                LC-->>HL: gagal
                HL-->>PK: tampilkanPesan("Verifikasi gagal disimpan")
            else Penyimpanan berhasil
                L-->>LC: berhasil
                LC->>M: terimaNotifikasi(pesanPerbaikan)
                M-->>LC: terkirim
                LC-->>HL: berhasil
                HL-->>PK: tampilkanPesan("Status perbaikan tersimpan")
            end
        end
    end
```

### Kontrak API

Peran pemanggil: **Pembimbing Kerja**. Tiap baris = satu method Controller.

| Method Controller | HTTP | Endpoint | Request | Respons sukses | Respons gagal |
|---|---|---|---|---|---|
| `tampilDaftarLaporan` | GET | `/api/laporan/daftar.php` | - | `200` data: daftar `{idLaporan, idMahasiswa, nama, tanggal, statusVerifikasi}` | `200` data `[]` "Belum ada laporan mahasiswa" |
| `tampilDetailLaporan` | GET | `/api/laporan/detail.php` | `idLaporan` (query) | `200` data: laporan lengkap (uraian, dokumen, status, catatan) | `404` laporan tidak ada |
| `validasiPersetujuan` | POST | `/api/laporan/validasi-persetujuan.php` | `idLaporan`, `status` (`Disetujui` / `Perlu Perbaikan`) | `200` valid | `422` status tidak dikenal |
| `simpanVerifikasi` | POST | `/api/laporan/verifikasi.php` | `idLaporan`, `status`, `catatan` (wajib bila `Perlu Perbaikan`) | `200` "Laporan berhasil diverifikasi" atau "Status perbaikan tersimpan"; bila `Perlu Perbaikan`, server menambah notifikasi untuk mahasiswa | `422`; `500` "Verifikasi gagal disimpan" |

---

## UC-04 Memberikan Penilaian Mahasiswa

### Spesifikasi

| Item | Keterangan |
|---|---|
| Aktor | Pembimbing Kerja, Instansi/Perusahaan |
| Trigger | Pembimbing kerja dan instansi/perusahaan (selanjutnya disebut penilai) masing-masing ingin memberikan penilaian terhadap kinerja mahasiswa selama melaksanakan kegiatan KP. |
| Precondition | Penilai telah berhasil login ke sistem dan mahasiswa telah terdaftar sebagai peserta KP. |
| Postcondition | Hasil penilaian mahasiswa dari masing-masing penilai berhasil disimpan di sistem. |

**Skenario Sukses**

| No | Aktor | Sistem |
|---|---|---|
| 1 | Penilai memilih menu penilaian KP. | Menampilkan halaman penilaian mahasiswa. |
| 2 | Penilai memilih mahasiswa yang akan dinilai. | Menampilkan informasi mahasiswa dan formulir penilaian. |
| 3 | Penilai mengisi formulir penilaian berdasarkan kinerja mahasiswa. | Memvalidasi data penilaian yang dimasukkan. |
| 4 | Penilai menyimpan hasil penilaian. | Menyimpan hasil penilaian ke database. |
| 5 | — | Menampilkan pemberitahuan bahwa penilaian berhasil disimpan. |

**Alur Alternatif**

- Jika data mahasiswa tidak ditemukan, sistem menampilkan pemberitahuan bahwa mahasiswa tidak tersedia.
- Jika formulir penilaian belum lengkap, sistem meminta penilai melengkapi seluruh bagian yang wajib diisi.
- Jika penyimpanan gagal, sistem menampilkan pemberitahuan bahwa penilaian gagal disimpan.

### Class Diagram

```mermaid
classDiagram
    direction TB
    class HalamanPenilaian {
        <<boundary>>
        +pilihMenuPenilaian()
        +tampilkanDaftarMahasiswa(daftar)
        +pilihMahasiswa(idMahasiswa)
        +tampilkanPesan(pesan)
        +tampilkanFormulir(mahasiswa)
        +isiFormulir(dataNilai)
        +simpanPenilaian()
    }
    class PenilaianController {
        <<control>>
        +tampilDaftarMahasiswa(idPenilai)
        +pilihMahasiswa(idMahasiswa)
        +validasiPenilaian(dataNilai)
        +simpanPenilaian(dataNilai)
    }
    class Mahasiswa {
        <<entity>>
        -idMahasiswa : int
        -nim : String
        -nama : String
        -programStudi : String
        +getDaftarPeserta(idPenilai) List~Mahasiswa~
        +cariById(idMahasiswa) Mahasiswa
    }
    class Penilaian {
        <<entity>>
        -idPenilaian : int
        -idMahasiswa : int
        -jenisPenilai : String
        -idPenilai : int
        -aspekNilai : String
        -nilai : int
        -tanggal : Date
        +validasi(dataNilai) boolean
        +simpan(dataNilai) boolean
    }
    class PembimbingKerja {
        <<entity>>
        -idPembimbing : int
        -nama : String
        -jabatan : String
        -email : String
        -idInstansi : int
    }
    class InstansiPerusahaan {
        <<entity>>
        -idInstansi : int
        -namaInstansi : String
        -alamat : String
        -email : String
    }
    HalamanPenilaian --> PenilaianController
    PenilaianController --> Mahasiswa
    PenilaianController --> Penilaian
    InstansiPerusahaan "1" --> "*" PembimbingKerja : mempekerjakan
    Mahasiswa "1" --> "*" Penilaian : dinilai lewat
    PembimbingKerja "0..1" --> "*" Penilaian : memberi
    InstansiPerusahaan "0..1" --> "*" Penilaian : memberi
    style HalamanPenilaian fill:#E3F0FF,stroke:#3B6FB6,color:#0B2545
    style PenilaianController fill:#FFF0D9,stroke:#C9962B,color:#4A3500
    style Mahasiswa fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
    style Penilaian fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
    style PembimbingKerja fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
    style InstansiPerusahaan fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
```

### Sequence Diagram

```mermaid
sequenceDiagram
    autonumber
    actor PN as Penilai (Pembimbing Kerja / Instansi)
    participant HP as HalamanPenilaian
    participant PC as PenilaianController
    participant M as Mahasiswa
    participant PE as Penilaian

    PN->>HP: pilihMenuPenilaian()
    HP->>PC: tampilDaftarMahasiswa(idPenilai)
    PC->>M: getDaftarPeserta(idPenilai)
    M-->>PC: daftarMahasiswa
    PC-->>HP: daftarMahasiswa
    HP-->>PN: tampilkanDaftarMahasiswa(daftar)
    PN->>HP: pilihMahasiswa(idMahasiswa)
    HP->>PC: pilihMahasiswa(idMahasiswa)
    PC->>M: cariById(idMahasiswa)
    M-->>PC: dataMahasiswa
    alt Data mahasiswa tidak ditemukan
        PC-->>HP: tidak tersedia
        HP-->>PN: tampilkanPesan("Mahasiswa tidak tersedia")
    else Data mahasiswa ditemukan
        PC-->>HP: dataMahasiswa
        HP-->>PN: tampilkanFormulir(mahasiswa)
        PN->>HP: isiFormulir(dataNilai)
        HP->>PC: validasiPenilaian(dataNilai)
        PC->>PE: validasi(dataNilai)
        PE-->>PC: hasilValidasi
        alt Formulir belum lengkap
            PC-->>HP: tidak valid
            HP-->>PN: tampilkanPesan("Lengkapi bagian wajib")
        else Formulir valid
            PC-->>HP: valid
            PN->>HP: simpanPenilaian()
            HP->>PC: simpanPenilaian(dataNilai)
            PC->>PE: simpan(dataNilai)
            alt Penyimpanan gagal
                PE-->>PC: gagal
                PC-->>HP: gagal
                HP-->>PN: tampilkanPesan("Penilaian gagal disimpan")
            else Penyimpanan berhasil
                PE-->>PC: berhasil
                PC-->>HP: berhasil
                HP-->>PN: tampilkanPesan("Penilaian berhasil disimpan")
            end
        end
    end
```

### Kontrak API

Peran pemanggil: **Penilai (Pembimbing Kerja atau Instansi/Perusahaan)**. Tiap baris = satu method Controller.

| Method Controller | HTTP | Endpoint | Request | Respons sukses | Respons gagal |
|---|---|---|---|---|---|
| `tampilDaftarMahasiswa` | GET | `/api/penilaian/daftar-mahasiswa.php` | - | `200` data: daftar mahasiswa yang dapat dinilai | - |
| `pilihMahasiswa` | GET | `/api/penilaian/mahasiswa.php` | `idMahasiswa` (query) | `200` data: mahasiswa + daftar aspek penilaian (formulir) | `404` "Mahasiswa tidak tersedia" |
| `validasiPenilaian` | POST | `/api/penilaian/validasi.php` | `idMahasiswa`, `penilaian: [{aspekNilai, nilai}]` | `200` valid | `422` "Lengkapi bagian wajib" |
| `simpanPenilaian` | POST | `/api/penilaian/simpan.php` | sama dengan validasi | `201` "Penilaian berhasil disimpan" | `422`; `500` "Penilaian gagal disimpan" |

---

## UC-05 Mengatur Pelaksanaan KP

### Spesifikasi

| Item | Keterangan |
|---|---|
| Aktor | Instansi/Perusahaan |
| Trigger | Instansi/perusahaan ingin mengatur pelaksanaan KP mahasiswa dengan menunjuk pembimbing kerja dan menentukan periode pelaksanaan KP. |
| Precondition | Instansi/perusahaan telah berhasil login ke sistem dan data mahasiswa yang akan melaksanakan KP telah tersedia. |
| Postcondition | Informasi pembimbing kerja dan periode pelaksanaan KP berhasil ditetapkan dan tersimpan di sistem. |

**Skenario Sukses**

| No | Aktor | Sistem |
|---|---|---|
| 1 | Instansi/perusahaan memilih menu pelaksanaan KP. | Menampilkan halaman pengelolaan pelaksanaan KP. |
| 2 | Instansi/perusahaan memilih mahasiswa yang akan melaksanakan KP. | Menampilkan informasi mahasiswa yang dipilih. |
| 3 | Instansi/perusahaan memilih atau menunjuk pembimbing kerja. | Memvalidasi data pembimbing kerja yang dipilih. |
| 4 | Instansi/perusahaan menentukan periode pelaksanaan KP. | Memvalidasi tanggal mulai dan tanggal selesai pelaksanaan KP. |
| 5 | Instansi/perusahaan menyimpan pengaturan pelaksanaan KP. | Menyimpan informasi pembimbing kerja dan periode pelaksanaan KP ke database. |
| 6 | — | Menampilkan pemberitahuan bahwa pengaturan pelaksanaan KP berhasil disimpan. |

**Alur Alternatif**

- Jika data mahasiswa tidak ditemukan, sistem menampilkan pemberitahuan bahwa data mahasiswa tidak tersedia.
- Jika pembimbing kerja belum tersedia, sistem menampilkan informasi bahwa pembimbing kerja belum dapat ditetapkan.
- Jika periode pelaksanaan KP belum lengkap, sistem meminta instansi/perusahaan melengkapi informasi.
- Jika tanggal selesai lebih awal dari tanggal mulai, sistem menampilkan pesan bahwa periode tidak valid dan meminta instansi/perusahaan memperbaikinya.
- Jika penyimpanan gagal, sistem menampilkan pemberitahuan bahwa pengaturan pelaksanaan KP gagal disimpan.

### Class Diagram

```mermaid
classDiagram
    direction TB
    class HalamanPelaksanaanKP {
        <<boundary>>
        +pilihMenuPelaksanaan()
        +tampilkanDaftarMahasiswa(daftar)
        +pilihMahasiswa(idMahasiswa)
        +tampilkanPesan(pesan)
        +tampilkanInfoMahasiswa(mahasiswa)
        +pilihPembimbing(idPembimbing)
        +inputPeriode(tglMulai, tglSelesai)
        +simpanPengaturan()
    }
    class PelaksanaanKPController {
        <<control>>
        +tampilDaftarMahasiswa(idInstansi)
        +pilihMahasiswa(idMahasiswa)
        +pilihPembimbing(idPembimbing)
        +validasiPeriode(tglMulai, tglSelesai)
        +simpanPengaturan(dataPelaksanaan)
    }
    class Mahasiswa {
        <<entity>>
        -idMahasiswa : int
        -nim : String
        -nama : String
        -programStudi : String
        +getDaftarByInstansi(idInstansi) List~Mahasiswa~
        +cariById(idMahasiswa) Mahasiswa
    }
    class PembimbingKerja {
        <<entity>>
        -idPembimbing : int
        -nama : String
        -jabatan : String
        -email : String
        -idInstansi : int
        +cariById(idPembimbing) PembimbingKerja
    }
    class PelaksanaanKP {
        <<entity>>
        -idPelaksanaan : int
        -idMahasiswa : int
        -idPembimbing : int
        -tglMulai : Date
        -tglSelesai : Date
        +validasiPeriode(tglMulai, tglSelesai) boolean
        +simpan(dataPelaksanaan) boolean
    }
    HalamanPelaksanaanKP --> PelaksanaanKPController
    PelaksanaanKPController --> Mahasiswa
    PelaksanaanKPController --> PembimbingKerja
    PelaksanaanKPController --> PelaksanaanKP
    Mahasiswa "1" --> "*" PelaksanaanKP : menjalani
    PembimbingKerja "1" --> "*" PelaksanaanKP : ditunjuk pada
    style HalamanPelaksanaanKP fill:#E3F0FF,stroke:#3B6FB6,color:#0B2545
    style PelaksanaanKPController fill:#FFF0D9,stroke:#C9962B,color:#4A3500
    style Mahasiswa fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
    style PembimbingKerja fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
    style PelaksanaanKP fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
```

### Sequence Diagram

```mermaid
sequenceDiagram
    autonumber
    actor IP as Instansi/Perusahaan
    participant HK as HalamanPelaksanaanKP
    participant PC as PelaksanaanKPController
    participant M as Mahasiswa
    participant PB as PembimbingKerja
    participant PKP as PelaksanaanKP

    IP->>HK: pilihMenuPelaksanaan()
    HK->>PC: tampilDaftarMahasiswa(idInstansi)
    PC->>M: getDaftarByInstansi(idInstansi)
    M-->>PC: daftarMahasiswa
    PC-->>HK: daftarMahasiswa
    HK-->>IP: tampilkanDaftarMahasiswa(daftar)
    IP->>HK: pilihMahasiswa(idMahasiswa)
    HK->>PC: pilihMahasiswa(idMahasiswa)
    PC->>M: cariById(idMahasiswa)
    M-->>PC: dataMahasiswa
    alt Data mahasiswa tidak ditemukan
        PC-->>HK: tidak tersedia
        HK-->>IP: tampilkanPesan("Data mahasiswa tidak tersedia")
    else Data mahasiswa ditemukan
        PC-->>HK: dataMahasiswa
        HK-->>IP: tampilkanInfoMahasiswa(mahasiswa)
        IP->>HK: pilihPembimbing(idPembimbing)
        HK->>PC: pilihPembimbing(idPembimbing)
        PC->>PB: cariById(idPembimbing)
        PB-->>PC: dataPembimbing
        alt Pembimbing kerja belum tersedia
            PC-->>HK: tidak tersedia
            HK-->>IP: tampilkanPesan("Pembimbing belum tersedia")
        else Pembimbing kerja valid
            PC-->>HK: valid
            IP->>HK: inputPeriode(tglMulai, tglSelesai)
            HK->>PC: validasiPeriode(tglMulai, tglSelesai)
            PC->>PKP: validasiPeriode(tglMulai, tglSelesai)
            PKP-->>PC: hasilValidasi
            alt Periode belum lengkap
                PC-->>HK: tidak lengkap
                HK-->>IP: tampilkanPesan("Lengkapi informasi periode")
            else Tanggal selesai lebih awal dari tanggal mulai
                PC-->>HK: tidak valid
                HK-->>IP: tampilkanPesan("Periode tidak valid")
            else Periode valid
                PC-->>HK: valid
                IP->>HK: simpanPengaturan()
                HK->>PC: simpanPengaturan(dataPelaksanaan)
                PC->>PKP: simpan(dataPelaksanaan)
                alt Penyimpanan gagal
                    PKP-->>PC: gagal
                    PC-->>HK: gagal
                    HK-->>IP: tampilkanPesan("Pengaturan KP gagal disimpan")
                else Penyimpanan berhasil
                    PKP-->>PC: berhasil
                    PC-->>HK: berhasil
                    HK-->>IP: tampilkanPesan("Pengaturan KP berhasil disimpan")
                end
            end
        end
    end
```

### Kontrak API

Peran pemanggil: **Instansi/Perusahaan**. Tiap baris = satu method Controller.

| Method Controller | HTTP | Endpoint | Request | Respons sukses | Respons gagal |
|---|---|---|---|---|---|
| `tampilDaftarMahasiswa` | GET | `/api/pelaksanaan/daftar-mahasiswa.php` | - | `200` data: daftar mahasiswa calon peserta KP | - |
| `pilihMahasiswa` | GET | `/api/pelaksanaan/mahasiswa.php` | `idMahasiswa` (query) | `200` data: mahasiswa | `404` "Data mahasiswa tidak tersedia" |
| `pilihPembimbing` | GET | `/api/pelaksanaan/pembimbing.php` | `idPembimbing` (query) | `200` data: pembimbing kerja | `404` "Pembimbing belum tersedia" |
| `validasiPeriode` | POST | `/api/pelaksanaan/validasi-periode.php` | `tglMulai`, `tglSelesai` | `200` valid | `422` "Lengkapi informasi periode" atau "Periode tidak valid" (selesai < mulai) |
| `simpanPengaturan` | POST | `/api/pelaksanaan/simpan.php` | `idMahasiswa`, `idPembimbing`, `tglMulai`, `tglSelesai` | `201` "Pengaturan KP berhasil disimpan" | `422`; `500` "Pengaturan KP gagal disimpan" |

---

## UC-06 Mengelola Kerja Sama dengan Perguruan Tinggi

### Spesifikasi

| Item | Keterangan |
|---|---|
| Aktor | Instansi/Perusahaan |
| Trigger | Instansi/perusahaan ingin mengelola informasi kerja sama dengan perguruan tinggi terkait pelaksanaan kegiatan KP. |
| Precondition | Instansi/perusahaan telah berhasil login ke sistem. |
| Postcondition | Informasi kerja sama dengan perguruan tinggi berhasil dicatat dan tersimpan di sistem. |

**Skenario Sukses**

| No | Aktor | Sistem |
|---|---|---|
| 1 | Instansi/perusahaan memilih menu kerja sama dengan perguruan tinggi. | Menampilkan halaman pengelolaan kerja sama. |
| 2 | Instansi/perusahaan memilih data kerja sama yang ingin dikelola. | Menampilkan detail informasi kerja sama. |
| 3 | Instansi/perusahaan memasukkan atau memperbarui informasi kerja sama. | Memvalidasi informasi kerja sama yang dimasukkan. |
| 4 | Instansi/perusahaan menyimpan informasi kerja sama. | Menyimpan informasi kerja sama ke database. |
| 5 | — | Menampilkan pemberitahuan bahwa informasi kerja sama berhasil disimpan. |

**Alur Alternatif**

- Jika data kerja sama belum tersedia, sistem menampilkan informasi bahwa belum terdapat data kerja sama.
- Jika informasi kerja sama belum lengkap, sistem meminta instansi/perusahaan melengkapi data.
- Jika penyimpanan gagal, sistem menampilkan pemberitahuan bahwa informasi kerja sama gagal disimpan.

### Class Diagram

```mermaid
classDiagram
    direction TB
    class HalamanKerjaSama {
        <<boundary>>
        +pilihMenuKerjaSama()
        +tampilkanDaftarKerjaSama(daftar)
        +pilihKerjaSama(idKerjaSama)
        +tampilkanPesan(pesan)
        +tampilkanDetailKerjaSama(kerjaSama)
        +inputKerjaSama(dataKerjaSama)
        +simpanKerjaSama()
    }
    class KerjaSamaController {
        <<control>>
        +tampilDaftarKerjaSama(idInstansi)
        +pilihKerjaSama(idKerjaSama)
        +validasiKerjaSama(dataKerjaSama)
        +simpanKerjaSama(dataKerjaSama)
    }
    class KerjaSama {
        <<entity>>
        -idKerjaSama : int
        -idInstansi : int
        -namaPerguruanTinggi : String
        -nomorPerjanjian : String
        -tglMulai : Date
        -tglBerakhir : Date
        -keterangan : Text
        +getDaftar(idInstansi) List~KerjaSama~
        +getDetail(idKerjaSama) KerjaSama
        +validasi(dataKerjaSama) boolean
        +simpan(dataKerjaSama) boolean
    }
    class InstansiPerusahaan {
        <<entity>>
        -idInstansi : int
        -namaInstansi : String
        -alamat : String
        -email : String
    }
    HalamanKerjaSama --> KerjaSamaController
    KerjaSamaController --> KerjaSama
    InstansiPerusahaan "1" --> "*" KerjaSama : memiliki
    style HalamanKerjaSama fill:#E3F0FF,stroke:#3B6FB6,color:#0B2545
    style KerjaSamaController fill:#FFF0D9,stroke:#C9962B,color:#4A3500
    style KerjaSama fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
    style InstansiPerusahaan fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
```

### Sequence Diagram

```mermaid
sequenceDiagram
    autonumber
    actor IP as Instansi/Perusahaan
    participant HK as HalamanKerjaSama
    participant KC as KerjaSamaController
    participant K as KerjaSama

    IP->>HK: pilihMenuKerjaSama()
    HK->>KC: tampilDaftarKerjaSama(idInstansi)
    KC->>K: getDaftar(idInstansi)
    K-->>KC: daftarKerjaSama
    KC-->>HK: daftarKerjaSama
    HK-->>IP: tampilkanDaftarKerjaSama(daftar)
    IP->>HK: pilihKerjaSama(idKerjaSama)
    HK->>KC: pilihKerjaSama(idKerjaSama)
    KC->>K: getDetail(idKerjaSama)
    K-->>KC: detailKerjaSama
    alt Data kerja sama belum tersedia
        KC-->>HK: kosong
        HK-->>IP: tampilkanPesan("Belum terdapat data kerja sama")
    else Data kerja sama tersedia
        KC-->>HK: detailKerjaSama
        HK-->>IP: tampilkanDetailKerjaSama(kerjaSama)
        IP->>HK: inputKerjaSama(dataKerjaSama)
        HK->>KC: validasiKerjaSama(dataKerjaSama)
        KC->>K: validasi(dataKerjaSama)
        K-->>KC: hasilValidasi
        alt Informasi belum lengkap
            KC-->>HK: tidak valid
            HK-->>IP: tampilkanPesan("Lengkapi data kerja sama")
        else Informasi valid
            KC-->>HK: valid
            IP->>HK: simpanKerjaSama()
            HK->>KC: simpanKerjaSama(dataKerjaSama)
            KC->>K: simpan(dataKerjaSama)
            alt Penyimpanan gagal
                K-->>KC: gagal
                KC-->>HK: gagal
                HK-->>IP: tampilkanPesan("Kerja sama gagal disimpan")
            else Penyimpanan berhasil
                K-->>KC: berhasil
                KC-->>HK: berhasil
                HK-->>IP: tampilkanPesan("Kerja sama berhasil disimpan")
            end
        end
    end
```

### Kontrak API

Peran pemanggil: **Instansi/Perusahaan**. Tiap baris = satu method Controller.

| Method Controller | HTTP | Endpoint | Request | Respons sukses | Respons gagal |
|---|---|---|---|---|---|
| `tampilDaftarKerjaSama` | GET | `/api/kerjasama/daftar.php` | - | `200` data: daftar kerja sama | `200` data `[]` bila kosong |
| `pilihKerjaSama` | GET | `/api/kerjasama/detail.php` | `idKerjaSama` (query) | `200` data: detail kerja sama | `404` "Belum terdapat data kerja sama" |
| `validasiKerjaSama` | POST | `/api/kerjasama/validasi.php` | `namaPerguruanTinggi`, `nomorPerjanjian`, `tglMulai`, `tglBerakhir`, `keterangan` | `200` valid | `422` "Lengkapi data kerja sama" |
| `simpanKerjaSama` | POST | `/api/kerjasama/simpan.php` | sama dengan validasi; tambahkan `idKerjaSama` bila memperbarui | `201` (baru) atau `200` (diperbarui) "Kerja sama berhasil disimpan" | `422`; `500` "Kerja sama gagal disimpan" |

---

## Class Diagram Entity Keseluruhan

Relasi antar class entity dari seluruh use case. Dapat dijadikan dasar ERD dan migrasi database.

```mermaid
classDiagram
    direction TB
    class Mahasiswa {
        <<entity>>
        -idMahasiswa : int
        -nim : String
        -nama : String
        -programStudi : String
    }
    class PembimbingKerja {
        <<entity>>
        -idPembimbing : int
        -nama : String
        -jabatan : String
        -email : String
        -idInstansi : int
    }
    class InstansiPerusahaan {
        <<entity>>
        -idInstansi : int
        -namaInstansi : String
        -alamat : String
        -email : String
    }
    class PelaksanaanKP {
        <<entity>>
        -idPelaksanaan : int
        -idMahasiswa : int
        -idPembimbing : int
        -tglMulai : Date
        -tglSelesai : Date
    }
    class CatatanBimbingan {
        <<entity>>
        -idBimbingan : int
        -idMahasiswa : int
        -idPembimbing : int
        -tanggal : Date
        -isiCatatan : Text
    }
    class Tugas {
        <<entity>>
        -idTugas : int
        -idMahasiswa : int
        -idInstansi : int
        -judulTugas : String
        -deskripsi : Text
        -tglDiberikan : Date
        -tenggat : Date
    }
    class PerkembanganTugas {
        <<entity>>
        -idPerkembangan : int
        -idTugas : int
        -tanggal : Date
        -keterangan : Text
        -persentase : int
    }
    class LaporanHarian {
        <<entity>>
        -idLaporan : int
        -idMahasiswa : int
        -tanggal : Date
        -uraianKegiatan : Text
        -dokumen : String
        -statusVerifikasi : String
        -catatanVerifikasi : Text
    }
    class Penilaian {
        <<entity>>
        -idPenilaian : int
        -idMahasiswa : int
        -jenisPenilai : String
        -idPenilai : int
        -aspekNilai : String
        -nilai : int
        -tanggal : Date
    }
    class KerjaSama {
        <<entity>>
        -idKerjaSama : int
        -idInstansi : int
        -namaPerguruanTinggi : String
        -nomorPerjanjian : String
        -tglMulai : Date
        -tglBerakhir : Date
        -keterangan : Text
    }
    InstansiPerusahaan "1" --> "*" PembimbingKerja : mempekerjakan
    Mahasiswa "1" --> "*" PelaksanaanKP : menjalani
    PembimbingKerja "1" --> "*" PelaksanaanKP : ditunjuk pada
    Mahasiswa "1" --> "*" CatatanBimbingan : menerima
    PembimbingKerja "1" --> "*" CatatanBimbingan : membuat
    Mahasiswa "1" --> "*" Tugas : mendapat
    InstansiPerusahaan "1" --> "*" Tugas : memberikan
    Tugas "1" --> "*" PerkembanganTugas : memiliki
    Mahasiswa "1" --> "*" LaporanHarian : mengirim
    Mahasiswa "1" --> "*" Penilaian : dinilai lewat
    PembimbingKerja "0..1" --> "*" Penilaian : memberi
    InstansiPerusahaan "0..1" --> "*" Penilaian : memberi
    InstansiPerusahaan "1" --> "*" KerjaSama : memiliki
    style Mahasiswa fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
    style PembimbingKerja fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
    style InstansiPerusahaan fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
    style PelaksanaanKP fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
    style CatatanBimbingan fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
    style Tugas fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
    style PerkembanganTugas fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
    style LaporanHarian fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
    style Penilaian fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
    style KerjaSama fill:#E6F6EA,stroke:#3E8E57,color:#0F3320
```

---

## Draf Struktur Database (MySQL)

Aturan penamaan: tabel dan kolom memakai snake_case (mis. atribut `idMahasiswa` → kolom `id_mahasiswa`); JSON API memakai camelCase. **Ini draf**, mohon disesuaikan sebelum dipakai (lihat Pertanyaan Terbuka).

```sql
CREATE DATABASE IF NOT EXISTS sistem_informasi_kp CHARACTER SET utf8mb4;
USE sistem_informasi_kp;

CREATE TABLE instansi_perusahaan (
  id_instansi INT AUTO_INCREMENT PRIMARY KEY,
  nama_instansi VARCHAR(150) NOT NULL,
  alamat VARCHAR(255),
  email VARCHAR(100)
);

CREATE TABLE pembimbing_kerja (
  id_pembimbing INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  jabatan VARCHAR(100),
  email VARCHAR(100),
  id_instansi INT NOT NULL,
  FOREIGN KEY (id_instansi) REFERENCES instansi_perusahaan(id_instansi)
);

CREATE TABLE mahasiswa (
  id_mahasiswa INT AUTO_INCREMENT PRIMARY KEY,
  nim VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  program_studi VARCHAR(100),
  id_instansi INT NULL,  -- instansi tempat KP (usulan, lihat Pertanyaan Terbuka)
  FOREIGN KEY (id_instansi) REFERENCES instansi_perusahaan(id_instansi)
);

CREATE TABLE pelaksanaan_kp (
  id_pelaksanaan INT AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT NOT NULL,
  id_pembimbing INT NOT NULL,
  tgl_mulai DATE NOT NULL,
  tgl_selesai DATE NOT NULL,
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa),
  FOREIGN KEY (id_pembimbing) REFERENCES pembimbing_kerja(id_pembimbing),
  CHECK (tgl_selesai >= tgl_mulai)
);

CREATE TABLE catatan_bimbingan (
  id_bimbingan INT AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT NOT NULL,
  id_pembimbing INT NOT NULL,
  tanggal DATE NOT NULL,
  isi_catatan TEXT NOT NULL,
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa),
  FOREIGN KEY (id_pembimbing) REFERENCES pembimbing_kerja(id_pembimbing)
);

CREATE TABLE tugas (
  id_tugas INT AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT NOT NULL,
  id_instansi INT NOT NULL,
  judul_tugas VARCHAR(200) NOT NULL,
  deskripsi TEXT,
  tgl_diberikan DATE NOT NULL,
  tenggat DATE,
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa),
  FOREIGN KEY (id_instansi) REFERENCES instansi_perusahaan(id_instansi)
);

CREATE TABLE perkembangan_tugas (
  id_perkembangan INT AUTO_INCREMENT PRIMARY KEY,
  id_tugas INT NOT NULL,
  tanggal DATE NOT NULL,
  keterangan TEXT,
  persentase INT DEFAULT 0,
  FOREIGN KEY (id_tugas) REFERENCES tugas(id_tugas)
);

CREATE TABLE laporan_harian (
  id_laporan INT AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT NOT NULL,
  tanggal DATE NOT NULL,
  uraian_kegiatan TEXT NOT NULL,
  dokumen VARCHAR(255),
  status_verifikasi VARCHAR(20) NOT NULL DEFAULT 'Menunggu',  -- Menunggu | Disetujui | Perlu Perbaikan
  catatan_verifikasi TEXT,
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa)
);

CREATE TABLE penilaian (
  id_penilaian INT AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT NOT NULL,
  jenis_penilai VARCHAR(20) NOT NULL,  -- pembimbing | instansi
  id_penilai INT NOT NULL,             -- id_pembimbing atau id_instansi sesuai jenis_penilai
  aspek_nilai VARCHAR(100) NOT NULL,
  nilai INT NOT NULL,
  tanggal DATE NOT NULL,
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa)
);

CREATE TABLE kerja_sama (
  id_kerja_sama INT AUTO_INCREMENT PRIMARY KEY,
  id_instansi INT NOT NULL,
  nama_perguruan_tinggi VARCHAR(150) NOT NULL,
  nomor_perjanjian VARCHAR(100),
  tgl_mulai DATE,
  tgl_berakhir DATE,
  keterangan TEXT,
  FOREIGN KEY (id_instansi) REFERENCES instansi_perusahaan(id_instansi)
);

-- Pendukung: notifikasi untuk method Mahasiswa.terimaNotifikasi() (UC-03)
CREATE TABLE notifikasi (
  id_notifikasi INT AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT NOT NULL,
  pesan VARCHAR(255) NOT NULL,
  dibaca TINYINT(1) NOT NULL DEFAULT 0,
  dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa)
);
```

Modul login (tabel `pengguna`: username, password hash, peran, referensi ke mahasiswa/pembimbing/instansi) dikerjakan bersama kelompok lain dan belum termasuk draf ini.

## Pemetaan Boundary ke Web dan Android

| Boundary (diagram) | Web (`/backend/web`) | Android (`/android`) |
|---|---|---|
| HalamanBimbingan | `bimbingan.html` + `js/bimbingan.js` | `BimbinganActivity` |
| HalamanTugas | `tugas.html` + `js/tugas.js` | `TugasActivity` |
| HalamanLaporanHarian | `laporan.html` + `js/laporan.js` | `LaporanActivity` |
| HalamanPenilaian | `penilaian.html` + `js/penilaian.js` | `PenilaianActivity` |
| HalamanPelaksanaanKP | `pelaksanaan.html` + `js/pelaksanaan.js` | `PelaksanaanKPActivity` |
| HalamanKerjaSama | `kerjasama.html` + `js/kerjasama.js` | `KerjaSamaActivity` |

- **Web:** method boundary (mis. `simpanBimbingan()`) menjadi fungsi jQuery yang memanggil endpoint pada Kontrak API, lalu menampilkan `pesan` dari response (`tampilkanPesan()`).
- **Android:** tiap Activity memanggil API lewat satu interface Retrofit per fitur (mis. `BimbinganApiService`), satu fungsi per endpoint. Model data (`data class`) mengikuti atribut class entity.

## Pertanyaan Terbuka

Hal berikut belum diputuskan dalam spesifikasi dan perlu disepakati kelompok (dan kelompok lain bila menyangkut data bersama):

1. **Instansi tempat KP mahasiswa:** kolom `mahasiswa.id_instansi` diusulkan agar daftar mahasiswa per instansi bisa diambil. Atribut dan relasi ini belum ada di class diagram.
2. **Aspek penilaian dan skala nilai** (UC-04): daftar aspek dan rentang nilai belum ditentukan.
3. **Status laporan harian:** diusulkan `Menunggu`, `Disetujui`, `Perlu Perbaikan`. Siapa yang membuat laporan (kelompok lain) menentukan kolom tabel `laporan_harian`.
4. **Modul login dan tabel `pengguna`:** pembuat dan bentuk token.
5. **Atribut tiap class:** seluruhnya usulan awal.
