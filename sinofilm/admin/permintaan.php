<?php
// admin/permintaan.php - melihat permintaan sinopsis, ubah status, hapus
$back = BASE_URL . 'admin/index.php?page=permintaan';
$aksi = $_POST['aksi'] ?? '';

if ($aksi !== '') {
    csrf_check();
    $idr = (int) ($_POST['id_permintaan'] ?? 0);
    if ($aksi === 'status') {
        $status = $_POST['status'] ?? '';
        if (in_array($status, ['Menunggu', 'Diproses', 'Selesai'], true)) {
            $db->save('permintaan_sinopsis', ['status' => $status], ['id_permintaan' => $idr]);
            set_flash('success', 'Status permintaan diubah menjadi ' . $status . '.');
        }
    } elseif ($aksi === 'hapus') {
        $db->del('permintaan_sinopsis', ['id_permintaan' => $idr]);
        set_flash('success', 'Permintaan berhasil dihapus.');
    }
    redirect($back . (isset($_GET['status']) ? '&status=' . urlencode($_GET['status']) : ''));
}

$filter = $_GET['status'] ?? '';
$sql = "SELECT pr.*, u.nama_lengkap, u.username FROM permintaan_sinopsis pr JOIN users u ON u.id_user = pr.id_user";
if (in_array($filter, ['Menunggu', 'Diproses', 'Selesai'], true)) {
    $data = $db->sql($sql . " WHERE pr.status = ? ORDER BY pr.tanggal_permintaan DESC", [$filter]);
} else {
    $filter = '';
    $data = $db->sql($sql . " ORDER BY FIELD(pr.status,'Menunggu','Diproses','Selesai'), pr.tanggal_permintaan DESC");
}
?>
<div class="card">
  <div class="card-header"><h3 class="card-title">Permintaan Sinopsis dari Pengguna</h3></div>
  <div class="card-body">
    <div class="mb-3">
      <a href="index.php?page=permintaan" class="btn btn-sm <?= $filter == '' ? 'btn-primary' : 'btn-outline-primary' ?>">Semua</a>
      <?php foreach (['Menunggu', 'Diproses', 'Selesai'] as $s) { ?>
        <a href="index.php?page=permintaan&status=<?= $s ?>" class="btn btn-sm <?= $filter == $s ? 'btn-primary' : 'btn-outline-primary' ?>"><?= $s ?></a>
      <?php } ?>
    </div>
    <div class="table-responsive">
      <table class="table table-hover table-striped align-middle">
        <tr><th>No</th><th>Pengguna</th><th>Judul Film</th><th>Keterangan</th><th>Tanggal</th><th>Status</th><th>Opsi</th></tr>
        <?php $n = 0; foreach ($data as $d) { $n++; ?>
          <tr>
            <td><?= $n ?></td>
            <td><?= e($d['nama_lengkap']) ?><div class="small text-secondary">@<?= e($d['username']) ?></div></td>
            <td><?= e($d['judul_film']) ?><?= $d['tahun_rilis'] ? ' (' . (int) $d['tahun_rilis'] . ')' : '' ?></td>
            <td style="max-width:300px"><?= nl2br(e($d['keterangan'])) ?></td>
            <td><?= tanggal_indo($d['tanggal_permintaan'], true) ?></td>
            <td>
              <form method="post" action="" class="d-flex gap-1">
                <?= csrf_field() ?>
                <input type="hidden" name="aksi" value="status">
                <input type="hidden" name="id_permintaan" value="<?= (int) $d['id_permintaan'] ?>">
                <select name="status" class="form-select form-select-sm" style="min-width:110px">
                  <?php foreach (['Menunggu', 'Diproses', 'Selesai'] as $s) { ?>
                    <option value="<?= $s ?>" <?= $d['status'] == $s ? 'selected' : '' ?>><?= $s ?></option>
                  <?php } ?>
                </select>
                <button type="submit" class="btn btn-sm btn-success">Ubah</button>
              </form>
            </td>
            <td>
              <form method="post" action="" data-confirm="Hapus permintaan ini?">
                <?= csrf_field() ?>
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="id_permintaan" value="<?= (int) $d['id_permintaan'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
        <?php } if ($n == 0) { echo "<tr><td colspan='7' align='center'>Tidak ada permintaan.</td></tr>"; } ?>
      </table>
    </div>
  </div>
</div>
