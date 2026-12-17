<?php
// auth/register.php - registrasi pengguna baru (role otomatis 'user')
if (is_login()) {
    redirect(BASE_URL . 'index.php');
}

$errors = [];
$tnama = $tuser = $temail = '';

if (isset($_POST['cdaftar'])) {
    csrf_check();
    $tnama  = trim($_POST['tnama'] ?? '');
    $tuser  = trim($_POST['tuser'] ?? '');
    $temail = trim($_POST['temail'] ?? '');
    $tpass  = $_POST['tpass'] ?? '';
    $tpass2 = $_POST['tpass2'] ?? '';

    if ($tnama === '' || mb_strlen($tnama) > 100) {
        $errors[] = 'Nama lengkap wajib diisi (maksimal 100 karakter).';
    }
    if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $tuser)) {
        $errors[] = 'Username 3-30 karakter, hanya huruf, angka, dan underscore (_).';
    }
    if (!filter_var($temail, FILTER_VALIDATE_EMAIL) || mb_strlen($temail) > 100) {
        $errors[] = 'Format email tidak valid.';
    }
    if (strlen($tpass) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }
    if ($tpass !== $tpass2) {
        $errors[] = 'Konfirmasi password tidak sama.';
    }

    if (!$errors) {
        if ($db->countWhere('users', ['username' => $tuser]) > 0) {
            $errors[] = 'Username sudah digunakan akun lain.';
        }
        if ($db->countWhere('users', ['email' => $temail]) > 0) {
            $errors[] = 'Email sudah digunakan akun lain.';
        }
    }

    if (!$errors) {
        $ok = $db->insert('users', [
            'nama_lengkap' => $tnama,
            'username'     => $tuser,
            'email'        => $temail,
            'password'     => md5($tpass),
            'role'         => 'user',
        ]);
        if ($ok) {
            set_flash('success', 'Registrasi berhasil! Silakan login.');
            redirect(BASE_URL . 'index.php?page=login');
        }
        $errors[] = 'Registrasi gagal, coba lagi.';
    }
}
?>
<div class="container py-5">
  <div class="auth-box">
    <div class="panel">
      <h2 class="h4 fw-bold mb-1"><i class="bi bi-person-plus me-2 text-danger"></i>Buat Akun</h2>
      <p class="text-secondary">Daftar gratis untuk ikut berkomentar di SinoFilm.</p>

      <?php if ($errors) { ?>
        <div class="alert alert-danger mb-3"><ul class="mb-0 ps-3">
          <?php foreach ($errors as $er) { echo '<li>' . e($er) . '</li>'; } ?>
        </ul></div>
      <?php } ?>

      <form method="post" action="" id="formRegister">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label" for="tnama">Nama Lengkap</label>
          <input type="text" class="form-control" id="tnama" name="tnama" value="<?= e($tnama) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label" for="tuser">Username</label>
          <input type="text" class="form-control" id="tuser" name="tuser" value="<?= e($tuser) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label" for="temail">Email</label>
          <input type="email" class="form-control" id="temail" name="temail" value="<?= e($temail) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label" for="tpass">Password</label>
          <input type="password" class="form-control" id="tpass" name="tpass" minlength="6" required>
        </div>
        <div class="mb-3">
          <label class="form-label" for="tpass2">Konfirmasi Password</label>
          <input type="password" class="form-control" id="tpass2" name="tpass2" minlength="6" required>
        </div>
        <div class="d-grid">
          <input type="submit" name="cdaftar" value="Daftar" class="btn btn-aksen">
        </div>
      </form>

      <p class="mt-3 mb-0 text-center text-secondary">
        Sudah punya akun? <a href="<?= BASE_URL ?>index.php?page=login">Login</a>
      </p>
    </div>
  </div>
</div>
