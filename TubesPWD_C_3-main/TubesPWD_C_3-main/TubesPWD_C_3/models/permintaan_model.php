<?php
// Model untuk tabel permintaan_darah

function permintaan_buat($userId, $unitId, $pasien, $golongan, $rhesus, $komponen, $jumlah, $tanggalButuh, $kontak, $catatan) {
    db_jalankan('INSERT INTO permintaan_darah (user_id, unit_id, nama_pasien, golongan, rhesus, komponen, jumlah, tanggal_butuh, kontak, catatan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', 'iissssisss', array($userId, $unitId, $pasien, $golongan, $rhesus, $komponen, $jumlah, $tanggalButuh, $kontak, $catatan));
    return db_id_terakhir();
}

// Satu permintaan lengkap dengan nama unit. $userId = 0 berarti tidak dibatasi pemilik (untuk admin)
function permintaan_cari($id, $userId = 0) {
    $sql = 'SELECT p.*, u.nama AS unit_nama, u.alamat AS unit_alamat, a.nama_lengkap AS pemohon FROM permintaan_darah p JOIN unit_penyedia u ON u.id = p.unit_id JOIN users a ON a.id = p.user_id WHERE p.id = ?';
    if ($userId > 0) {
        return db_satu($sql . ' AND p.user_id = ?', 'ii', array($id, $userId));
    }
    return db_satu($sql, 'i', array($id));
}

// Menyusun filter: tab (Semua, Aktif, Selesai, Dibatalkan), status, rentang tanggal, dan kata pencarian
function permintaan_susun_where($userId, $filter) {
    $where = array('1 = 1');
    $tipe = '';
    $param = array();

    if ($userId > 0) {
        $where[] = 'p.user_id = ?';
        $tipe .= 'i';
        $param[] = $userId;
    }
    if (!empty($filter['tab'])) {
        if ($filter['tab'] == 'Aktif') {
            $where[] = "p.status IN ('Menunggu', 'Diproses')";
        } elseif ($filter['tab'] == 'Selesai' || $filter['tab'] == 'Dibatalkan') {
            $where[] = 'p.status = ?';
            $tipe .= 's';
            $param[] = $filter['tab'];
        }
    }
    if (!empty($filter['status'])) {
        $where[] = 'p.status = ?';
        $tipe .= 's';
        $param[] = $filter['status'];
    }
    if (!empty($filter['tanggal'])) {
        if ($filter['tanggal'] == '7') {
            $where[] = 'p.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)';
        } elseif ($filter['tanggal'] == '30') {
            $where[] = 'p.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)';
        }
    }
    if (!empty($filter['cari'])) {
        $kata = trim($filter['cari']);
        $where[] = '(u.nama LIKE ? OR u.alamat LIKE ? OR p.nama_pasien LIKE ? OR CONCAT(\'DR-\', YEAR(p.created_at), \'-\', LPAD(p.id, 3, \'0\')) LIKE ?)';
        $tipe .= 'ssss';
        $kata = '%' . ltrim($kata, '#') . '%';
        $param[] = $kata;
        $param[] = $kata;
        $param[] = $kata;
        $param[] = $kata;
    }
    return array(implode(' AND ', $where), $tipe, $param);
}

function permintaan_daftar($userId, $filter) {
    list($where, $tipe, $param) = permintaan_susun_where($userId, $filter);
    return db_semua('SELECT p.*, u.nama AS unit_nama, u.alamat AS unit_alamat, a.nama_lengkap AS pemohon FROM permintaan_darah p JOIN unit_penyedia u ON u.id = p.unit_id JOIN users a ON a.id = p.user_id WHERE ' . $where . ' ORDER BY p.created_at DESC, p.id DESC', $tipe, $param);
}

// Jumlah permintaan per status: array('Menunggu' => 1, ...) lengkap dengan kunci 'Semua' dan 'Aktif'
function permintaan_hitung_status($userId) {
    $sql = 'SELECT status, COUNT(*) AS jumlah FROM permintaan_darah';
    $tipe = '';
    $param = array();
    if ($userId > 0) {
        $sql .= ' WHERE user_id = ?';
        $tipe = 'i';
        $param[] = $userId;
    }
    $baris = db_semua($sql . ' GROUP BY status', $tipe, $param);

    $hasil = array('Menunggu' => 0, 'Diproses' => 0, 'Selesai' => 0, 'Dibatalkan' => 0);
    foreach ($baris as $b) {
        $hasil[$b['status']] = (int)$b['jumlah'];
    }
    $hasil['Aktif'] = $hasil['Menunggu'] + $hasil['Diproses'];
    $hasil['Semua'] = $hasil['Aktif'] + $hasil['Selesai'] + $hasil['Dibatalkan'];
    return $hasil;
}

function permintaan_ubah_status($id, $status) {
    db_jalankan('UPDATE permintaan_darah SET status = ? WHERE id = ?', 'si', array($status, $id));
}
?>
