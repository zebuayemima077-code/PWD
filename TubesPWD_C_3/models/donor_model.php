<?php
// Model untuk tabel jadwal_donor dan pendaftaran_donor

// Jadwal mendatang. $filter: cari, kota, jenis, hari (7, 30, atau kosong untuk semua)
function jadwal_daftar($filter) {
    $where = array('j.tanggal >= CURDATE()');
    $tipe = '';
    $param = array();

    if (!empty($filter['cari'])) {
        $where[] = '(j.nama_lokasi LIKE ? OR j.alamat LIKE ?)';
        $tipe .= 'ss';
        $kata = '%' . $filter['cari'] . '%';
        $param[] = $kata;
        $param[] = $kata;
    }
    if (!empty($filter['kota'])) {
        $where[] = 'j.kota = ?';
        $tipe .= 's';
        $param[] = $filter['kota'];
    }
    if (!empty($filter['jenis'])) {
        $where[] = 'j.jenis = ?';
        $tipe .= 's';
        $param[] = $filter['jenis'];
    }
    if (!empty($filter['hari'])) {
        $where[] = 'j.tanggal <= DATE_ADD(CURDATE(), INTERVAL ' . (int)$filter['hari'] . ' DAY)';
    }

    // Slot tersedia = kuota dikurangi pendaftaran yang masih berlaku
    return db_semua('SELECT j.*, j.kuota - (SELECT COUNT(*) FROM pendaftaran_donor d WHERE d.jadwal_id = j.id AND d.status <> \'Dibatalkan\') AS slot FROM jadwal_donor j WHERE ' . implode(' AND ', $where) . ' ORDER BY j.tanggal, j.id', $tipe, $param);
}

function jadwal_cari($id) {
    return db_satu('SELECT j.*, j.kuota - (SELECT COUNT(*) FROM pendaftaran_donor d WHERE d.jadwal_id = j.id AND d.status <> \'Dibatalkan\') AS slot FROM jadwal_donor j WHERE j.id = ?', 'i', array($id));
}

function jadwal_daftar_kota() {
    $baris = db_semua('SELECT DISTINCT kota FROM jadwal_donor ORDER BY kota');
    $kota = array();
    foreach ($baris as $b) {
        $kota[] = $b['kota'];
    }
    return $kota;
}

// Pengguna hanya boleh punya satu pendaftaran aktif per jadwal
function pendaftaran_sudah_ada($userId, $jadwalId) {
    $baris = db_satu('SELECT id FROM pendaftaran_donor WHERE user_id = ? AND jadwal_id = ? AND status = \'Terdaftar\'', 'ii', array($userId, $jadwalId));
    return $baris != null;
}

function pendaftaran_buat($userId, $jadwalId, $sesi) {
    db_jalankan('INSERT INTO pendaftaran_donor (user_id, jadwal_id, sesi) VALUES (?, ?, ?)', 'iis', array($userId, $jadwalId, $sesi));
}

// Pendaftaran milik pengguna beserta data jadwalnya. $status: 'Terdaftar', 'Selesai', atau 'Dibatalkan'
function pendaftaran_milik_user($userId, $status) {
    return db_semua('SELECT d.*, j.nama_lokasi, j.alamat, j.tanggal, j.jenis FROM pendaftaran_donor d JOIN jadwal_donor j ON j.id = d.jadwal_id WHERE d.user_id = ? AND d.status = ? ORDER BY j.tanggal, d.id', 'is', array($userId, $status));
}

function pendaftaran_batal($id, $userId) {
    return db_jalankan('UPDATE pendaftaran_donor SET status = \'Dibatalkan\' WHERE id = ? AND user_id = ? AND status = \'Terdaftar\'', 'ii', array($id, $userId));
}

function pendaftaran_hitung_aktif($userId) {
    $baris = db_satu('SELECT COUNT(*) AS jumlah FROM pendaftaran_donor WHERE user_id = ? AND status = \'Terdaftar\'', 'i', array($userId));
    return (int)$baris['jumlah'];
}
?>
