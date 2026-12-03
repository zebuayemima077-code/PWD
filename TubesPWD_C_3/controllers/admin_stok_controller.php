<?php
// Controller admin: kelola stok darah (tambah, ubah, hapus) dengan pencatatan riwayat

define('STOK_PER_HALAMAN', 8);

function admin_stok_index() {
    global $daftarKomponen;

    $status = ambil('status');
    if ($status != 'Tersedia' && $status != 'Menipis') {
        $status = '';
    }
    // Wilayah dipilih lewat session yang sama dengan halaman pengguna (kosong = semua wilayah)
    $daftarKota = unit_daftar_kota();
    $kota = kota_aktif($daftarKota);
    $filter = array(
        'kota'     => $kota,
        'cari'     => ambil('cari'),
        'unit_id'  => (int)ambil('unit_id', 0),
        'golongan' => ambil('golongan'),
        'komponen' => isset($daftarKomponen[ambil('komponen')]) ? ambil('komponen') : '',
        'status'   => $status
    );

    $jumlahData = stok_hitung($filter);
    $jumlahHalaman = max(1, (int)ceil($jumlahData / STOK_PER_HALAMAN));
    $halaman = (int)ambil('hal', 1);
    if ($halaman < 1) {
        $halaman = 1;
    }
    if ($halaman > $jumlahHalaman) {
        $halaman = $jumlahHalaman;
    }

    $data = array(
        'halaman'       => 'stok',
        'judul'         => 'DonorKu Admin — Kelola stok darah',
        'breadcrumb'    => 'Admin / Stok darah',
        'filter'        => $filter,
        'daftarUnit'    => unit_semua(),
        'daftarKota'    => $daftarKota,
        'totalStok'     => stok_total(array('kota' => $kota)),
        'jumlahUnit'    => unit_jumlah($kota),
        'jumlahMenipis' => stok_hitung(array('kota' => $kota, 'status' => 'Menipis')),
        'jumlahData'    => stok_hitung(array('kota' => $kota)),
        'ringkasan'     => stok_per_golongan(array('kota' => $kota)),
        'daftar'        => stok_halaman($filter, $halaman, STOK_PER_HALAMAN),
        'jumlahFilter'  => $jumlahData,
        'halamanAktif'  => $halaman,
        'jumlahHalaman' => $jumlahHalaman,
        'perHalaman'    => STOK_PER_HALAMAN,
        'diperbarui'    => stok_terakhir_diperbarui()
    );
    view('admin/stok/index', $data);
}

// Mengecek isian form stok. Mengembalikan teks error, atau string kosong kalau benar
function admin_stok_cek($unitId, $golongan, $rhesus, $komponen, $jumlah) {
    global $daftarGolongan, $daftarRhesus, $daftarKomponen;

    if (!unit_cari($unitId)) {
        return 'Pilih unit penyedia.';
    }
    if (!in_array($golongan, $daftarGolongan)) {
        return 'Pilih golongan darah.';
    }
    if (!isset($daftarRhesus[$rhesus])) {
        return 'Pilih rhesus.';
    }
    if (!isset($daftarKomponen[$komponen])) {
        return 'Pilih komponen darah.';
    }
    if (!ctype_digit($jumlah) || (int)$jumlah > 100000) {
        return 'Jumlah stok harus angka bulat, minimal 0.';
    }
    return '';
}

function admin_stok_tambah() {
    $unitId = (int)post('unit_id');
    $golongan = post('golongan');
    $rhesus = post('rhesus');
    $komponen = post('komponen');
    $jumlah = post('jumlah');

    $error = admin_stok_cek($unitId, $golongan, $rhesus, $komponen, $jumlah);
    if ($error == '' && stok_cari_kombinasi($unitId, $golongan, $rhesus, $komponen)) {
        $error = 'Data stok untuk kombinasi ini sudah ada. Gunakan Edit pada tabel.';
    }
    if ($error != '') {
        flash('error', $error);
        redirect('admin/stok');
    }

    $id = stok_tambah($unitId, $golongan, $rhesus, $komponen, (int)$jumlah);
    $unit = unit_cari($unitId);
    riwayat_catat('STK-' . sprintf('%03d', $id), $unit['nama'], label_golongan($golongan, $rhesus), $komponen, 'Tambah', null, (int)$jumlah);
    flash('sukses', 'Stok ' . label_golongan($golongan, $rhesus) . ' di ' . $unit['nama'] . ' ditambahkan.');
    redirect('admin/stok');
}

function admin_stok_update() {
    $id = (int)post('id');
    $stok = stok_cari($id);
    if (!$stok) {
        flash('error', 'Data stok tidak ditemukan.');
        redirect('admin/stok');
    }

    $unitId = (int)post('unit_id');
    $golongan = post('golongan');
    $rhesus = post('rhesus');
    $komponen = post('komponen');
    $jumlah = post('jumlah');

    $error = admin_stok_cek($unitId, $golongan, $rhesus, $komponen, $jumlah);
    if ($error == '') {
        $ganda = stok_cari_kombinasi($unitId, $golongan, $rhesus, $komponen);
        if ($ganda && (int)$ganda['id'] != $id) {
            $error = 'Data stok untuk kombinasi ini sudah ada di baris lain.';
        }
    }
    if ($error != '') {
        flash('error', $error);
        redirect('admin/stok');
    }

    stok_update($id, $unitId, $golongan, $rhesus, $komponen, (int)$jumlah);
    $unit = unit_cari($unitId);
    riwayat_catat('STK-' . sprintf('%03d', $id), $unit['nama'], label_golongan($golongan, $rhesus), $komponen, 'Edit', (int)$stok['jumlah'], (int)$jumlah);
    flash('sukses', 'Data stok STK-' . sprintf('%03d', $id) . ' diperbarui.');
    redirect('admin/stok');
}

function admin_stok_hapus() {
    $id = (int)post('id');
    $stok = stok_cari($id);
    if (!$stok) {
        flash('error', 'Data stok tidak ditemukan.');
        redirect('admin/stok');
    }
    stok_hapus($id);
    riwayat_catat('STK-' . sprintf('%03d', $id), $stok['unit_nama'], label_golongan($stok['golongan'], $stok['rhesus']), $stok['komponen'], 'Hapus', (int)$stok['jumlah'], null);
    flash('sukses', 'Data stok STK-' . sprintf('%03d', $id) . ' dihapus.');
    redirect('admin/stok');
}
?>
