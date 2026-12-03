<?php
// Halaman profil. Data: $user, $error. Email hanya ditampilkan, tidak bisa diubah
$adaFoto = ($user['foto_profil'] != '' && file_exists(FOLDER_UPLOAD . basename($user['foto_profil'])));
$inisial = strtoupper(substr($user['nama_lengkap'], 0, 1));
?>
<div class="judul-halaman">
    <div>
        <div class="kecil muted">Pengaturan akun / Profil saya</div>
        <h1>Profil saya</h1>
        <p class="sub">Kelola foto dan nama yang ditampilkan di akun DonorKu kamu.</p>
    </div>
</div>

<div class="dua-kolom">
    <div class="kartu kartu-besar">
        <h2>Informasi profil</h2>
        <p class="sub">Buat profilmu mudah dikenali.</p>
        <hr class="garis" />

        <?php if ($error != ''): ?><div class="alert alert-error"><?php echo e($error); ?></div><?php endif; ?>

        <form method="post" action="<?php echo url('profil'); ?>" enctype="multipart/form-data" id="formProfil">
            <div class="foto-baris">
                <?php if ($adaFoto): ?>
                    <img src="<?php echo e(FOLDER_UPLOAD . basename($user['foto_profil'])); ?>" alt="Foto profil" class="foto-bulat" id="fotoPratinjau" />
                <?php else: ?>
                    <div class="foto-bulat foto-inisial" id="fotoPratinjau"><?php echo e($inisial); ?></div>
                <?php endif; ?>
                <div>
                    <div class="label-tebal">Foto profil</div>
                    <div class="foto-aksi">
                        <label for="inputFoto" class="tombol-garis">Ganti foto</label>
                        <input type="file" id="inputFoto" name="foto_profil" accept="image/png,image/jpeg" class="sembunyi" onchange="pratinjauFoto(this);" />
                        <?php if ($adaFoto): ?>
                        <button type="submit" form="formHapusFoto" class="tombol-teks-merah" data-konfirm="Hapus foto profil ini?">Hapus foto</button>
                        <?php endif; ?>
                    </div>
                    <div class="kecil muted">JPG atau PNG. Maksimal 2 MB.</div>
                </div>
            </div>
            <hr class="garis" />

            <div class="field">
                <label for="inNama">Nama lengkap</label>
                <input type="text" id="inNama" name="nama_lengkap" value="<?php echo e($user['nama_lengkap']); ?>" class="input" />
                <div class="kecil muted">Nama ini akan tampil pada profil dan permintaanmu.</div>
            </div>

            <div class="field">
                <label for="inEmail">Email</label>
                <input type="text" id="inEmail" value="<?php echo e($user['email']); ?>" class="input input-mati" disabled="disabled" />
                <div class="kecil muted">Email terhubung dengan akun dan tidak dapat diubah di halaman ini.</div>
            </div>

            <hr class="garis" />
            <div class="form-kaki">
                <span class="kecil muted">Pastikan namamu sudah sesuai sebelum menyimpan.</span>
                <div class="form-tombol">
                    <a href="<?php echo url($_SESSION['role'] == 'admin' ? 'admin/stok' : 'home'); ?>" class="tombol-garis">Batal</a>
                    <button type="submit" class="tombol-merah">Simpan perubahan</button>
                </div>
            </div>
        </form>
        <form method="post" action="<?php echo url('profil/hapus-foto'); ?>" id="formHapusFoto"></form>
    </div>

    <div class="samping">
        <div class="kartu-pink">
            <h3>Profilmu, kendalimu</h3>
            <p>Gunakan foto yang jelas dan nama yang mudah dikenali agar komunikasi dengan unit penyedia lebih mudah.</p>
            <div class="label-tebal" style="margin-top:22px;">Data akun tetap pribadi</div>
            <p class="kecil">Foto dan nama digunakan untuk identitas akunmu di DonorKu.</p>
        </div>
    </div>
</div>
