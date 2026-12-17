<?php
// admin/pemeran.php - tambah, edit, hapus pemeran (+ upload foto)
$aksi = $_POST['aksi'] ?? '';
$back = BASE_URL . 'admin/index.php?page=pemeran';

if ($aksi !== '') {
    csrf_check();
    $idp = (int) ($_POST['id_pemeran'] ?? 0);

    if ($aksi === 'simpan') {
        $nama = trim($_POST['tnama'] ?? '');
        $bio  = trim($_POST['tbio'] ?? '');
        $lama = $idp > 0 ? $db->get('pemeran', ['id_pemeran' => $idp]) : false;
        $urlBalik = $back . ($idp ? '&edit=' . $idp : '');

        if ($nama === '' || mb_strlen($nama) > 100) {
            set_flash('danger', 'Nama pemeran wajib diisi (maksimal 100 karakter).');
            redirect($urlBalik);
        }
        $foto = upload_gambar($_FILES['tfoto'] ?? null, 'pemeran', $errUp, 1024);
        if ($errUp !== '') {
            set_flash('danger', $errUp);
            redirect($urlBalik);
        }

        $set = ['nama_pemeran' => $nama, 'biografi' => $bio === '' ? null : $bio];
        if ($foto) { $set['foto'] = $foto; }

        if ($lama) {
            $db->save('pemeran', $set, ['id_pemeran' => $idp]);
            if ($foto && $lama['foto']) { hapus_file('pemeran', $lama['foto']); }
        } else {
            $db->insert('pemeran', $set);
        }
        set_flash('success', 'Data pemeran berhasil disimpan.');
    } elseif ($aksi === 'hapus') {
        $lama = $db->get('pemeran', ['id_pemeran' => $idp]);
        if ($lama) {
            $db->del('pemeran', ['id_pemeran' => $idp]);
            hapus_file('pemeran', $lama['foto']);
            set_flash('success', 'Pemeran berhasil dihapus.');
        }
    }
    redirect($back);
}

$edit = null;
if (!empty($_GET['edit'])) {
    $edit = $db->get('pemeran', ['id_pemeran' => (int) $_GET['edit']]);
}
$tcari = trim($_GET['tcari'] ?? '');
if ($tcari === '') {
    $data = $db->sql("SELECT p.*, (SELECT COUNT(*) FROM film_pemeran fp WHERE fp.id_pemeran = p.id_pemeran) AS jumlah FROM pemeran p ORDER BY p.nama_pemeran");
} else {
    $data = $db->sql("SELECT p.*, (SELECT COUNT(*) FROM film_pemeran fp WHERE fp.id_pemeran = p.id_pemeran) AS jumlah FROM pemeran p WHERE p.nama_pemeran LIKE ? ORDER BY p.nama_pemeran", ['%' . addcslashes($tcari, '%_') . '%']);
}
?>
<div class="row">
  <div class="col-lg-4">
    <div class="card mb-3">
      <div class="card-header"><h3 class="card-title"><?= $edit ? 'Edit' : 'Tambah' ?> Pemeran</h3></div>
      <form method="post" action="" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="simpan">
        <input type="hidden" name="id_pemeran" value="<?= $edit ? (int) $edit['id_pemeran'] : 0 ?>">
        <div class="card-body">
          <div class="mb-3"><label class="form-label">Nama Pemeran</label>
            <input type="text" name="tnama" class="form-control" maxlength="100" value="<?= e($edit['nama_pemeran'] ?? '') ?>" required></div>
          <div class="mb-3"><label class="form-label">Foto <small class="text-secondary">(maks 1 MB)</small></label><br>
            <img id="previewFoto" src="<?= e(foto_url($edit['foto'] ?? null)) ?>" alt="" class="rounded-circle mb-2" width="80" height="80" style="object-fit:cover">
            <input type="file" name="tfoto" class="form-control" accept="image/jpeg,image/png,image/webp" data-preview="#previewFoto"></div>
          <div class="mb-3"><label class="form-label">Biografi singkat</label>
            <textarea name="tbio" class="form-control" rows="3"><?= e($edit['biografi'] ?? '') ?></textarea></div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-success">Simpan</button>
          <?php if ($edit) { echo '<a href="index.php?page=pemeran" class="btn btn-secondary">Batal</a>'; } ?>
        </div>
      </form>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Daftar Pemeran</h3></div>
      <div class="card-body">
        <form method="get" action="index.php" class="row g-2 mb-3">
          <input type="hidden" name="page" value="pemeran">
          <div class="col-md-6"><input type="text" name="tcari" class="form-control" placeholder="Cari nama pemeran..." value="<?= e($tcari) ?>"></div>
          <div class="col-auto"><input type="submit" value="Cari!" class="btn btn-success"></div>
        </form>
        <div class="table-responsive">
          <table class="table table-hover table-striped align-middle">
            <tr><th>No</th><th>Foto</th><th>Nama</th><th>Film</th><th>Opsi</th></tr>
            <?php $n = 0; foreach ($data as $d) { $n++; ?>
              <tr>
                <td><?= $n ?></td>
                <td><img src="<?= e(foto_url($d['foto'])) ?>" alt="" width="40" height="40" class="rounded-circle" style="object-fit:cover"></td>
                <td><?= e($d['nama_pemeran']) ?></td>
                <td><?= (int) $d['jumlah'] ?></td>
                <td class="text-nowrap">
                  <a href="index.php?page=pemeran&edit=<?= (int) $d['id_pemeran'] ?>" class="btn btn-warning btn-sm">Edit</a>
                  <form method="post" action="" class="d-inline" data-confirm="Hapus pemeran ini?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="id_pemeran" value="<?= (int) $d['id_pemeran'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php } if ($n == 0) { echo "<tr><td colspan='5' align='center'>Tidak ada data pemeran.</td></tr>"; } ?>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
