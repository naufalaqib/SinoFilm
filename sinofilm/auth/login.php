<?php
// auth/login.php - login pengguna (username ATAU email). Dipanggil dari index.php?page=login
if (is_login()) {
    redirect(BASE_URL . (is_admin() ? 'admin/' : 'index.php'));
}

$error = '';
$tuser = '';

if (isset($_POST['clogin'])) {
    csrf_check();
    $tuser = trim($_POST['tuser'] ?? '');
    $tpass = $_POST['tpass'] ?? '';

    if ($tuser === '' || $tpass === '') {
        $error = 'Username/email dan password wajib diisi.';
    } else {
        $hasil = $db->sql("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1", [$tuser, $tuser]);
        $d = $hasil[0] ?? null;

        if ($d && md5($tpass) === $d['password']) {
            session_regenerate_id(true);               // cegah session fixation
            $_SESSION['id_user']      = $d['id_user'];
            $_SESSION['username']     = $d['username'];
            $_SESSION['nama_lengkap'] = $d['nama_lengkap'];
            $_SESSION['role']         = $d['role'];

            if ($d['role'] === 'admin') {
                redirect(BASE_URL . 'admin/');
            }
            redirect(redirect_aman($_GET['redirect'] ?? '', BASE_URL . 'index.php'));
        } else {
            $error = 'Username/email atau password salah.';
        }
    }
}
?>
<div class="container py-5">
  <div class="auth-box">
    <div class="panel">
      <h2 class="h4 fw-bold mb-1"><i class="bi bi-box-arrow-in-right me-2 text-danger"></i>Login</h2>
      <p class="text-secondary">Masuk untuk berkomentar dan meminta sinopsis film.</p>

      <?php if ($error !== '') { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>

      <form method="post" action="">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label" for="tuser">Username atau Email</label>
          <input type="text" class="form-control" id="tuser" name="tuser" value="<?= e($tuser) ?>" required autofocus>
        </div>
        <div class="mb-3">
          <label class="form-label" for="tpass">Password</label>
          <input type="password" class="form-control" id="tpass" name="tpass" required>
        </div>
        <div class="d-grid">
          <input type="submit" name="clogin" value="Masuk" class="btn btn-aksen">
        </div>
      </form>

      <p class="mt-3 mb-0 text-center text-secondary">
        Belum punya akun? <a href="<?= BASE_URL ?>index.php?page=register">Daftar di sini</a>
      </p>
    </div>
  </div>
</div>
