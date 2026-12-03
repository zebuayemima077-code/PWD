<?php
// Donor darah: tab Lokasi & jadwal, Jadwal saya, Riwayat donor
// Data: $tab, $filter, $daftarKota, $jadwal, $terdaftar, $riwayat, $jumlahSaya
$tabDonor = array('lokasi' => 'Lokasi & jadwal', 'saya' => 'Jadwal saya', 'riwayat' => 'Riwayat donor');
?>
<div class="judul-halaman">
    <div>
        <h1>Donor darah</h1>
        <p class="sub">Langkah kecilmu bisa berarti besar. Temukan lokasi dan jadwal donor yang sesuai.</p>
    </div>
    <span class="lencana-info">Satu akun untuk meminta &amp; mendonorkan darah</span>
</div>

<?php if ($alasanTidakLayak != ''): ?>
<div class="peringatan-pink peringatan-donor">
    <strong>Kamu belum bisa mendaftar donor.</strong>
    <?php echo e($alasanTidakLayak); ?> Kamu tetap bisa mencari stok darah dan membuat permintaan darah.
</div>
<?php endif; ?>

<div class="tab-pil">
    <?php foreach ($tabDonor as $kunci => $teks): ?>
        <a href="<?php echo url('donor', array('tab' => $kunci)); ?>" class="<?php if ($tab == $kunci) echo 'aktif'; ?>"><?php echo e($teks); ?><?php if ($kunci == 'saya' && $jumlahSaya > 0) echo ' (' . $jumlahSaya . ')'; ?></a>
    <?php endforeach; ?>
</div>

<?php if ($tab == 'lokasi'): ?>
<form method="get" action="index.php" class="kartu baris-filter filter-donor">
    <input type="hidden" name="r" value="donor" />
    <input type="text" name="cari" value="<?php echo e($filter['cari']); ?>" placeholder="Cari nama lokasi atau kegiatan donor..." class="filter-cari" />
    <select name="kota" onchange="this.form.submit();">
        <option value="">Semua wilayah</option>
        <?php foreach ($daftarKota as $k): ?>
            <option value="<?php echo e($k); ?>" <?php if ($filter['kota'] == $k) echo 'selected="selected"'; ?>><?php echo e($k); ?></option>
        <?php endforeach; ?>
    </select>
    <select name="hari" onchange="this.form.submit();">
        <option value="">Semua jadwal mendatang</option>
        <option value="7" <?php if ($filter['hari'] == '7') echo 'selected="selected"'; ?>>7 hari ke depan</option>
        <option value="30" <?php if ($filter['hari'] == '30') echo 'selected="selected"'; ?>>30 hari ke depan</option>
    </select>
    <select name="jenis" onchange="this.form.submit();">
        <option value="">Semua jenis lokasi</option>
        <option value="Unit donor darah" <?php if ($filter['jenis'] == 'Unit donor darah') echo 'selected="selected"'; ?>>Unit donor darah</option>
        <option value="Kegiatan donor" <?php if ($filter['jenis'] == 'Kegiatan donor') echo 'selected="selected"'; ?>>Kegiatan donor</option>
    </select>
</form>

<div class="dua-kolom">
    <div>
        <div class="baris-judul" style="margin-top:0;">
            <h2>Jadwal donor tersedia</h2>
            <span class="kecil muted"><?php echo e(nama_wilayah($filter['kota'])); ?> • <?php echo count($jadwal); ?> lokasi • Urutan: tanggal terdekat</span>
        </div>

        <?php foreach ($jadwal as $j): ?>
        <?php $sesiPilihan = explode('|', $j['sesi']); ?>
        <div class="kartu jadwal">
            <div class="jadwal-tanggal"><span><?php echo e(bulan_singkat($j['tanggal'])); ?></span><strong><?php echo (int)date('j', strtotime($j['tanggal'])); ?></strong></div>
            <div class="jadwal-isi">
                <div class="jadwal-nama"><?php echo e($j['nama_lokasi']); ?></div>
                <div class="muted"><?php echo e($j['alamat']); ?></div>
                <div class="kecil"><?php echo e(tanggal_panjang($j['tanggal'])); ?> • <?php echo e($j['jenis']); ?></div>
                <div class="kecil muted" style="margin-top:12px;">Pilihan sesi (WIB)</div>
                <div class="kecil sel-tebal"><?php echo e(implode(' • ', $sesiPilihan)); ?></div>
            </div>
            <div class="jadwal-aksi">
                <?php if ($j['slot'] > 0): ?>
                    <span class="badge badge-hijau"><?php echo (int)$j['slot']; ?> slot tersedia</span>
                    <div class="kecil muted">Pendaftaran dibuka</div>
                    <?php if ($alasanTidakLayak != ''): ?>
                        <button type="button" class="tombol-merah" disabled="disabled" title="<?php echo e($alasanTidakLayak); ?>">Belum memenuhi syarat</button>
                    <?php else: ?>
                        <button type="button" class="tombol-merah" onclick='bukaDaftarDonor(<?php echo (int)$j['id']; ?>, <?php echo json_encode($j['nama_lokasi']); ?>, <?php echo json_encode($sesiPilihan); ?>);'>Daftar donor</button>
                    <?php endif; ?>
                <?php else: ?>
                    <span class="badge badge-abu">Slot penuh</span>
                    <div class="kecil muted">Pendaftaran ditutup</div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if (count($jadwal) == 0): ?>
        <div class="kartu kosong">Belum ada jadwal donor yang cocok dengan filter.</div>
        <?php endif; ?>
    </div>

    <div class="samping">
        <div class="kartu-pink">
            <h3>Pertama kali donor?</h3>
            <p>Mulai dari memilih lokasi. Petugas akan mendampingimu di lokasi donor.</p>
            <ol class="daftar-angka">
                <li><span>01</span>Pilih lokasi &amp; sesi<br /><small>Sesuaikan tanggal dan waktu kunjunganmu.</small></li>
                <li><span>02</span>Isi data &amp; skrining awal<br /><small>Lengkapi informasi dengan jujur dan benar.</small></li>
                <li><span>03</span>Datang untuk pemeriksaan<br /><small>Kelayakan donor ditentukan petugas medis.</small></li>
            </ol>
        </div>
        <div class="kartu kartu-kecil">
            <h3>Sebelum berangkat</h3>
            <ul class="daftar-titik">
                <li>Bawa identitas diri yang berlaku.</li>
                <li>Istirahat cukup, makan, dan minum air.</li>
                <li>Sampaikan kondisi kesehatan serta obat yang sedang dikonsumsi kepada petugas.</li>
            </ul>
            <p class="kecil merah">Pendaftaran tidak menjamin kelayakan donor. Pemeriksaan langsung tetap diperlukan.</p>
        </div>
    </div>
</div>

<?php elseif ($tab == 'saya'): ?>
<div class="kartu kartu-besar">
    <h2>Jadwal donor saya</h2>
    <div class="tabel-bungkus">
        <table class="tabel">
            <tr><th>Lokasi</th><th>Tanggal</th><th>Sesi (WIB)</th><th>Jenis</th><th></th></tr>
            <?php foreach ($terdaftar as $d): ?>
            <tr>
                <td><div class="sel-tebal"><?php echo e($d['nama_lokasi']); ?></div><div class="kecil muted"><?php echo e($d['alamat']); ?></div></td>
                <td><?php echo e(tanggal_panjang($d['tanggal'])); ?></td>
                <td><?php echo e($d['sesi']); ?></td>
                <td><?php echo e($d['jenis']); ?></td>
                <td class="kanan">
                    <form method="post" action="<?php echo url('donor/batal'); ?>">
                        <input type="hidden" name="id" value="<?php echo (int)$d['id']; ?>" />
                        <button type="submit" class="tombol-teks-merah" data-konfirm="Batalkan pendaftaran donor ini?" data-judul="Batalkan pendaftaran" data-tombol="Ya, batalkan">Batalkan</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (count($terdaftar) == 0): ?>
            <tr><td colspan="5" class="kosong">Kamu belum mendaftar donor. <a href="<?php echo url('donor'); ?>" class="tautan-merah">Lihat lokasi &amp; jadwal</a></td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<?php else: ?>
<div class="kartu kartu-besar">
    <h2>Riwayat donor</h2>
    <div class="tabel-bungkus">
        <table class="tabel">
            <tr><th>Lokasi</th><th>Tanggal</th><th>Sesi (WIB)</th><th>Status</th></tr>
            <?php foreach ($riwayat as $d): ?>
            <tr>
                <td><div class="sel-tebal"><?php echo e($d['nama_lokasi']); ?></div><div class="kecil muted"><?php echo e($d['alamat']); ?></div></td>
                <td><?php echo e(tanggal($d['tanggal'])); ?></td>
                <td><?php echo e($d['sesi']); ?></td>
                <td><span class="badge badge-hijau">Selesai</span></td>
            </tr>
            <?php endforeach; ?>
            <?php if (count($riwayat) == 0): ?>
            <tr><td colspan="4" class="kosong">Belum ada riwayat donor.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>
<?php endif; ?>

<p class="catatan-kaki">Lokasi, jadwal, dan kuota mengikuti data terbaru dari penyelenggara donor.</p>

<!-- Jendela pilih sesi saat daftar donor -->
<div class="modal" id="modalDonor">
    <div class="modal-isi modal-kecil">
        <div class="modal-kepala"><h3>Daftar donor</h3><button type="button" class="modal-tutup" onclick="tutupModal('modalDonor');">×</button></div>
        <hr class="garis" />
        <form method="post" action="<?php echo url('donor/daftar'); ?>">
            <input type="hidden" name="jadwal_id" id="donorJadwalId" value="" />
            <p class="sub" id="donorNamaLokasi"></p>
            <div class="label-tebal" style="margin:14px 0 8px;">Pilih sesi (WIB)</div>
            <div id="donorSesi"></div>
            <p class="kecil muted">Syarat dasar: usia <?php echo UMUR_MINIMAL_DONOR; ?>-<?php echo UMUR_MAKSIMAL_DONOR; ?> tahun dan berat badan minimal <?php echo BERAT_MINIMAL_DONOR; ?> kg. Kelayakan akhir ditentukan petugas.</p>
            <hr class="garis" />
            <div class="form-tombol">
                <button type="button" class="tombol-garis" onclick="tutupModal('modalDonor');">Batal</button>
                <button type="submit" class="tombol-merah">Daftar donor</button>
            </div>
        </form>
    </div>
</div>
