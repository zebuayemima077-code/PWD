<?php
// Dashboard pengguna. Data: $filter, $daftarKota, $totalStok, $jumlahUnit, $permintaanAktif, $ringkasan, $stokUnit
global $daftarGolongan, $daftarKomponen;

// Delapan golongan darah: A+, A-, B+, ...
$semuaGolongan = array();
foreach ($daftarGolongan as $g) {
    $semuaGolongan[] = array($g, '+');
    $semuaGolongan[] = array($g, '-');
}

// Kalau pengguna memilih satu golongan, hanya kolom itu yang tampil di tabel
$kolom = array();
foreach ($semuaGolongan as $gr) {
    $label = label_golongan($gr[0], $gr[1]);
    $kodeFilter = $gr[0] . $gr[1];
    if ($filter['golongan'] == '' || $filter['golongan'] == $kodeFilter) {
        $kolom[] = $label;
    }
}
$teksKomponen = $filter['komponen'] == '' ? 'Semua komponen' : $filter['komponen'];
?>
<div class="judul-halaman">
    <div>
        <h1>Dashboard</h1>
        <p class="sub">Cari stok darah yang kamu butuhkan, di lokasi terdekat.</p>
    </div>
    <a href="<?php echo url('permintaan/buat'); ?>" class="tombol-merah">+ Buat permintaan</a>
</div>

<div class="grid-3">
    <div class="kartu kartu-stat">
        <div class="stat-label">Total stok darah</div>
        <div class="stat-isi"><span class="stat-angka merah"><?php echo $totalStok; ?></span><span class="stat-ket">kantong tersedia</span></div>
    </div>
    <div class="kartu kartu-stat">
        <div class="stat-label">Lokasi penyedia</div>
        <div class="stat-isi"><span class="stat-angka"><?php echo $jumlahUnit; ?></span><span class="stat-ket"><?php echo $filter['kota'] == '' ? 'unit di semua wilayah' : 'unit di ' . e($filter['kota']); ?></span></div>
    </div>
    <div class="kartu kartu-stat">
        <div class="stat-label">Permintaan saya</div>
        <div class="stat-isi"><span class="stat-angka"><?php echo $permintaanAktif; ?></span><span class="stat-ket">permintaan aktif</span></div>
    </div>
</div>

<div class="baris-judul">
    <h2>Ringkasan golongan darah</h2>
    <span class="kecil muted"><?php echo e(nama_wilayah($filter['kota'])); ?> • <?php echo e($teksKomponen); ?></span>
</div>
<div class="grid-8">
    <?php foreach ($semuaGolongan as $gr): ?>
        <?php $label = label_golongan($gr[0], $gr[1]); ?>
        <div class="kartu kartu-gol">
            <div class="gol-label"><?php echo e($label); ?></div>
            <div class="gol-isi"><span class="gol-angka"><?php echo isset($ringkasan[$label]) ? $ringkasan[$label] : 0; ?></span><span class="gol-ket">kantong</span></div>
        </div>
    <?php endforeach; ?>
</div>

<div class="kartu kartu-besar">
    <h2>Lokasi &amp; ketersediaan stok</h2>
    <p class="sub">Pilih wilayah dan lokasi, lalu cek stok sesuai golongan dan rhesus.</p>

    <form method="get" action="index.php" class="baris-filter" id="formFilter">
        <input type="hidden" name="r" value="home" />
        <select name="kota" onchange="this.form.submit();">
            <option value="">Semua wilayah</option>
            <?php foreach ($daftarKota as $k): ?>
                <option value="<?php echo e($k); ?>" <?php if ($filter['kota'] == $k) echo 'selected="selected"'; ?>><?php echo e($k); ?></option>
            <?php endforeach; ?>
        </select>
        <select name="golongan" onchange="this.form.submit();">
            <option value="">Semua golongan</option>
            <?php foreach ($semuaGolongan as $gr): ?>
                <option value="<?php echo e($gr[0] . $gr[1]); ?>" <?php if ($filter['golongan'] == $gr[0] . $gr[1]) echo 'selected="selected"'; ?>><?php echo e(label_golongan($gr[0], $gr[1])); ?></option>
            <?php endforeach; ?>
        </select>
        <select name="komponen" onchange="this.form.submit();">
            <option value="">Semua komponen</option>
            <?php foreach ($daftarKomponen as $kode => $teks): ?>
                <option value="<?php echo e($kode); ?>" <?php if ($filter['komponen'] == $kode) echo 'selected="selected"'; ?>><?php echo e($kode); ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="cari" value="<?php echo e($filter['cari']); ?>" placeholder="Cari lokasi atau rumah sakit..." class="filter-cari" />
    </form>

    <div class="tabel-bungkus">
        <table class="tabel">
            <tr>
                <th>Lokasi penyedia</th>
                <?php foreach ($kolom as $k): ?><th class="tengah"><?php echo e($k); ?></th><?php endforeach; ?>
                <th class="tengah">Total</th>
                <th></th>
            </tr>
            <?php foreach ($stokUnit as $u): ?>
            <tr>
                <td>
                    <div class="sel-tebal"><?php echo e($u['nama']); ?></div>
                    <div class="kecil muted"><?php echo e($u['alamat']); ?></div>
                </td>
                <?php foreach ($kolom as $k): ?>
                    <?php $jumlah = isset($u['stok'][$k]) ? $u['stok'][$k] : 0; ?>
                    <td class="tengah <?php if ($jumlah == 0) echo 'muted'; elseif ($jumlah < BATAS_STOK_MENIPIS) echo 'merah'; ?>"><?php echo $jumlah; ?></td>
                <?php endforeach; ?>
                <td class="tengah sel-tebal"><?php echo $u['total']; ?></td>
                <td class="kanan"><a href="https://www.google.com/maps?q=<?php echo urlencode($u['nama'] . ' ' . $u['alamat']); ?>" target="_blank" class="tautan-merah">Lihat lokasi ↗</a></td>
            </tr>
            <?php endforeach; ?>
            <?php if (count($stokUnit) == 0): ?>
            <tr><td colspan="<?php echo count($kolom) + 3; ?>" class="kosong">Tidak ada lokasi yang cocok dengan filter.</td></tr>
            <?php endif; ?>
        </table>
    </div>
    <div class="kecil muted tabel-kaki">Menampilkan <?php echo count($stokUnit); ?> lokasi • <?php echo $filter['komponen'] == '' ? 'Semua komponen' : e($filter['komponen']); ?> dalam satuan kantong</div>
</div>

<p class="catatan-kaki">Data stok dapat berubah setiap saat. Konfirmasikan ketersediaan dan kunjungan donor langsung ke unit terkait.</p>
