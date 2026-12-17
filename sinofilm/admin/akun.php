<?php
// admin/akun.php - pengaturan profil dan keamanan akun admin
$id_admin = (int) ($_SESSION['id_user'] ?? 0);
$admin = $db->get('users', ['id_user' => $id_admin]);

if (!$admin || $admin['role'] !== 'admin') {
    redirect(BASE_URL . 'admin/login.php');
}

$error = '';
$sukses = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_akun'])) {
    csrf_check();
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password_lama = $_POST['password_lama'] ?? '';
    $password_baru = $_POST['password_baru'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    if ($nama === '' || mb_strlen($nama) > 100) {
        $error = 'Nama lengkap wajib diisi (maksimal 100 karakter).';
    } elseif (!preg_match('/^[A-Za-z0-9_.-]{3,30}$/', $username)) {
        $error = 'Username harus 3–30 karakter dan hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
        $error = 'Format email tidak valid.';
    } elseif (!md5($password_lama) === $admin['password']) {
        $error = 'Password saat ini tidak sesuai.';
    } elseif ($password_baru !== '' && strlen($password_baru) < 8) {
        $error = 'Password baru minimal 8 karakter.';
    } elseif ($password_baru !== '' && $password_baru !== $konfirmasi) {
        $error = 'Konfirmasi password baru tidak sama.';
    } else {
        try {
            $duplikat = $db->sql(
                "SELECT id_user FROM users WHERE (username = ? OR email = ?) AND id_user <> ? LIMIT 1",
                [$username, $email, $id_admin]
            );
            if ($duplikat) {
                $error = 'Username atau email tersebut sudah digunakan akun lain.';
            } else {
                if ($password_baru !== '') {
                    $db->exec(
                        "UPDATE users SET nama_lengkap = ?, username = ?, email = ?, password = ? WHERE id_user = ? AND role = 'admin'",
                        [$nama, $username, $email, md5($password_baru), $id_admin]
                    );
                } else {
                    $db->exec(
                        "UPDATE users SET nama_lengkap = ?, username = ?, email = ? WHERE id_user = ? AND role = 'admin'",
                        [$nama, $username, $email, $id_admin]
                    );
                }
                $_SESSION['nama_lengkap'] = $nama;
                $_SESSION['username'] = $username;
                $admin = $db->get('users', ['id_user' => $id_admin]);
                $sukses = 'Pengaturan akun berhasil diperbarui.';
            }
        } catch (PDOException $e) {
            $error = 'Pengaturan akun gagal disimpan. Periksa kembali data yang dimasukkan.';
        }
    }
    if ($error !== '') {
        $admin['nama_lengkap'] = $nama;
        $admin['username'] = $username;
        $admin['email'] = $email;
    }
}
?>
<div class="row">
  <div class="col-xl-8">
    <div class="card card-primary card-outline">
      <div class="card-header"><h3 class="card-title"><i class="bi bi-person-gear me-2"></i>Pengaturan Akun Admin</h3></div>
      <form method="post" action="">
        <div class="card-body">
          <?php if ($error !== '') { ?><div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i><?= e($error) ?></div><?php } ?>
          <?php if ($sukses !== '') { ?><div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?= e($sukses) ?></div><?php } ?>
          <h5 class="mb-3">Informasi akun</h5>
          <div class="mb-3"><label for="nama_lengkap" class="form-label">Nama lengkap</label><input id="nama_lengkap" name="nama_lengkap" type="text" maxlength="100" class="form-control" value="<?= e($admin['nama_lengkap']) ?>" required></div>
          <div class="mb-3"><label for="username" class="form-label">Username</label><input id="username" name="username" type="text" minlength="3" maxlength="30" pattern="[A-Za-z0-9_.-]{3,30}" class="form-control" value="<?= e($admin['username']) ?>" required><div class="form-text">3–30 karakter: huruf, angka, titik, garis bawah, atau tanda hubung.</div></div>
          <div class="mb-4"><label for="email" class="form-label">Email</label><input id="email" name="email" type="email" maxlength="100" class="form-control" value="<?= e($admin['email']) ?>" required></div>
          <hr>
          <h5 class="mb-1">Ganti password</h5><p class="text-muted small">Kosongkan password baru jika tidak ingin menggantinya.</p>
          <div class="mb-3"><label for="password_baru" class="form-label">Password baru</label><input id="password_baru" name="password_baru" type="password" minlength="8" autocomplete="new-password" class="form-control" placeholder="Minimal 8 karakter"></div>
          <div class="mb-3"><label for="konfirmasi_password" class="form-label">Konfirmasi password baru</label><input id="konfirmasi_password" name="konfirmasi_password" type="password" minlength="8" autocomplete="new-password" class="form-control" placeholder="Ulangi password baru"></div>
          <div class="mb-3"><label for="password_lama" class="form-label">Password saat ini <span class="text-danger">*</span></label><input id="password_lama" name="password_lama" type="password" autocomplete="current-password" class="form-control" required><div class="form-text">Diperlukan untuk mengonfirmasi setiap perubahan akun.</div></div>
          <?= csrf_field() ?>
        </div>
        <div class="card-footer"><button type="submit" name="simpan_akun" value="1" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan perubahan</button> <a href="<?= BASE_URL ?>admin/" class="btn btn-secondary">Batal</a></div>
      </form>
    </div>
  </div>
  <div class="col-xl-4"><div class="card"><div class="card-header"><h3 class="card-title"><i class="bi bi-shield-lock me-2"></i>Keamanan akun</h3></div><div class="card-body"><p class="mb-2">Tips menjaga akun admin:</p><ul class="ps-3 mb-0"><li>Gunakan password yang unik dan sulit ditebak.</li><li>Jangan membagikan password kepada orang lain.</li><li>Gunakan minimal 8 karakter untuk password baru.</li><li>Pastikan logout setelah selesai mengelola website.</li></ul></div></div></div>
</div>
