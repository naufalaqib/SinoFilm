<?php
// ============================================================
// helpers.php  -  Fungsi-fungsi bantu (dipanggil otomatis dari config.php)
// ============================================================

// Cegah XSS: selalu gunakan e() saat menampilkan data dari pengguna/database
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function redirect($url)
{
    header("Location: " . $url);
    exit;
}

// ---------- Pesan sekali tampil (flash) ----------
function set_flash($tipe, $pesan)
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function tampil_flash()
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert alert-' . e($f['tipe']) . ' alert-dismissible fade show alert-auto" role="alert">'
            . e($f['pesan'])
            . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>';
    }
}

// ---------- Session & hak akses ----------
function is_login()
{
    return isset($_SESSION['id_user']);
}

function is_admin()
{
    return is_login() && ($_SESSION['role'] ?? '') === 'admin';
}

function require_login()
{
    if (!is_login()) {
        set_flash('warning', 'Silakan login terlebih dahulu.');
        redirect(BASE_URL . 'index.php?page=login&redirect=' . urlencode($_SERVER['REQUEST_URI']));
    }
}

function require_admin()
{
    if (!is_admin()) {
        redirect(BASE_URL . 'admin/login.php');
    }
}

// Pastikan alamat redirect hanya ke dalam website sendiri
function redirect_aman($url, $cadangan)
{
    if ($url !== '' && strpos($url, BASE_URL) === 0 && substr($url, 0, 2) !== '//' && !preg_match('/[\r\n]/', $url)) {
        return $url;
    }
    return $cadangan;
}

// ---------- CSRF ----------
function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check()
{
    $kirim = $_POST['csrf'] ?? '';
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $kirim)) {
        http_response_code(403);
        die("Token keamanan tidak valid. Silakan kembali dan muat ulang halaman.");
    }
}

// ---------- Tanggal ----------
function tanggal_indo($tgl, $dengan_jam = false)
{
    if (empty($tgl)) {
        return '-';
    }
    $bln = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($tgl);
    $hasil = date('j', $t) . ' ' . $bln[(int) date('n', $t)] . ' ' . date('Y', $t);
    if ($dengan_jam) {
        $hasil .= ', ' . date('H:i', $t);
    }
    return $hasil;
}

// ---------- Gambar ----------
function poster_url($nama)
{
    if (!empty($nama) && file_exists(BASE_PATH . 'uploads/poster/' . $nama)) {
        return BASE_URL . 'uploads/poster/' . rawurlencode($nama);
    }
    return BASE_URL . 'assets/img/no-poster.svg';
}

function foto_url($nama)
{
    if (!empty($nama) && file_exists(BASE_PATH . 'uploads/pemeran/' . $nama)) {
        return BASE_URL . 'uploads/pemeran/' . rawurlencode($nama);
    }
    return BASE_URL . 'assets/img/no-foto.svg';
}

// Validasi + simpan gambar. Mengembalikan nama file baru, atau null.
// Jika ada masalah, pesan ada di $error. Jika tidak ada file dipilih, null dan $error kosong.
function upload_gambar($file, $folder, &$error, $maksKB = 2048)
{
    $error = '';
    if (!is_array($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Upload gagal (kode ' . $file['error'] . '). Coba file yang lebih kecil.';
        return null;
    }
    if ($file['size'] > $maksKB * 1024) {
        $error = 'Ukuran gambar maksimal ' . ($maksKB / 1024) . ' MB.';
        return null;
    }
    $info = @getimagesize($file['tmp_name']);          // membaca isi file, bukan hanya nama
    $boleh = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if ($info === false || !isset($boleh[$info['mime']])) {
        $error = 'Format gambar harus JPG, PNG, atau WEBP.';
        return null;
    }
    $nama = bin2hex(random_bytes(8)) . '.' . $boleh[$info['mime']];
    $tujuan = BASE_PATH . 'uploads/' . $folder . '/';
    if (!is_dir($tujuan)) {
        mkdir($tujuan, 0777, true);
    }
    if (!move_uploaded_file($file['tmp_name'], $tujuan . $nama)) {
        $error = 'Gagal menyimpan file ke folder uploads.';
        return null;
    }
    return $nama;
}

function hapus_file($folder, $nama)
{
    if (!empty($nama)) {
        $path = BASE_PATH . 'uploads/' . $folder . '/' . basename($nama);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}

// ---------- Query film (dipakai banyak halaman) ----------
// $where dan $order ditulis oleh programmer (bukan input pengguna).
// Nilai dari pengguna selalu lewat $params.
function query_film($db, $where = '', $params = [], $order = 'f.tanggal_ditambahkan DESC', $limit = 0, $offset = 0)
{
    $sql = "SELECT f.*, (SELECT GROUP_CONCAT(g.nama_genre ORDER BY g.nama_genre SEPARATOR ', ')
                         FROM film_genre fg JOIN genre g ON g.id_genre = fg.id_genre
                         WHERE fg.id_film = f.id_film) AS genre_list
            FROM film f";
    if ($where !== '') {
        $sql .= " WHERE " . $where;
    }
    $sql .= " ORDER BY " . $order;
    if ($limit > 0) {
        $sql .= " LIMIT " . (int) $limit . " OFFSET " . (int) $offset;
    }
    return $db->sql($sql, $params);
}

// ---------- Komponen tampilan ----------
function kartu_film($f)
{
    $url = BASE_URL . 'index.php?page=detail-film&id=' . (int) $f['id_film'];
    ?>
    <div class="col-6 col-md-4 col-lg-3">
      <a href="<?= $url ?>" class="film-card">
        <div class="film-poster">
          <img src="<?= e(poster_url($f['poster'])) ?>" alt="Poster <?= e($f['judul']) ?>" loading="lazy">
          <span class="film-rating"><i class="bi bi-star-fill"></i> <?= number_format($f['rating'], 1) ?></span>
        </div>
        <div class="film-info">
          <h3 class="film-title"><?= e($f['judul']) ?></h3>
          <div class="film-meta"><?= (int) $f['tahun_rilis'] ?><?php if (!empty($f['genre_list'])) { echo ' &bull; ' . e($f['genre_list']); } ?></div>
        </div>
      </a>
    </div>
    <?php
}

function bagian_film($judul, $icon, $data, $link = '')
{
    ?>
    <section class="mb-5">
      <div class="d-flex justify-content-between align-items-end mb-3">
        <h2 class="section-title"><i class="bi <?= e($icon) ?> me-2"></i><?= e($judul) ?></h2>
        <?php if ($link !== '') { ?><a href="<?= e($link) ?>" class="link-lihat">Lihat semua <i class="bi bi-arrow-right"></i></a><?php } ?>
      </div>
      <div class="row g-3">
        <?php if (count($data) === 0) { ?>
          <div class="col-12"><p class="text-secondary">Belum ada data.</p></div>
        <?php } else { foreach ($data as $f) { kartu_film($f); } } ?>
      </div>
    </section>
    <?php
}

function badge_status($status)
{
    $kelas = ['Menunggu' => 'bg-warning text-dark', 'Diproses' => 'bg-info text-dark', 'Selesai' => 'bg-success'];
    return '<span class="badge ' . ($kelas[$status] ?? 'bg-secondary') . '">' . e($status) . '</span>';
}
?>
