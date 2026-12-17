<?php
// admin/form-film.php - form tambah & edit film (satu file, seperti form-pengumuman.php di SIAKAD)
$id = (int) ($_GET['id'] ?? 0);
$data = [
    'judul' => '', 'tahun_rilis' => date('Y'), 'durasi' => '', 'rating' => '0.0',
    'sutradara' => '', 'sinopsis' => '', 'alur_cerita' => '', 'poster' => null,
];
$genre_dipilih = [];
$pemeran_dipilih = [];       // [id_pemeran => nama_karakter]

if ($id > 0) {
    $ada = $db->get('film', ['id_film' => $id]);
    if (!$ada) {
        set_flash('danger', 'Film tidak ditemukan.');
        redirect(BASE_URL . 'admin/index.php?page=film');
    }
    $data = $ada;
    foreach ($db->getWhere('film_genre', ['id_film' => $id]) as $r) {
        $genre_dipilih[] = (int) $r['id_genre'];
    }
    foreach ($db->getWhere('film_pemeran', ['id_film' => $id]) as $r) {
        $pemeran_dipilih[(int) $r['id_pemeran']] = $r['nama_karakter'];
    }
}

$errors = [];
if (isset($_POST['csimpan'])) {
    csrf_check();
    $posterLama = $data['poster'];
    $data['judul']       = trim($_POST['tjudul'] ?? '');
    $data['tahun_rilis'] = trim($_POST['ttahun'] ?? '');
    $data['durasi']      = trim($_POST['tdurasi'] ?? '');
    $data['rating']      = trim($_POST['trating'] ?? '');
    $data['sutradara']   = trim($_POST['tsutradara'] ?? '');
    $data['sinopsis']    = trim($_POST['tsinopsis'] ?? '');
    $data['alur_cerita'] = trim($_POST['talur'] ?? '');

    $genre_dipilih = array_map('intval', $_POST['genre'] ?? []);
    $pemeran_dipilih = [];
    foreach (($_POST['pemeran'] ?? []) as $idp) {
        $idp = (int) $idp;
        $pemeran_dipilih[$idp] = trim($_POST['karakter'][$idp] ?? '');
    }

    if ($data['judul'] === '' || mb_strlen($data['judul']) > 150) { $errors[] = 'Judul wajib diisi (maksimal 150 karakter).'; }
    if (!ctype_digit((string) $data['tahun_rilis']) || $data['tahun_rilis'] < 1888 || $data['tahun_rilis'] > (int) date('Y') + 5) { $errors[] = 'Tahun rilis tidak valid.'; }
    if (!ctype_digit((string) $data['durasi']) || $data['durasi'] < 1 || $data['durasi'] > 1000) { $errors[] = 'Durasi harus berupa angka menit (1-1000).'; }
    if (!is_numeric($data['rating']) || $data['rating'] < 0 || $data['rating'] > 10) { $errors[] = 'Rating harus antara 0 sampai 10.'; }
    if ($data['sutradara'] === '' || mb_strlen($data['sutradara']) > 100) { $errors[] = 'Sutradara wajib diisi (maksimal 100 karakter).'; }
    if ($data['sinopsis'] === '') { $errors[] = 'Sinopsis wajib diisi.'; }
    if ($data['alur_cerita'] === '') { $errors[] = 'Alur cerita wajib diisi.'; }

    $posterBaru = upload_gambar($_FILES['tposter'] ?? null, 'poster', $errUp);
    if ($errUp !== '') { $errors[] = $errUp; }

    if (!$errors) {
        $set = [
            'judul'       => $data['judul'],
            'tahun_rilis' => (int) $data['tahun_rilis'],
            'durasi'      => (int) $data['durasi'],
            'rating'      => round((float) $data['rating'], 1),
            'sutradara'   => $data['sutradara'],
            'sinopsis'    => $data['sinopsis'],
            'alur_cerita' => $data['alur_cerita'],
            'poster'      => $posterBaru ?? $posterLama,
        ];
        try {
            $db->begin();
            if ($id > 0) {
                if (!$db->save('film', $set, ['id_film' => $id])) { throw new Exception('Gagal memperbarui film.'); }
                $idfilm = $id;
            } else {
                if (!$db->insert('film', $set)) { throw new Exception('Gagal menambah film: ' . $db->getError()); }
                $idfilm = $db->lastId();
            }

            // simpan ulang relasi genre
            $db->del('film_genre', ['id_film' => $idfilm]);
            foreach (array_unique($genre_dipilih) as $idg) {
                if (!$db->insert('film_genre', ['id_film' => $idfilm, 'id_genre' => $idg])) { throw new Exception('Genre tidak valid.'); }
            }
            // simpan ulang relasi pemeran
            $db->del('film_pemeran', ['id_film' => $idfilm]);
            foreach ($pemeran_dipilih as $idp => $karakter) {
                if (!$db->insert('film_pemeran', ['id_film' => $idfilm, 'id_pemeran' => $idp, 'nama_karakter' => $karakter === '' ? null : mb_substr($karakter, 0, 100)])) {
                    throw new Exception('Pemeran tidak valid.');
                }
            }
            $db->commit();

            if ($posterBaru && $posterLama) { hapus_file('poster', $posterLama); }
            set_flash('success', 'Data film berhasil disimpan.');
            redirect(BASE_URL . 'admin/index.php?page=film');
        } catch (Exception $ex) {
            $db->rollback();
            if ($posterBaru) { hapus_file('poster', $posterBaru); }
            $errors[] = $ex->getMessage();
        }
    }
}

$semua_genre = $db->sql("SELECT * FROM genre ORDER BY nama_genre");
$semua_pemeran = $db->sql("SELECT * FROM pemeran ORDER BY nama_pemeran");
?>
<div class="card">
  <div class="card-header"><h3 class="card-title"><?= $id > 0 ? 'Edit' : 'Tambah' ?> Film</h3></div>
  <form method="post" action="" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($errors) { ?>
        <div class="alert alert-danger"><ul class="mb-0 ps-3"><?php foreach ($errors as $er) { echo '<li>' . e($er) . '</li>'; } ?></ul></div>
      <?php } ?>

      <div class="row g-3">
        <div class="col-lg-8">
          <div class="mb-3"><label class="form-label">Judul Film</label>
            <input type="text" name="tjudul" class="form-control" maxlength="150" value="<?= e($data['judul']) ?>" required></div>
          <div class="row">
            <div class="col-md-3 mb-3"><label class="form-label">Tahun Rilis</label>
              <input type="number" name="ttahun" class="form-control" value="<?= e($data['tahun_rilis']) ?>" required></div>
            <div class="col-md-3 mb-3"><label class="form-label">Durasi (menit)</label>
              <input type="number" name="tdurasi" class="form-control" value="<?= e($data['durasi']) ?>" required></div>
            <div class="col-md-3 mb-3"><label class="form-label">Rating (0-10)</label>
              <input type="number" step="0.1" min="0" max="10" name="trating" class="form-control" value="<?= e($data['rating']) ?>" required></div>
            <div class="col-md-3 mb-3"><label class="form-label">Sutradara</label>
              <input type="text" name="tsutradara" class="form-control" maxlength="100" value="<?= e($data['sutradara']) ?>" required></div>
          </div>
          <div class="mb-3"><label class="form-label">Sinopsis (ringkas)</label>
            <textarea name="tsinopsis" class="form-control" rows="3" required><?= e($data['sinopsis']) ?></textarea></div>
          <div class="mb-3"><label class="form-label">Alur Cerita Lengkap</label>
            <textarea name="talur" class="form-control" rows="9" required><?= e($data['alur_cerita']) ?></textarea></div>
        </div>

        <div class="col-lg-4">
          <div class="mb-3">
            <label class="form-label">Poster <small class="text-secondary">(JPG/PNG/WEBP, maks 2 MB)</small></label><br>
            <img id="previewPoster" src="<?= e(poster_url($data['poster'])) ?>" alt="Poster" class="img-thumbnail mb-2" style="max-width:160px">
            <input type="file" name="tposter" class="form-control" accept="image/jpeg,image/png,image/webp" data-preview="#previewPoster">
            <?php if ($id > 0) { echo '<div class="form-text">Kosongkan jika tidak ingin mengganti poster.</div>'; } ?>
          </div>

          <div class="mb-3">
            <label class="form-label">Genre</label>
            <div class="border rounded p-2" style="max-height:170px;overflow:auto">
              <?php foreach ($semua_genre as $g) { ?>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="genre[]" value="<?= (int) $g['id_genre'] ?>" id="g<?= (int) $g['id_genre'] ?>" <?= in_array((int) $g['id_genre'], $genre_dipilih) ? 'checked' : '' ?>>
                  <label class="form-check-label" for="g<?= (int) $g['id_genre'] ?>"><?= e($g['nama_genre']) ?></label>
                </div>
              <?php } ?>
              <?php if (!$semua_genre) { echo '<small>Belum ada genre. <a href="index.php?page=genre">Tambah genre</a></small>'; } ?>
            </div>
          </div>
        </div>
      </div>

      <div class="mb-2">
        <label class="form-label">Pemeran <small class="text-secondary">(centang pemeran, isi nama karakter bila perlu)</small></label>
        <div class="border rounded p-2" style="max-height:260px;overflow:auto">
          <?php foreach ($semua_pemeran as $pm) {
              $pid = (int) $pm['id_pemeran'];
              $dipilih = array_key_exists($pid, $pemeran_dipilih); ?>
            <div class="row g-2 align-items-center mb-1">
              <div class="col-md-5">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="pemeran[]" value="<?= $pid ?>" id="p<?= $pid ?>" <?= $dipilih ? 'checked' : '' ?>>
                  <label class="form-check-label" for="p<?= $pid ?>"><?= e($pm['nama_pemeran']) ?></label>
                </div>
              </div>
              <div class="col-md-7">
                <input type="text" name="karakter[<?= $pid ?>]" class="form-control form-control-sm" placeholder="Nama karakter" maxlength="100" value="<?= e($pemeran_dipilih[$pid] ?? '') ?>">
              </div>
            </div>
          <?php } ?>
          <?php if (!$semua_pemeran) { echo '<small>Belum ada pemeran. <a href="index.php?page=pemeran">Tambah pemeran</a></small>'; } ?>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
      <a href="index.php?page=film" class="btn btn-secondary">Batal</a>
    </div>
  </form>
</div>
