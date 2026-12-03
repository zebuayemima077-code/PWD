-- Database DonorKu (Sistem Informasi Donor Darah)
-- Cara pakai: buka phpMyAdmin, lalu Import file ini.

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS db_donorku CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_donorku;

DROP TABLE IF EXISTS pendaftaran_donor;
DROP TABLE IF EXISTS jadwal_donor;
DROP TABLE IF EXISTS stok_riwayat;
DROP TABLE IF EXISTS permintaan_darah;
DROP TABLE IF EXISTS stok_darah;
DROP TABLE IF EXISTS unit_penyedia;
DROP TABLE IF EXISTS users;

-- Akun pengguna dan admin
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    no_hp VARCHAR(20) NOT NULL DEFAULT '',
    tanggal_lahir DATE NULL,
    golongan_darah ENUM('A','B','AB','O') NULL,
    rhesus ENUM('+','-') NULL,
    berat_badan DECIMAL(5,1) NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    foto_profil VARCHAR(100) NOT NULL DEFAULT '',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Unit penyedia darah (PMI dan rumah sakit)
CREATE TABLE unit_penyedia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    alamat VARCHAR(150) NOT NULL,
    kota VARCHAR(50) NOT NULL,
    aktif TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- Stok darah: satu baris untuk setiap kombinasi unit, golongan, rhesus, dan komponen
CREATE TABLE stok_darah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    unit_id INT NOT NULL,
    golongan ENUM('A','B','AB','O') NOT NULL,
    rhesus ENUM('+','-') NOT NULL,
    komponen VARCHAR(30) NOT NULL,
    jumlah INT NOT NULL DEFAULT 0,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_stok (unit_id, golongan, rhesus, komponen),
    FOREIGN KEY (unit_id) REFERENCES unit_penyedia(id)
) ENGINE=InnoDB;

-- Catatan setiap perubahan stok oleh admin (disimpan sebagai salinan teks supaya tetap terbaca walau data dihapus)
CREATE TABLE stok_riwayat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_stok VARCHAR(20) NOT NULL,
    unit_nama VARCHAR(100) NOT NULL,
    golongan_label VARCHAR(10) NOT NULL,
    komponen VARCHAR(30) NOT NULL,
    aksi ENUM('Tambah','Edit','Hapus') NOT NULL,
    jumlah_lama INT NULL,
    jumlah_baru INT NULL,
    admin_nama VARCHAR(100) NOT NULL,
    waktu TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Permintaan darah dari pengguna
CREATE TABLE permintaan_darah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    unit_id INT NOT NULL,
    nama_pasien VARCHAR(100) NOT NULL,
    golongan ENUM('A','B','AB','O') NOT NULL,
    rhesus ENUM('+','-') NOT NULL,
    komponen VARCHAR(30) NOT NULL,
    jumlah INT NOT NULL,
    tanggal_butuh DATE NOT NULL,
    kontak VARCHAR(20) NOT NULL,
    catatan TEXT NULL,
    status ENUM('Menunggu','Diproses','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (unit_id) REFERENCES unit_penyedia(id)
) ENGINE=InnoDB;

-- Jadwal dan lokasi donor darah. Kolom sesi berisi pilihan jam dipisah tanda |
CREATE TABLE jadwal_donor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lokasi VARCHAR(100) NOT NULL,
    alamat VARCHAR(150) NOT NULL,
    kota VARCHAR(50) NOT NULL,
    tanggal DATE NOT NULL,
    jenis ENUM('Unit donor darah','Kegiatan donor') NOT NULL,
    sesi VARCHAR(150) NOT NULL,
    kuota INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE pendaftaran_donor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    jadwal_id INT NOT NULL,
    sesi VARCHAR(30) NOT NULL,
    status ENUM('Terdaftar','Selesai','Dibatalkan') NOT NULL DEFAULT 'Terdaftar',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (jadwal_id) REFERENCES jadwal_donor(id)
) ENGINE=InnoDB;

-- ===== Data contoh =====
-- Admin: admin@donorku.com / admin123   |   Pengguna: andi.pratama@gmail.com / user123
INSERT INTO users (nama_lengkap, email, password, no_hp, tanggal_lahir, golongan_darah, rhesus, berat_badan, role) VALUES
('Admin DonorKu', 'admin@donorku.com', '$2y$10$v6LaCcht4FEsFfPgEpE8c.5ggRCDWk0qvyp3b/VNwkw5izHLpyDcm', '081200000000', '1990-01-01', 'O', '+', 65.0, 'admin'),
('Andi Pratama', 'andi.pratama@gmail.com', '$2y$10$yLBw4eVJjn5z0qFcx3rsyu6i0BfHNiOtB3oSYUKEhUWmJfc82zi7a', '081234567890', '1999-05-12', 'A', '+', 62.0, 'user');

INSERT INTO unit_penyedia (nama, alamat, kota) VALUES
('PMI Jakarta Pusat', 'Kramat Raya, Jakarta Pusat', 'Jakarta'),
('PMI Jakarta Selatan', 'Fatmawati, Jakarta Selatan', 'Jakarta'),
('RS Harapan Bunda', 'Pasar Rebo, Jakarta Timur', 'Jakarta'),
('RS Bina Sehat', 'Kebon Jeruk, Jakarta Barat', 'Jakarta'),
('PMI Kota Bandung', 'Jl. Aceh, Bandung', 'Bandung'),
('RS Cahaya Priangan', 'Dago, Bandung', 'Bandung'),
('PMI Kota Surabaya', 'Embong Ploso, Surabaya', 'Surabaya'),
('RS Mitra Sehat Surabaya', 'Gubeng, Surabaya', 'Surabaya'),
('PMI Kota Yogyakarta', 'Jl. Tegalrejo, Yogyakarta', 'Yogyakarta'),
('RS Harapan Sentosa', 'Depok, Sleman', 'Yogyakarta'),
('PMI Kota Semarang', 'Jl. Dr. Sutomo, Semarang', 'Semarang'),
('PMI Kota Medan', 'Jl. Perintis Kemerdekaan, Medan', 'Medan'),
('PMI Kota Makassar', 'Jl. Sultan Alauddin, Makassar', 'Makassar');

-- Urutan tiap unit: A+, A-, B+, B-, AB+, AB-, O+, O- (komponen PRC)
INSERT INTO stok_darah (unit_id, golongan, rhesus, komponen, jumlah) VALUES
(1, 'A', '+', 'PRC', 64), (1, 'A', '-', 'PRC', 4), (1, 'B', '+', 'PRC', 52), (1, 'B', '-', 'PRC', 3),
(1, 'AB', '+', 'PRC', 24), (1, 'AB', '-', 'PRC', 2), (1, 'O', '+', 'PRC', 82), (1, 'O', '-', 'PRC', 5),
(2, 'A', '+', 'PRC', 42), (2, 'A', '-', 'PRC', 3), (2, 'B', '+', 'PRC', 36), (2, 'B', '-', 'PRC', 2),
(2, 'AB', '+', 'PRC', 16), (2, 'AB', '-', 'PRC', 1), (2, 'O', '+', 'PRC', 61), (2, 'O', '-', 'PRC', 4),
(3, 'A', '+', 'PRC', 18), (3, 'A', '-', 'PRC', 1), (3, 'B', '+', 'PRC', 14), (3, 'B', '-', 'PRC', 0),
(3, 'AB', '+', 'PRC', 10), (3, 'AB', '-', 'PRC', 0), (3, 'O', '+', 'PRC', 22), (3, 'O', '-', 'PRC', 2),
(4, 'A', '+', 'PRC', 30), (4, 'A', '-', 'PRC', 2), (4, 'B', '+', 'PRC', 26), (4, 'B', '-', 'PRC', 1),
(4, 'AB', '+', 'PRC', 12), (4, 'AB', '-', 'PRC', 1), (4, 'O', '+', 'PRC', 49), (4, 'O', '-', 'PRC', 3);

-- Stok untuk unit di kota lain (id 5 ke atas): jumlah dasar per golongan ditambah variasi kecil per unit
INSERT INTO stok_darah (unit_id, golongan, rhesus, komponen, jumlah)
SELECT u.id, g.golongan, g.rhesus, 'PRC', GREATEST(0, g.dasar + ((u.id * 7 + g.urut * 5) % 9) - 4)
FROM unit_penyedia u
JOIN (
    SELECT 1 AS urut, 'A' AS golongan, '+' AS rhesus, 40 AS dasar UNION ALL
    SELECT 2, 'A', '-', 4 UNION ALL
    SELECT 3, 'B', '+', 35 UNION ALL
    SELECT 4, 'B', '-', 3 UNION ALL
    SELECT 5, 'AB', '+', 12 UNION ALL
    SELECT 6, 'AB', '-', 2 UNION ALL
    SELECT 7, 'O', '+', 55 UNION ALL
    SELECT 8, 'O', '-', 5
) g
WHERE u.id > 4;

INSERT INTO permintaan_darah (user_id, unit_id, nama_pasien, golongan, rhesus, komponen, jumlah, tanggal_butuh, kontak, catatan, status, created_at) VALUES
(2, 3, 'Siti Rahma', 'O', '+', 'PRC', 2, '2026-11-04', '081234567890', '', 'Dibatalkan', '2026-11-03 09:00:00'),
(2, 4, 'Budi Santoso', 'A', '+', 'Trombosit', 1, '2026-11-11', '081234567890', '', 'Selesai', '2026-11-10 10:30:00'),
(2, 4, 'Budi Santoso', 'B', '+', 'PRC', 2, '2026-11-19', '081234567890', '', 'Selesai', '2026-11-18 08:15:00'),
(2, 4, 'Dewi Lestari', 'O', '+', 'PRC', 3, '2026-11-26', '081234567890', 'Operasi pagi hari', 'Diproses', '2026-11-25 13:40:00'),
(2, 3, 'Andi Wijaya', 'A', '+', 'PRC', 2, '2026-11-27', '081234567890', '', 'Menunggu', '2026-11-26 07:20:00');

INSERT INTO jadwal_donor (nama_lokasi, alamat, kota, tanggal, jenis, sesi, kuota) VALUES
('PMI Jakarta Pusat', 'Kramat Raya, Jakarta Pusat', 'Jakarta', '2026-11-27', 'Unit donor darah', '08.00–10.00|10.00–12.00', 24),
('PMI Jakarta Selatan', 'Fatmawati, Jakarta Selatan', 'Jakarta', '2026-11-28', 'Unit donor darah', '09.00–11.00|13.00–15.00', 18),
('Donor Bersama Komunitas', 'Balai warga, Jakarta Timur', 'Jakarta', '2026-11-29', 'Kegiatan donor', '09.00–11.00|11.00–13.00', 32),
('PMI Kota Bandung', 'Jl. Aceh, Bandung', 'Bandung', '2026-11-27', 'Unit donor darah', '08.00–10.00|10.00–12.00', 20),
('Donor Kampus Dago', 'Aula kampus, Bandung', 'Bandung', '2026-11-30', 'Kegiatan donor', '09.00–11.00|13.00–15.00', 40),
('PMI Kota Surabaya', 'Embong Ploso, Surabaya', 'Surabaya', '2026-11-28', 'Unit donor darah', '08.00–10.00|10.00–12.00', 26),
('PMI Kota Yogyakarta', 'Jl. Tegalrejo, Yogyakarta', 'Yogyakarta', '2026-11-29', 'Unit donor darah', '09.00–11.00|13.00–15.00', 22),
('Donor Bersama Mahasiswa', 'Balai desa, Sleman', 'Yogyakarta', '2026-12-02', 'Kegiatan donor', '09.00–11.00|11.00–13.00', 30),
('PMI Kota Semarang', 'Jl. Dr. Sutomo, Semarang', 'Semarang', '2026-11-28', 'Unit donor darah', '08.00–10.00|10.00–12.00', 18),
('PMI Kota Medan', 'Jl. Perintis Kemerdekaan, Medan', 'Medan', '2026-11-30', 'Unit donor darah', '09.00–11.00|13.00–15.00', 24),
('PMI Kota Makassar', 'Jl. Sultan Alauddin, Makassar', 'Makassar', '2026-12-01', 'Unit donor darah', '08.00–10.00|10.00–12.00', 20);
