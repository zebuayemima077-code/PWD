<?php
// Model untuk tabel unit_penyedia (PMI dan rumah sakit)

function unit_semua() {
    return db_semua('SELECT * FROM unit_penyedia WHERE aktif = 1 ORDER BY nama');
}

function unit_cari($id) {
    return db_satu('SELECT * FROM unit_penyedia WHERE id = ?', 'i', array($id));
}

// Daftar kota yang punya unit penyedia (untuk filter)
function unit_daftar_kota() {
    $baris = db_semua('SELECT DISTINCT kota FROM unit_penyedia WHERE aktif = 1 ORDER BY kota');
    $kota = array();
    foreach ($baris as $b) {
        $kota[] = $b['kota'];
    }
    return $kota;
}

// Jumlah unit aktif di satu kota. Kota kosong berarti semua wilayah
function unit_jumlah($kota) {
    if ($kota == '') {
        $baris = db_satu('SELECT COUNT(*) AS jumlah FROM unit_penyedia WHERE aktif = 1');
    } else {
        $baris = db_satu('SELECT COUNT(*) AS jumlah FROM unit_penyedia WHERE aktif = 1 AND kota = ?', 's', array($kota));
    }
    return (int)$baris['jumlah'];
}
?>
