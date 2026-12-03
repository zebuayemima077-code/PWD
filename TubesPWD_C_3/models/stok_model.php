<?php
// Model untuk tabel stok_darah dan stok_riwayat

// Menyusun bagian WHERE dari filter. Mengembalikan array(teks_where, tipe, param)
// $filter bisa berisi: kota, golongan (contoh 'A+'), komponen, cari, unit_id, status
function stok_susun_where($filter) {
    $where = array('1 = 1');
    $tipe = '';
    $param = array();

    if (!empty($filter['kota'])) {
        $where[] = 'u.kota = ?';
        $tipe .= 's';
        $param[] = $filter['kota'];
    }
    if (!empty($filter['golongan'])) {
        $where[] = 's.golongan = ? AND s.rhesus = ?';
        $tipe .= 'ss';
        $param[] = substr($filter['golongan'], 0, -1);
        $param[] = substr($filter['golongan'], -1);
    }
    if (!empty($filter['komponen'])) {
        $where[] = 's.komponen = ?';
        $tipe .= 's';
        $param[] = $filter['komponen'];
    }
    if (!empty($filter['unit_id'])) {
        $where[] = 's.unit_id = ?';
        $tipe .= 'i';
        $param[] = (int)$filter['unit_id'];
    }
    if (!empty($filter['status'])) {
        if ($filter['status'] == 'Menipis') {
            $where[] = 's.jumlah < ' . BATAS_STOK_MENIPIS;
        } else {
            $where[] = 's.jumlah >= ' . BATAS_STOK_MENIPIS;
        }
    }
    if (!empty($filter['cari'])) {
        $where[] = '(u.nama LIKE ? OR u.alamat LIKE ? OR CONCAT(\'STK-\', LPAD(s.id, 3, \'0\')) LIKE ?)';
        $tipe .= 'sss';
        $kata = '%' . $filter['cari'] . '%';
        $param[] = $kata;
        $param[] = $kata;
        $param[] = $kata;
    }
    return array(implode(' AND ', $where), $tipe, $param);
}

// Total kantong sesuai filter
function stok_total($filter) {
    list($where, $tipe, $param) = stok_susun_where($filter);
    $baris = db_satu('SELECT COALESCE(SUM(s.jumlah), 0) AS total FROM stok_darah s JOIN unit_penyedia u ON u.id = s.unit_id WHERE ' . $where, $tipe, $param);
    return (int)$baris['total'];
}

// Jumlah baris data stok sesuai filter
function stok_hitung($filter) {
    list($where, $tipe, $param) = stok_susun_where($filter);
    $baris = db_satu('SELECT COUNT(*) AS jumlah FROM stok_darah s JOIN unit_penyedia u ON u.id = s.unit_id WHERE ' . $where, $tipe, $param);
    return (int)$baris['jumlah'];
}

// Total kantong per golongan darah (A+, A-, ...). Hasil: array 'A+' => 154
function stok_per_golongan($filter) {
    list($where, $tipe, $param) = stok_susun_where($filter);
    $baris = db_semua('SELECT s.golongan, s.rhesus, SUM(s.jumlah) AS total FROM stok_darah s JOIN unit_penyedia u ON u.id = s.unit_id WHERE ' . $where . ' GROUP BY s.golongan, s.rhesus', $tipe, $param);
    $hasil = array();
    foreach ($baris as $b) {
        $hasil[label_golongan($b['golongan'], $b['rhesus'])] = (int)$b['total'];
    }
    return $hasil;
}

// Stok per unit untuk tabel dashboard. Hasil: array unit_id => array(unit, 'A+' => jumlah, ...)
function stok_per_unit($filter) {
    list($where, $tipe, $param) = stok_susun_where($filter);
    $baris = db_semua('SELECT u.id AS unit_id, u.nama, u.alamat, s.golongan, s.rhesus, s.jumlah FROM stok_darah s JOIN unit_penyedia u ON u.id = s.unit_id WHERE u.aktif = 1 AND ' . $where . ' ORDER BY u.nama', $tipe, $param);
    $hasil = array();
    foreach ($baris as $b) {
        $id = $b['unit_id'];
        if (!isset($hasil[$id])) {
            $hasil[$id] = array('nama' => $b['nama'], 'alamat' => $b['alamat'], 'stok' => array(), 'total' => 0);
        }
        $label = label_golongan($b['golongan'], $b['rhesus']);
        if (!isset($hasil[$id]['stok'][$label])) {
            $hasil[$id]['stok'][$label] = 0;
        }
        $hasil[$id]['stok'][$label] += (int)$b['jumlah'];
        $hasil[$id]['total'] += (int)$b['jumlah'];
    }
    return $hasil;
}

// Satu halaman daftar stok untuk admin
function stok_halaman($filter, $halaman, $perHalaman) {
    list($where, $tipe, $param) = stok_susun_where($filter);
    $awal = ($halaman - 1) * $perHalaman;
    return db_semua('SELECT s.*, u.nama AS unit_nama, u.kota AS unit_kota FROM stok_darah s JOIN unit_penyedia u ON u.id = s.unit_id WHERE ' . $where . ' ORDER BY s.id LIMIT ' . (int)$perHalaman . ' OFFSET ' . (int)$awal, $tipe, $param);
}

function stok_cari($id) {
    return db_satu('SELECT s.*, u.nama AS unit_nama FROM stok_darah s JOIN unit_penyedia u ON u.id = s.unit_id WHERE s.id = ?', 'i', array($id));
}

// Mencari data stok untuk kombinasi unit, golongan, rhesus, dan komponen (untuk cegah data ganda)
function stok_cari_kombinasi($unitId, $golongan, $rhesus, $komponen) {
    return db_satu('SELECT id FROM stok_darah WHERE unit_id = ? AND golongan = ? AND rhesus = ? AND komponen = ?', 'isss', array($unitId, $golongan, $rhesus, $komponen));
}

function stok_tambah($unitId, $golongan, $rhesus, $komponen, $jumlah) {
    db_jalankan('INSERT INTO stok_darah (unit_id, golongan, rhesus, komponen, jumlah) VALUES (?, ?, ?, ?, ?)', 'isssi', array($unitId, $golongan, $rhesus, $komponen, $jumlah));
    return db_id_terakhir();
}

function stok_update($id, $unitId, $golongan, $rhesus, $komponen, $jumlah) {
    db_jalankan('UPDATE stok_darah SET unit_id = ?, golongan = ?, rhesus = ?, komponen = ?, jumlah = ? WHERE id = ?', 'isssii', array($unitId, $golongan, $rhesus, $komponen, $jumlah, $id));
}

function stok_hapus($id) {
    db_jalankan('DELETE FROM stok_darah WHERE id = ?', 'i', array($id));
}

// Waktu perubahan stok terakhir (untuk teks "Terakhir diperbarui")
function stok_terakhir_diperbarui() {
    $baris = db_satu('SELECT MAX(updated_at) AS waktu FROM stok_darah');
    return $baris['waktu'];
}

// ===== Riwayat perubahan =====
function riwayat_catat($kodeStok, $unitNama, $golonganLabel, $komponen, $aksi, $jumlahLama, $jumlahBaru) {
    db_jalankan('INSERT INTO stok_riwayat (kode_stok, unit_nama, golongan_label, komponen, aksi, jumlah_lama, jumlah_baru, admin_nama) VALUES (?, ?, ?, ?, ?, ?, ?, ?)', 'sssssiis', array($kodeStok, $unitNama, $golonganLabel, $komponen, $aksi, $jumlahLama, $jumlahBaru, $_SESSION['nama']));
}

function riwayat_hitung() {
    $baris = db_satu('SELECT COUNT(*) AS jumlah FROM stok_riwayat');
    return (int)$baris['jumlah'];
}

function riwayat_halaman($halaman, $perHalaman) {
    $awal = ($halaman - 1) * $perHalaman;
    return db_semua('SELECT * FROM stok_riwayat ORDER BY waktu DESC, id DESC LIMIT ' . (int)$perHalaman . ' OFFSET ' . (int)$awal);
}
?>
