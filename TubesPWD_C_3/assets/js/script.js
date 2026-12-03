// Script DonorKu: menu akun, jendela (modal), kotak konfirmasi, pratinjau foto, dan form stok

// ===== Menu akun di bilah atas =====
function bukaMenuAkun() {
    var isi = document.getElementById('akunIsi');
    if (isi.className == 'akun-isi buka') {
        isi.className = 'akun-isi';
    } else {
        isi.className = 'akun-isi buka';
    }
}

// Klik di luar menu akun menutupnya
document.addEventListener('click', function (e) {
    var isi = document.getElementById('akunIsi');
    if (!isi) {
        return;
    }
    var el = e.target;
    while (el && el !== document) {
        if (el.className == 'akun-menu') {
            return;
        }
        el = el.parentNode;
    }
    isi.className = 'akun-isi';
});

// ===== Jendela (modal) =====
function bukaModal(id) {
    document.getElementById(id).className = 'modal tampil';
}

function tutupModal(id) {
    document.getElementById(id).className = 'modal';
}

// ===== Panduan singkat di menu samping =====
function tampilPanduan() {
    tampilAlert('Cek stok di Dashboard, kirim permintaan lewat Buat permintaan, lalu tunggu konfirmasi unit penyedia. Untuk donor, pilih lokasi dan jadwal di menu Donor darah.', 'Panduan DonorKu');
    return false;
}

// ===== Pratinjau foto profil sebelum disimpan =====
function pratinjauFoto(input) {
    if (!input.files || !input.files[0]) {
        return;
    }
    var berkas = input.files[0];
    if (berkas.size > 2 * 1024 * 1024) {
        tampilAlert('Ukuran foto maksimal 2 MB.', 'Foto terlalu besar');
        input.value = '';
        return;
    }
    var pembaca = new FileReader();
    pembaca.onload = function (e) {
        var lama = document.getElementById('fotoPratinjau');
        var baru = document.createElement('img');
        baru.src = e.target.result;
        baru.id = 'fotoPratinjau';
        baru.className = 'foto-bulat';
        baru.alt = 'Foto profil';
        lama.parentNode.replaceChild(baru, lama);
    };
    pembaca.readAsDataURL(berkas);
}

// ===== Form permintaan: rumah sakit mengikuti wilayah yang dipilih =====
var semuaUnit = null;
var teksUnitKosong = '';

// Menyimpan semua pilihan rumah sakit satu kali, lalu menyaringnya sesuai wilayah
function siapkanUnit() {
    var pilihan = document.getElementById('inUnit');
    if (pilihan == null || document.getElementById('inWilayah') == null) {
        return;
    }
    semuaUnit = [];
    teksUnitKosong = pilihan.options[0].text;
    for (var i = 1; i < pilihan.options.length; i++) {
        semuaUnit.push({
            nilai: pilihan.options[i].value,
            teks: pilihan.options[i].text,
            kota: pilihan.options[i].getAttribute('data-kota')
        });
    }
    filterUnitWilayah();
}

function filterUnitWilayah() {
    if (semuaUnit == null) {
        return;
    }
    var kota = document.getElementById('inWilayah').value;
    var pilihan = document.getElementById('inUnit');
    var dipilih = pilihan.value;

    pilihan.options.length = 0;
    pilihan.options[0] = new Option(teksUnitKosong, '');
    for (var i = 0; i < semuaUnit.length; i++) {
        if (kota == '' || semuaUnit[i].kota == kota) {
            var opsi = new Option(semuaUnit[i].teks, semuaUnit[i].nilai);
            opsi.setAttribute('data-kota', semuaUnit[i].kota);
            pilihan.options[pilihan.options.length] = opsi;
            if (semuaUnit[i].nilai == dipilih) {
                opsi.selected = true;
            }
        }
    }
}

window.addEventListener('load', siapkanUnit);

// ===== Daftar donor: jendela pilih sesi =====
function bukaDaftarDonor(jadwalId, namaLokasi, daftarSesi) {
    document.getElementById('donorJadwalId').value = jadwalId;
    document.getElementById('donorNamaLokasi').textContent = namaLokasi;
    var kotak = document.getElementById('donorSesi');
    kotak.innerHTML = '';
    for (var i = 0; i < daftarSesi.length; i++) {
        var label = document.createElement('label');
        label.className = 'pilihan-sesi';
        var radio = document.createElement('input');
        radio.type = 'radio';
        radio.name = 'sesi';
        radio.value = daftarSesi[i];
        if (i == 0) {
            radio.checked = true;
        }
        label.appendChild(radio);
        label.appendChild(document.createTextNode(daftarSesi[i] + ' WIB'));
        kotak.appendChild(label);
    }
    bukaModal('modalDonor');
}

// ===== Kelola stok (admin) =====
function bukaTambahStok() {
    document.getElementById('tambahUnit').value = '';
    document.getElementById('tambahGol').value = '';
    document.getElementById('tambahRhesus').value = '';
    document.getElementById('tambahKomponen').value = '';
    document.getElementById('tambahJumlah').value = '';
    bukaModal('modalTambah');
}

// Mengisi form edit dari atribut data-* pada tombol Edit
function bukaEditStok(tombol) {
    document.getElementById('editId').value = tombol.getAttribute('data-id');
    document.getElementById('editKode').textContent = tombol.getAttribute('data-kode') + ' • Perbarui jumlah stok sesuai kondisi terkini.';
    document.getElementById('editUnit').value = tombol.getAttribute('data-unit');
    document.getElementById('editGol').value = tombol.getAttribute('data-golongan');
    document.getElementById('editRhesus').value = tombol.getAttribute('data-rhesus');
    document.getElementById('editKomponen').value = tombol.getAttribute('data-komponen');
    document.getElementById('editJumlah').value = tombol.getAttribute('data-jumlah');
    bukaModal('modalEdit');
}

function bukaHapusStok(tombol) {
    document.getElementById('hapusId').value = tombol.getAttribute('data-id');
    document.getElementById('hapusJudul').textContent = tombol.getAttribute('data-kode') + ' • ' + tombol.getAttribute('data-unit');
    document.getElementById('hapusRincian').textContent = tombol.getAttribute('data-label') + ' / ' + tombol.getAttribute('data-komponen') + ' / ' + tombol.getAttribute('data-jumlah') + ' kantong';
    bukaModal('modalHapus');
}

// Validasi form tambah/edit stok di sisi klien (server tetap memeriksa lagi)
function cekFormStok(form) {
    if (form.unit_id.value == '') {
        tampilAlert('Pilih unit penyedia.', 'Data belum lengkap');
        return false;
    }
    if (form.golongan.value == '' || form.rhesus.value == '') {
        tampilAlert('Pilih golongan darah dan rhesus.', 'Data belum lengkap');
        return false;
    }
    if (form.komponen.value == '') {
        tampilAlert('Pilih komponen darah.', 'Data belum lengkap');
        return false;
    }
    if (!/^[0-9]+$/.test(form.jumlah.value)) {
        tampilAlert('Jumlah stok harus angka bulat, minimal 0.', 'Jumlah tidak valid');
        return false;
    }
    return true;
}

// ===== Kotak pesan sendiri (pengganti alert dan confirm bawaan browser) =====
var kotakAksiOk = null;

function buatKotakPesan() {
    if (document.getElementById('kotakPesan')) {
        return;
    }
    var latar = document.createElement('div');
    latar.id = 'kotakPesan';
    latar.className = 'kotak-pesan';
    latar.innerHTML =
        '<div class="kotak-isi" role="dialog" aria-modal="true">' +
        '<div class="kotak-ikon">!</div>' +
        '<h3 id="kotakJudul"></h3>' +
        '<p id="kotakTeks"></p>' +
        '<div class="kotak-tombol">' +
        '<button type="button" class="kotak-batal" id="kotakBatal">Batal</button>' +
        '<button type="button" class="kotak-ok" id="kotakOk">OK</button>' +
        '</div></div>';
    document.body.appendChild(latar);

    document.getElementById('kotakBatal').onclick = tutupKotakPesan;
    document.getElementById('kotakOk').onclick = function () {
        var aksi = kotakAksiOk;
        tutupKotakPesan();
        if (aksi) {
            aksi();
        }
    };
    latar.onclick = function (e) {
        if (e.target == latar) {
            tutupKotakPesan();
        }
    };
    document.onkeydown = function (e) {
        e = e || window.event;
        if (e.keyCode == 27) {
            tutupKotakPesan();
        }
    };
}

function tutupKotakPesan() {
    var latar = document.getElementById('kotakPesan');
    if (latar) {
        latar.className = 'kotak-pesan';
    }
    kotakAksiOk = null;
}

// Menampilkan kotak. Kalau aksi kosong, hanya ada satu tombol OK
function tampilKotak(judul, teks, labelOk, aksi) {
    buatKotakPesan();
    document.getElementById('kotakJudul').textContent = judul;
    document.getElementById('kotakTeks').textContent = teks;
    document.getElementById('kotakOk').textContent = labelOk;
    document.getElementById('kotakBatal').style.display = aksi ? '' : 'none';
    kotakAksiOk = aksi;
    document.getElementById('kotakPesan').className = 'kotak-pesan tampil';
    document.getElementById('kotakOk').focus();
}

function tampilAlert(teks, judul) {
    tampilKotak(judul ? judul : 'Perhatian', teks, 'OK', null);
}

// Semua tombol atau link yang punya atribut data-konfirm meminta konfirmasi dulu
document.addEventListener('click', function (e) {
    var el = e.target;
    while (el && el !== document && !(el.getAttribute && el.getAttribute('data-konfirm'))) {
        el = el.parentNode;
    }
    if (!el || el === document) {
        return;
    }
    e.preventDefault();

    var judul = el.getAttribute('data-judul') ? el.getAttribute('data-judul') : 'Konfirmasi';
    var label = el.getAttribute('data-tombol') ? el.getAttribute('data-tombol') : 'Ya, lanjutkan';

    tampilKotak(judul, el.getAttribute('data-konfirm'), label, function () {
        if (el.tagName.toLowerCase() == 'a') {
            window.location.href = el.href;
        } else if (el.form) {
            el.form.submit();
        }
    });
});
