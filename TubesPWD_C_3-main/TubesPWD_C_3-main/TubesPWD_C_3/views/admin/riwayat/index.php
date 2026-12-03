<?php
// Riwayat perubahan stok (admin). Data: $daftar, $jumlahData, $halamanAktif, $jumlahHalaman, $perHalaman
$awal = ($halamanAktif - 1) * $perHalaman + 1;
$akhir = $awal + count($daftar) - 1;
?>
<div class="judul-halaman">
    <div>
        <h1>Riwayat perubahan</h1>
        <p class="sub">Catatan setiap penambahan, perubahan, dan penghapusan data stok darah.</p>
    </div>
</div>

<div class="kartu kartu-besar">
    <div class="tabel-bungkus">
        <table class="tabel">
            <tr>
                <th>Waktu</th>
                <th>ID stok</th>
                <th>Unit penyedia</th>
                <th>Golongan</th>
                <th>Komponen</th>
                <th>Aksi</th>
                <th>Perubahan stok</th>
                <th>Oleh</th>
            </tr>
            <?php foreach ($daftar as $r): ?>
            <tr>
                <td class="kecil muted"><?php echo e(tanggal_jam($r['waktu'])); ?></td>
                <td class="muted"><?php echo e($r['kode_stok']); ?></td>
                <td class="sel-tebal"><?php echo e($r['unit_nama']); ?></td>
                <td class="sel-tebal merah"><?php echo e($r['golongan_label']); ?></td>
                <td><?php echo e($r['komponen']); ?></td>
                <td><span class="badge <?php echo $r['aksi'] == 'Hapus' ? 'badge-merah' : ($r['aksi'] == 'Tambah' ? 'badge-hijau' : 'badge-kuning'); ?>"><?php echo e($r['aksi']); ?></span></td>
                <td>
                    <?php if ($r['aksi'] == 'Tambah'): ?>
                        <span class="sel-tebal">+<?php echo (int)$r['jumlah_baru']; ?></span> kantong
                    <?php elseif ($r['aksi'] == 'Edit'): ?>
                        <?php echo (int)$r['jumlah_lama']; ?> → <span class="sel-tebal"><?php echo (int)$r['jumlah_baru']; ?></span> kantong
                    <?php else: ?>
                        <span class="muted">dihapus (sebelumnya <?php echo (int)$r['jumlah_lama']; ?> kantong)</span>
                    <?php endif; ?>
                </td>
                <td><?php echo e($r['admin_nama']); ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (count($daftar) == 0): ?>
            <tr><td colspan="8" class="kosong">Belum ada perubahan stok yang tercatat.</td></tr>
            <?php endif; ?>
        </table>
    </div>

    <div class="tabel-kaki-baris">
        <span class="kecil muted"><?php if ($jumlahData > 0): ?>Menampilkan <?php echo $awal; ?>-<?php echo $akhir; ?> dari <?php echo $jumlahData; ?> catatan<?php else: ?>Tidak ada data<?php endif; ?></span>
        <?php
            $rutePage = 'admin/riwayat';
            $paramPage = array();
            require 'views/partials/halaman.php';
        ?>
    </div>
</div>
