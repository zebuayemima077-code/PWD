<?php
// Tombol halaman (Sebelumnya, 1 2 3 ..., Berikutnya).
// Data: $halamanAktif, $jumlahHalaman, $rutePage (contoh 'admin/stok'), $paramPage (filter yang dipertahankan)
if ($jumlahHalaman > 1):
    $paramPage['hal'] = '';
?>
<div class="paging">
    <?php if ($halamanAktif > 1): ?>
        <a href="<?php echo url($rutePage, array_merge($paramPage, array('hal' => $halamanAktif - 1))); ?>" class="paging-tombol">Sebelumnya</a>
    <?php else: ?>
        <span class="paging-tombol mati">Sebelumnya</span>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $jumlahHalaman; $i++): ?>
        <a href="<?php echo url($rutePage, array_merge($paramPage, array('hal' => $i))); ?>" class="paging-angka <?php if ($i == $halamanAktif) echo 'aktif'; ?>"><?php echo $i; ?></a>
    <?php endfor; ?>

    <?php if ($halamanAktif < $jumlahHalaman): ?>
        <a href="<?php echo url($rutePage, array_merge($paramPage, array('hal' => $halamanAktif + 1))); ?>" class="paging-tombol">Berikutnya</a>
    <?php else: ?>
        <span class="paging-tombol mati">Berikutnya</span>
    <?php endif; ?>
</div>
<?php endif; ?>
