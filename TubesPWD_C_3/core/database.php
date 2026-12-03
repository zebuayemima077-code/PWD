<?php
// Fungsi dasar untuk bicara dengan database. Semua model memakai fungsi-fungsi ini.

// Membuka koneksi satu kali saja, pemanggilan berikutnya memakai koneksi yang sama
function koneksi() {
    static $conn = null;
    if ($conn == null) {
        $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAMA);
        if (!$conn) {
            die('Koneksi database gagal: ' . mysqli_connect_error());
        }
        mysqli_set_charset($conn, 'utf8mb4');
        // Samakan zona waktu MySQL dengan PHP (WIB)
        mysqli_query($conn, "SET time_zone = '+07:00'");
    }
    return $conn;
}

// Menyiapkan dan menjalankan prepared statement.
// $tipe contoh: 'ssi' (string, string, integer), $param berisi nilainya
function db_siapkan($sql, $tipe, $param) {
    $stmt = mysqli_prepare(koneksi(), $sql);
    if ($tipe != '') {
        mysqli_stmt_bind_param($stmt, $tipe, ...$param);
    }
    mysqli_stmt_execute($stmt);
    return $stmt;
}

// SELECT yang mengembalikan banyak baris (array berisi array)
function db_semua($sql, $tipe = '', $param = array()) {
    $stmt = db_siapkan($sql, $tipe, $param);
    $hasil = mysqli_stmt_get_result($stmt);
    $baris = array();
    while ($b = mysqli_fetch_assoc($hasil)) {
        $baris[] = $b;
    }
    mysqli_stmt_close($stmt);
    return $baris;
}

// SELECT yang mengembalikan satu baris saja, atau null kalau tidak ada
function db_satu($sql, $tipe = '', $param = array()) {
    $semua = db_semua($sql, $tipe, $param);
    if (count($semua) > 0) {
        return $semua[0];
    }
    return null;
}

// INSERT, UPDATE, DELETE. Mengembalikan jumlah baris yang berubah
function db_jalankan($sql, $tipe = '', $param = array()) {
    $stmt = db_siapkan($sql, $tipe, $param);
    $jumlah = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $jumlah;
}

// ID dari INSERT terakhir
function db_id_terakhir() {
    return mysqli_insert_id(koneksi());
}
?>
