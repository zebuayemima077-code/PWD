<?php
// Controller admin: riwayat perubahan stok darah

define('RIWAYAT_PER_HALAMAN', 10);

function admin_riwayat_index() {
    $jumlahData = riwayat_hitung();
    $jumlahHalaman = max(1, (int)ceil($jumlahData / RIWAYAT_PER_HALAMAN));
    $halaman = (int)ambil('hal', 1);
    if ($halaman < 1) {
        $halaman = 1;
    }
    if ($halaman > $jumlahHalaman) {
        $halaman = $jumlahHalaman;
    }

    $data = array(
        'halaman'       => 'riwayat',
        'judul'         => 'DonorKu Admin — Riwayat perubahan',
        'breadcrumb'    => 'Admin / Riwayat perubahan',
        'daftar'        => riwayat_halaman($halaman, RIWAYAT_PER_HALAMAN),
        'jumlahData'    => $jumlahData,
        'halamanAktif'  => $halaman,
        'jumlahHalaman' => $jumlahHalaman,
        'perHalaman'    => RIWAYAT_PER_HALAMAN
    );
    view('admin/riwayat/index', $data);
}
?>
