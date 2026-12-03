<?php
// Model untuk tabel users

// Mencari akun berdasarkan email (dipakai saat login)
function users_cari_email($email) {
    return db_satu('SELECT id, nama_lengkap, password, role, foto_profil FROM users WHERE email = ? LIMIT 1', 's', array($email));
}

function users_cari($id) {
    return db_satu('SELECT * FROM users WHERE id = ?', 'i', array($id));
}

// Mengecek apakah email sudah dipakai
function users_email_ada($email) {
    $baris = db_satu('SELECT id FROM users WHERE email = ? LIMIT 1', 's', array($email));
    return $baris != null;
}

function users_buat($nama, $email, $passwordAman, $noHp, $tanggalLahir, $golongan, $rhesus, $berat) {
    $jumlah = db_jalankan('INSERT INTO users (nama_lengkap, email, password, no_hp, tanggal_lahir, golongan_darah, rhesus, berat_badan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)', 'sssssssd', array($nama, $email, $passwordAman, $noHp, $tanggalLahir, $golongan, $rhesus, $berat));
    if ($jumlah > 0) {
        return db_id_terakhir();
    }
    return 0;
}

// Email tidak bisa diubah, jadi hanya nama yang diperbarui
function users_update_nama($id, $nama) {
    db_jalankan('UPDATE users SET nama_lengkap = ? WHERE id = ?', 'si', array($nama, $id));
}

function users_update_foto($id, $foto) {
    db_jalankan('UPDATE users SET foto_profil = ? WHERE id = ?', 'si', array($foto, $id));
}
?>
