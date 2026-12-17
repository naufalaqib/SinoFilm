<?php
// pages/rekomendasi.php - pilihan admin, rating tertinggi, populer, terbaru, dan rekomendasi per genre
$id_genre = (int) ($_GET['genre'] ?? 0);

$pilihan = $db->sql("SELECT r.catatan, f.*,
        (SELECT GROUP_CONCAT(g.nama_genre ORDER BY g.nama_genre SEPARATOR ', ')
         FROM film_genre fg JOIN genre g ON g.id_genre = fg.id_genre WHERE fg.id_film = f.id_film) AS genre_list
        FROM rekomendasi r JOIN film f ON f.id_film = r.id_film
        ORDER BY r.urutan ASC, f.judul ASC");
$rating  = query_film($db, '', [], 'f.rating DESC, f.jumlah_dilihat DESC', 4);
$populer = query_film($db, '', [], 'f.jumlah_dilihat DESC, f.rating DESC', 4);
$terbaru = query_film($db, '', [], 'f.tanggal_ditambahkan DESC, f.id_film DESC', 4);
$daftar_genre = $db->sql("SELECT * FROM genre ORDER BY nama_genre ASC");

$per_genre = [];
$nama_genre = '';
if ($id_genre > 0) {
    $g = $db->get('genre', ['id_genre' => $id_genre]);
    if ($g) {
        $nama_genre = $g['nama_genre'];
        $per_genre = query_film($db, "f.id_film IN (SELECT id_film FROM film_genre WHERE id_genre = ?)", [$id_genre], 'f.rating DESC', 8);
    }
}
?>
<div class="container py-4">
  <h1 class="h3 fw-bold mb-4"><i class="bi bi-hand-thumbs-up me-2 text-danger"></i>Rekomendasi Film</h1>

  <section class="mb-5">
    <h2 class="section-title mb-3"><i class="bi bi-award me-2"></i>Pilihan Admin</h2>
    <div class="row g-3">
      <?php if (!$pilihan) { ?><div class="col-12"><p class="text-secondary">Belum ada rekomendasi dari admin.</p></div><?php } ?>
      <?php foreach ($pilihan as $f) { ?>
        <div class="col-12 col-md-6">
          <a href="<?= BASE_URL ?>index.php?page=detail-film&id=<?= (int) $f['id_film'] ?>" class="film-card d-flex">
            <img src="<?= e(poster_url($f['poster'])) ?>" alt="" style="width:110px;object-fit:cover;aspect-ratio:2/3" loading="lazy">
            <div class="film-info">
              <h3 class="film-title"><?= e($f['judul']) ?> <small class="text-secondary">(<?= (int) $f['tahun_rilis'] ?>)</small></h3>
              <div class="film-meta mb-2"><i class="bi bi-star-fill text-warning"></i> <?= number_format($f['rating'], 1) ?> &bull; <?= e($f['genre_list']) ?></div>
              <?php if (!empty($f['catatan'])) { ?><p class="small mb-0 text-secondary">&ldquo;<?= e($f['catatan']) ?>&rdquo;</p><?php } ?>
            </div>
          </a>
        </div>
      <?php } ?>
    </div>
  </section>

  <section class="mb-5">
    <h2 class="section-title mb-3"><i class="bi bi-tags me-2"></i>Rekomendasi Berdasarkan Genre</h2>
    <div class="mb-3">
      <?php foreach ($daftar_genre as $g) { ?>
        <a class="chip <?= $id_genre == $g['id_genre'] ? 'active' : '' ?>" href="<?= BASE_URL ?>index.php?page=rekomendasi&genre=<?= (int) $g['id_genre'] ?>#per-genre"><?= e($g['nama_genre']) ?></a>
      <?php } ?>
    </div>
    <div id="per-genre">
      <?php if ($id_genre > 0 && $nama_genre !== '') {
          bagian_film('Film ' . $nama_genre . ' dengan rating tertinggi', 'bi-stars', $per_genre, BASE_URL . 'index.php?page=film&genre=' . $id_genre . '&urut=rating');
      } else { ?>
        <p class="text-secondary">Pilih salah satu genre di atas untuk melihat rekomendasinya.</p>
      <?php } ?>
    </div>
  </section>

  <?php
  bagian_film('Rating Tertinggi', 'bi-star-fill', $rating, BASE_URL . 'index.php?page=film&urut=rating');
  bagian_film('Film Populer', 'bi-fire', $populer, BASE_URL . 'index.php?page=film&urut=populer');
  bagian_film('Film Terbaru', 'bi-clock-history', $terbaru, BASE_URL . 'index.php?page=film&urut=terbaru');
  ?>
</div>
