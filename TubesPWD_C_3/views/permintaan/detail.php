<?php
// Detail satu permintaan darah. Data: $permintaan
$info = info_status_permintaan($permintaan['status']);
?>
<div class="judul-halaman">
    <div>
        <div class="kecil muted"><a href="<?php echo url('permintaan'); ?>" class="tautan-merah">← Permintaan saya</a></div>
        <h1>Permintaan <?php echo e(nomor_permintaan($permintaan)); ?></h1>
        <p class="sub">Diajukan <?php echo e(tanggal_jam($permintaan['created_at'])); ?> WIB</p>
    </div>
    <span class="badge badge-besar <?php echo $info['kelas']; ?>"><?php echo e($permintaan['status']); ?></span>
</div>

<div class="dua-kolom">
    <div class="kartu kartu-besar">
        <h2>Rincian kebutuhan</h2>
        <hr class="garis" />
        <dl class="rincian">
            <dt>Nama pasien</dt><dd><?php echo e($permintaan['nama_pasien']); ?></dd>
            <dt>Rumah sakit tujuan</dt><dd><?php echo e($permintaan['unit_nama']); ?><br /><span class="kecil muted"><?php echo e($permintaan['unit_alamat']); ?></span></dd>
            <dt>Golongan darah</dt><dd class="merah sel-tebal"><?php echo e(label_golongan($permintaan['golongan'], $permintaan['rhesus'])); ?></dd>
            <dt>Komponen</dt><dd><?php echo e($permintaan['komponen']); ?></dd>
            <dt>Jumlah</dt><dd><?php echo (int)$permintaan['jumlah']; ?> kantong</dd>
            <dt>Tanggal dibutuhkan</dt><dd><?php echo e(tanggal_panjang($permintaan['tanggal_butuh'])); ?></dd>
            <dt>Kontak penanggung jawab</dt><dd><?php echo e($permintaan['kontak']); ?></dd>
            <dt>Catatan</dt><dd><?php echo $permintaan['catatan'] != '' ? nl2br(e($permintaan['catatan'])) : '-'; ?></dd>
        </dl>
    </div>

    <div class="samping">
        <div class="kartu-pink">
            <h3>Status: <?php echo e($permintaan['status']); ?></h3>
            <p><?php echo e($info['catatan']); ?>.</p>
            <?php if ($permintaan['status'] == 'Menunggu'): ?>
            <form method="post" action="<?php echo url('permintaan/batal'); ?>" style="margin-top:18px;">
                <input type="hidden" name="id" value="<?php echo (int)$permintaan['id']; ?>" />
                <button type="submit" class="tombol-garis tombol-bahaya" data-konfirm="Batalkan permintaan ini? Tindakan ini tidak dapat diurungkan." data-judul="Batalkan permintaan" data-tombol="Ya, batalkan">Batalkan permintaan</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>
