<?php
// pages/komentar.php - proses tambah / edit / hapus komentar + form edit
// Pengguna hanya bisa mengubah/menghapus komentar MILIKNYA SENDIRI.
require_login();
$uid = (int) $_SESSION['id_user'];
$aksi = $_POST['aksi'] ?? ($_GET['aksi'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    if ($aksi === 'tambah') {
        $id_film = (int) ($_POST['id_film'] ?? 0);
        $isi = trim($_POST['isi_komentar'] ?? '');
        $kembali = BASE_URL . 'index.php?page=detail-film&id=' . $id_film . '#komentar';

        if (!$db->get('film', ['id_film' => $id_film])) {
            set_flash('danger', 'Film tidak ditemukan.');
            redirect(BASE_URL . 'index.php?page=film');
        }
        if ($isi === '') {
            set_flash('danger', 'Komentar tidak boleh kosong.');
        } elseif (mb_strlen($isi) > 1000) {
            set_flash('danger', 'Komentar maksimal 1000 karakter.');
        } else {
            $db->insert('komentar', ['id_user' => $uid, 'id_film' => $id_film, 'isi_komentar' => $isi]);
            set_flash('success', 'Komentar berhasil dikirim.');
        }
        redirect($kembali);
    }

    // edit & hapus: cari dulu komentarnya, pastikan milik user yang login
    $id_komentar = (int) ($_POST['id_komentar'] ?? 0);
    $k = $db->get('komentar', ['id_komentar' => $id_komentar, 'id_user' => $uid]);
    if (!$k) {
        set_flash('danger', 'Komentar tidak ditemukan atau bukan milik Anda.');
        redirect(BASE_URL . 'index.php');
    }
    $kembali = BASE_URL . 'index.php?page=detail-film&id=' . (int) $k['id_film'] . '#komentar';

    if ($aksi === 'edit') {
        $isi = trim($_POST['isi_komentar'] ?? '');
        if ($isi === '' || mb_strlen($isi) > 1000) {
            set_flash('danger', 'Komentar wajib diisi (maksimal 1000 karakter).');
            redirect(BASE_URL . 'index.php?page=komentar&aksi=edit&id=' . $id_komentar);
        }
        $db->save('komentar', ['isi_komentar' => $isi], ['id_komentar' => $id_komentar, 'id_user' => $uid]);
        set_flash('success', 'Komentar berhasil diperbarui.');
    } elseif ($aksi === 'hapus') {
        $db->del('komentar', ['id_komentar' => $id_komentar, 'id_user' => $uid]);
        set_flash('success', 'Komentar berhasil dihapus.');
    }
    redirect($kembali);
}

// ---------- Tampilkan form edit (GET) ----------
if ($aksi === 'edit') {
    $id_komentar = (int) ($_GET['id'] ?? 0);
    $k = $db->get('komentar', ['id_komentar' => $id_komentar, 'id_user' => $uid]);
    if (!$k) {
        set_flash('danger', 'Komentar tidak ditemukan atau bukan milik Anda.');
        redirect(BASE_URL . 'index.php');
    }
    $film = $db->get('film', ['id_film' => $k['id_film']]);
    ?>
    <div class="container py-5">
      <div class="auth-box" style="max-width:640px">
        <div class="panel">
          <h2 class="h5 fw-bold mb-3"><i class="bi bi-pencil me-2 text-danger"></i>Edit Komentar &mdash; <?= e($film['judul']) ?></h2>
          <form method="post" action="<?= BASE_URL ?>index.php?page=komentar">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="edit">
            <input type="hidden" name="id_komentar" value="<?= (int) $k['id_komentar'] ?>">
            <div class="mb-3">
              <textarea name="isi_komentar" class="form-control" rows="5" maxlength="1000" data-maxlength="1000" required><?= e($k['isi_komentar']) ?></textarea>
            </div>
            <button type="submit" class="btn btn-aksen">Simpan Perubahan</button>
            <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>index.php?page=detail-film&id=<?= (int) $k['id_film'] ?>#komentar">Batal</a>
          </form>
        </div>
      </div>
    </div>
    <?php
} else {
    redirect(BASE_URL . 'index.php');
}
