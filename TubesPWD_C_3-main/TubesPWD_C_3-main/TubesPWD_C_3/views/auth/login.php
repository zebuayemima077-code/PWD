<?php
// Form login dengan tab Pengguna / Admin. Data: $peran, $error, $lama (email sebelumnya)
$adalahAdmin = ($peran == 'admin');
?>
<div class="auth-halaman">
    <div class="logo-bulat"><img src="assets/img/logo.svg" alt="DonorKu" /></div>

    <div class="auth-kartu auth-kartu-login">
        <h2>Selamat Datang di DonorKu</h2>
        <p class="auth-sub">Sistem Informasi Donor Darah</p>

        <div class="tab-peran">
            <a href="<?php echo url('login'); ?>" class="<?php if (!$adalahAdmin) echo 'aktif'; ?>">Pengguna</a>
            <a href="<?php echo url('login', array('peran' => 'admin')); ?>" class="<?php if ($adalahAdmin) echo 'aktif'; ?>">Admin</a>
        </div>

        <div class="judul-peran">Masuk sebagai <?php echo $adalahAdmin ? 'Admin' : 'Pengguna'; ?></div>

        <?php if ($error != ''): ?><div class="alert alert-error"><?php echo e($error); ?></div><?php endif; ?>

        <form method="post" action="<?php echo url('login'); ?>">
            <input type="hidden" name="peran" value="<?php echo $adalahAdmin ? 'admin' : 'pengguna'; ?>" />

            <label for="loginEmail">Alamat Email</label>
            <input type="text" id="loginEmail" name="email" value="<?php echo e($lama); ?>" placeholder="<?php echo $adalahAdmin ? 'admin@donorku.com' : 'nama@gmail.com'; ?>" class="input-login" />

            <label for="loginPass">Password</label>
            <input type="password" id="loginPass" name="password" placeholder="Masukkan password" class="input-login" />

            <button type="submit" class="tombol-login">Login</button>
        </form>

        <?php if (!$adalahAdmin): ?>
        <p class="auth-link">Belum punya akun? <a href="<?php echo url('register'); ?>">Daftar di sini</a></p>
        <?php endif; ?>
    </div>

    <p class="auth-bantuan">Mengalami Masalah? <a href="mailto:<?php echo e(EMAIL_BANTUAN); ?>">Hubungi kami</a></p>
</div>
