<?php
// Semua permintaan darah (admin). Data: $tab, $filter, $hitung, $daftar
$tabTampil = array('Semua', 'Aktif', 'Selesai', 'Dibatalkan');
?>
<div class="judul-halaman">
    <div>
        <h1>Permintaan darah</h1>
        <p class="sub">Tinjau permintaan dari pengguna dan perbarui statusnya.</p>
    </div>
</div>

<div class="grid-4">
    <div class="kartu kartu-stat"><div class="stat-label">Menunggu</div><div class="stat-isi"><span class="stat-angka merah"><?php echo $hitung['Menunggu']; ?></span><span class="stat-ket">perlu konfirmasi</span></div></div>
    <div class="kartu kartu-stat"><div class="stat-label">Diproses</div><div class="stat-isi"><span class="stat-angka"><?php echo $hitung['Diproses']; ?></span><span class="stat-ket">dalam pengecekan</span></div></div>
    <div class="kartu kartu-stat"><div class="stat-label">Selesai</div><div class="stat-isi"><span class="stat-angka"><?php echo $hitung['Selesai']; ?></span><span class="stat-ket">terpenuhi</span></div></div>
    <div class="kartu kartu-stat"><div class="stat-label">Dibatalkan</div><div class="stat-isi"><span class="stat-angka"><?php echo $hitung['Dibatalkan']; ?></span><span class="stat-ket">tidak dilanjutkan</span></div></div>
</div>

<div class="kartu kartu-besar">
    <div class="baris-judul" style="margin-top:0;">
        <h2>Daftar permintaan darah</h2>
        <span class="kecil muted"><?php echo $hitung['Semua']; ?> permintaan</span>
    </div>

    <div class="tab-pil">
        <?php foreach ($tabTampil as $t): ?>
            <a href="<?php echo url('admin/permintaan', array('tab' => $t)); ?>" class="<?php if ($tab == $t) echo 'aktif'; ?>"><?php echo $t; ?> (<?php echo $hitung[$t]; ?>)</a>
        <?php endforeach; ?>
    </div>

    <form method="get" action="index.php" class="baris-filter">
        <input type="hidden" name="r" value="admin/permintaan" />
        <input type="hidden" name="tab" value="<?php echo e($tab); ?>" />
        <input type="text" name="cari" value="<?php echo e($filter['cari']); ?>" placeholder="Cari nomor, pasien, atau rumah sakit..." class="filter-cari" />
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
                <th>Pemohon / pasien</th>
                <th>Golongan</th>
                <th>Kebutuhan</th>
                <th>Rumah sakit tujuan</th>
                <th>Dibutuhkan</th>
                <th>Status</th>
            </tr>
            <?php foreach ($daftar as $p): ?>
            <?php $info = info_status_permintaan($p['status']); ?>
            <tr>
                <td>
                    <div class="sel-tebal"><?php echo e(nomor_permintaan($p)); ?></div>
                    <div class="kecil muted">Diajukan <?php echo e(tanggal($p['created_at'])); ?></div>
                </td>
                <td>
                    <div class="sel-tebal"><?php echo e($p['pemohon']); ?></div>
                    <div class="kecil muted">Pasien: <?php echo e($p['nama_pasien']); ?> • <?php echo e($p['kontak']); ?></div>
                </td>
                <td class="sel-tebal merah"><?php echo e(label_golongan($p['golongan'], $p['rhesus'])); ?></td>
                <td><div class="sel-tebal"><?php echo e($p['komponen']); ?></div><div class="kecil muted"><?php echo (int)$p['jumlah']; ?> kantong</div></td>
                <td><div class="sel-tebal"><?php echo e($p['unit_nama']); ?></div><div class="kecil muted"><?php echo e($p['unit_alamat']); ?></div></td>
                <td><?php echo e(tanggal($p['tanggal_butuh'])); ?></td>
                <td>
                    <form method="post" action="<?php echo url('admin/permintaan/status'); ?>" class="form-status">
                        <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>" />
                        <input type="hidden" name="tab" value="<?php echo e($tab); ?>" />
                        <select name="status" class="pilih-status <?php echo $info['kelas']; ?>" onchange="this.form.submit();">
                            <?php foreach (array('Menunggu', 'Diproses', 'Selesai', 'Dibatalkan') as $s): ?>
                                <option value="<?php echo $s; ?>" <?php if ($p['status'] == $s) echo 'selected="selected"'; ?>><?php echo $s; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (count($daftar) == 0): ?>
            <tr><td colspan="7" class="kosong">Belum ada permintaan yang cocok.</td></tr>
            <?php endif; ?>
        </table>
    </div>
    <div class="tabel-kaki kecil muted">Menampilkan <?php echo count($daftar); ?> permintaan</div>
</div>
