<?php
// admin/dashboard.php - ringkasan data
$total_film       = $db->countWhere('film');
$total_user       = $db->countWhere('users', ['role' => 'user']);
$total_komentar   = $db->countWhere('komentar');
$total_permintaan = $db->countWhere('permintaan_sinopsis');
$belum_diproses   = $db->countWhere('permintaan_sinopsis', ['status' => 'Menunggu']);

$kartu = [
    ['Total Film', $total_film, 'bi-film', 'primary', 'film'],
    ['Total Pengguna', $total_user, 'bi-people', 'success', null],
    ['Total Komentar', $total_komentar, 'bi-chat-dots', 'info', 'komentar'],
    ['Total Permintaan', $total_permintaan, 'bi-inbox', 'warning', 'permintaan'],
    ['Belum Diproses', $belum_diproses, 'bi-hourglass-split', 'danger', 'permintaan'],
];

$permintaan_baru = $db->sql("SELECT pr.*, u.nama_lengkap FROM permintaan_sinopsis pr JOIN users u ON u.id_user = pr.id_user ORDER BY pr.tanggal_permintaan DESC LIMIT 5");
$komentar_baru = $db->sql("SELECT k.*, u.nama_lengkap, f.judul FROM komentar k JOIN users u ON u.id_user = k.id_user JOIN film f ON f.id_film = k.id_film ORDER BY k.tanggal_komentar DESC LIMIT 5");
?>
<div class="row">
  <?php foreach ($kartu as $k) { ?>
    <div class="col-6 col-lg">
      <div class="card text-bg-<?= $k[3] ?> mb-3">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div><div class="fs-1 fw-bold"><?= (int) $k[1] ?></div><div><?= e($k[0]) ?></div></div>
            <i class="bi <?= $k[2] ?> fs-1 opacity-50"></i>
          </div>
        </div>
        <?php if ($k[4]) { ?><a class="card-footer text-white text-decoration-none small" href="index.php?page=<?= $k[4] ?>">Lihat detail <i class="bi bi-arrow-right"></i></a><?php } ?>
      </div>
    </div>
  <?php } ?>
</div>

<div class="row">
  <div class="col-lg-6">
    <div class="card mb-3">
      <div class="card-header"><h3 class="card-title">Permintaan Terbaru</h3></div>
      <div class="card-body p-0">
        <table class="table table-sm table-striped mb-0">
          <tr><th>Pengguna</th><th>Judul Film</th><th>Status</th></tr>
          <?php if (!$permintaan_baru) { echo '<tr><td colspan="3" class="text-center">Belum ada.</td></tr>'; } ?>
          <?php foreach ($permintaan_baru as $r) { ?>
            <tr><td><?= e($r['nama_lengkap']) ?></td><td><?= e($r['judul_film']) ?></td><td><?= badge_status($r['status']) ?></td></tr>
          <?php } ?>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card mb-3">
      <div class="card-header"><h3 class="card-title">Komentar Terbaru</h3></div>
      <div class="card-body p-0">
        <table class="table table-sm table-striped mb-0">
          <tr><th>Pengguna</th><th>Film</th><th>Komentar</th></tr>
          <?php if (!$komentar_baru) { echo '<tr><td colspan="3" class="text-center">Belum ada.</td></tr>'; } ?>
          <?php foreach ($komentar_baru as $k) { ?>
            <tr><td><?= e($k['nama_lengkap']) ?></td><td><?= e($k['judul']) ?></td><td><?= e(mb_strimwidth($k['isi_komentar'], 0, 50, '...')) ?></td></tr>
          <?php } ?>
        </table>
      </div>
    </div>
  </div>
</div>
