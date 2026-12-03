<?php
// Kerangka halaman setelah login: menu samping di kiri, bilah atas dan isi halaman di kanan.
// Menu berbeda untuk pengguna dan admin. Menu baru cukup ditambahkan di daftar di bawah.
$flash = flash_ambil();
if (!isset($judul)) {
    $judul = 'DonorKu';
}
if (!isset($halaman)) {
    $halaman = '';
}
if (!isset($breadcrumb)) {
    $breadcrumb = '';
}

$adalahAdmin = ($_SESSION['role'] == 'admin');
$beranda = $adalahAdmin ? url('admin/stok') : url('home');

// Foto profil untuk bilah atas (kalau belum ada, tampilkan huruf pertama nama)
$fotoTopbar = '';
if (!empty($_SESSION['foto']) && file_exists(FOLDER_UPLOAD . basename($_SESSION['foto']))) {
    $fotoTopbar = FOLDER_UPLOAD . basename($_SESSION['foto']);
}
$inisialTopbar = strtoupper(substr($_SESSION['nama'], 0, 1));

// Setiap menu: kunci halaman, nama, alamat
if ($adalahAdmin) {
    $labelRuang = 'RUANG ADMIN';
    $menu = array(
        array('stok', 'Kelola stok darah', 'admin/stok'),
        array('permintaan', 'Permintaan darah', 'admin/permintaan'),
        array('riwayat', 'Riwayat perubahan', 'admin/riwayat')
    );
    $judulBantuan = 'Kelola dengan teliti';
    $teksBantuan = 'Perbarui stok sesuai data terbaru dari unit penyedia.';
} else {
    $labelRuang = 'RUANG PENGGUNA';
    $menu = array(
        array('dashboard', 'Dashboard', 'home'),
        array('permintaan', 'Permintaan saya', 'permintaan'),
        array('buat', 'Buat permintaan', 'permintaan/buat'),
        array('donor', 'Donor darah', 'donor')
    );
    $judulBantuan = 'Butuh bantuan?';
    $teksBantuan = 'Konfirmasikan stok ke unit donor sebelum berkunjung.';
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo e($judul); ?></title>
    <link rel="stylesheet" type="text/css" href="assets/css/style.css" />
    <script type="text/javascript" src="assets/js/script.js"></script>
    <?php if (isset($skrip)): ?><script type="text/javascript" src="assets/js/<?php echo e($skrip); ?>"></script><?php endif; ?>
</head>
<body>

<?php if ($flash): ?>
<div class="toast toast-<?php echo e($flash['jenis']); ?>"><?php echo e($flash['pesan']); ?></div>
<?php endif; ?>

<div class="app">
    <div class="side">
        <div class="side-atas">
            <a href="<?php echo $beranda; ?>" class="side-brand">DonorKu</a>
            <div class="side-label"><?php echo $labelRuang; ?></div>
            <div class="side-menu">
                <?php foreach ($menu as $m): ?>
                    <a href="<?php echo url($m[2]); ?>" class="<?php if ($halaman == $m[0]) echo 'aktif'; ?>"><?php echo e($m[1]); ?></a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="side-bawah">
            <div class="side-bantuan">
                <strong><?php echo e($judulBantuan); ?></strong>
                <p><?php echo e($teksBantuan); ?></p>
                <a href="#" class="tautan-merah" onclick="return tampilPanduan();">Lihat panduan ↗</a>
            </div>
            <div class="side-menu side-menu-kecil">
                <a href="<?php echo url('profil'); ?>" class="<?php if ($halaman == 'profil') echo 'aktif'; ?>">Pengaturan akun</a>
                <a href="<?php echo url('logout'); ?>" data-konfirm="Yakin ingin keluar dari akun ini?" data-judul="Keluar" data-tombol="Ya, keluar">Keluar</a>
            </div>
        </div>
    </div>

    <div class="utama">
        <div class="topbar">
            <div class="breadcrumb">DonorKu / <?php echo e($breadcrumb); ?></div>
            <div class="akun-menu">
                <button type="button" class="akun-tombol" onclick="bukaMenuAkun();">
                    <?php if ($fotoTopbar != ''): ?>
                        <img src="<?php echo e($fotoTopbar); ?>" alt="Foto profil" class="avatar-kecil" width="24" height="24" style="width:24px;height:24px;max-width:24px;border-radius:50%;object-fit:cover;" />
                    <?php else: ?>
                        <span class="avatar-kecil avatar-inisial"><?php echo e($inisialTopbar); ?></span>
                    <?php endif; ?>
                    <?php echo $adalahAdmin ? 'Admin' : 'Akun saya'; ?><span class="panah"></span>
                </button>
                <div class="akun-isi" id="akunIsi">
                    <div class="akun-nama"><?php echo e($_SESSION['nama']); ?></div>
                    <a href="<?php echo url('profil'); ?>">Profil saya</a>
                    <a href="<?php echo url('logout'); ?>" data-konfirm="Yakin ingin keluar dari akun ini?" data-judul="Keluar" data-tombol="Ya, keluar">Keluar</a>
                </div>
            </div>
        </div>

        <div class="isi">
            <?php echo $isi; ?>
        </div>
    </div>
</div>

</body>
</html>
