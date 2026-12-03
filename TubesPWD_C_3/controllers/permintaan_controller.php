<?php
// Controller permintaan darah milik pengguna: daftar, buat, detail, dan batalkan

function permintaan_index() {
    $userId = (int)$_SESSION['user_id'];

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
        'judul'      => 'DonorKu — Permintaan saya',
        'breadcrumb' => 'Permintaan saya',
        'tab'        => $tab,
        'filter'     => $filter,
        'hitung'     => permintaan_hitung_status($userId),
        'daftar'     => permintaan_daftar($userId, $filter)
    );
    view('permintaan/index', $data);
}

function permintaan_form_kosong() {
    return array('nama_pasien' => '', 'unit_id' => '', 'golongan' => '', 'rhesus' => '', 'jumlah' => '', 'komponen' => '', 'tanggal_butuh' => '', 'kontak' => '', 'catatan' => '');
}

function permintaan_tampil_form($lama, $error) {
    $data = array(
        'halaman'    => 'buat',
        'judul'      => 'DonorKu — Buat permintaan darah',
        'breadcrumb' => 'Buat permintaan',
        'lama'       => $lama,
        'error'      => $error,
        'daftarUnit' => unit_semua(),
        'daftarKota' => unit_daftar_kota()
    );
    view('permintaan/buat', $data);
}

function permintaan_form_buat() {
    $lama = permintaan_form_kosong();
    // Kontak diisi nomor HP pengguna sebagai saran awal
    $user = users_cari((int)$_SESSION['user_id']);
    $lama['kontak'] = $user['no_hp'];
    permintaan_tampil_form($lama, '');
}

function permintaan_simpan() {
    global $daftarGolongan, $daftarRhesus, $daftarKomponen;

    $lama = array(
        'nama_pasien'   => post('nama_pasien'),
        'unit_id'       => post('unit_id'),
        'golongan'      => post('golongan'),
        'rhesus'        => post('rhesus'),
        'jumlah'        => post('jumlah'),
        'komponen'      => post('komponen'),
        'tanggal_butuh' => post('tanggal_butuh'),
        'kontak'        => post('kontak'),
        'catatan'       => post('catatan')
    );

    // Validasi di server
    $error = '';
    $tanggal = DateTime::createFromFormat('Y-m-d', $lama['tanggal_butuh']);
    if ($lama['nama_pasien'] == '') {
        $error = 'Nama pasien wajib diisi.';
    } elseif (!unit_cari((int)$lama['unit_id'])) {
        $error = 'Pilih rumah sakit tujuan.';
    } elseif (!in_array($lama['golongan'], $daftarGolongan)) {
        $error = 'Pilih golongan darah.';
    } elseif (!isset($daftarRhesus[$lama['rhesus']])) {
        $error = 'Pilih rhesus.';
    } elseif (!ctype_digit($lama['jumlah']) || (int)$lama['jumlah'] < 1 || (int)$lama['jumlah'] > 50) {
        $error = 'Jumlah kantong harus angka bulat 1-50.';
    } elseif (!isset($daftarKomponen[$lama['komponen']])) {
        $error = 'Pilih komponen darah.';
    } elseif (!$tanggal || $tanggal->format('Y-m-d') != $lama['tanggal_butuh']) {
        $error = 'Tanggal dibutuhkan tidak valid.';
    } elseif ($lama['tanggal_butuh'] < date('Y-m-d')) {
        $error = 'Tanggal dibutuhkan tidak boleh sebelum hari ini.';
    } elseif (!preg_match('/^[0-9+]{8,15}$/', $lama['kontak'])) {
        $error = 'Nomor kontak harus 8-15 digit angka.';
    }

    if ($error != '') {
        permintaan_tampil_form($lama, $error);
        return;
    }

    $id = permintaan_buat((int)$_SESSION['user_id'], (int)$lama['unit_id'], $lama['nama_pasien'], $lama['golongan'], $lama['rhesus'], $lama['komponen'], (int)$lama['jumlah'], $lama['tanggal_butuh'], $lama['kontak'], $lama['catatan']);
    flash('sukses', 'Permintaan darah terkirim. Tunggu konfirmasi dari unit penyedia.');
    redirect('permintaan/detail', array('id' => $id));
}

function permintaan_detail() {
    $permintaan = permintaan_cari((int)ambil('id', 0), (int)$_SESSION['user_id']);
    if (!$permintaan) {
        flash('error', 'Permintaan tidak ditemukan.');
        redirect('permintaan');
    }
    $data = array(
        'halaman'    => 'permintaan',
        'judul'      => 'DonorKu — Detail permintaan',
        'breadcrumb' => 'Permintaan saya',
        'permintaan' => $permintaan
    );
    view('permintaan/detail', $data);
}

// Pengguna hanya bisa membatalkan permintaan yang masih Menunggu
function permintaan_batal() {
    $id = (int)post('id');
    $permintaan = permintaan_cari($id, (int)$_SESSION['user_id']);
    if (!$permintaan) {
        flash('error', 'Permintaan tidak ditemukan.');
        redirect('permintaan');
    }
    if ($permintaan['status'] != 'Menunggu') {
        flash('error', 'Hanya permintaan yang berstatus Menunggu yang bisa dibatalkan.');
        redirect('permintaan/detail', array('id' => $id));
    }
    permintaan_ubah_status($id, 'Dibatalkan');
    flash('sukses', 'Permintaan dibatalkan.');
    redirect('permintaan');
}
?>
