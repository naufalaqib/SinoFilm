<?php
// admin/rekomendasi.php - mengatur film yang tampil sebagai rekomendasi
$back = BASE_URL . 'admin/index.php?page=rekomendasi';
$aksi = $_POST['aksi'] ?? '';

if ($aksi !== '') {
    csrf_check();
    if ($aksi === 'tambah') {
        $id_film = (int) ($_POST['id_film'] ?? 0);
        $urutan  = (int) ($_POST['urutan'] ?? 0);
        $catatan = trim($_POST['catatan'] ?? '');
        if (!$db->get('film', ['id_film' => $id_film])) {
            set_flash('danger', 'Pilih film terlebih dahulu.');
        } elseif ($db->countWhere('rekomendasi', ['id_film' => $id_film]) > 0) {
            set_flash('warning', 'Film tersebut sudah ada di daftar rekomendasi.');
        } else {
            $db->insert('rekomendasi', ['id_film' => $id_film, 'urutan' => $urutan, 'catatan' => $catatan === '' ? null : mb_substr($catatan, 0, 255)]);
            set_flash('success', 'Film ditambahkan ke rekomendasi.');
        }
    } elseif ($aksi === 'ubah') {
        $idr = (int) ($_POST['id_rekomendasi'] ?? 0);
        $catatan = trim($_POST['catatan'] ?? '');
        $db->save('rekomendasi', ['urutan' => (int) ($_POST['urutan'] ?? 0), 'catatan' => $catatan === '' ? null : mb_substr($catatan, 0, 255)], ['id_rekomendasi' => $idr]);
        set_flash('success', 'Rekomendasi diperbarui.');
    } elseif ($aksi === 'hapus') {
        $db->del('rekomendasi', ['id_rekomendasi' => (int) ($_POST['id_rekomendasi'] ?? 0)]);
        set_flash('success', 'Film dihapus dari rekomendasi.');
    }
    redirect($back);
}

$data = $db->sql("SELECT r.*, f.judul, f.tahun_rilis FROM rekomendasi r JOIN film f ON f.id_film = r.id_film ORDER BY r.urutan ASC, f.judul ASC");
$belum = $db->sql("SELECT id_film, judul, tahun_rilis FROM film WHERE id_film NOT IN (SELECT id_film FROM rekomendasi) ORDER BY judul");
?>
<div class="row">
  <div class="col-lg-4">
    <div class="card mb-3">
      <div class="card-header"><h3 class="card-title">Tambah Rekomendasi</h3></div>
      <form method="post" action="">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="tambah">
        <div class="card-body">
          <div class="mb-3"><label class="form-label">Film</label>
            <select name="id_film" class="form-select" required>
              <option value="">-- Pilih film --</option>
              <?php foreach ($belum as $f) { ?><option value="<?= (int) $f['id_film'] ?>"><?= e($f['judul']) ?> (<?= (int) $f['tahun_rilis'] ?>)</option><?php } ?>
            </select></div>
          <div class="mb-3"><label class="form-label">Urutan <small class="text-secondary">(kecil = tampil lebih dulu)</small></label>
            <input type="number" name="urutan" class="form-control" value="<?= count($data) + 1 ?>"></div>
          <div class="mb-3"><label class="form-label">Catatan / alasan</label>
            <input type="text" name="catatan" class="form-control" maxlength="255"></div>
        </div>
        <div class="card-footer"><button type="submit" class="btn btn-success" <?= $belum ? '' : 'disabled' ?>>Tambahkan</button></div>
      </form>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Daftar Rekomendasi</h3></div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped align-middle">
            <tr><th>Film</th><th style="width:90px">Urutan</th><th>Catatan</th><th>Opsi</th></tr>
            <?php foreach ($data as $d) { $rid = (int) $d['id_rekomendasi']; ?>
              <tr>
                <td>
                  <?= e($d['judul']) ?> <small class="text-secondary">(<?= (int) $d['tahun_rilis'] ?>)</small>
                  <!-- form ditaruh di dalam sel; input di sel lain terhubung lewat atribut form="..." -->
                  <form id="fubah<?= $rid ?>" method="post" action="">
                    <?= csrf_field() ?>
                    <input type="hidden" name="aksi" value="ubah">
                    <input type="hidden" name="id_rekomendasi" value="<?= $rid ?>">
                  </form>
                </td>
                <td><input form="fubah<?= $rid ?>" type="number" name="urutan" class="form-control form-control-sm" value="<?= (int) $d['urutan'] ?>"></td>
                <td><input form="fubah<?= $rid ?>" type="text" name="catatan" class="form-control form-control-sm" maxlength="255" value="<?= e($d['catatan']) ?>"></td>
                <td class="text-nowrap">
                  <button form="fubah<?= $rid ?>" type="submit" class="btn btn-sm btn-warning">Simpan</button>
                  <form method="post" action="" class="d-inline" data-confirm="Hapus dari rekomendasi?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="id_rekomendasi" value="<?= $rid ?>">
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php } if (!$data) { echo "<tr><td colspan='4' align='center'>Belum ada rekomendasi.</td></tr>"; } ?>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
