<?php
// pages/beranda.php - halaman utama
$rekomendasi = query_film($db, "f.id_film IN (SELECT id_film FROM rekomendasi)", [],
    "(SELECT r.urutan FROM rekomendasi r WHERE r.id_film = f.id_film) ASC, f.judul ASC", 4);
$terbaru = query_film($db, '', [], 'f.tanggal_ditambahkan DESC, f.id_film DESC', 4);
$populer = query_film($db, '', [], 'f.jumlah_dilihat DESC, f.rating DESC', 4);
?>
<section class="hero">
  <div class="container">
    <h1>Temukan Cerita di Balik <span>Setiap Film</span></h1>
    <p class="lead">SinoFilm menyediakan sinopsis, alur cerita lengkap, informasi pemeran, genre, dan rekomendasi film untukmu.</p>
    <form class="hero-search" action="<?= BASE_URL ?>index.php" method="get">
      <input type="hidden" name="page" value="pencarian">
      <div class="input-group input-group-lg">
        <input type="search" name="q" class="form-control" placeholder="Cari judul, genre, atau pemeran...">
        <button class="btn btn-aksen" type="submit"><i class="bi bi-search"></i> Cari</button>
      </div>
    </form>
  </div>
</section>

<div class="container py-4">
  <?php
  bagian_film('Rekomendasi Untukmu', 'bi-hand-thumbs-up-fill', $rekomendasi, BASE_URL . 'index.php?page=rekomendasi');
  bagian_film('Film Terbaru', 'bi-clock-history', $terbaru, BASE_URL . 'index.php?page=film&urut=terbaru');
  bagian_film('Film Populer', 'bi-fire', $populer, BASE_URL . 'index.php?page=film&urut=populer');
  ?>

  <section class="mb-4">
    <div class="row g-3">
      <div class="col-md-4"><div class="fitur-box"><i class="bi bi-journal-text"></i><h3 class="h5 mt-2">Sinopsis &amp; Alur Lengkap</h3><p class="text-secondary mb-0">Baca ringkasan dan alur cerita film sebelum atau sesudah menonton.</p></div></div>
      <div class="col-md-4"><div class="fitur-box"><i class="bi bi-chat-dots"></i><h3 class="h5 mt-2">Diskusi Lewat Komentar</h3><p class="text-secondary mb-0">Login dan bagikan pendapatmu di halaman detail setiap film.</p></div></div>
      <div class="col-md-4"><div class="fitur-box"><i class="bi bi-inbox"></i><h3 class="h5 mt-2">Minta Sinopsis Film</h3><p class="text-secondary mb-0">Film favoritmu belum ada? <a href="<?= BASE_URL ?>index.php?page=permintaan">Ajukan permintaan</a> sekarang.</p></div></div>
    </div>
  </section>
</div>
