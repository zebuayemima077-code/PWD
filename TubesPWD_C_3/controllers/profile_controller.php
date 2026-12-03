<?php
// Controller profil: foto dan nama pengguna (email tidak bisa diubah)

function profile_tampil($user, $error) {
    $data = array(
        'halaman'    => 'profil',
        'judul'      => 'DonorKu — Profil saya',
        'breadcrumb' => 'Profil saya',
        'user'       => $user,
        'error'      => $error
    );
    view('profile/index', $data);
}

function profile_index() {
    profile_tampil(users_cari((int)$_SESSION['user_id']), '');
}

function profile_simpan() {
    $userId = (int)$_SESSION['user_id'];
    $nama = post('nama_lengkap');

    $error = '';
    if ($nama == '') {
        $error = 'Nama lengkap wajib diisi.';
    } elseif (strlen($nama) > 100) {
        $error = 'Nama lengkap maksimal 100 karakter.';
    }

    // Upload foto profil (maksimal 2 MB, format JPG atau PNG)
    $fotoBaru = '';
    if ($error == '' && isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] == 0) {
        $ekstensi = strtolower(pathinfo($_FILES['foto_profil']['name'], PATHINFO_EXTENSION));
        $info = @getimagesize($_FILES['foto_profil']['tmp_name']);
        if (($ekstensi != 'jpg' && $ekstensi != 'jpeg' && $ekstensi != 'png') || !$info) {
            $error = 'Foto harus berformat JPG atau PNG.';
        } elseif ($_FILES['foto_profil']['size'] > 2 * 1024 * 1024) {
            $error = 'Ukuran foto maksimal 2 MB.';
        } else {
            if (!is_dir(FOLDER_UPLOAD)) {
                mkdir(FOLDER_UPLOAD);
            }
            $fotoBaru = 'user_' . $userId . '_' . time() . '.' . $ekstensi;
            if (!move_uploaded_file($_FILES['foto_profil']['tmp_name'], FOLDER_UPLOAD . $fotoBaru)) {
                $fotoBaru = '';
                $error = 'Foto gagal disimpan.';
            }
        }
    }

    if ($error != '') {
        $user = users_cari($userId);
        $user['nama_lengkap'] = $nama;
        profile_tampil($user, $error);
        return;
    }

    if ($fotoBaru != '') {
        // Hapus foto lama supaya folder uploads tidak menumpuk
        profile_hapus_file_foto();
        users_update_foto($userId, $fotoBaru);
        $_SESSION['foto'] = $fotoBaru;
    }

    users_update_nama($userId, $nama);
    $_SESSION['nama'] = $nama;

    flash('sukses', 'Profil berhasil diperbarui!');
    redirect('profil');
}

// Menghapus file foto lama milik pengguna yang login
function profile_hapus_file_foto() {
    if (!empty($_SESSION['foto']) && file_exists(FOLDER_UPLOAD . basename($_SESSION['foto']))) {
        unlink(FOLDER_UPLOAD . basename($_SESSION['foto']));
    }
}

function profile_hapus_foto() {
    profile_hapus_file_foto();
    users_update_foto((int)$_SESSION['user_id'], '');
    $_SESSION['foto'] = '';
    flash('sukses', 'Foto profil dihapus.');
    redirect('profil');
}
?>
