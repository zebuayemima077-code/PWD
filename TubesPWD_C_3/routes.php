<?php
// Daftar semua alamat aplikasi dan controller yang menanganinya

// ===== Akun =====
route('GET',  'login',                'auth', 'form_login');
route('POST', 'login',                'auth', 'proses_login');
route('GET',  'register',             'auth', 'form_register');
route('POST', 'register',             'auth', 'proses_register');
route('GET',  'logout',               'auth', 'logout');
route('GET',  'api/cek-email',        'auth', 'cek_email');

// ===== Pengguna =====
route('GET',  'home',                 'dashboard', 'index', 'user');

route('GET',  'permintaan',           'permintaan', 'index',  'user');
route('GET',  'permintaan/buat',      'permintaan', 'form_buat', 'user');
route('POST', 'permintaan/simpan',    'permintaan', 'simpan', 'user');
route('GET',  'permintaan/detail',    'permintaan', 'detail', 'user');
route('POST', 'permintaan/batal',     'permintaan', 'batal',  'user');

route('GET',  'donor',                'donor', 'index',  'user');
route('POST', 'donor/daftar',         'donor', 'daftar', 'user');
route('POST', 'donor/batal',          'donor', 'batal',  'user');

// Profil dipakai pengguna dan admin
route('GET',  'profil',               'profile', 'index',  'login');
route('POST', 'profil',               'profile', 'simpan', 'login');
route('POST', 'profil/hapus-foto',    'profile', 'hapus_foto', 'login');

// ===== Admin =====
route('GET',  'admin/stok',           'admin_stok', 'index',  'admin');
route('POST', 'admin/stok/tambah',    'admin_stok', 'tambah', 'admin');
route('POST', 'admin/stok/update',    'admin_stok', 'update', 'admin');
route('POST', 'admin/stok/hapus',     'admin_stok', 'hapus',  'admin');

route('GET',  'admin/permintaan',        'admin_permintaan', 'index',  'admin');
route('POST', 'admin/permintaan/status', 'admin_permintaan', 'ubah_status', 'admin');

route('GET',  'admin/riwayat',        'admin_riwayat', 'index', 'admin');
?>
