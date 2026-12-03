<?php
// Pengaturan aplikasi: database dan daftar pilihan DonorKu

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAMA', 'db_donorku');

// Folder untuk menyimpan foto profil
define('FOLDER_UPLOAD', 'uploads/');

// Email untuk tautan "Hubungi kami"
define('EMAIL_BANTUAN', 'admin@donorku.com');

// Wilayah yang dipilih pertama kali sebelum pengguna memilih sendiri
define('KOTA_BAWAAN', 'Jakarta');

// Syarat dasar donor darah
define('BERAT_MINIMAL_DONOR', 45);
define('UMUR_MINIMAL_DONOR', 17);
define('UMUR_MAKSIMAL_DONOR', 65);

// Pilihan golongan darah dan rhesus
$daftarGolongan = array('A', 'B', 'AB', 'O');
$daftarRhesus = array('+' => 'positif (+)', '-' => 'negatif (−)');

// Komponen darah: kunci disimpan di database, nilai ditampilkan di form
$daftarKomponen = array(
    'PRC'       => 'PRC — Packed Red Cells',
    'Trombosit' => 'Trombosit — Thrombocyte Concentrate',
    'Plasma'    => 'Plasma — Fresh Frozen Plasma',
    'WB'        => 'WB — Whole Blood'
);

// Stok di bawah angka ini dianggap menipis
define('BATAS_STOK_MENIPIS', 5);
?>
