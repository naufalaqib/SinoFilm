<?php
// pages/detail-film.php - detail film, alur cerita, pemeran, komentar
$id = (int) ($_GET['id'] ?? 0);
$film = $db->get('film', ['id_film' => $id]);

if (!$film) {
    echo '<div class="container py-5"><div class="panel text-center">Film tidak ditemukan. <a href="' . BASE_URL . 'index.php?page=film">Kembali ke daftar film</a></div></div>';
    return;
}

// Tambah jumlah dilihat (sekali per session)
if (empty($_SESSION['dilihat'][$id])) {
    $db->exec("UPDATE film SET jumlah_dilihat = jumlah_dilihat + 1 WHERE id_film = ?", [$id]);
    $_SESSION['dilihat'][$id] = 1;
}

$genre = $db->sql("SELECT g.* FROM genre g JOIN film_genre fg ON fg.id_genre = g.id_genre WHERE fg.id_film = ? ORDER BY g.nama_genre", [$id]);
$pemeran = $db->sql("SELECT p.*, fp.nama_karakter FROM pemeran p JOIN film_pemeran fp ON fp.id_pemeran = p.id_pemeran WHERE fp.id_film = ? ORDER BY p.nama_pemeran", [$id]);
$komentar = $db->sql("SELECT k.*, u.nama_lengkap, u.username FROM komentar k JOIN users u ON u.id_user = k.id_user WHERE k.id_film = ? ORDER BY k.tanggal_komentar DESC", [$id]);
$uid = is_login() ? (int) $_SESSION['id_user'] : 0;
?>
<div class="container py-4">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= BASE_URL ?>index.php">Beranda</a></li>
      <li class="breadcrumb-item"><a href="<?= BASE_URL ?>index.php?page=film">Film</a></li>
      <li class="breadcrumb-item active"><?= e($film['judul']) ?></li>
    </ol>
  </nav>

  <div class="row g-4">
    <div class="col-md-4 col-lg-3">
      <img class="detail-poster" src="<?= e(poster_url($film['poster'])) ?>" alt="Poster <?= e($film['judul']) ?>">
    </div>
    <div class="col-md-8 col-lg-9">
      <h1 class="detail-judul"><?= e($film['judul']) ?> <small class="text-secondary fs-4">(<?= (int) $film['tahun_rilis'] ?>)</small></h1>
      <div class="mb-3">
        <?php foreach ($genre as $g) { ?>
          <a class="badge badge-genre rounded-pill" href="<?= BASE_URL ?>index.php?page=film&genre=<?= (int) $g['id_genre'] ?>"><?= e($g['nama_genre']) ?></a>
        <?php } ?>
      </div>

      <ul class="info-list mb-4">
        <li><strong>Rating</strong><span><i class="bi bi-star-fill text-warning"></i> <?= number_format($film['rating'], 1) ?> / 10</span></li>
        <li><strong>Durasi</strong><span><?= (int) $film['durasi'] ?> menit</span></li>
        <li><strong>Tahun Rilis</strong><span><?= (int) $film['tahun_rilis'] ?></span></li>
        <li><strong>Sutradara</strong><span><?= e($film['sutradara']) ?></span></li>
        <li><strong>Dilihat</strong><span><?= number_format($film['jumlah_dilihat']) ?> kali</span></li>
      </ul>

      <h2 class="h5 fw-bold">Sinopsis</h2>
      <p class="alur-teks"><?= nl2br(e($film['sinopsis'])) ?></p>
    </div>
  </div>

  <div class="panel mt-4">
    <h2 class="h5 fw-bold"><i class="bi bi-book me-2 text-danger"></i>Alur Cerita Lengkap</h2>
    <div class="alert alert-warning py-2 small"><i class="bi bi-exclamation-triangle me-1"></i>Peringatan spoiler: bagian ini menjelaskan jalan cerita secara lengkap.</div>
    <div class="alur-teks"><?= nl2br(e($film['alur_cerita'])) ?></div>
  </div>

  <div class="panel mt-4">
    <h2 class="h5 fw-bold mb-3"><i class="bi bi-people me-2 text-danger"></i>Pemeran</h2>
    <?php if (!$pemeran) { ?>
      <p class="text-secondary mb-0">Data pemeran belum tersedia.</p>
    <?php } else { ?>
      <div class="row g-3">
        <?php foreach ($pemeran as $p) { ?>
          <div class="col-4 col-sm-3 col-md-2 pemeran-item">
            <img src="<?= e(foto_url($p['foto'])) ?>" alt="<?= e($p['nama_pemeran']) ?>">
            <div class="nama"><?= e($p['nama_pemeran']) ?></div>
            <?php if (!empty($p['nama_karakter'])) { ?><div class="karakter"><?= e($p['nama_karakter']) ?></div><?php } ?>
          </div>
        <?php } ?>
      </div>
    <?php } ?>
  </div>

  <div class="panel mt-4" id="komentar">
    <h2 class="h5 fw-bold mb-3"><i class="bi bi-chat-dots me-2 text-danger"></i>Komentar (<?= count($komentar) ?>)</h2>

    <?php if (is_login()) { ?>
      <form method="post" action="<?= BASE_URL ?>index.php?page=komentar" class="mb-4">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="tambah">
        <input type="hidden" name="id_film" value="<?= $id ?>">
        <div class="mb-2">
          <textarea name="isi_komentar" class="form-control" rows="3" maxlength="1000" data-maxlength="1000" placeholder="Tulis komentarmu tentang film ini..." required></textarea>
        </div>
        <button type="submit" class="btn btn-aksen btn-sm"><i class="bi bi-send"></i> Kirim Komentar</button>
      </form>
    <?php } else { ?>
      <div class="alert alert-secondary d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span>Login terlebih dahulu untuk memberikan komentar.</span>
        <a class="btn btn-aksen btn-sm" href="<?= BASE_URL ?>index.php?page=login&redirect=<?= urlencode(BASE_URL . 'index.php?page=detail-film&id=' . $id) ?>">Login</a>
      </div>
    <?php } ?>

    <?php if (!$komentar) { ?>
      <p class="text-secondary mb-0">Belum ada komentar. Jadilah yang pertama!</p>
    <?php } foreach ($komentar as $k) { ?>
      <div class="komentar-item d-flex gap-3">
        <div class="avatar"><?= e(strtoupper(mb_substr($k['nama_lengkap'], 0, 1))) ?></div>
        <div class="flex-grow-1">
          <div class="d-flex justify-content-between flex-wrap">
            <strong><?= e($k['nama_lengkap']) ?> <small class="text-secondary fw-normal">@<?= e($k['username']) ?></small></strong>
            <small class="text-secondary"><?= tanggal_indo($k['tanggal_komentar'], true) ?></small>
          </div>
          <p class="mb-1"><?= nl2br(e($k['isi_komentar'])) ?></p>

          <?php if ($uid === (int) $k['id_user']) { ?>
            <div class="d-flex gap-2">
              <a class="btn btn-sm btn-outline-secondary" href="<?= BASE_URL ?>index.php?page=komentar&aksi=edit&id=<?= (int) $k['id_komentar'] ?>"><i class="bi bi-pencil"></i> Edit</a>
              <form method="post" action="<?= BASE_URL ?>index.php?page=komentar" data-confirm="Hapus komentar ini?">
                <?= csrf_field() ?>
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="id_komentar" value="<?= (int) $k['id_komentar'] ?>">
                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
              </form>
            </div>
          <?php } ?>
        </div>
      </div>
    <?php } ?>
  </div>
</div>
