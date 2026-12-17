-- ============================================================
--  SinoFilm - Database Script
--  Cara pakai: phpMyAdmin > tab "Import" > pilih file ini > Go
--  Kompatibel dengan MariaDB (XAMPP) dan MySQL
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+07:00";
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `sinofilm`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `sinofilm`;

-- Tabel dibuat jika belum ada. Data lama tidak dihapus.

-- ------------------------------------------------------------
-- 1. users : akun admin dan pengguna biasa (dibedakan kolom role)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id_user`       INT NOT NULL AUTO_INCREMENT,
  `nama_lengkap`  VARCHAR(100) NOT NULL,
  `username`      VARCHAR(30)  NOT NULL,
  `email`         VARCHAR(100) NOT NULL,
  `password`      VARCHAR(255) NOT NULL,
  `role`          ENUM('admin','user') NOT NULL DEFAULT 'user',
  `tanggal_daftar` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uk_users_username` (`username`),
  UNIQUE KEY `uk_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- 2. film
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `film` (
  `id_film`        INT NOT NULL AUTO_INCREMENT,
  `judul`          VARCHAR(150) NOT NULL,
  `tahun_rilis`    SMALLINT UNSIGNED NOT NULL,
  `durasi`         SMALLINT UNSIGNED NOT NULL COMMENT 'dalam menit',
  `rating`         DECIMAL(3,1) NOT NULL DEFAULT 0.0 COMMENT 'skala 0.0 - 10.0',
  `sutradara`      VARCHAR(100) NOT NULL,
  `sinopsis`       TEXT NOT NULL,
  `alur_cerita`    LONGTEXT NOT NULL,
  `poster`         VARCHAR(255) DEFAULT NULL COMMENT 'nama file di uploads/poster/',
  `jumlah_dilihat` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'dipakai untuk film populer',
  `tanggal_ditambahkan` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'dipakai untuk film terbaru',
  PRIMARY KEY (`id_film`),
  KEY `idx_film_judul` (`judul`),
  CONSTRAINT `chk_film_rating` CHECK (`rating` >= 0 AND `rating` <= 10)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- 3. genre
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `genre` (
  `id_genre`    INT NOT NULL AUTO_INCREMENT,
  `nama_genre`  VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id_genre`),
  UNIQUE KEY `uk_genre_nama` (`nama_genre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- 4. film_genre : relasi many-to-many film <-> genre
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `film_genre` (
  `id_film`   INT NOT NULL,
  `id_genre`  INT NOT NULL,
  PRIMARY KEY (`id_film`,`id_genre`),
  KEY `idx_fg_genre` (`id_genre`),
  CONSTRAINT `fk_fg_film`  FOREIGN KEY (`id_film`)  REFERENCES `film`  (`id_film`)  ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_fg_genre` FOREIGN KEY (`id_genre`) REFERENCES `genre` (`id_genre`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- 5. pemeran
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `pemeran` (
  `id_pemeran`    INT NOT NULL AUTO_INCREMENT,
  `nama_pemeran`  VARCHAR(100) NOT NULL,
  `foto`          VARCHAR(255) DEFAULT NULL COMMENT 'nama file di uploads/pemeran/',
  `biografi`      TEXT DEFAULT NULL,
  PRIMARY KEY (`id_pemeran`),
  KEY `idx_pemeran_nama` (`nama_pemeran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- 6. film_pemeran : relasi many-to-many film <-> pemeran
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `film_pemeran` (
  `id_film`       INT NOT NULL,
  `id_pemeran`    INT NOT NULL,
  `nama_karakter` VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (`id_film`,`id_pemeran`),
  KEY `idx_fp_pemeran` (`id_pemeran`),
  CONSTRAINT `fk_fp_film`    FOREIGN KEY (`id_film`)    REFERENCES `film`    (`id_film`)    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_fp_pemeran` FOREIGN KEY (`id_pemeran`) REFERENCES `pemeran` (`id_pemeran`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- 7. komentar
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `komentar` (
  `id_komentar`      INT NOT NULL AUTO_INCREMENT,
  `id_user`          INT NOT NULL,
  `id_film`          INT NOT NULL,
  `isi_komentar`     TEXT NOT NULL,
  `tanggal_komentar` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_komentar`),
  KEY `idx_komentar_user` (`id_user`),
  KEY `idx_komentar_film` (`id_film`),
  CONSTRAINT `fk_komentar_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_komentar_film` FOREIGN KEY (`id_film`) REFERENCES `film`  (`id_film`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- 8. permintaan_sinopsis
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `permintaan_sinopsis` (
  `id_permintaan`      INT NOT NULL AUTO_INCREMENT,
  `id_user`            INT NOT NULL,
  `judul_film`         VARCHAR(150) NOT NULL,
  `tahun_rilis`        SMALLINT UNSIGNED DEFAULT NULL,
  `keterangan`         TEXT NOT NULL,
  `status`             ENUM('Menunggu','Diproses','Selesai') NOT NULL DEFAULT 'Menunggu',
  `tanggal_permintaan` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_permintaan`),
  KEY `idx_permintaan_user` (`id_user`),
  CONSTRAINT `fk_permintaan_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- 9. rekomendasi : daftar film pilihan admin
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `rekomendasi` (
  `id_rekomendasi`      INT NOT NULL AUTO_INCREMENT,
  `id_film`             INT NOT NULL,
  `urutan`              INT NOT NULL DEFAULT 0 COMMENT 'angka kecil tampil lebih dulu',
  `catatan`             VARCHAR(255) DEFAULT NULL COMMENT 'alasan film direkomendasikan',
  `tanggal_ditambahkan` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_rekomendasi`),
  UNIQUE KEY `uk_rekomendasi_film` (`id_film`),
  CONSTRAINT `fk_rekomendasi_film` FOREIGN KEY (`id_film`) REFERENCES `film` (`id_film`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
--  DATA CONTOH
--  Akun login:
--    admin  / admin123   (role admin)
--    budi   / user123    (role user)
--    siti   / user123    (role user)
--    andi   / user123    (role user)
-- ============================================================

INSERT IGNORE INTO `users` (`id_user`,`nama_lengkap`,`username`,`email`,`password`,`role`) VALUES
(1,'Administrator SinoFilm','admin','admin@sinofilm.test','0192023a7bbd73250516f069df18b500','admin'),
(2,'Budi Santoso','budi','budi@sinofilm.test','6ad14ba9986e3615423dfca256d04e3f','user'),
(3,'Siti Aisyah','siti','siti@sinofilm.test','6ad14ba9986e3615423dfca256d04e3f','user'),
(4,'Andi Pratama','andi','andi@sinofilm.test','6ad14ba9986e3615423dfca256d04e3f','user');

-- Pastikan akun contoh memakai password MD5 walaupun datanya sudah pernah diimpor.
UPDATE `users` SET `password` = '0192023a7bbd73250516f069df18b500' WHERE `username` = 'admin';
UPDATE `users` SET `password` = '6ad14ba9986e3615423dfca256d04e3f' WHERE `username` IN ('budi', 'siti', 'andi');


INSERT IGNORE INTO `genre` (`id_genre`,`nama_genre`) VALUES
(1,'Drama'),(2,'Thriller'),(3,'Fiksi Ilmiah'),(4,'Aksi'),(5,'Animasi'),
(6,'Fantasi'),(7,'Horor'),(8,'Komedi'),(9,'Petualangan'),(10,'Kriminal');

INSERT IGNORE INTO `film` (`id_film`,`judul`,`tahun_rilis`,`durasi`,`rating`,`sutradara`,`sinopsis`,`alur_cerita`,`poster`,`jumlah_dilihat`,`tanggal_ditambahkan`) VALUES
(1,'Parasite',2019,132,8.5,'Bong Joon-ho',
 'Keluarga miskin Kim perlahan menyusup ke kehidupan keluarga Park yang kaya raya, hingga sebuah rahasia membuat segalanya berantakan.',
 'Ki-woo, anak sulung keluarga Kim yang hidup di semi-basemen sempit, mendapat tawaran menjadi guru les privat bagi putri keluarga Park. Ia memalsukan identitasnya, lalu satu per satu mengenalkan adiknya, ayahnya, dan ibunya sebagai pekerja profesional tanpa ketahuan bahwa mereka sekeluarga. Keluarga Kim berhasil menggantikan para pekerja lama di rumah mewah itu. Saat keluarga Park pergi berkemah, keluarga Kim berpesta di rumah tersebut, sampai mantan asisten rumah tangga datang membawa rahasia tentang ruang bawah tanah tersembunyi. Pertengkaran memuncak, dan hujan deras yang membanjiri permukiman keluarga Kim membuat jurang antara kedua keluarga semakin terasa. Pesta ulang tahun di rumah Park berakhir dengan kekerasan yang mengubah nasib kedua keluarga.',
 NULL,120,'2026-10-01 10:00:00'),
(2,'Inception',2010,148,8.8,'Christopher Nolan',
 'Seorang pencuri ide yang bekerja lewat mimpi mendapat tugas terakhir: menanamkan sebuah gagasan ke dalam pikiran seseorang.',
 'Dom Cobb adalah ahli ekstraksi yang mencuri rahasia dari alam bawah sadar target saat mereka bermimpi. Ia ditawari kesempatan pulang ke anak-anaknya jika berhasil melakukan inception, yaitu menanamkan ide ke dalam pikiran pewaris sebuah perusahaan energi. Cobb membentuk tim yang terdiri dari perencana, pemalsu identitas, dan ahli kimia. Mereka masuk ke mimpi berlapis-lapis, di mana waktu berjalan lebih lambat pada setiap tingkatnya. Bayangan mendiang istri Cobb terus mengganggu misi dari dalam alam bawah sadarnya. Di lapisan terdalam, Cobb harus berdamai dengan rasa bersalahnya agar tim bisa kembali ke dunia nyata.',
 NULL,210,'2026-10-02 10:00:00'),
(3,'The Dark Knight',2008,152,9.0,'Christopher Nolan',
 'Batman menghadapi Joker, penjahat tanpa aturan yang ingin membuktikan bahwa kota Gotham bisa dihancurkan dari dalam.',
 'Batman, Letnan Gordon, dan Jaksa Wilayah Harvey Dent bekerja sama menumpas kejahatan terorganisir di Gotham. Joker muncul menawarkan diri kepada para mafia untuk menghabisi Batman, lalu menebar teror dengan serangkaian aksi yang memaksa warga memilih antara moral dan keselamatan. Ketika orang-orang terdekat Batman menjadi sasaran, Dent mengalami tragedi yang mengubahnya menjadi sosok yang penuh dendam. Batman akhirnya memilih menanggung nama buruk demi menjaga harapan warga Gotham.',
 NULL,260,'2026-10-03 10:00:00'),
(4,'Interstellar',2014,169,8.7,'Christopher Nolan',
 'Di Bumi yang mulai tidak layak huni, sekelompok astronot menembus lubang cacing untuk mencari planet baru bagi umat manusia.',
 'Bumi dilanda krisis pangan akibat wabah yang merusak tanaman. Cooper, mantan pilot yang menjadi petani, menemukan lokasi rahasia NASA yang menyiapkan misi mencari planet pengganti. Ia bergabung dalam ekspedisi melewati lubang cacing dekat Saturnus, meninggalkan putrinya, Murph. Di planet-planet yang dikunjungi, waktu berjalan sangat berbeda dengan di Bumi sehingga bertahun-tahun berlalu bagi Murph. Perjalanan penuh pengorbanan itu berujung pada penemuan cara untuk mengirim data penting kembali ke masa lalu.',
 NULL,180,'2026-10-04 10:00:00'),
(5,'Spirited Away',2001,125,8.6,'Hayao Miyazaki',
 'Chihiro, gadis 10 tahun, tersesat di dunia roh dan harus bekerja di pemandian untuk menyelamatkan orang tuanya yang berubah menjadi babi.',
 'Dalam perjalanan pindah rumah, keluarga Chihiro memasuki sebuah terowongan menuju kota misterius. Orang tuanya menyantap makanan yang bukan miliknya dan berubah menjadi babi. Chihiro bertemu Haku, yang membantunya mendapat pekerjaan di pemandian roh milik penyihir Yubaba. Yubaba mengambil nama Chihiro dan menggantinya menjadi Sen, sehingga ia perlahan lupa jati dirinya. Melalui berbagai kejadian bersama para roh, Chihiro tumbuh menjadi anak yang berani dan akhirnya berhasil membebaskan Haku serta kedua orang tuanya.',
 NULL,150,'2026-10-05 10:00:00'),
(6,'Pengabdi Setan',2017,107,6.5,'Joko Anwar',
 'Sepeninggal ibu mereka, sebuah keluarga mulai diteror kejadian aneh yang berkaitan dengan masa lalu sang ibu.',
 'Rini dan adik-adiknya hidup dalam kesulitan ekonomi sambil merawat ibu yang lama sakit. Setelah sang ibu meninggal, keluarga itu mengalami gangguan gaib yang makin sering terjadi di rumah mereka. Mereka mulai menggali masa lalu ibunya dan menemukan keterkaitannya dengan sebuah sekte pemuja setan. Ketika teror mencapai puncaknya, keluarga ini harus bertahan hidup sambil mencari tahu apa yang sebenarnya diinginkan oleh entitas tersebut.',
 NULL,175,'2026-10-06 10:00:00'),
(7,'Laskar Pelangi',2008,125,7.8,'Riri Riza',
 'Sepuluh murid di sebuah sekolah miskin di Belitung berjuang menggapai mimpi bersama guru-guru yang penuh dedikasi.',
 'SD Muhammadiyah Gantong terancam ditutup jika jumlah muridnya kurang dari sepuluh anak. Pada hari pertama, kepala sekolah Pak Harfan dan guru muda Bu Muslimah cemas menunggu murid terakhir hingga akhirnya sepuluh anak lengkap. Anak-anak itu kemudian dikenal sebagai Laskar Pelangi. Mereka menghadapi keterbatasan fasilitas, jarak sekolah yang jauh, dan masalah ekonomi keluarga. Lintang, murid paling cerdas, harus menghadapi pilihan sulit tentang masa depannya, sementara Ikal tetap memegang mimpinya untuk melihat dunia.',
 NULL,140,'2026-10-07 10:00:00'),
(8,'Everything Everywhere All at Once',2022,139,7.8,'Daniel Kwan dan Daniel Scheinert',
 'Seorang pemilik binatu yang kewalahan tiba-tiba harus menjelajahi banyak semesta paralel untuk menyelamatkan dunia dan keluarganya.',
 'Evelyn Wang kewalahan mengurus binatu, urusan pajak, ayahnya yang lanjut usia, dan hubungannya dengan putrinya, Joy. Saat menghadap petugas pajak, suaminya, Waymond, tiba-tiba berubah dan memberitahunya bahwa ia harus membantu mencegah ancaman besar lintas semesta. Evelyn belajar meminjam kemampuan versi dirinya di semesta lain, dan menyadari lawan terbesarnya berkaitan dengan putrinya sendiri. Pada akhirnya, ia memilih jalan kebaikan dan penerimaan dibanding amarah.',
 NULL,95,'2026-10-08 10:00:00');

INSERT IGNORE INTO `film_genre` (`id_film`,`id_genre`) VALUES
(1,1),(1,2),(1,10),
(2,3),(2,4),(2,2),
(3,4),(3,10),(3,1),
(4,3),(4,1),(4,9),
(5,5),(5,6),(5,9),
(6,7),(6,2),
(7,1),(7,9),
(8,3),(8,8),(8,1);

INSERT IGNORE INTO `pemeran` (`id_pemeran`,`nama_pemeran`,`foto`,`biografi`) VALUES
(1,'Song Kang-ho',NULL,'Aktor asal Korea Selatan yang dikenal lewat banyak film karya Bong Joon-ho.'),
(2,'Choi Woo-shik',NULL,'Aktor Korea Selatan kelahiran Kanada.'),
(3,'Park So-dam',NULL,'Aktris Korea Selatan.'),
(4,'Leonardo DiCaprio',NULL,'Aktor dan produser asal Amerika Serikat.'),
(5,'Joseph Gordon-Levitt',NULL,'Aktor asal Amerika Serikat.'),
(6,'Elliot Page',NULL,'Aktor asal Kanada.'),
(7,'Tom Hardy',NULL,'Aktor asal Inggris.'),
(8,'Christian Bale',NULL,'Aktor asal Inggris.'),
(9,'Heath Ledger',NULL,'Aktor asal Australia.'),
(10,'Aaron Eckhart',NULL,'Aktor asal Amerika Serikat.'),
(11,'Matthew McConaughey',NULL,'Aktor asal Amerika Serikat.'),
(12,'Anne Hathaway',NULL,'Aktris asal Amerika Serikat.'),
(13,'Jessica Chastain',NULL,'Aktris asal Amerika Serikat.'),
(14,'Rumi Hiiragi',NULL,'Pengisi suara asal Jepang.'),
(15,'Miyu Irino',NULL,'Pengisi suara asal Jepang.'),
(16,'Tara Basro',NULL,'Aktris asal Indonesia.'),
(17,'Bront Palarae',NULL,'Aktor asal Malaysia.'),
(18,'Endy Arfian',NULL,'Aktor asal Indonesia.'),
(19,'Cut Mini',NULL,'Aktris asal Indonesia.'),
(20,'Ikranagara',NULL,'Aktor senior asal Indonesia.'),
(21,'Zulfanny',NULL,'Aktor asal Indonesia.'),
(22,'Michelle Yeoh',NULL,'Aktris asal Malaysia.'),
(23,'Ke Huy Quan',NULL,'Aktor asal Amerika Serikat.'),
(24,'Stephanie Hsu',NULL,'Aktris asal Amerika Serikat.');

INSERT IGNORE INTO `film_pemeran` (`id_film`,`id_pemeran`,`nama_karakter`) VALUES
(1,1,'Kim Ki-taek'),(1,2,'Kim Ki-woo'),(1,3,'Kim Ki-jung'),
(2,4,'Dom Cobb'),(2,5,'Arthur'),(2,6,'Ariadne'),(2,7,'Eames'),
(3,8,'Bruce Wayne / Batman'),(3,9,'Joker'),(3,10,'Harvey Dent'),
(4,11,'Cooper'),(4,12,'Brand'),(4,13,'Murph'),
(5,14,'Chihiro'),(5,15,'Haku'),
(6,16,'Rini'),(6,17,'Bapak'),(6,18,'Tony'),
(7,19,'Bu Muslimah'),(7,20,'Pak Harfan'),(7,21,'Ikal'),
(8,22,'Evelyn Wang'),(8,23,'Waymond Wang'),(8,24,'Joy Wang');

INSERT IGNORE INTO `komentar` (`id_komentar`,`id_user`,`id_film`,`isi_komentar`,`tanggal_komentar`) VALUES
(1,2,1,'Ceritanya sangat menarik dan penuh kritik sosial. Endingnya bikin merenung.','2026-11-01 19:30:00'),
(2,3,1,'Sinopsisnya membantu saya memahami alur sebelum menonton.','2026-11-02 08:15:00'),
(3,4,2,'Konsep mimpi berlapisnya rumit tapi seru diikuti.','2026-11-03 21:00:00'),
(4,2,6,'Film horor lokal yang atmosfernya benar-benar mencekam.','2026-11-05 22:10:00'),
(5,3,7,'Film ini mengingatkan pada perjuangan guru dan murid di daerah terpencil.','2026-11-06 14:45:00');

INSERT IGNORE INTO `permintaan_sinopsis` (`id_permintaan`,`id_user`,`judul_film`,`tahun_rilis`,`keterangan`,`status`,`tanggal_permintaan`) VALUES
(1,2,'Your Name',2016,'Saya ingin membaca sinopsis dan alur ceritanya sebelum menonton.','Menunggu','2026-11-10 09:00:00'),
(2,3,'Gundala',2019,'Ingin tahu alur cerita film superhero lokal ini.','Diproses','2026-11-11 10:30:00'),
(3,4,'Whiplash',2014,'Tolong dibuatkan sinopsis lengkap beserta alur ceritanya.','Selesai','2026-11-12 16:20:00');

INSERT IGNORE INTO `rekomendasi` (`id_rekomendasi`,`id_film`,`urutan`,`catatan`) VALUES
(1,1,1,'Pemenang Film Terbaik Oscar 2020'),
(2,2,2,'Cocok untuk penyuka cerita yang menantang pikiran'),
(3,5,3,'Animasi klasik yang cocok untuk semua usia'),
(4,7,4,'Film Indonesia yang inspiratif');
