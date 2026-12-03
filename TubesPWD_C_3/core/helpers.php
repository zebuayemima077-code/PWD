<?php
// Fungsi bantu yang dipakai di controller dan view

// Mengamankan teks sebelum dicetak ke HTML
function e($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES);
}

// Membuat alamat halaman, contoh: url('permintaan') menjadi index.php?r=permintaan
// $jangkar (opsional) adalah bagian setelah tanda #
function url($rute = 'home', $param = array(), $jangkar = '') {
    $alamat = 'index.php?r=' . $rute;
    foreach ($param as $kunci => $nilai) {
        if ($nilai !== '' && $nilai !== null) {
            $alamat .= '&' . $kunci . '=' . urlencode($nilai);
        }
    }
    if ($jangkar != '') {
        $alamat .= '#' . $jangkar;
    }
    return $alamat;
}

// Pindah ke halaman lain
function redirect($rute = 'home', $param = array(), $jangkar = '') {
    header('Location: ' . url($rute, $param, $jangkar));
    exit();
}

// Mengambil isian form POST, spasi di awal dan akhir dibuang
function post($kunci, $bawaan = '') {
    if (isset($_POST[$kunci])) {
        return trim($_POST[$kunci]);
    }
    return $bawaan;
}

// Mengambil isian dari alamat (GET), spasi di awal dan akhir dibuang
function ambil($kunci, $bawaan = '') {
    if (isset($_GET[$kunci])) {
        return trim($_GET[$kunci]);
    }
    return $bawaan;
}

// ===== Wilayah (kota) yang dipilih pengguna =====
// Pilihan dari alamat (?kota=...) disimpan di session, jadi dashboard, permintaan, dan donor memakai wilayah yang sama.
// Nilai kosong berarti "Semua wilayah". $daftarKota berisi kota yang tersedia.
function kota_aktif($daftarKota) {
    if (isset($_GET['kota'])) {
        $pilihan = trim($_GET['kota']);
        if ($pilihan == '' || in_array($pilihan, $daftarKota)) {
            $_SESSION['kota_pilihan'] = $pilihan;
        }
    }
    if (isset($_SESSION['kota_pilihan'])) {
        return $_SESSION['kota_pilihan'];
    }
    if (in_array(KOTA_BAWAAN, $daftarKota)) {
        return KOTA_BAWAAN;
    }
    return '';
}

// Nama wilayah untuk ditampilkan ("Semua wilayah" kalau kosong)
function nama_wilayah($kota) {
    if ($kota == '') {
        return 'Semua wilayah';
    }
    return $kota;
}

// ===== Pesan singkat (flash) yang tampil sekali setelah pindah halaman =====
function flash($jenis, $pesan) {
    $_SESSION['flash'] = array('jenis' => $jenis, 'pesan' => $pesan);
}

function flash_ambil() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// ===== Pengecekan login =====
function sudah_login() {
    return isset($_SESSION['user_id']);
}

function cek_login() {
    if (!sudah_login()) {
        redirect('login');
    }
}

// Halaman pengguna: admin diarahkan ke panel admin
function cek_user() {
    cek_login();
    if ($_SESSION['role'] == 'admin') {
        redirect('admin/stok');
    }
}

function cek_admin() {
    cek_login();
    if ($_SESSION['role'] != 'admin') {
        redirect('home');
    }
}

function role_adalah($role) {
    return sudah_login() && $_SESSION['role'] == $role;
}

// ===== Format tampilan =====

// Tanggal dari database menjadi format Indonesia singkat, contoh: 20 Nov 2026
function tanggal($teks) {
    if ($teks == '' || $teks == null) {
        return '-';
    }
    $bulan = array('Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des');
    $waktu = strtotime($teks);
    return date('j', $waktu) . ' ' . $bulan[(int)date('n', $waktu) - 1] . ' ' . date('Y', $waktu);
}

// Tanggal dan jam, contoh: 26 Nov 2026, 14.05
function tanggal_jam($teks) {
    return tanggal($teks) . ', ' . date('H.i', strtotime($teks));
}

// Tanggal panjang dengan nama hari, contoh: Jumat, 27 November 2026
function tanggal_panjang($teks) {
    $hari = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
    $bulan = array('Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
    $waktu = strtotime($teks);
    return $hari[(int)date('w', $waktu)] . ', ' . date('j', $waktu) . ' ' . $bulan[(int)date('n', $waktu) - 1] . ' ' . date('Y', $waktu);
}

// Nama bulan tiga huruf huruf besar untuk kotak tanggal, contoh: NOV
function bulan_singkat($teks) {
    $bulan = array('JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES');
    return $bulan[(int)date('n', strtotime($teks)) - 1];
}

// Golongan darah dan rhesus menjadi satu tulisan, contoh: A dan + menjadi A+
function label_golongan($golongan, $rhesus) {
    if ($rhesus == '-') {
        return $golongan . '−';
    }
    return $golongan . '+';
}

// Nomor permintaan, contoh: #DR-2026-005
function nomor_permintaan($permintaan) {
    return '#DR-' . date('Y', strtotime($permintaan['created_at'])) . '-' . sprintf('%03d', $permintaan['id']);
}

// Umur dari tanggal lahir
function hitung_umur($tanggalLahir) {
    if ($tanggalLahir == '' || $tanggalLahir == null) {
        return 0;
    }
    $lahir = new DateTime($tanggalLahir);
    $sekarang = new DateTime('today');
    return $lahir->diff($sekarang)->y;
}

// Mengubah angka desimal dari database menjadi teks rapi: 60.50 menjadi 60,5
function angka($nilai) {
    return rtrim(rtrim(number_format((float)$nilai, 2, ',', '.'), '0'), ',');
}

// Status stok: kurang dari BATAS_STOK_MENIPIS dianggap menipis
function status_stok($jumlah) {
    if ((int)$jumlah < BATAS_STOK_MENIPIS) {
        return 'Menipis';
    }
    return 'Tersedia';
}

// Teks dan warna lencana untuk status permintaan darah
function info_status_permintaan($status) {
    $daftar = array(
        'Menunggu'   => array('kelas' => 'badge-kuning', 'catatan' => 'Konfirmasi unit penyedia'),
        'Diproses'   => array('kelas' => 'badge-merah',  'catatan' => 'Dalam pengecekan unit'),
        'Selesai'    => array('kelas' => 'badge-hijau',  'catatan' => 'Kebutuhan terpenuhi'),
        'Dibatalkan' => array('kelas' => 'badge-abu',    'catatan' => 'Dibatalkan pengguna')
    );
    return $daftar[$status];
}

// ===== Menampilkan view =====
// $nama adalah file di folder views (tanpa .php), $data berisi variabel untuk view,
// $layout adalah kerangka halaman di views/layouts
function view($nama, $data = array(), $layout = 'panel') {
    extract($data);
    ob_start();
    require 'views/' . $nama . '.php';
    $isi = ob_get_clean();
    require 'views/layouts/' . $layout . '.php';
}
?>
