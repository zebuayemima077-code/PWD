<?php
// Router sederhana: mencocokkan alamat (?r=...) dengan controller

$daftarRoute = array();

// Mendaftarkan satu route
// $metode  : GET atau POST
// $jalur   : isi parameter r di alamat, contoh 'permintaan/buat'
// $nama    : nama controller, file controllers/{nama}_controller.php
// $aksi    : fungsi yang dipanggil, bentuknya {nama}_{aksi}()
// $akses   : '' (siapa saja), 'login' (harus login), 'user' (pengguna biasa) atau 'admin' (harus admin)
function route($metode, $jalur, $nama, $aksi, $akses = '') {
    global $daftarRoute;
    $daftarRoute[$metode . ' ' . $jalur] = array('nama' => $nama, 'aksi' => $aksi, 'akses' => $akses);
}

// Mencari route yang cocok lalu menjalankan controller-nya
function jalankan_route() {
    global $daftarRoute;

    $jalur = 'home';
    if (isset($_GET['r'])) {
        $jalur = $_GET['r'];
    } elseif (!sudah_login()) {
        // Pengunjung yang belum masuk diarahkan ke halaman login
        redirect('login');
    }
    $kunci = $_SERVER['REQUEST_METHOD'] . ' ' . $jalur;

    if (!isset($daftarRoute[$kunci])) {
        http_response_code(404);
        view('error/404', array('judul' => 'Halaman tidak ditemukan'), 'auth');
        return;
    }

    $route = $daftarRoute[$kunci];

    if ($route['akses'] == 'login') {
        cek_login();
    }
    if ($route['akses'] == 'user') {
        cek_user();
    }
    if ($route['akses'] == 'admin') {
        cek_admin();
    }

    require_once 'controllers/' . $route['nama'] . '_controller.php';
    $fungsi = $route['nama'] . '_' . $route['aksi'];
    $fungsi();
}
?>
