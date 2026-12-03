<?php
// Form registrasi pengguna. Data: $error, $lama (isian sebelumnya)
global $daftarGolongan, $daftarRhesus;
?>
<div class="register-bar">Register Donorku</div>

<div class="auth-halaman auth-halaman-register">
    <div class="auth-kartu auth-kartu-register">
        <h2>Selamat Datang di DonorKu</h2>
        <p class="auth-sub-merah">Silahkan isi formulir berikut untuk mendaftarkan akun baru</p>

        <?php if ($error != ''): ?><div class="alert alert-error"><?php echo e($error); ?></div><?php endif; ?>

        <form method="post" action="<?php echo url('register'); ?>" novalidate="novalidate">
            <input type="text" name="nama_lengkap" value="<?php echo e($lama['nama_lengkap']); ?>" placeholder="Nama Lengkap" class="input-reg" />

            <input type="text" id="regEmail" name="email" value="<?php echo e($lama['email']); ?>" placeholder="Alamat Email" class="input-reg" onkeyup="cekEmail()" />
            <span id="msgEmail"></span>

            <input type="password" id="regPass" name="password" placeholder="Password" class="input-reg" onkeyup="cekPassword()" />
            <span id="msgPass"></span>

            <input type="text" id="regHp" name="no_hp" value="<?php echo e($lama['no_hp']); ?>" placeholder="Nomor HP" class="input-reg" onkeyup="cekHp()" />
            <span id="msgHp"></span>

            <input type="text" name="tanggal_lahir" value="<?php echo e($lama['tanggal_lahir']); ?>" placeholder="Tanggal Lahir" class="input-reg" onfocus="this.type='date'" onblur="if (this.value == '') { this.type='text'; }" />

            <select name="golongan_darah" class="input-reg" required="required">
                <option value="">Golongan Darah</option>
                <?php foreach ($daftarGolongan as $g): ?>
                    <option value="<?php echo e($g); ?>" <?php if ($lama['golongan_darah'] == $g) echo 'selected="selected"'; ?>><?php echo e($g); ?></option>
                <?php endforeach; ?>
            </select>

            <select name="rhesus" class="input-reg" required="required">
                <option value="">Rhesus</option>
                <?php foreach ($daftarRhesus as $kode => $teks): ?>
                    <option value="<?php echo e($kode); ?>" <?php if ($lama['rhesus'] == $kode) echo 'selected="selected"'; ?>><?php echo e($teks); ?></option>
                <?php endforeach; ?>
            </select>

            <input type="text" name="berat_badan" value="<?php echo e($lama['berat_badan']); ?>" placeholder="Berat Badan(Kg)" class="input-reg" />

            <button type="submit" id="btnDaftar" class="tombol-daftar">Daftar</button>
        </form>

        <p class="auth-link">Sudah punya akun? <a href="<?php echo url('login'); ?>">Masuk di sini</a></p>
    </div>

    <p class="auth-bantuan">Mengalami Masalah? <a href="mailto:<?php echo e(EMAIL_BANTUAN); ?>">Hubungi kami</a></p>
</div>
