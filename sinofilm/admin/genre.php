<?php
// admin/genre.php - tambah, edit, hapus genre dalam satu halaman
$aksi = $_POST['aksi'] ?? '';
$back = BASE_URL . 'admin/index.php?page=genre';

if ($aksi !== '') {
    csrf_check();
    $idg = (int) ($_POST['id_genre'] ?? 0);

    if ($aksi === 'simpan') {
        $nama = trim($_POST['tnama'] ?? '');
        if ($nama === '' || mb_strlen($nama) > 50) {
            set_flash('danger', 'Nama genre wajib diisi (maksimal 50 karakter).');
            redirect($back . ($idg ? '&edit=' . $idg : ''));
        }
        $dobel = $db->sql("SELECT id_genre FROM genre WHERE nama_genre = ? AND id_genre <> ? LIMIT 1", [$nama, $idg]);
        if ($dobel) {
            set_flash('danger', 'Genre "' . $nama . '" sudah ada.');
            redirect($back . ($idg ? '&edit=' . $idg : ''));
        }
        if ($idg > 0) {
            $db->save('genre', ['nama_genre' => $nama], ['id_genre' => $idg]);
        } else {
            $db->insert('genre', ['nama_genre' => $nama]);
        }
        set_flash('success', 'Genre berhasil disimpan.');
    } elseif ($aksi === 'hapus') {
        $db->del('genre', ['id_genre' => $idg]);
        set_flash('success', 'Genre berhasil dihapus.');
    }
    redirect($back);
}

$edit = null;
if (!empty($_GET['edit'])) {
    $edit = $db->get('genre', ['id_genre' => (int) $_GET['edit']]);
}
$data = $db->sql("SELECT g.*, COUNT(fg.id_film) AS jumlah FROM genre g LEFT JOIN film_genre fg ON fg.id_genre = g.id_genre GROUP BY g.id_genre ORDER BY g.nama_genre");
?>
<div class="row">
  <div class="col-lg-4">
    <div class="card mb-3">
      <div class="card-header"><h3 class="card-title"><?= $edit ? 'Edit' : 'Tambah' ?> Genre</h3></div>
      <form method="post" action="">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="simpan">
        <input type="hidden" name="id_genre" value="<?= $edit ? (int) $edit['id_genre'] : 0 ?>">
        <div class="card-body">
          <label class="form-label">Nama Genre</label>
          <input type="text" name="tnama" class="form-control" maxlength="50" value="<?= e($edit['nama_genre'] ?? '') ?>" required>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-success">Simpan</button>
          <?php if ($edit) { echo '<a href="index.php?page=genre" class="btn btn-secondary">Batal</a>'; } ?>
        </div>
      </form>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Daftar Genre</h3></div>
      <div class="card-body">
        <table class="table table-hover table-striped">
          <tr><th>No</th><th>Nama Genre</th><th>Jumlah Film</th><th>Opsi</th></tr>
          <?php $n = 0; foreach ($data as $d) { $n++; ?>
            <tr>
              <td><?= $n ?></td>
              <td><?= e($d['nama_genre']) ?></td>
              <td><?= (int) $d['jumlah'] ?></td>
              <td>
                <a href="index.php?page=genre&edit=<?= (int) $d['id_genre'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <form method="post" action="" class="d-inline" data-confirm="Hapus genre ini? Relasinya dengan film ikut dihapus.">
                  <?= csrf_field() ?>
                  <input type="hidden" name="aksi" value="hapus">
                  <input type="hidden" name="id_genre" value="<?= (int) $d['id_genre'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          <?php } if ($n == 0) { echo "<tr><td colspan='4' align='center'>Belum ada genre.</td></tr>"; } ?>
        </table>
      </div>
    </div>
  </div>
</div>
