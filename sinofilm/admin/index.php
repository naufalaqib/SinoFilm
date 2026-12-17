<?php
// Kerangka halaman admin SinoFilm.
ob_start();
require_once '../config.php';
require_admin();
$db = new Database();

$p = $_GET['page'] ?? 'dashboard';
$judul_map = [
    'dashboard' => 'Dashboard',
    'film' => 'Data Film',
    'form-film' => 'Form Film',
    'genre' => 'Genre',
    'pemeran' => 'Pemeran',
    'komentar' => 'Komentar',
    'permintaan' => 'Permintaan Sinopsis',
    'rekomendasi' => 'Rekomendasi',
    'akun' => 'Pengaturan Akun'
];
$judul_halaman = $judul_map[$p] ?? 'Dashboard';

function menu_admin($page, $label, $p)
{
    $aktif = ($p === $page || ($page === 'film' && $p === 'form-film')) ? 'active' : '';
    echo '<li class="nav-item"><a class="nav-link ' . $aktif . '" href="' . BASE_URL . 'admin/index.php?page=' . $page . '">' . $label . '</a></li>';
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SinoFilm Admin - <?= e($judul_halaman) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>assets/css/style.css" rel="stylesheet">
  <style>
    body.admin-body { background:#11151d; }
    .admin-menu { background:#191f2a; border-bottom:1px solid #343b49; }
    .admin-menu .nav-link { color:#d6d9df; padding:.65rem .8rem; }
    .admin-menu .nav-link.active, .admin-menu .nav-link:hover { color:#fff; background:#a92f3c; border-radius:5px; }
    .admin-content { min-height:70vh; }
    .admin-body .card { background:#1c2330; color:#eee; border:1px solid #343b49; }
    .admin-body .card-header, .admin-body .card-footer { background:#202938; border-color:#343b49; }
    .admin-body .table { color:#eee; --bs-table-bg:transparent; --bs-table-color:#eee; --bs-table-border-color:#343b49; }
  </style>
</head>
<body class="admin-body">
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid px-3 px-lg-4">
    <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>admin/">SinoFilm <span class="text-danger">Admin</span></a>
    <div class="d-flex align-items-center gap-3">
      <span class="text-light small d-none d-sm-inline"><?= e($_SESSION['nama_lengkap']) ?></span>
      <a class="btn btn-sm btn-outline-light" href="<?= BASE_URL ?>">Lihat Website</a>
      <a class="btn btn-sm btn-danger" href="<?= BASE_URL ?>logout.php">Logout</a>
    </div>
  </div>
</nav>
<nav class="admin-menu">
  <div class="container-fluid px-3 px-lg-4">
    <ul class="nav flex-wrap">
      <?php
      menu_admin('dashboard', 'Dashboard', $p);
      menu_admin('film', 'Film', $p);
      menu_admin('genre', 'Genre', $p);
      menu_admin('pemeran', 'Pemeran', $p);
      menu_admin('rekomendasi', 'Rekomendasi', $p);
      menu_admin('komentar', 'Komentar', $p);
      menu_admin('permintaan', 'Permintaan', $p);
      menu_admin('akun', 'Pengaturan Akun', $p);
      ?>
    </ul>
  </div>
</nav>
<main class="container-fluid px-3 px-lg-4 py-4 admin-content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0"><?= e($judul_halaman) ?></h1>
    <span class="text-secondary small">Panel Pengelolaan SinoFilm</span>
  </div>
  <?php tampil_flash(); ?>
  <?php require_once 'route.php'; ?>
</main>
<footer class="border-top border-secondary py-3 text-center text-secondary small">
  &copy; <?= date('Y') ?> SinoFilm - Halaman Admin
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/script.js"></script>
</body>
</html>
