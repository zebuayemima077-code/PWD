<?php
// Pintu masuk tunggal aplikasi (front controller).
// Semua halaman dibuka lewat index.php?r=nama-halaman, lalu diteruskan ke controller.
// Semua waktu memakai WIB, baik di PHP maupun di MySQL
date_default_timezone_set('Asia/Jakarta');
session_start();

require 'config/config.php';
require 'core/database.php';
require 'core/helpers.php';
require 'core/router.php';

// Memuat semua model
foreach (glob('models/*_model.php') as $fileModel) {
    require_once $fileModel;
}

require 'routes.php';

jalankan_route();
?>
