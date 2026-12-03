# DonorKu - Sistem Informasi Donor Darah

Aplikasi untuk mencari stok darah, mengajukan permintaan darah, dan mendaftar donor.
Dilengkapi panel admin untuk mengelola stok, permintaan, dan riwayat perubahan.
Dibuat dengan PHP murni (tanpa framework), MySQL, XHTML, CSS, dan JavaScript. Struktur sama dengan TubesPWD_B_2.

## Cara menjalankan
1. Pasang XAMPP, lalu Start **Apache** dan **MySQL**.
2. Letakkan folder proyek di `htdocs` (contoh: `htdocs/TubesPWD_C_3`).
3. Buka phpMyAdmin, lalu **Import** file `database/database.sql` (database `db_donorku` dibuat otomatis).
4. Buka `http://localhost/TubesPWD_C_3/`.
5. Pengaturan database ada di `config/config.php` (bawaan: user `root`, tanpa password).

## Akun contoh
| Role | Email | Password |
|---|---|---|
| Admin | admin@donorku.com | admin123 |
| Pengguna | andi.pratama@gmail.com | user123 |

Akun pengguna baru dibuat lewat halaman Register. Akun admin dibuat lewat phpMyAdmin (`role = 'admin'`).

## Role
| Role | Bisa mengakses |
|---|---|
| user | Dashboard stok, permintaan saya, buat permintaan, donor darah, profil |
| admin | Kelola stok darah, permintaan darah (ubah status), riwayat perubahan, profil |

## Halaman (sesuai desain Figma)
| Halaman | Alamat (`index.php?r=...`) |
|---|---|
| Register | `register` |
| Login Pengguna / Admin (tab) | `login`, `login&peran=admin` |
| Dashboard stok darah | `home` |
| Permintaan saya (+ detail, batalkan) | `permintaan`, `permintaan/detail` |
| Buat permintaan darah | `permintaan/buat` |
| Donor darah: lokasi & jadwal, jadwal saya, riwayat | `donor` |
| Profil saya | `profil` |
| Admin: kelola stok (modal tambah, edit, hapus) | `admin/stok` |
| Admin: permintaan darah, riwayat perubahan | `admin/permintaan`, `admin/riwayat` |

## Aturan bisnis
- Satu data stok untuk setiap kombinasi unit, golongan, rhesus, dan komponen. Kombinasi yang sudah ada ditolak (gunakan Edit).
- Stok di bawah 5 kantong berstatus **Menipis**. Edit memakai jumlah baru, bukan menambah.
- Setiap tambah, edit, dan hapus stok tercatat di Riwayat perubahan.
- Permintaan darah: Menunggu, Diproses, Selesai, Dibatalkan. Pengguna hanya bisa membatalkan yang masih Menunggu.
- Daftar donor mensyaratkan usia 17-65 tahun dan berat badan minimal 45 kg (dari data profil), satu pendaftaran aktif per jadwal, dan slot tersisa.
- Email tidak bisa diubah di halaman profil.
- Wilayah: data contoh mencakup Jakarta, Bandung, Surabaya, Yogyakarta, Semarang, Medan, dan Makassar. Pilihan wilayah (atau "Semua wilayah") di Dashboard, Donor darah, dan Kelola stok diingat selama login. Form Buat permintaan menyaring rumah sakit sesuai wilayah. Wilayah baru muncul otomatis begitu ada unit penyedia dengan kota tersebut (kolom `kota` di tabel `unit_penyedia`).

## Arsitektur
```
index.php  ->  routes.php  ->  controller  ->  model (database)
                                   |
                                   +-->  view (tampilan)
```

| Folder / file | Isi |
|---|---|
| `index.php` | Pintu masuk tunggal: zona waktu, session, memuat file inti, menjalankan router |
| `routes.php` | Daftar alamat, metode (GET/POST), controller, dan hak akses (`login`, `user`, `admin`) |
| `core/` | Koneksi database, router, fungsi bantu (`view`, `redirect`, `url`, `flash`) |
| `config/` | Pengaturan database dan daftar pilihan (golongan, rhesus, komponen) |
| `controllers/` | Alur kerja, nama fungsi `{controller}_{aksi}` |
| `models/` | Semua query database, satu file per topik |
| `views/` | Tampilan per fitur; `layouts/` berisi kerangka `auth` dan `panel` |
| `assets/` | CSS, JavaScript, dan logo |
| `database/` | File SQL |
| `uploads/` | Foto profil |

Folder `controllers`, `models`, `core`, `config`, `views`, dan `database` dilindungi `.htaccess`.

### Tabel database
`users`, `unit_penyedia`, `stok_darah`, `stok_riwayat`, `permintaan_darah`, `jadwal_donor`, `pendaftaran_donor`.

## Keamanan
- Semua query dengan input pengguna memakai prepared statement.
- Password disimpan dengan `password_hash`; session diganti saat login.
- Hak akses dicek di router, bukan hanya disembunyikan di menu.
- Validasi input dilakukan di sisi server dan di sisi klien.
- Upload foto dibatasi JPG/PNG, maksimal 2 MB, dan isinya dicek sebagai gambar.
