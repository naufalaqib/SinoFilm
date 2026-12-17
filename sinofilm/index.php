<?php
// index.php - kerangka halaman publik (navbar, isi, footer)
// Isi halaman dipilih oleh pages/route.php lewat ?page=...
ob_start();                         // agar header("Location") tetap bisa dipakai di dalam halaman
require_once 'config.php';
$db = new Database();
$p = $_GET['page'] ?? 'beranda';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SinoFilm | Sinopsis &amp; Alur Cerita Film</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-sino sticky-top">
  <div class="container">
    <a class="navbar-brand" href="<?= BASE_URL ?>index.php"><i class="bi bi-film me-1"></i>Sino<span>Film</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama" aria-label="Menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menuUtama">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link <?= $p == 'beranda' ? 'active' : '' ?>" href="<?= BASE_URL ?>index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link <?= in_array($p, ['film', 'detail-film']) ? 'active' : '' ?>" href="<?= BASE_URL ?>index.php?page=film">Daftar Film</a></li>
        <li class="nav-item"><a class="nav-link <?= $p == 'genre' ? 'active' : '' ?>" href="<?= BASE_URL ?>index.php?page=genre">Genre</a></li>
        <li class="nav-item"><a class="nav-link <?= $p == 'rekomendasi' ? 'active' : '' ?>" href="<?= BASE_URL ?>index.php?page=rekomendasi">Rekomendasi</a></li>
        <li class="nav-item"><a class="nav-link <?= $p == 'permintaan' ? 'active' : '' ?>" href="<?= BASE_URL ?>index.php?page=permintaan">Minta Sinopsis</a></li>
      </ul>

      <form class="d-flex me-lg-3 mb-2 mb-lg-0" action="<?= BASE_URL ?>index.php" method="get">
        <input type="hidden" name="page" value="pencarian">
        <input class="form-control form-control-sm me-2" type="search" name="q" placeholder="Cari film..." value="<?= e($_GET['q'] ?? '') ?>">
        <button class="btn btn-sm btn-aksen" type="submit"><i class="bi bi-search"></i></button>
      </form>

      <ul class="navbar-nav">
        <?php if (is_login()) { ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle me-1"></i><?= e($_SESSION['nama_lengkap']) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
              <?php if (is_admin()) { ?>
                <li><a class="dropdown-item" href="<?= BASE_URL ?>admin/"><i class="bi bi-speedometer2 me-2"></i>Panel Admin</a></li>
              <?php } ?>
              <li><a class="dropdown-item" href="<?= BASE_URL ?>index.php?page=permintaan"><i class="bi bi-inbox me-2"></i>Permintaan Saya</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= BASE_URL ?>logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
            </ul>
          </li>
        <?php } else { ?>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>index.php?page=login">Login</a></li>
          <li class="nav-item"><a class="btn btn-sm btn-aksen ms-lg-2" href="<?= BASE_URL ?>index.php?page=register">Daftar</a></li>
        <?php } ?>
      </ul>
    </div>
  </div>
</nav>

<main>
  <?php if (!empty($_SESSION['flash'])) { ?>
    <div class="container pt-3"><?php tampil_flash(); ?></div>
  <?php } ?>

  <?php require_once 'pages/route.php'; ?>
</main>

<footer class="footer-sino mt-5 py-4">
  <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
    <div><strong>SinoFilm</strong> &mdash; sinopsis, alur cerita, dan rekomendasi film.</div>
    <div>&copy; <?= date('Y') ?> SinoFilm. Dibuat dengan PHP Native &amp; MySQL.</div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/script.js"></script>
</body>
</html>
