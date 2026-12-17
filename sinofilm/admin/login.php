<?php
// Login khusus administrator.
ob_start();
require_once '../config.php';
$db = new Database();

if (is_admin()) {
    redirect(BASE_URL . 'admin/');
}

$error = '';
if (isset($_POST['clogin'])) {
    csrf_check();
    $tuser = trim($_POST['tuser'] ?? '');
    $tpass = $_POST['tpass'] ?? '';

    $hasil = $db->sql("SELECT * FROM users WHERE (username = ? OR email = ?) AND role = 'admin' LIMIT 1", [$tuser, $tuser]);
    $admin = $hasil[0] ?? null;

    if ($admin && md5($tpass) === $admin['password']) {
        session_regenerate_id(true);
        $_SESSION['id_user'] = $admin['id_user'];
        $_SESSION['username'] = $admin['username'];
        $_SESSION['nama_lengkap'] = $admin['nama_lengkap'];
        $_SESSION['role'] = $admin['role'];
        redirect(BASE_URL . 'admin/');
    }
    $error = 'Username atau password admin salah.';
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SinoFilm | Login Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center min-vh-100">
<main class="container">
  <div class="auth-box panel">
    <h1 class="h3 mb-2">SinoFilm Admin</h1>
    <p class="text-secondary">Masuk ke halaman administrator.</p>
    <?php if ($error !== '') { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>
    <form method="post">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label">Username atau Email</label>
        <input type="text" name="tuser" class="form-control" required autofocus>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="tpass" class="form-control" required>
      </div>
      <button type="submit" name="clogin" value="1" class="btn btn-aksen w-100">Login</button>
    </form>
    <p class="mt-3 mb-0"><a href="<?= BASE_URL ?>">Kembali ke website</a></p>
  </div>
</main>
</body>
</html>
