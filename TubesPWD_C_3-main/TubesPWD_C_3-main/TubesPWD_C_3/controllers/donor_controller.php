<?php
// Controller donor darah: lokasi dan jadwal, jadwal saya, riwayat donor

// Mengecek syarat dasar donor dari data profil (umur dihitung dari tanggal lahir saat mendaftar akun).
// Mengembalikan teks alasan kalau belum memenuhi syarat, atau string kosong kalau boleh donor.
function donor_cek_syarat($user) {
    $umur = hitung_umur($user['tanggal_lahir']);
    if ($user['tanggal_lahir'] == '' || $user['tanggal_lahir'] == null) {
        return 'Tanggal lahir belum terisi, jadi syarat umur donor belum bisa dicek.';
    }
    if ($umur < UMUR_MINIMAL_DONOR) {
        return 'Usiamu ' . $umur . ' tahun. Donor darah minimal berusia ' . UMUR_MINIMAL_DONOR . ' tahun, jadi kamu belum bisa mendaftar donor.';
    }
    if ($umur > UMUR_MAKSIMAL_DONOR) {
        return 'Usiamu ' . $umur . ' tahun. Donor darah maksimal berusia ' . UMUR_MAKSIMAL_DONOR . ' tahun.';
    }
    if ($user['berat_badan'] < BERAT_MINIMAL_DONOR) {
        return 'Berat badan minimal ' . BERAT_MINIMAL_DONOR . ' kg untuk donor darah.';
    }
    return '';
}

function donor_index() {
    $userId = (int)$_SESSION['user_id'];

    $tab = ambil('tab', 'lokasi');
    if ($tab != 'lokasi' && $tab != 'saya' && $tab != 'riwayat') {
        $tab = 'lokasi';
    }
    $hari = ambil('hari');
    if ($hari != '7' && $hari != '30') {
        $hari = '';
    }
    $jenis = ambil('jenis');
    if ($jenis != 'Unit donor darah' && $jenis != 'Kegiatan donor') {
        $jenis = '';
    }

    // Wilayah dibagi dengan dashboard lewat session (kosong = semua wilayah)
    $daftarKota = unit_daftar_kota();
    $filter = array('cari' => ambil('cari'), 'kota' => kota_aktif($daftarKota), 'jenis' => $jenis, 'hari' => $hari);

    $data = array(
        'halaman'    => 'donor',
        'judul'      => 'DonorKu — Donor darah · Lokasi & jadwal',
        'breadcrumb' => 'Donor darah',
        'tab'        => $tab,
        'filter'     => $filter,
        'daftarKota' => $daftarKota,
        'jadwal'     => array(),
        'terdaftar'  => array(),
        'riwayat'    => array(),
        'jumlahSaya' => pendaftaran_hitung_aktif($userId),
        'alasanTidakLayak' => donor_cek_syarat(users_cari($userId))
    );
    if ($tab == 'lokasi') {
        $data['jadwal'] = jadwal_daftar($filter);
    } elseif ($tab == 'saya') {
        $data['terdaftar'] = pendaftaran_milik_user($userId, 'Terdaftar');
    } else {
        $data['riwayat'] = pendaftaran_milik_user($userId, 'Selesai');
    }
    view('donor/index', $data);
}

function donor_daftar() {
    $userId = (int)$_SESSION['user_id'];
    $jadwal = jadwal_cari((int)post('jadwal_id'));
    $sesi = post('sesi');

    // Syarat dasar donor (umur dan berat badan) dicek lebih dulu dari data profil, di server
    // supaya tidak bisa dilewati walau tombol di halaman diubah lewat browser
    $error = donor_cek_syarat(users_cari($userId));
    if ($error != '') {
        flash('error', $error);
        redirect('donor');
    }

    if (!$jadwal || $jadwal['tanggal'] < date('Y-m-d')) {
        $error = 'Jadwal donor tidak ditemukan.';
    } elseif (!in_array($sesi, explode('|', $jadwal['sesi']))) {
        $error = 'Pilih sesi donor.';
    } elseif (pendaftaran_sudah_ada($userId, (int)$jadwal['id'])) {
        $error = 'Kamu sudah terdaftar di jadwal ini.';
    } elseif ($jadwal['slot'] <= 0) {
        $error = 'Slot donor sudah penuh.';
    }

    if ($error != '') {
        flash('error', $error);
        redirect('donor');
    }

    pendaftaran_buat($userId, (int)$jadwal['id'], $sesi);
    flash('sukses', 'Pendaftaran donor di ' . $jadwal['nama_lokasi'] . ' berhasil.');
    redirect('donor', array('tab' => 'saya'));
}

function donor_batal() {
    if (pendaftaran_batal((int)post('id'), (int)$_SESSION['user_id']) > 0) {
        flash('sukses', 'Pendaftaran donor dibatalkan.');
    } else {
        flash('error', 'Pendaftaran tidak ditemukan.');
    }
    redirect('donor', array('tab' => 'saya'));
}
?>
