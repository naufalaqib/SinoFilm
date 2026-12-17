<?php
// pages/film.php - daftar semua film + pencarian judul + filter genre + urutan + halaman
$q        = trim($_GET['q'] ?? '');
$id_genre = (int) ($_GET['genre'] ?? 0);
$urut     = $_GET['urut'] ?? 'terbaru';
$per      = 12;

$urutan = [
    'terbaru' => 'f.tanggal_ditambahkan DESC, f.id_film DESC',
    'rating'  => 'f.rating DESC',
    'populer' => 'f.jumlah_dilihat DESC',
    'judul'   => 'f.judul ASC',
];
if (!isset($urutan[$urut])) {
    $urut = 'terbaru';
}

$where = [];
$params = [];
if ($q !== '') {
    $where[] = "f.judul LIKE ?";
    $params[] = '%' . addcslashes($q, '%_') . '%';
}
if ($id_genre > 0) {
    $where[] = "f.id_film IN (SELECT id_film FROM film_genre WHERE id_genre = ?)";
    $params[] = $id_genre;
}
$w = implode(' AND ', $where);

$hasil = $db->sql("SELECT COUNT(*) AS n FROM film f" . ($w !== '' ? " WHERE $w" : ''), $params);
$total = (int) $hasil[0]['n'];
$jml_halaman = max(1, (int) ceil($total / $per));
$hal = min(max(1, (int) ($_GET['hal'] ?? 1)), $jml_halaman);

$data = query_film($db, $w, $params, $urutan[$urut], $per, ($hal - 1) * $per);
$daftar_genre = $db->sql("SELECT * FROM genre ORDER BY nama_genre ASC");
?>
<div class="container py-4">
  <h1 class="h3 fw-bold mb-3"><i class="bi bi-collection-play me-2 text-danger"></i>Daftar Film</h1>

  <form class="row g-2 mb-4" method="get" action="<?= BASE_URL ?>index.php">
    <input type="hidden" name="page" value="film">
    <div class="col-md-5">
      <input type="search" name="q" class="form-control" placeholder="Cari judul film..." value="<?= e($q) ?>">
    </div>
    <div class="col-6 col-md-3">
      <select name="genre" class="form-select">
        <option value="0">Semua Genre</option>
        <?php foreach ($daftar_genre as $g) { ?>
          <option value="<?= (int) $g['id_genre'] ?>" <?= $id_genre == $g['id_genre'] ? 'selected' : '' ?>><?= e($g['nama_genre']) ?></option>
        <?php } ?>
      </select>
    </div>
    <div class="col-6 col-md-2">
      <select name="urut" class="form-select">
        <option value="terbaru" <?= $urut == 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
        <option value="rating" <?= $urut == 'rating' ? 'selected' : '' ?>>Rating tertinggi</option>
        <option value="populer" <?= $urut == 'populer' ? 'selected' : '' ?>>Terpopuler</option>
        <option value="judul" <?= $urut == 'judul' ? 'selected' : '' ?>>Judul A-Z</option>
      </select>
    </div>
    <div class="col-12 col-md-2 d-grid">
      <button class="btn btn-aksen" type="submit"><i class="bi bi-funnel"></i> Terapkan</button>
    </div>
  </form>

  <p class="text-secondary">Ditemukan <strong><?= $total ?></strong> film.</p>

  <div class="row g-3">
    <?php if ($total === 0) { ?>
      <div class="col-12">
        <div class="panel text-center">
          <p class="mb-2">Film tidak ditemukan.</p>
          <a href="<?= BASE_URL ?>index.php?page=permintaan" class="btn btn-outline-aksen btn-sm">Minta sinopsis film ini</a>
        </div>
      </div>
    <?php } else { foreach ($data as $f) { kartu_film($f); } } ?>
  </div>

  <?php if ($jml_halaman > 1) { ?>
    <nav class="mt-4" aria-label="Halaman">
      <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $jml_halaman; $i++) {
            $link = BASE_URL . 'index.php?' . http_build_query(array_merge($_GET, ['hal' => $i])); ?>
          <li class="page-item <?= $i == $hal ? 'active' : '' ?>"><a class="page-link" href="<?= e($link) ?>"><?= $i ?></a></li>
        <?php } ?>
      </ul>
    </nav>
  <?php } ?>
</div>
