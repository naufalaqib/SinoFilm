<?php
// admin/pengaturan-akun.php - pengaturan username dan password admin
$id_admin = (int) ($_SESSION['id_user'] ?? 0);
$admin = $db->get('users', ['id_user' => $id_admin]);

if (!$admin || $admin['role'] !== 'admin') {
    redirect(BASE_URL . 'admin/login.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_akun'])) {
    csrf_check();

    $username_baru = trim($_POST['username'] ?? '');
    $password_lama = $_POST['password_lama'] ?? '';
    $password_baru = $_POST['password_baru'] ?? '';
    $konfirmasi   = $_POST['konfirmasi_password'] ?? '';

    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username_baru)) {
        $error = 'Username harus 3–30 karakter dan hanya boleh berisi huruf, angka, atau garis bawah.';
    } elseif (!md5($password_lama) === $admin['password']) {
        $error = 'Password saat ini tidak sesuai.';
    } elseif ($password_baru !== '' && strlen($password_baru) < 8) {
        $error = 'Password baru minimal 8 karakter.';
    } elseif ($password_baru !== $konfirmasi) {
        $error = 'Konfirmasi password baru tidak sama.';
    } else {
        $duplikat = $db->sql('SELECT id_user FROM users WHERE username = ? AND id_user <> ? LIMIT 1', [$username_baru, $id_admin]);
        if (!empty($duplikat)) {
            $error = 'Username tersebut sudah digunakan akun lain.';
        } else {
            if ($password_baru !== '') {
                $hash = md5($password_baru);
                $db->sql('UPDATE users SET username = ?, password = ? WHERE id_user = ? AND role = ?', [$username_baru, $hash, $id_admin, 'admin']);
            } else {
                $db->sql('UPDATE users SET username = ? WHERE id_user = ? AND role = ?', [$username_baru, $id_admin, 'admin']);
            }

            $_SESSION['username'] = $username_baru;
            set_flash('success', 'Pengaturan akun admin berhasil diperbarui.');
            redirect(BASE_URL . 'admin/index.php?page=pengaturan-akun');
        }
    }
}
?>
<div class="row justify-content-center">
  <div class="col-lg-8 col-xl-7">
    <div class="card card-primary card-outline">
      <div class="card-header"><h3 class="card-title"><i class="bi bi-shield-lock me-2"></i>Pengaturan Akun Admin</h3></div>
      <form method="post" action="">
        <?= csrf_field() ?>
        <div class="card-body">
          <?php if ($error !== '') { ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php } ?>
          <div class="alert alert-info"><i class="bi bi-info-circle me-1"></i>Masukkan password saat ini untuk mengonfirmasi perubahan. Kosongkan password baru jika hanya ingin mengganti username.</div>
          <div class="mb-3">
            <label for="username" class="form-label">Username baru</label>
            <input type="text" class="form-control" id="username" name="username" minlength="3" maxlength="30" pattern="[A-Za-z0-9_]+" value="<?= e($_POST['username'] ?? $admin['username']) ?>" required>
            <div class="form-text">3–30 karakter, gunakan huruf, angka, atau garis bawah.</div>
          </div>
          <hr>
          <div class="mb-3">
            <label for="password_lama" class="form-label">Password saat ini <span class="text-danger">*</span></label>
            <input type="password" class="form-control" id="password_lama" name="password_lama" autocomplete="current-password" required>
          </div>
          <div class="mb-3">
            <label for="password_baru" class="form-label">Password baru</label>
            <input type="password" class="form-control" id="password_baru" name="password_baru" minlength="8" autocomplete="new-password">
            <div class="form-text">Minimal 8 karakter. Biarkan kosong jika tidak ingin mengubah password.</div>
          </div>
          <div class="mb-3">
            <label for="konfirmasi_password" class="form-label">Konfirmasi password baru</label>
            <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" minlength="8" autocomplete="new-password">
          </div>
        </div>
        <div class="card-footer d-flex justify-content-between">
          <a href="<?= BASE_URL ?>admin/" class="btn btn-secondary">Kembali</a>
          <button type="submit" name="simpan_akun" value="1" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>
