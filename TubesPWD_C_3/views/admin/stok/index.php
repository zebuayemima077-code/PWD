<?php
// Kelola stok darah (admin). Data: $filter, $daftarUnit, $daftarKota, $totalStok, $jumlahUnit, $jumlahMenipis,
// $jumlahData, $ringkasan, $daftar, $jumlahFilter, $halamanAktif, $jumlahHalaman, $perHalaman, $diperbarui
global $daftarGolongan, $daftarRhesus, $daftarKomponen;

$semuaGolongan = array();
foreach ($daftarGolongan as $g) {
    $semuaGolongan[] = array($g, '+');
    $semuaGolongan[] = array($g, '-');
}

$awal = ($halamanAktif - 1) * $perHalaman + 1;
$akhir = $awal + count($daftar) - 1;
?>
<div class="judul-halaman">
    <div>
        <h1>Kelola stok darah</h1>
        <p class="sub">Pantau ketersediaan dan kelola stok darah seluruh unit penyedia.</p>
    </div>
    <button type="button" class="tombol-merah" onclick="bukaTambahStok();">+ Tambah stok</button>
</div>

<div class="grid-4">
    <div class="kartu kartu-stat">
        <div class="stat-label">Total stok darah</div>
        <div class="stat-isi"><span class="stat-angka merah"><?php echo $totalStok; ?></span><span class="stat-ket">kantong tersedia</span></div>
    </div>
    <div class="kartu kartu-stat">
        <div class="stat-label">Unit penyedia</div>
        <div class="stat-isi"><span class="stat-angka"><?php echo $jumlahUnit; ?></span><span class="stat-ket"><?php echo $filter['kota'] == '' ? 'unit di semua wilayah' : 'unit di ' . e($filter['kota']); ?></span></div>
    </div>
    <div class="kartu kartu-stat">
        <div class="stat-label">Stok menipis</div>
        <div class="stat-isi"><span class="stat-angka merah"><?php echo $jumlahMenipis; ?></span><span class="stat-ket">data dengan stok &lt; <?php echo BATAS_STOK_MENIPIS; ?> kantong</span></div>
    </div>
    <div class="kartu kartu-stat">
        <div class="stat-label">Data stok</div>
        <div class="stat-isi"><span class="stat-angka"><?php echo $jumlahData; ?></span><span class="stat-ket">kombinasi unit &amp; golongan</span></div>
    </div>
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
    <div class="baris-judul" style="margin-top:0;">
        <h2>Daftar stok darah</h2>
        <span class="kecil muted">Terakhir diperbarui: <?php echo e(tanggal_jam($diperbarui)); ?> WIB</span>
    </div>

    <form method="get" action="index.php" class="baris-filter">
        <input type="hidden" name="r" value="admin/stok" />
        <input type="text" name="cari" value="<?php echo e($filter['cari']); ?>" placeholder="Cari unit penyedia atau ID stok..." class="filter-cari" />
        <select name="kota" onchange="this.form.unit_id.value=''; this.form.submit();">
            <option value="">Semua wilayah</option>
            <?php foreach ($daftarKota as $k): ?>
                <option value="<?php echo e($k); ?>" <?php if ($filter['kota'] == $k) echo 'selected="selected"'; ?>><?php echo e($k); ?></option>
            <?php endforeach; ?>
        </select>
        <select name="unit_id" onchange="this.form.submit();">
            <option value="">Semua unit</option>
            <?php foreach ($daftarUnit as $u): ?>
                <?php if ($filter['kota'] == '' || $filter['kota'] == $u['kota']): ?>
                <option value="<?php echo (int)$u['id']; ?>" <?php if ($filter['unit_id'] == $u['id']) echo 'selected="selected"'; ?>><?php echo e($u['nama']); ?></option>
                <?php endif; ?>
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
        <select name="status" onchange="this.form.submit();">
            <option value="">Semua status</option>
            <option value="Tersedia" <?php if ($filter['status'] == 'Tersedia') echo 'selected="selected"'; ?>>Tersedia</option>
            <option value="Menipis" <?php if ($filter['status'] == 'Menipis') echo 'selected="selected"'; ?>>Menipis</option>
        </select>
    </form>

    <div class="tabel-bungkus">
        <table class="tabel">
            <tr>
                <th>ID stok</th>
                <th>Unit penyedia</th>
                <th>Golongan</th>
                <th>Komponen</th>
                <th>Stok (kantong)</th>
                <th>Status</th>
                <th>Diperbarui</th>
                <th class="kanan">Aksi</th>
            </tr>
            <?php foreach ($daftar as $s): ?>
            <?php
                $kode = 'STK-' . sprintf('%03d', $s['id']);
                $status = status_stok($s['jumlah']);
                $label = label_golongan($s['golongan'], $s['rhesus']);
            ?>
            <tr>
                <td class="muted"><?php echo e($kode); ?></td>
                <td><div class="sel-tebal"><?php echo e($s['unit_nama']); ?></div><div class="kecil muted"><?php echo e($s['unit_kota']); ?></div></td>
                <td class="sel-tebal merah"><?php echo e($label); ?></td>
                <td><?php echo e($s['komponen']); ?></td>
                <td class="sel-tebal"><?php echo (int)$s['jumlah']; ?></td>
                <td><span class="badge <?php echo $status == 'Menipis' ? 'badge-merah' : 'badge-hijau'; ?>"><?php echo $status; ?></span></td>
                <td class="kecil muted"><?php echo e(tanggal_jam($s['updated_at'])); ?></td>
                <td class="kanan aksi-sel">
                    <button type="button" class="tombol-kecil" onclick="bukaEditStok(this);"
                        data-id="<?php echo (int)$s['id']; ?>"
                        data-kode="<?php echo e($kode); ?>"
                        data-unit="<?php echo (int)$s['unit_id']; ?>"
                        data-golongan="<?php echo e($s['golongan']); ?>"
                        data-rhesus="<?php echo e($s['rhesus']); ?>"
                        data-komponen="<?php echo e($s['komponen']); ?>"
                        data-jumlah="<?php echo (int)$s['jumlah']; ?>">Edit</button>
                    <button type="button" class="tombol-kecil tombol-kecil-merah" onclick="bukaHapusStok(this);"
                        data-id="<?php echo (int)$s['id']; ?>"
                        data-kode="<?php echo e($kode); ?>"
                        data-unit="<?php echo e($s['unit_nama']); ?>"
                        data-label="<?php echo e($label); ?>"
                        data-komponen="<?php echo e($s['komponen']); ?>"
                        data-jumlah="<?php echo (int)$s['jumlah']; ?>">Hapus</button>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (count($daftar) == 0): ?>
            <tr><td colspan="8" class="kosong">Tidak ada data stok yang cocok dengan filter.</td></tr>
            <?php endif; ?>
        </table>
    </div>

    <div class="tabel-kaki-baris">
        <span class="kecil muted"><?php if ($jumlahFilter > 0): ?>Menampilkan <?php echo $awal; ?>-<?php echo $akhir; ?> dari <?php echo $jumlahFilter; ?> data stok<?php else: ?>Tidak ada data<?php endif; ?></span>
        <?php
            $rutePage = 'admin/stok';
            $paramPage = $filter;
            require 'views/partials/halaman.php';
        ?>
    </div>
</div>

<p class="catatan-kaki">Data stok diperbarui manual oleh admin. Setiap perubahan tercatat di menu Riwayat perubahan.</p>

<?php
// Isi pilihan yang sama dipakai di jendela tambah dan edit
function admin_stok_pilihan_form($awalan, $daftarUnit) {
    global $daftarGolongan, $daftarRhesus, $daftarKomponen;
?>
            <div class="field">
                <label for="<?php echo $awalan; ?>Unit">Unit penyedia *</label>
                <select id="<?php echo $awalan; ?>Unit" name="unit_id" class="input">
                    <option value="">Pilih unit penyedia</option>
                    <?php foreach ($daftarUnit as $u): ?>
                        <option value="<?php echo (int)$u['id']; ?>"><?php echo e($u['nama'] . ' (' . $u['kota'] . ')'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field-baris dua">
                <div class="field">
                    <label for="<?php echo $awalan; ?>Gol">Golongan darah *</label>
                    <select id="<?php echo $awalan; ?>Gol" name="golongan" class="input">
                        <option value="">Pilih golongan</option>
                        <?php foreach ($daftarGolongan as $g): ?>
                            <option value="<?php echo e($g); ?>"><?php echo e($g); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="<?php echo $awalan; ?>Rhesus">Rhesus *</label>
                    <select id="<?php echo $awalan; ?>Rhesus" name="rhesus" class="input">
                        <option value="">Pilih rhesus</option>
                        <?php foreach ($daftarRhesus as $kode => $teks): ?>
                            <option value="<?php echo e($kode); ?>"><?php echo e($teks); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="field">
                <label for="<?php echo $awalan; ?>Komponen">Komponen darah *</label>
                <select id="<?php echo $awalan; ?>Komponen" name="komponen" class="input">
                    <option value="">Pilih komponen darah</option>
                    <?php foreach ($daftarKomponen as $kode => $teks): ?>
                        <option value="<?php echo e($kode); ?>"><?php echo e($teks); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="<?php echo $awalan; ?>Jumlah">Jumlah stok (kantong) *</label>
                <input type="text" id="<?php echo $awalan; ?>Jumlah" name="jumlah" placeholder="Masukkan jumlah stok" class="input" />
                <div class="kecil muted">Gunakan angka bulat, minimal 0. Stok &lt; <?php echo BATAS_STOK_MENIPIS; ?> ditandai menipis.</div>
            </div>
<?php
}
?>

<!-- Jendela tambah stok -->
<div class="modal" id="modalTambah">
    <div class="modal-isi">
        <div class="modal-kepala"><h3>Tambah stok darah</h3><button type="button" class="modal-tutup" onclick="tutupModal('modalTambah');">×</button></div>
        <p class="sub">Lengkapi data stok baru. Kolom bertanda * wajib diisi.</p>
        <hr class="garis" />
        <form method="post" action="<?php echo url('admin/stok/tambah'); ?>" onsubmit="return cekFormStok(this);">
            <?php admin_stok_pilihan_form('tambah', $daftarUnit); ?>
            <div class="peringatan-pink">Satu data untuk setiap kombinasi unit, golongan, rhesus, dan komponen. Jika sudah ada, gunakan Edit pada tabel.</div>
            <hr class="garis" />
            <div class="form-tombol">
                <button type="button" class="tombol-garis" onclick="tutupModal('modalTambah');">Batal</button>
                <button type="submit" class="tombol-merah">Tambah stok</button>
            </div>
        </form>
    </div>
</div>

<!-- Jendela edit stok -->
<div class="modal" id="modalEdit">
    <div class="modal-isi">
        <div class="modal-kepala"><h3>Edit stok darah</h3><button type="button" class="modal-tutup" onclick="tutupModal('modalEdit');">×</button></div>
        <p class="sub" id="editKode"></p>
        <hr class="garis" />
        <form method="post" action="<?php echo url('admin/stok/update'); ?>" onsubmit="return cekFormStok(this);">
            <input type="hidden" name="id" id="editId" value="" />
            <?php admin_stok_pilihan_form('edit', $daftarUnit); ?>
            <div class="peringatan-pink">Perubahan menggunakan jumlah stok baru, bukan menambahkan. Pastikan jumlah sudah benar sebelum menyimpan.</div>
            <hr class="garis" />
            <div class="form-tombol">
                <button type="button" class="tombol-garis" onclick="tutupModal('modalEdit');">Batal</button>
                <button type="submit" class="tombol-merah">Simpan perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- Jendela hapus stok -->
<div class="modal" id="modalHapus">
    <div class="modal-isi modal-kecil">
        <div class="modal-kepala"><h3>Hapus stok darah?</h3><button type="button" class="modal-tutup" onclick="tutupModal('modalHapus');">×</button></div>
        <p class="sub">Data berikut akan dihapus dari daftar stok.</p>
        <div class="kotak-ringkas">
            <div class="sel-tebal" id="hapusJudul"></div>
            <div class="kecil" id="hapusRincian"></div>
        </div>
        <p class="kecil merah">Tindakan ini tidak dapat dibatalkan. Untuk menyesuaikan jumlah stok, gunakan Edit, bukan Hapus.</p>
        <hr class="garis" />
        <form method="post" action="<?php echo url('admin/stok/hapus'); ?>">
            <input type="hidden" name="id" id="hapusId" value="" />
            <div class="form-tombol">
                <button type="button" class="tombol-garis" onclick="tutupModal('modalHapus');">Batal</button>
                <button type="submit" class="tombol-merah">Ya, hapus stok</button>
            </div>
        </form>
    </div>
</div>
