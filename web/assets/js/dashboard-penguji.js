$(function () {
    const KONFIG = window.DASHBOARD_PENGUJI || {};
    const API = KONFIG.apiBase;
    let idMahasiswaPenilaian = null;
    let idMahasiswaMasukan = null;

    // Modal dipindah ke <body> supaya tidak terpotong oleh layout.
    $('.modal').appendTo('body');
    const modalLaporan = new bootstrap.Modal(document.getElementById('modal-laporan'));
    const modalPenilaian = new bootstrap.Modal(document.getElementById('modal-penilaian'));
    const modalMasukan = new bootstrap.Modal(document.getElementById('modal-masukan'));

    // ===================== Helper umum =====================

    function panggil(opsi) {
        return $.ajax($.extend({ dataType: 'json', headers: { Authorization: 'Bearer ' + KONFIG.token } }, opsi));
    }

    function ambil(url, data) {
        return panggil({ url: API + url, method: 'GET', data: data });
    }

    function kirimJson(url, payload) {
        return panggil({ url: API + url, method: 'POST', contentType: 'application/json', data: JSON.stringify(payload) });
    }

    function responsDari(xhr) {
        return xhr && xhr.responseJSON ? xhr.responseJSON : {};
    }

    function tampilPesan($el, teks, sukses) {
        $el.removeClass('d-none alert-success alert-danger').addClass(sukses ? 'alert-success' : 'alert-danger').text(teks);
    }

    function sembunyikanPesan($el) {
        $el.addClass('d-none').text('');
    }

    // Token habis atau tidak valid: keluar lalu login ulang.
    function sesiBerakhir(xhr) {
        if (xhr && xhr.status === 401) {
            window.location.href = 'logout.php';
            return true;
        }
        return false;
    }

    function gagalHalaman(xhr) {
        if (sesiBerakhir(xhr)) return;
        tampilPesan($('#pesan-global'), responsDari(xhr).pesan || 'Permintaan gagal. Periksa koneksi lalu coba lagi.', false);
    }

    function barisInfo(jumlahKolom, teks, kelas) {
        return $('<tr>').append($('<td>').attr('colspan', jumlahKolom).addClass(kelas).text(teks));
    }

    function sel(teks) {
        return $('<td>').text(teks || '—');
    }

    function lencana(teks, kelas) {
        return $('<span>').addClass('status ' + kelas).text(teks);
    }

    function daftarDefinisi(pasangan) {
        const $dl = $('<dl class="row mb-0"></dl>');
        pasangan.forEach(function (p) {
            $dl.append($('<dt class="col-sm-4"></dt>').text(p[0]));
            $dl.append($('<dd class="col-sm-8"></dd>').text(p[1] || '—'));
        });
        return $dl;
    }

    function dataMahasiswa(m) {
        return daftarDefinisi([
            ['NIM', m.nim],
            ['Nama', m.nama],
            ['Program studi', m.programStudi],
            ['Tanggal sidang', m.tglSidang]
        ]);
    }

    // Detail laporan (dipakai UC-01 dan UC-03).
    function tampilkanLaporan($target, data, denganPembimbing) {
        $target.empty();
        $target.append($('<h3 class="h6">').text('Mahasiswa'));
        $target.append(dataMahasiswa(data.mahasiswa || {}));

        $target.append($('<h3 class="h6 mt-3">').text('Laporan KP'));
        if (data.laporan) {
            $target.append(daftarDefinisi([
                ['Judul', data.laporan.judulLaporan],
                ['Berkas', data.laporan.fileLaporan],
                ['Tanggal unggah', data.laporan.tglUnggah]
            ]));
        } else {
            $target.append($('<div class="alert alert-warning mb-0" role="alert">').text('Laporan KP belum diunggah.'));
        }

        if (denganPembimbing) {
            $target.append($('<h3 class="h6 mt-3">').text('Pembimbing kerja'));
            if (data.pembimbingKerja) {
                const p = data.pembimbingKerja;
                $target.append(daftarDefinisi([
                    ['Nama', p.nama],
                    ['Jabatan', p.jabatan],
                    ['Instansi', p.namaInstansi],
                    ['Email', p.email]
                ]));
            } else {
                $target.append($('<div class="alert alert-secondary mb-0" role="alert">').text('Pembimbing kerja belum dapat ditetapkan.'));
            }
        }
    }

    // ===================== Daftar mahasiswa + statistik =====================

    function muatDashboard() {
        const $tbody = $('#baris-mahasiswa');
        $tbody.empty().append(barisInfo(6, 'Memuat data mahasiswa...', 'text-secondary'));

        $.when(
            ambil('/penguji/laporan-daftar.php'),
            ambil('/penguji/penilaian-daftar-mahasiswa.php'),
            ambil('/penguji/masukan-daftar-mahasiswa.php')
        ).done(function (hasilLaporan, hasilPenilaian, hasilMasukan) {
            const rLaporan = hasilLaporan[0];
            const rPenilaian = hasilPenilaian[0];
            const rMasukan = hasilMasukan[0];

            $tbody.empty();
            if (!rLaporan.status || !rPenilaian.status || !rMasukan.status) {
                $tbody.append(barisInfo(6, 'Data mahasiswa gagal dimuat.', 'text-danger'));
                tampilPesan($('#pesan-global'), rLaporan.pesan || rPenilaian.pesan || rMasukan.pesan || 'Data mahasiswa gagal dimuat.', false);
                return;
            }

            const sudahDinilai = {};
            (rPenilaian.data || []).forEach(function (m) { sudahDinilai[m.idMahasiswa] = !!m.sudahDinilai; });
            const jumlahMasukan = {};
            (rMasukan.data || []).forEach(function (m) { jumlahMasukan[m.idMahasiswa] = m.jumlahMasukan || 0; });

            const daftar = (rLaporan.data || []).map(function (m) {
                return $.extend({}, m, {
                    sudahDinilai: !!sudahDinilai[m.idMahasiswa],
                    jumlahMasukan: jumlahMasukan[m.idMahasiswa] || 0
                });
            });

            // Statistik
            const dinilai = daftar.filter(function (m) { return m.sudahDinilai; }).length;
            $('#stat-total').text(daftar.length);
            $('#stat-dinilai').text(dinilai);
            $('#stat-belum').text(daftar.length - dinilai);
            $('#stat-laporan-kosong').text(daftar.filter(function (m) { return !m.laporanTersedia; }).length);

            if (!daftar.length) {
                $tbody.append(barisInfo(6, 'Belum ada mahasiswa yang akan diuji.', 'text-secondary'));
                return;
            }

            daftar.forEach(function (m) {
                const $tr = $('<tr>');
                $tr.append($('<td>').append($('<strong>').text(m.nama)).append('<br>').append($('<small>').text(m.nim)));
                $tr.append(sel(m.programStudi));
                $tr.append($('<td>').append(m.laporanTersedia ? lencana('Sudah diunggah', 'approved') : lencana('Belum diunggah', 'pending')));
                $tr.append($('<td>').append(m.sudahDinilai ? lencana('Sudah dinilai', 'approved') : lencana('Belum dinilai', 'pending')));
                $tr.append(sel(String(m.jumlahMasukan)));
                $tr.append($('<td>').append(
                    $('<button type="button" class="btn btn-sm btn-outline-primary aksi-laporan me-1">Laporan</button>').attr('data-id', m.idMahasiswa),
                    $('<button type="button" class="btn btn-sm btn-primary aksi-nilai me-1">Nilai</button>').attr('data-id', m.idMahasiswa),
                    $('<button type="button" class="btn btn-sm btn-outline-secondary aksi-masukan">Masukan</button>').attr('data-id', m.idMahasiswa)
                ));
                $tbody.append($tr);
            });
        }).fail(function (xhr) {
            $tbody.empty().append(barisInfo(6, 'Data mahasiswa gagal dimuat.', 'text-danger'));
            gagalHalaman(xhr);
        });
    }

    // ===================== UC-01 Melihat Laporan KP =====================

    $('#baris-mahasiswa').on('click', '.aksi-laporan', function () {
        const id = $(this).attr('data-id');
        const $detail = $('#detail-laporan');
        $detail.empty().append($('<p class="text-secondary mb-0">').text('Memuat laporan KP...'));
        modalLaporan.show();

        ambil('/penguji/laporan-detail.php', { idMahasiswa: id })
            .done(function (respons) {
                if (!respons.status || !respons.data) {
                    $detail.empty().append($('<div class="alert alert-danger mb-0" role="alert">').text(respons.pesan || 'Laporan KP gagal ditampilkan.'));
                    return;
                }
                tampilkanLaporan($detail, respons.data, true);
            })
            .fail(function (xhr) {
                if (sesiBerakhir(xhr)) return;
                $detail.empty().append($('<div class="alert alert-danger mb-0" role="alert">').text(responsDari(xhr).pesan || 'Laporan KP gagal ditampilkan.'));
            });
    });

    // ===================== UC-02 Melakukan Penilaian KP =====================

    function bersihkanErrorPenilaian() {
        $('.input-aspek').removeClass('is-invalid');
        $('#kolom-aspek .invalid-feedback').text('');
        sembunyikanPesan($('#pesan-penilaian'));
    }

    function tampilkanErrorPenilaian(errors, petaIndeks) {
        const pesanUmum = [];
        Object.keys(errors || {}).forEach(function (kunci) {
            const pesan = errors[kunci];
            let $input = null;
            const cocok = kunci.match(/^penilaian\.(\d+)\.(nilai|aspekNilai)$/);
            if (cocok) {
                $input = petaIndeks[Number(cocok[1])];
            } else if (kunci.indexOf('penilaian.') === 0) {
                const aspek = kunci.substring('penilaian.'.length);
                $input = $('.input-aspek').filter(function () { return $(this).attr('data-aspek') === aspek; });
            }
            if ($input && $input.length) {
                $input.addClass('is-invalid');
                $input.siblings('.invalid-feedback').text(pesan);
            } else {
                pesanUmum.push(pesan);
            }
        });
        tampilPesan($('#pesan-penilaian'), pesanUmum.length ? pesanUmum.join(' ') : 'Penilaian belum lengkap. Lengkapi semua aspek.', false);
    }

    $('#baris-mahasiswa').on('click', '.aksi-nilai', function () {
        const id = Number($(this).attr('data-id'));
        idMahasiswaPenilaian = null;
        bersihkanErrorPenilaian();
        $('#form-penilaian').addClass('d-none');
        $('#tombol-simpan-penilaian').prop('disabled', true);
        $('#info-penilaian').empty().append($('<p class="text-secondary mb-0">').text('Memuat formulir penilaian...'));
        modalPenilaian.show();

        ambil('/penguji/penilaian-mahasiswa.php', { idMahasiswa: id })
            .done(function (respons) {
                if (!respons.status || !respons.data) {
                    $('#info-penilaian').empty();
                    tampilPesan($('#pesan-penilaian'), respons.pesan || 'Formulir penilaian gagal dimuat.', false);
                    return;
                }
                const data = respons.data;
                idMahasiswaPenilaian = id;
                $('#info-penilaian').empty().append(dataMahasiswa(data.mahasiswa || {}));

                const tersimpan = {};
                (data.nilaiTersimpan || []).forEach(function (n) { tersimpan[n.aspekNilai] = n.nilai; });

                const $kolom = $('#kolom-aspek').empty();
                (data.aspek || []).forEach(function (a, i) {
                    const idInput = 'aspek-' + i;
                    const $col = $('<div class="col-12 col-sm-6">');
                    $col.append($('<label class="form-label">').attr('for', idInput)
                        .text(a.aspekNilai + ' (' + a.nilaiMinimum + ' - ' + a.nilaiMaksimum + ')'));
                    $col.append($('<input class="form-control input-aspek" type="number" step="1" required>')
                        .attr({ id: idInput, min: a.nilaiMinimum, max: a.nilaiMaksimum, 'data-aspek': a.aspekNilai })
                        .val(tersimpan[a.aspekNilai] !== undefined ? tersimpan[a.aspekNilai] : ''));
                    $col.append($('<div class="invalid-feedback"></div>'));
                    $kolom.append($col);
                });
                $('#form-penilaian').removeClass('d-none');
                $('#tombol-simpan-penilaian').prop('disabled', false);
            })
            .fail(function (xhr) {
                if (sesiBerakhir(xhr)) return;
                $('#info-penilaian').empty();
                tampilPesan($('#pesan-penilaian'), xhr.status === 404 ? 'Mahasiswa tidak tersedia.' : (responsDari(xhr).pesan || 'Formulir penilaian gagal dimuat.'), false);
            });
    });

    function simpanPenilaian(payload, $tombol) {
        kirimJson('/penguji/penilaian-simpan.php', payload)
            .done(function (respons) {
                if (!respons.status) {
                    tampilPesan($('#pesan-penilaian'), respons.pesan || 'Penilaian gagal disimpan.', false);
                    return;
                }
                const nilaiAkhir = respons.data && respons.data.nilaiAkhir !== undefined ? ' Nilai akhir: ' + respons.data.nilaiAkhir + '.' : '';
                tampilPesan($('#pesan-penilaian'), (respons.pesan || 'Penilaian berhasil disimpan.') + nilaiAkhir, true);
                muatDashboard();
            })
            .fail(function (xhr) {
                if (sesiBerakhir(xhr)) return;
                tampilPesan($('#pesan-penilaian'), responsDari(xhr).pesan || 'Penilaian belum berhasil disimpan.', false);
            })
            .always(function () { $tombol.prop('disabled', false); });
    }

    $('#form-penilaian').on('submit', function (event) {
        event.preventDefault();
        if (!idMahasiswaPenilaian) return;
        bersihkanErrorPenilaian();

        const penilaian = [];
        const petaIndeks = [];
        $('.input-aspek').each(function () {
            const nilai = $(this).val();
            if (nilai !== '') {
                penilaian.push({ aspekNilai: $(this).attr('data-aspek'), nilai: Number(nilai) });
                petaIndeks.push($(this));
            }
        });
        const payload = { idMahasiswa: idMahasiswaPenilaian, penilaian: penilaian };

        const $tombol = $('#tombol-simpan-penilaian').prop('disabled', true);
        kirimJson('/penguji/penilaian-validasi.php', payload)
            .done(function (respons) {
                if (!respons.status) {
                    tampilkanErrorPenilaian(respons.errors, petaIndeks);
                    $tombol.prop('disabled', false);
                    return;
                }
                simpanPenilaian(payload, $tombol);
            })
            .fail(function (xhr) {
                $tombol.prop('disabled', false);
                if (sesiBerakhir(xhr)) return;
                if (xhr.status === 422) {
                    tampilkanErrorPenilaian(responsDari(xhr).errors, petaIndeks);
                    return;
                }
                tampilPesan($('#pesan-penilaian'), responsDari(xhr).pesan || 'Penilaian gagal divalidasi.', false);
            });
    });

    // ===================== UC-03 Memberikan Masukan =====================

    function tampilkanRiwayat(daftar) {
        const $area = $('#riwayat-masukan').empty();
        $area.append($('<h3 class="h6 mt-3">').text('Riwayat masukan'));
        if (!daftar.length) {
            $area.append($('<p class="text-secondary mb-0">').text('Belum ada masukan.'));
            return;
        }
        const $list = $('<ul class="list-group"></ul>');
        daftar.forEach(function (m) {
            const $item = $('<li class="list-group-item"></li>');
            $item.append($('<small class="text-secondary d-block">').text(m.dibuatPada || ''));
            $item.append($('<div class="text-break">').css('white-space', 'pre-wrap').text(m.isiMasukan || ''));
            $list.append($item);
        });
        $area.append($list);
    }

    function bersihkanErrorMasukan() {
        $('#isi-masukan').removeClass('is-invalid');
        $('#error-masukan').text('');
        sembunyikanPesan($('#pesan-masukan'));
    }

    function muatDetailMasukan(id) {
        const $detail = $('#detail-masukan');
        $detail.empty().append($('<p class="text-secondary mb-0">').text('Memuat detail laporan KP...'));
        $('#riwayat-masukan').empty();

        ambil('/penguji/masukan-detail.php', { idMahasiswa: id })
            .done(function (respons) {
                if (!respons.status || !respons.data) {
                    $detail.empty().append($('<div class="alert alert-danger mb-0" role="alert">').text(respons.pesan || 'Detail laporan KP gagal diambil.'));
                    return;
                }
                idMahasiswaMasukan = id;
                const adaLaporan = !!respons.data.laporan;
                tampilkanLaporan($detail, respons.data, false);
                tampilkanRiwayat(respons.data.riwayatMasukan || []);
                $('#isi-masukan').prop('disabled', !adaLaporan);
                $('#tombol-simpan-masukan').prop('disabled', !adaLaporan);
            })
            .fail(function (xhr) {
                if (sesiBerakhir(xhr)) return;
                $detail.empty().append($('<div class="alert alert-danger mb-0" role="alert">').text(xhr.status === 404 ? 'Mahasiswa tidak tersedia.' : (responsDari(xhr).pesan || 'Detail laporan KP gagal diambil.')));
            });
    }

    $('#baris-mahasiswa').on('click', '.aksi-masukan', function () {
        idMahasiswaMasukan = null;
        bersihkanErrorMasukan();
        $('#isi-masukan').val('').prop('disabled', true);
        $('#tombol-simpan-masukan').prop('disabled', true);
        modalMasukan.show();
        muatDetailMasukan(Number($(this).attr('data-id')));
    });

    function tampilkanErrorMasukan(errors) {
        const errs = errors || {};
        if (errs.isiMasukan) {
            $('#isi-masukan').addClass('is-invalid');
            $('#error-masukan').text(errs.isiMasukan);
        }
        const lain = [errs.idMahasiswa, errs.laporan].filter(Boolean);
        if (lain.length) {
            tampilPesan($('#pesan-masukan'), lain.join(' '), false);
        } else if (!errs.isiMasukan) {
            tampilPesan($('#pesan-masukan'), 'Lengkapi masukan terlebih dahulu.', false);
        }
    }

    function simpanMasukan(payload, $tombol) {
        kirimJson('/penguji/masukan-simpan.php', payload)
            .done(function (respons) {
                if (!respons.status) {
                    tampilPesan($('#pesan-masukan'), respons.pesan || 'Masukan gagal disimpan.', false);
                    return;
                }
                $('#isi-masukan').val('');
                muatDetailMasukan(payload.idMahasiswa);
                muatDashboard();
                tampilPesan($('#pesan-masukan'), respons.pesan || 'Masukan berhasil disimpan.', true);
            })
            .fail(function (xhr) {
                if (sesiBerakhir(xhr)) return;
                tampilPesan($('#pesan-masukan'), responsDari(xhr).pesan || 'Masukan belum berhasil disimpan.', false);
            })
            .always(function () {
                if (idMahasiswaMasukan) $tombol.prop('disabled', false);
            });
    }

    $('#form-masukan').on('submit', function (event) {
        event.preventDefault();
        if (!idMahasiswaMasukan) return;
        bersihkanErrorMasukan();
        const payload = { idMahasiswa: idMahasiswaMasukan, isiMasukan: $('#isi-masukan').val().trim() };
        const $tombol = $('#tombol-simpan-masukan').prop('disabled', true);

        kirimJson('/penguji/masukan-validasi.php', payload)
            .done(function (respons) {
                if (!respons.status) {
                    tampilkanErrorMasukan(respons.errors);
                    $tombol.prop('disabled', false);
                    return;
                }
                simpanMasukan(payload, $tombol);
            })
            .fail(function (xhr) {
                $tombol.prop('disabled', false);
                if (sesiBerakhir(xhr)) return;
                if (xhr.status === 422) {
                    tampilkanErrorMasukan(responsDari(xhr).errors);
                    return;
                }
                tampilPesan($('#pesan-masukan'), responsDari(xhr).pesan || 'Masukan gagal divalidasi.', false);
            });
    });


    muatDashboard();
});