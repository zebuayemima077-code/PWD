<?php
// Form buat permintaan darah. Data: $lama, $error, $daftarUnit, $daftarKota
global $daftarGolongan, $daftarRhesus, $daftarKomponen;
?>
<div class="judul-halaman">
    <div>
        <div class="kecil muted">Dashboard / Permintaan darah</div>
        <h1>Buat permintaan darah</h1>
        <p class="sub">Lengkapi kebutuhanmu agar unit penyedia dapat menindaklanjuti.</p>
    </div>
</div>

<form method="post" action="<?php echo url('permintaan/simpan'); ?>" id="formPermintaan">
<div class="dua-kolom">
    <div>
        <div class="kartu kartu-besar">
            <h2>Informasi kebutuhan</h2>
            <p class="sub">Kolom bertanda * wajib diisi.</p>
            <hr class="garis" />

            <?php if ($error != ''): ?><div class="alert alert-error"><?php echo e($error); ?></div><?php endif; ?>

            <div class="field">
                <label for="inPasien">Nama pasien *</label>
                <input type="text" id="inPasien" name="nama_pasien" value="<?php echo e($lama['nama_pasien']); ?>" placeholder="Masukkan nama lengkap pasien" class="input" />
            </div>

            <?php
                // Wilayah awal: wilayah dari rumah sakit yang sudah dipilih, kalau belum ada pakai wilayah pilihan terakhir
                $wilayahForm = kota_aktif($daftarKota);
                foreach ($daftarUnit as $u) {
                    if ($lama['unit_id'] == $u['id']) {
                        $wilayahForm = $u['kota'];
                    }
                }
            ?>
            <div class="field-baris satu-dua">
                <div class="field">
                    <label for="inWilayah">Wilayah *</label>
                    <select id="inWilayah" class="input" onchange="filterUnitWilayah();">
                        <option value="">Semua wilayah</option>
                        <?php foreach ($daftarKota as $k): ?>
                            <option value="<?php echo e($k); ?>" <?php if ($wilayahForm == $k) echo 'selected="selected"'; ?>><?php echo e($k); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="inUnit">Rumah sakit tujuan *</label>
                    <select id="inUnit" name="unit_id" class="input">
                        <option value="">Cari atau pilih rumah sakit</option>
                        <?php foreach ($daftarUnit as $u): ?>
                            <option value="<?php echo (int)$u['id']; ?>" data-kota="<?php echo e($u['kota']); ?>" <?php if ($lama['unit_id'] == $u['id']) echo 'selected="selected"'; ?>><?php echo e($u['nama'] . ' — ' . $u['alamat']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="field-baris tiga">
                <div class="field">
                    <label for="inGol">Golongan darah *</label>
                    <select id="inGol" name="golongan" class="input">
                        <option value="">Pilih golongan</option>
                        <?php foreach ($daftarGolongan as $g): ?>
                            <option value="<?php echo e($g); ?>" <?php if ($lama['golongan'] == $g) echo 'selected="selected"'; ?>><?php echo e($g); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="inRhesus">Rhesus *</label>
                    <select id="inRhesus" name="rhesus" class="input">
                        <option value="">Pilih rhesus</option>
                        <?php foreach ($daftarRhesus as $kode => $teks): ?>
                            <option value="<?php echo e($kode); ?>" <?php if ($lama['rhesus'] == $kode) echo 'selected="selected"'; ?>><?php echo e($teks); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="inJumlah">Jumlah kantong *</label>
                    <input type="text" id="inJumlah" name="jumlah" value="<?php echo e($lama['jumlah']); ?>" placeholder="Contoh: 2" class="input" />
                </div>
            </div>

            <div class="field-baris dua-tidak-sama">
                <div class="field">
                    <label for="inKomponen">Komponen darah *</label>
                    <select id="inKomponen" name="komponen" class="input">
                        <option value="">Pilih komponen sesuai arahan dokter</option>
                        <?php foreach ($daftarKomponen as $kode => $teks): ?>
                            <option value="<?php echo e($kode); ?>" <?php if ($lama['komponen'] == $kode) echo 'selected="selected"'; ?>><?php echo e($teks); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="inTanggal">Tanggal dibutuhkan *</label>
                    <input type="text" id="inTanggal" name="tanggal_butuh" value="<?php echo e($lama['tanggal_butuh']); ?>" placeholder="HH / BB / TTTT" class="input" onfocus="this.type='date'" onblur="if (this.value == '') { this.type='text'; }" />
                </div>
            </div>

            <div class="field">
                <label for="inKontak">Nomor kontak penanggung jawab *</label>
                <input type="text" id="inKontak" name="kontak" value="<?php echo e($lama['kontak']); ?>" placeholder="Contoh: 08xxxxxxxxxx" class="input" />
            </div>

            <div class="field">
                <label for="inCatatan">Catatan tambahan</label>
                <textarea id="inCatatan" name="catatan" rows="4" placeholder="Tambahkan informasi pendukung bila diperlukan..." class="input"><?php echo e($lama['catatan']); ?></textarea>
            </div>
        </div>

        <p class="catatan-kaki" style="margin-top:14px;">Dengan mengirim, kamu menyatakan informasi sudah sesuai.</p>
        <div class="form-tombol form-tombol-tengah">
            <a href="<?php echo url('home'); ?>" class="tombol-garis">Batal</a>
            <button type="submit" class="tombol-merah tombol-lebar">Kirim permintaan →</button>
        </div>
    </div>

    <div class="samping">
        <div class="kartu-pink">
            <h3>Sebelum mengirim</h3>
            <ol class="daftar-angka">
                <li><span>01</span>Pastikan golongan darah, rhesus, dan komponen sesuai arahan dokter.</li>
                <li><span>02</span>Gunakan nomor kontak aktif agar kamu mudah dihubungi.</li>
                <li><span>03</span>Permintaan bukan jaminan stok. Tunggu konfirmasi unit penyedia.</li>
            </ol>
            <p class="kecil merah">Privasi pasien tetap menjadi prioritas.</p>
        </div>
        <div class="kartu kartu-kecil">
            <h3>Dalam kondisi darurat?</h3>
            <p class="kecil">Segera hubungi rumah sakit atau unit donor darah terdekat. Jangan menunggu konfirmasi melalui dashboard.</p>
        </div>
    </div>
</div>
</form>
