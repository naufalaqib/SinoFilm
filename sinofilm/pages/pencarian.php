<?php
// pages/pencarian.php - cari berdasarkan judul, genre, atau nama pemeran
$q  = trim($_GET['q'] ?? '');
$by = $_GET['by'] ?? 'semua';
$data = [];

if ($q !== '') {
    $like = '%' . addcslashes($q, '%_') . '%';
    $w_judul   = "f.judul LIKE ?";
    $w_genre   = "f.id_film IN (SELECT fg.id_film FROM film_genre fg JOIN genre g ON g.id_genre = fg.id_genre WHERE g.nama_genre LIKE ?)";
    $w_pemeran = "f.id_film IN (SELECT fp.id_film FROM film_pemeran fp JOIN pemeran p ON p.id_pemeran = fp.id_pemeran WHERE p.nama_pemeran LIKE ?)";

    if ($by === 'judul') {
        $data = query_film($db, $w_judul, [$like], 'f.rating DESC');
    } elseif ($by === 'genre') {
        $data = query_film($db, $w_genre, [$like], 'f.rating DESC');
    } elseif ($by === 'pemeran') {
        $data = query_film($db, $w_pemeran, [$like], 'f.rating DESC');
    } else {
        $by = 'semua';
        $data = query_film($db, "($w_judul OR $w_genre OR $w_pemeran)", [$like, $like, $like], 'f.rating DESC');
    }
}
?>
<div class="container py-4">
  <h1 class="h3 fw-bold mb-3"><i class="bi bi-search me-2 text-danger"></i>Pencarian Film</h1>

  <form class="row g-2 mb-4" method="get" action="<?= BASE_URL ?>index.php">
    <input type="hidden" name="page" value="pencarian">
    <div class="col-md-7"><input type="search" name="q" class="form-control" value="<?= e($q) ?>" placeholder="Ketik judul, genre, atau nama pemeran..." required></div>
    <div class="col-8 col-md-3">
      <select name="by" class="form-select">
        <option value="semua" <?= $by == 'semua' ? 'selected' : '' ?>>Semua</option>
        <option value="judul" <?= $by == 'judul' ? 'selected' : '' ?>>Judul</option>
        <option value="genre" <?= $by == 'genre' ? 'selected' : '' ?>>Genre</option>
        <option value="pemeran" <?= $by == 'pemeran' ? 'selected' : '' ?>>Pemeran</option>
      </select>
    </div>
    <div class="col-4 col-md-2 d-grid"><button class="btn btn-aksen" type="submit">Cari</button></div>
  </form>

  <?php if ($q === '') { ?>
    <p class="text-secondary">Masukkan kata kunci untuk mulai mencari.</p>
  <?php } else { ?>
    <p class="text-secondary">Hasil untuk <strong>&ldquo;<?= e($q) ?>&rdquo;</strong>: <?= count($data) ?> film.</p>
    <div class="row g-3">
      <?php if (!$data) { ?>
        <div class="col-12"><div class="panel text-center">
          <p class="mb-2">Tidak ada film yang cocok.</p>
          <a class="btn btn-outline-aksen btn-sm" href="<?= BASE_URL ?>index.php?page=permintaan">Ajukan permintaan sinopsis</a>
        </div></div>
      <?php } else { foreach ($data as $f) { kartu_film($f); } } ?>
    </div>
  <?php } ?>
</div>
