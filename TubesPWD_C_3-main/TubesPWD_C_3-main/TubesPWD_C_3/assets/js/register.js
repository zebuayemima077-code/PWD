// Validasi form registrasi dan pengecekan email yang sudah dipakai (AJAX)

var emailOk = false;
var hpOk = false;
var passOk = false;

// Menampilkan pesan di bawah kolom isian
// status: true = benar, false = salah, null = kosongkan pesan
function tampilPesan(kolom, pesan, teks, status) {
    kolom.className = 'input-reg';
    pesan.className = '';
    pesan.innerHTML = '';
    if (status == null) {
        return;
    }
    if (status) {
        kolom.className = 'input-reg input-valid';
        pesan.className = 'msg-valid';
    } else {
        kolom.className = 'input-reg input-error';
        pesan.className = 'msg-error';
    }
    pesan.innerHTML = teks;
}

// Bertanya ke server apakah email sudah dipakai
function cekEmailKeServer(kolom, pesan) {
    var permintaan = new XMLHttpRequest();
    permintaan.onreadystatechange = function () {
        if (permintaan.readyState == 4 && permintaan.status == 200) {
            // Abaikan jawaban lama kalau isian sudah berubah
            var hasil = JSON.parse(permintaan.responseText);
            emailOk = !hasil.exists;
            if (emailOk) {
                tampilPesan(kolom, pesan, 'Email tersedia.', true);
            } else {
                tampilPesan(kolom, pesan, 'Email ini sudah dipakai!', false);
            }
        }
    };
    permintaan.open('GET', 'index.php?r=api/cek-email&value=' + encodeURIComponent(kolom.value), true);
    permintaan.send();
}

function cekEmail() {
    var kolom = document.getElementById('regEmail');
    var pesan = document.getElementById('msgEmail');
    var nilai = kolom.value;
    emailOk = false;

    if (nilai == '') {
        tampilPesan(kolom, pesan, '', null);
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(nilai)) {
        tampilPesan(kolom, pesan, 'Format email tidak valid.', false);
    } else {
        cekEmailKeServer(kolom, pesan);
    }
}

function cekHp() {
    var kolom = document.getElementById('regHp');
    var pesan = document.getElementById('msgHp');
    var nilai = kolom.value;

    if (nilai == '') {
        hpOk = false;
        tampilPesan(kolom, pesan, '', null);
    } else if (/^[0-9+]{8,15}$/.test(nilai)) {
        hpOk = true;
        tampilPesan(kolom, pesan, 'Nomor valid.', true);
    } else {
        hpOk = false;
        tampilPesan(kolom, pesan, 'Nomor harus 8-15 digit angka.', false);
    }
}

function cekPassword() {
    var kolom = document.getElementById('regPass');
    var pesan = document.getElementById('msgPass');
    var nilai = kolom.value;

    if (nilai == '') {
        passOk = false;
        tampilPesan(kolom, pesan, '', null);
    } else if (nilai.length < 6) {
        passOk = false;
        tampilPesan(kolom, pesan, 'Password minimal 6 karakter.', false);
    } else {
        passOk = true;
        tampilPesan(kolom, pesan, 'Password cukup.', true);
    }
}
