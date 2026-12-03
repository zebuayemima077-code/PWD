<?php
// Daftar permintaan darah milik pengguna. Data: $tab, $filter, $hitung, $daftar
$tabTampil = array('Semua' => 'Semua', 'Aktif' => 'Aktif', 'Selesai' => 'Selesai', 'Dibatalkan' => 'Dibatalkan');
?>
<div class="judul-halaman">
    <div>
        <h1>Permintaan saya</h1>
        <p class="sub">Pantau perkembangan dan riwayat permintaan darahmu di satu tempat.</p>
    </div>
    <a href="<?php echo url('permintaan/buat'); ?>" class="tombol-merah">+ Buat permintaan</a>
</div>

<div class="grid-3">
    <div class="kartu kartu-stat">
        <div class="stat-label">Permintaan aktif</div>
        <div class="stat-isi"><span class="stat-angka merah"><?php echo $hitung['Aktif']; ?></span><span class="stat-ket"><?php echo $hitung['Menunggu']; ?> menunggu • <?php echo $hitung['Diproses']; ?> di proses</span></div>
    </div>
    <div class="kartu kartu-stat">
        <div class="stat-label">Selesai</div>
        <div class="stat-isi"><span class="stat-angka"><?php echo $hitung['Selesai']; ?></span><span class="stat-ket">Kebutuhan telah terpenuhi</span></div>
    </div>
    <div class="kartu kartu-stat">
        <div class="stat-label">Dibatalkan</div>
        <div class="stat-isi"><span class="stat-angka"><?php echo $hitung['Dibatalkan']; ?></span><span class="stat-ket">Permintaan tidak dilanjutkan</span></div>
    </div>
</div>

<div class="kartu kartu-besar">
    <div class="baris-judul" style="margin-top:0;">
        <h2>Daftar permintaan darah</h2>
        <span class="kecil muted"><?php echo $hitung['Semua']; ?> permintaan</span>
    </div>

    <div class="tab-pil">
        <?php foreach ($tabTampil as $kunci => $teks): ?>
            <a href="<?php echo url('permintaan', array('tab' => $kunci)); ?>" class="<?php if ($tab == $kunci) echo 'aktif'; ?>"><?php echo $teks; ?> (<?php echo $hitung[$kunci]; ?>)</a>
        <?php endforeach; ?>
    </div>

    <form method="get" action="index.php" class="baris-filter">
        <input type="hidden" name="r" value="permintaan" />
        <input type="hidden" name="tab" value="<?php echo e($tab); ?>" />
        <input type="text" name="cari" value="<?php echo e($filter['cari']); ?>" placeholder="Cari nomor permintaan atau rumah sakit..." class="filter-cari" />
        <select name="status" onchange="this.form.submit();">
            <option value="">Semua status</option>
            <?php foreach (array('Menunggu', 'Diproses', 'Selesai', 'Dibatalkan') as $s): ?>
                <option value="<?php echo $s; ?>" <?php if ($filter['status'] == $s) echo 'selected="selected"'; ?>><?php echo $s; ?></option>
            <?php endforeach; ?>
        </select>
        <select name="tanggal" onchange="this.form.submit();">
            <option value="">Semua tanggal</option>
            <option value="7" <?php if ($filter['tanggal'] == '7') echo 'selected="selected"'; ?>>7 hari terakhir</option>
            <option value="30" <?php if ($filter['tanggal'] == '30') echo 'selected="selected"'; ?>>30 hari terakhir</option>
        </select>
    </form>

    <div class="tabel-bungkus">
        <table class="tabel">
            <tr>
                <th>No. permintaan</th>
                <th>Golongan</th>
                <th>Kebutuhan</th>
                <th>Rumah sakit tujuan</th>
                <th>Dibutuhkan</th>
                <th>Status</th>
                <th></th>
            </tr>
            <?php foreach ($daftar as $p): ?>
            <?php $info = info_status_permintaan($p['status']); ?>
            <tr>
                <td>
                    <div class="sel-tebal"><?php echo e(nomor_permintaan($p)); ?></div>
                    <div class="kecil muted">Diajukan <?php echo e(tanggal($p['created_at'])); ?></div>
                </td>
                <td class="sel-tebal merah"><?php echo e(label_golongan($p['golongan'], $p['rhesus'])); ?></td>
                <td>
                    <div class="sel-tebal"><?php echo e($p['komponen']); ?></div>
                    <div class="kecil muted"><?php echo (int)$p['jumlah']; ?> kantong</div>
                </td>
                <td>
                    <div class="sel-tebal"><?php echo e($p['unit_nama']); ?></div>
                    <div class="kecil muted"><?php echo e($p['unit_alamat']); ?></div>
                </td>
                <td><?php echo e(tanggal($p['tanggal_butuh'])); ?></td>
                <td>
                    <span class="badge <?php echo $info['kelas']; ?>"><?php echo e($p['status']); ?></span>
                    <div class="kecil muted"><?php echo e($info['catatan']); ?></div>
                </td>
                <td class="kanan"><a href="<?php echo url('permintaan/detail', array('id' => $p['id'])); ?>" class="tautan-merah">Lihat detail →</a></td>
            </tr>
            <?php endforeach; ?>
            <?php if (count($daftar) == 0): ?>
            <tr><td colspan="7" class="kosong">Belum ada permintaan yang cocok. <a href="<?php echo url('permintaan/buat'); ?>" class="tautan-merah">Buat permintaan</a></td></tr>
            <?php endif; ?>
        </table>
    </div>
    <div class="tabel-kaki kecil muted">Menampilkan <?php echo count($daftar); ?> dari <?php echo $hitung['Semua']; ?> permintaan</div>
</div>

<p class="catatan-kaki">Permintaan bukan jaminan ketersediaan darah. Tunggu konfirmasi unit penyedia sebelum berangkat.</p>
