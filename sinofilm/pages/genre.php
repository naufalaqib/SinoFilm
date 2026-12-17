<?php
// pages/genre.php - daftar genre beserta jumlah film
$daftar = $db->sql("SELECT g.*, COUNT(fg.id_film) AS jumlah
                    FROM genre g LEFT JOIN film_genre fg ON fg.id_genre = g.id_genre
                    GROUP BY g.id_genre ORDER BY g.nama_genre ASC");
?>
<div class="container py-4">
  <h1 class="h3 fw-bold mb-3"><i class="bi bi-tags me-2 text-danger"></i>Genre Film</h1>
  <div class="row g-3">
    <?php foreach ($daftar as $g) { ?>
      <div class="col-6 col-md-4 col-lg-3">
        <a class="genre-card" href="<?= BASE_URL ?>index.php?page=film&genre=<?= (int) $g['id_genre'] ?>">
          <div class="h5 mb-1"><?= e($g['nama_genre']) ?></div>
          <small class="text-secondary"><?= (int) $g['jumlah'] ?> film</small>
        </a>
      </div>
    <?php } ?>
  </div>
</div>
