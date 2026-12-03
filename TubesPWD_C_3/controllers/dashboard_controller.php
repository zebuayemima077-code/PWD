<?php
// Controller dashboard pengguna: ringkasan stok darah dan lokasi ketersediaan

function dashboard_index() {
    global $daftarGolongan, $daftarKomponen;

    $daftarKota = unit_daftar_kota();
    // Wilayah yang dipilih diingat di session (kosong = semua wilayah)
    $kota = kota_aktif($daftarKota);

    $filter = array(
        'kota'     => $kota,
        'golongan' => ambil('golongan'),
        'komponen' => isset($daftarKomponen[ambil('komponen')]) ? ambil('komponen') : '',
        'cari'     => ambil('cari')
    );

    // Ringkasan golongan mengikuti kota dan komponen saja, supaya delapan kartu selalu tampil lengkap
    $filterRingkasan = array('kota' => $kota, 'komponen' => $filter['komponen']);

    $permintaan = permintaan_hitung_status((int)$_SESSION['user_id']);
    $stokUnit = stok_per_unit($filter);

    $data = array(
        'halaman'       => 'dashboard',
        'judul'         => 'DonorKu — Dashboard stok darah',
        'breadcrumb'    => 'Dashboard',
        'filter'        => $filter,
        'daftarKota'    => $daftarKota,
        'totalStok'     => stok_total($filterRingkasan),
        'jumlahUnit'    => unit_jumlah($kota),
        'permintaanAktif' => $permintaan['Aktif'],
        'ringkasan'     => stok_per_golongan($filterRingkasan),
        'stokUnit'      => $stokUnit
    );
    view('dashboard/index', $data);
}
?>
