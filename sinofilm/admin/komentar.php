<?php
// admin/komentar.php - melihat dan menghapus komentar
if (($_POST['aksi'] ?? '') === 'hapus') {
    csrf_check();
    $db->del('komentar', ['id_komentar' => (int) ($_POST['id_komentar'] ?? 0)]);
    set_flash('success', 'Komentar berhasil dihapus.');
    redirect(BASE_URL . 'admin/index.php?page=komentar');
}

$tcari = trim($_GET['tcari'] ?? '');
$sql = "SELECT k.*, u.nama_lengkap, u.username, f.judul
        FROM komentar k JOIN users u ON u.id_user = k.id_user JOIN film f ON f.id_film = k.id_film";
if ($tcari === '') {
    $data = $db->sql($sql . " ORDER BY k.tanggal_komentar DESC");
} else {
    $like = '%' . addcslashes($tcari, '%_') . '%';
    $data = $db->sql($sql . " WHERE k.isi_komentar LIKE ? OR u.username LIKE ? OR f.judul LIKE ? ORDER BY k.tanggal_komentar DESC", [$like, $like, $like]);
}
?>
<div class="card">
  <div class="card-header"><h3 class="card-title">Komentar Pengguna</h3></div>
  <div class="card-body">
    <form method="get" action="index.php" class="row g-2 mb-3">
      <input type="hidden" name="page" value="komentar">
      <div class="col-md-4"><input type="text" name="tcari" class="form-control" placeholder="Cari isi, pengguna, atau film..." value="<?= e($tcari) ?>"></div>
      <div class="col-auto"><input type="submit" value="Cari!" class="btn btn-success"></div>
    </form>
    <div class="table-responsive">
      <table class="table table-hover table-striped align-middle">
        <tr><th>No</th><th>Pengguna</th><th>Film</th><th>Komentar</th><th>Tanggal</th><th>Opsi</th></tr>
        <?php $n = 0; foreach ($data as $d) { $n++; ?>
          <tr>
            <td><?= $n ?></td>
            <td><?= e($d['nama_lengkap']) ?><div class="small text-secondary">@<?= e($d['username']) ?></div></td>
            <td><?= e($d['judul']) ?></td>
            <td style="max-width:360px"><?= nl2br(e($d['isi_komentar'])) ?></td>
            <td><?= tanggal_indo($d['tanggal_komentar'], true) ?></td>
            <td>
              <form method="post" action="" data-confirm="Hapus komentar ini?">
                <?= csrf_field() ?>
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="id_komentar" value="<?= (int) $d['id_komentar'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
        <?php } if ($n == 0) { echo "<tr><td colspan='6' align='center'>Tidak ada komentar.</td></tr>"; } ?>
      </table>
    </div>
  </div>
</div>
