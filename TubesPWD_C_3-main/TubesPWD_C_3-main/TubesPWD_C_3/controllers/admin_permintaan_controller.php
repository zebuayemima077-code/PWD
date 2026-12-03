<?php
// Controller admin: melihat semua permintaan darah dan mengubah statusnya

function admin_permintaan_index() {
    $tab = ambil('tab', 'Semua');
    if (!in_array($tab, array('Semua', 'Aktif', 'Selesai', 'Dibatalkan'))) {
        $tab = 'Semua';
    }
    $status = ambil('status');
    if (!in_array($status, array('Menunggu', 'Diproses', 'Selesai', 'Dibatalkan'))) {
        $status = '';
    }
    $tanggal = ambil('tanggal');
    if ($tanggal != '7' && $tanggal != '30') {
        $tanggal = '';
    }
    $filter = array('tab' => $tab, 'status' => $status, 'tanggal' => $tanggal, 'cari' => ambil('cari'));

    $data = array(
        'halaman'    => 'permintaan',
        'judul'      => 'DonorKu Admin — Permintaan darah',
        'breadcrumb' => 'Admin / Permintaan darah',
        'tab'        => $tab,
        'filter'     => $filter,
        'hitung'     => permintaan_hitung_status(0),
        'daftar'     => permintaan_daftar(0, $filter)
    );
    view('admin/permintaan/index', $data);
}

function admin_permintaan_ubah_status() {
    $id = (int)post('id');
    $status = post('status');
    $permintaan = permintaan_cari($id);

    if (!$permintaan || !in_array($status, array('Menunggu', 'Diproses', 'Selesai', 'Dibatalkan'))) {
        flash('error', 'Permintaan atau status tidak valid.');
        redirect('admin/permintaan');
    }
    permintaan_ubah_status($id, $status);
    flash('sukses', 'Status ' . nomor_permintaan($permintaan) . ' diubah menjadi ' . $status . '.');
    redirect('admin/permintaan', array('tab' => post('tab')));
}
?>
