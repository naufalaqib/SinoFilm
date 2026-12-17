<?php
// admin/route.php - memilih halaman admin berdasarkan ?page=...  (pola sama dengan dosen/route.php)

$p = $_GET['page'] ?? 'dashboard';

switch ($p) {
    case 'film':
        require_once 'film.php';
        break;
    case 'form-film':
        require_once 'form-film.php';
        break;
    case 'genre':
        require_once 'genre.php';
        break;
    case 'pemeran':
        require_once 'pemeran.php';
        break;
    case 'komentar':
        require_once 'komentar.php';
        break;
    case 'permintaan':
        require_once 'permintaan.php';
        break;
    case 'rekomendasi':
        require_once 'rekomendasi.php';
        break;
    case 'akun':
        require_once 'akun.php';
        break;
    default:
        require_once 'dashboard.php';
        break;
}
