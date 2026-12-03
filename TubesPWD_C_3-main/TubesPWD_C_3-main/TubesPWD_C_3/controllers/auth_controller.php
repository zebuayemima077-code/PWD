<?php
// Controller untuk login (pengguna dan admin), registrasi, logout, dan pengecekan email

// Menampilkan form login. $peran adalah 'pengguna' atau 'admin' (tab yang sedang dipilih)
function auth_tampil_login($peran, $error, $lama) {
    $data = array(
        'judul' => ($peran == 'admin' ? 'DonorKu - Login Admin' : 'DonorKu - Login User'),
        'peran' => $peran,
        'error' => $error,
        'lama'  => $lama
    );
    view('auth/login', $data, 'auth');
}

function auth_form_login() {
    if (sudah_login()) {
        redirect('home');
    }
    $peran = 'pengguna';
    if (ambil('peran') == 'admin') {
        $peran = 'admin';
    }
    auth_tampil_login($peran, '', '');
}

function auth_proses_login() {
    $peran = 'pengguna';
    if (post('peran') == 'admin') {
        $peran = 'admin';
    }
    $email = post('email');
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    $user = users_cari_email($email);

    $error = '';
    if ($email == '' || $password == '') {
        $error = 'Email dan password wajib diisi.';
    } elseif (!$user || !password_verify($password, $user['password'])) {
        $error = 'Email atau password salah.';
    } elseif ($peran == 'admin' && $user['role'] != 'admin') {
        $error = 'Akun ini bukan akun admin.';
    } elseif ($peran == 'pengguna' && $user['role'] == 'admin') {
        $error = 'Akun admin masuk lewat tab Admin.';
    }

    // Kalau gagal, tampilkan form lagi lengkap dengan isian sebelumnya
    if ($error != '') {
        auth_tampil_login($peran, $error, $email);
        return;
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nama'] = $user['nama_lengkap'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['foto'] = $user['foto_profil'];

    if ($user['role'] == 'admin') {
        redirect('admin/stok');
    }
    redirect('home');
}

// Isian form register yang masih kosong
function auth_register_kosong() {
    return array('nama_lengkap' => '', 'email' => '', 'no_hp' => '', 'tanggal_lahir' => '', 'golongan_darah' => '', 'rhesus' => '', 'berat_badan' => '');
}

function auth_tampil_register($error, $lama) {
    view('auth/register', array('judul' => 'DonorKu - Register', 'skrip' => 'register.js', 'error' => $error, 'lama' => $lama), 'auth');
}

function auth_form_register() {
    if (sudah_login()) {
        redirect('home');
    }
    auth_tampil_register('', auth_register_kosong());
}

function auth_proses_register() {
    global $daftarGolongan, $daftarRhesus;

    $lama = array(
        'nama_lengkap'   => post('nama_lengkap'),
        'email'          => post('email'),
        'no_hp'          => post('no_hp'),
        'tanggal_lahir'  => post('tanggal_lahir'),
        'golongan_darah' => post('golongan_darah'),
        'rhesus'         => post('rhesus'),
        'berat_badan'    => post('berat_badan')
    );
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // Validasi di server (validasi di JavaScript bisa dilewati)
    $error = '';
    $tanggal = DateTime::createFromFormat('Y-m-d', $lama['tanggal_lahir']);
    if ($lama['nama_lengkap'] == '') {
        $error = 'Nama lengkap wajib diisi.';
    } elseif (!preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $lama['email'])) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif (!preg_match('/^[0-9+]{8,15}$/', $lama['no_hp'])) {
        $error = 'Nomor HP harus 8-15 digit angka.';
    } elseif (!$tanggal || $tanggal->format('Y-m-d') != $lama['tanggal_lahir'] || $lama['tanggal_lahir'] > date('Y-m-d')) {
        $error = 'Tanggal lahir tidak valid.';
    } elseif (!in_array($lama['golongan_darah'], $daftarGolongan)) {
        $error = 'Pilih golongan darah.';
    } elseif (!isset($daftarRhesus[$lama['rhesus']])) {
        $error = 'Pilih rhesus.';
    } elseif (!is_numeric($lama['berat_badan']) || $lama['berat_badan'] < 20 || $lama['berat_badan'] > 250) {
        $error = 'Berat badan harus antara 20 dan 250 kg.';
    } elseif (users_email_ada($lama['email'])) {
        $error = 'Email sudah dipakai!';
    }

    if ($error == '') {
        // Password dienkripsi sebelum disimpan
        $passwordAman = password_hash($password, PASSWORD_DEFAULT);
        $idBaru = users_buat($lama['nama_lengkap'], $lama['email'], $passwordAman, $lama['no_hp'], $lama['tanggal_lahir'], $lama['golongan_darah'], $lama['rhesus'], (float)$lama['berat_badan']);
        if ($idBaru > 0) {
            flash('sukses', 'Akun berhasil dibuat! Silakan masuk.');
            redirect('login');
        }
        $error = 'Gagal membuat akun, coba lagi.';
    }

    auth_tampil_register($error, $lama);
}

function auth_logout() {
    session_unset();
    session_destroy();
    header('Location: ' . url('login'));
    exit();
}

// Dipanggil lewat AJAX dari register.js
function auth_cek_email() {
    header('Content-Type: application/json');
    $email = ambil('value');

    $ada = false;
    if ($email != '') {
        $ada = users_email_ada($email);
    }
    echo json_encode(array('exists' => $ada));
}
?>
