<?php
// pages/route.php - memilih file halaman berdasarkan ?page=... (pola sama dengan SIAKAD)

$p = $_GET['page'] ?? 'beranda';

switch ($p) {
    case 'film':
        require_once __DIR__ . '/film.php';
        break;
    case 'detail-film':
        require_once __DIR__ . '/detail-film.php';
        break;
    case 'genre':
        require_once __DIR__ . '/genre.php';
        break;
    case 'rekomendasi':
        require_once __DIR__ . '/rekomendasi.php';
        break;
    case 'pencarian':
        require_once __DIR__ . '/pencarian.php';
        break;
    case 'komentar':
        require_once __DIR__ . '/komentar.php';
        break;
    case 'permintaan':
        require_once __DIR__ . '/permintaan.php';
        break;
    case 'login':
        require_once __DIR__ . '/../auth/login.php';
        break;
    case 'register':
        require_once __DIR__ . '/../auth/register.php';
        break;
    case 'logout':
        require_once __DIR__ . '/../auth/logout.php';
        break;
    default:
        require_once __DIR__ . '/beranda.php';
        break;
}
