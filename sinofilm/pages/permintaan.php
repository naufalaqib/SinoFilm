<?php
// pages/permintaan.php - kirim permintaan sinopsis + riwayat permintaan milik sendiri
require_login();
$uid = (int) $_SESSION['id_user'];
$errors = [];
$tjudul = $ttahun = $tket = '';

if (isset($_POST['ckirim'])) {
    csrf_check();
    $tjudul = trim($_POST['tjudul'] ?? '');
    $ttahun = trim($_POST['ttahun'] ?? '');
    $tket   = trim($_POST['tket'] ?? '');

    if ($tjudul === '' || mb_strlen($tjudul) > 150) {
        $errors[] = 'Judul film wajib diisi (maksimal 150 karakter).';
    }
    if ($ttahun !== '' && (!ctype_digit($ttahun) || $ttahun < 1888 || $ttahun > (int) date('Y') + 5)) {
        $errors[] = 'Tahun rilis tidak valid.';
    }
    if ($tket === '' || mb_strlen($tket) > 1000) {
        $errors[] = 'Keterangan wajib diisi (maksimal 1000 karakter).';
    }

    if (!$errors) {
        $ada = $db->sql("SELECT id_film FROM film WHERE LOWER(judul) = LOWER(?) LIMIT 1", [$tjudul]);
        if ($ada) {
            set_flash('info', 'Film tersebut sudah tersedia di SinoFilm.');
            redirect(BASE_URL . 'index.php?page=detail-film&id=' . (int) $ada[0]['id_film']);
        }
        $db->insert('permintaan_sinopsis', [
            'id_user'     => $uid,
            'judul_film'  => $tjudul,
            'tahun_rilis' => $ttahun === '' ? null : (int) $ttahun,
            'keterangan'  => $tket,
        ]);
        set_flash('success', 'Permintaan berhasil dikirim. Admin akan segera memprosesnya.');
        redirect(BASE_URL . 'index.php?page=permintaan');
    }
}

$riwayat = $db->sql("SELECT * FROM permintaan_sinopsis WHERE id_user = ? ORDER BY tanggal_permintaan DESC", [$uid]);
?>
<div class="container py-4">
  <h1 class="h3 fw-bold mb-3"><i class="bi bi-inbox me-2 text-danger"></i>Permintaan Sinopsis Film</h1>

  <div class="row g-4">
    <div class="col-lg-5">
      <div class="panel">
        <h2 class="h5 fw-bold mb-3">Ajukan Permintaan</h2>
        <?php if ($errors) { ?>
          <div class="alert alert-danger"><ul class="mb-0 ps-3"><?php foreach ($errors as $er) { echo '<li>' . e($er) . '</li>'; } ?></ul></div>
        <?php } ?>
        <form method="post" action="">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label" for="tjudul">Judul Film</label>
            <input type="text" class="form-control" id="tjudul" name="tjudul" maxlength="150" value="<?= e($tjudul) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label" for="ttahun">Tahun Rilis <small class="text-secondary">(opsional)</small></label>
            <input type="number" class="form-control" id="ttahun" name="ttahun" min="1888" max="<?= date('Y') + 5 ?>" value="<?= e($ttahun) ?>">
          </div>
          <div class="mb-3">
            <label class="form-label" for="tket">Alasan / Keterangan</label>
            <textarea class="form-control" id="tket" name="tket" rows="4" maxlength="1000" data-maxlength="1000" required><?= e($tket) ?></textarea>
          </div>
          <button type="submit" name="ckirim" value="1" class="btn btn-aksen"><i class="bi bi-send"></i> Kirim Permintaan</button>
        </form>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="panel">
        <h2 class="h5 fw-bold mb-3">Riwayat Permintaan Saya</h2>
        <div class="table-responsive">
          <table class="table table-sino table-striped align-middle">
            <thead><tr><th>Judul Film</th><th>Tahun</th><th>Tanggal</th><th>Status</th></tr></thead>
            <tbody>
              <?php if (!$riwayat) { ?><tr><td colspan="4" class="text-center text-secondary">Belum ada permintaan.</td></tr><?php } ?>
              <?php foreach ($riwayat as $r) { ?>
                <tr>
                  <td><?= e($r['judul_film']) ?><div class="small text-secondary"><?= e($r['keterangan']) ?></div></td>
                  <td><?= $r['tahun_rilis'] ? (int) $r['tahun_rilis'] : '-' ?></td>
                  <td><?= tanggal_indo($r['tanggal_permintaan']) ?></td>
                  <td><?= badge_status($r['status']) ?></td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
        <small class="text-secondary"><b>Menunggu</b>: baru dikirim &bull; <b>Diproses</b>: sedang dikerjakan admin &bull; <b>Selesai</b>: sinopsis sudah dibuat.</small>
      </div>
    </div>
  </div>
</div>
