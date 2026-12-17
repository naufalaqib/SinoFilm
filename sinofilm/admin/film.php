<?php
// admin/film.php - daftar film, pencarian, dan hapus film
if (($_POST['aksi'] ?? '') === 'hapus') {
    csrf_check();
    $id = (int) ($_POST['id_film'] ?? 0);
    $f = $db->get('film', ['id_film' => $id]);
    if ($f) {
        $db->del('film', ['id_film' => $id]);        // genre, pemeran, komentar, rekomendasi ikut terhapus (CASCADE)
        hapus_file('poster', $f['poster']);
        set_flash('success', 'Film "' . $f['judul'] . '" berhasil dihapus.');
    }
    redirect(BASE_URL . 'admin/index.php?page=film');
}

$tcari = trim($_GET['tcari'] ?? '');
if ($tcari === '') {
    $data = query_film($db, '', [], 'f.id_film DESC');
} else {
    $data = query_film($db, 'f.judul LIKE ?', ['%' . addcslashes($tcari, '%_') . '%'], 'f.id_film DESC');
}
?>
<div class="card">
  <div class="card-header"><h3 class="card-title">Data Film</h3></div>
  <div class="card-body">
    <form method="get" action="index.php" class="row g-2 mb-3">
      <input type="hidden" name="page" value="film">
      <div class="col-auto"><a href="index.php?page=form-film" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Film</a></div>
      <div class="col-md-4"><input type="text" name="tcari" class="form-control" placeholder="Cari judul film..." value="<?= e($tcari) ?>"></div>
      <div class="col-auto"><input type="submit" value="Cari!" class="btn btn-success"></div>
    </form>

    <div class="table-responsive">
      <table class="table table-hover table-striped align-middle">
        <tr><th>No</th><th>Poster</th><th>Judul</th><th>Tahun</th><th>Genre</th><th>Rating</th><th>Dilihat</th><th>Opsi</th></tr>
        <?php
        $n = 0;
        foreach ($data as $d) {
            $n++; ?>
          <tr>
            <td><?= $n ?></td>
            <td><img src="<?= e(poster_url($d['poster'])) ?>" alt="" width="45" class="rounded"></td>
            <td><?= e($d['judul']) ?><div class="small text-secondary"><?= e($d['sutradara']) ?></div></td>
            <td><?= (int) $d['tahun_rilis'] ?></td>
            <td><?= e($d['genre_list']) ?></td>
            <td><?= number_format($d['rating'], 1) ?></td>
            <td><?= (int) $d['jumlah_dilihat'] ?></td>
            <td class="text-nowrap">
              <a href="index.php?page=form-film&id=<?= (int) $d['id_film'] ?>" class="btn btn-warning btn-sm">Edit</a>
              <form method="post" action="" class="d-inline" data-confirm="Hapus film ini beserta komentarnya?">
                <?= csrf_field() ?>
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="id_film" value="<?= (int) $d['id_film'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
        <?php }
        if ($n == 0) {
            echo "<tr><td colspan='8' align='center'>Tidak ada data film.</td></tr>";
        } else {
            echo "<tr><td colspan='8' align='center'>Ditampilkan <b>$n</b> film.</td></tr>";
        } ?>
      </table>
    </div>
  </div>
</div>
