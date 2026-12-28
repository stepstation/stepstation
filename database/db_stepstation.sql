SET NAMES utf8mb4;

CREATE TABLE `admin` (
  `id_admin` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_admin` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id_admin`),
  UNIQUE KEY `uk_admin_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `pelanggan` (
  `id_pelanggan` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_pelanggan` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `telp_pelanggan` VARCHAR(15) NOT NULL,
  `alamat` VARCHAR(255) NOT NULL,
  `kota` VARCHAR(100) NOT NULL,
  `provinsi` VARCHAR(100) NOT NULL,
  `kode_pos` CHAR(5) NOT NULL,
  PRIMARY KEY (`id_pelanggan`),
  UNIQUE KEY `uk_pelanggan_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `kategori` (
  `id_kategori` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `deskripsi` VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id_kategori`),
  UNIQUE KEY `uk_kategori_nama` (`nama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `produk` (
  `id_produk` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kategori_id` INT UNSIGNED NOT NULL,
  `nama` VARCHAR(150) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `harga` INT UNSIGNED NOT NULL,
  `stok` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_produk`),
  KEY `idx_produk_kategori` (`kategori_id`),
  CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id_kategori`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `produk_gambar` (
  `id_gambar` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `produk_id` INT UNSIGNED NOT NULL,
  `nama_gambar` VARCHAR(100) NOT NULL,
  `is_utama` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_gambar`),
  KEY `idx_gambar_produk` (`produk_id`),
  CONSTRAINT `fk_gambar_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `keranjang` (
  `id_keranjang` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pelanggan_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id_keranjang`),
  UNIQUE KEY `uk_keranjang_pelanggan` (`pelanggan_id`),
  CONSTRAINT `fk_keranjang_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `keranjang_produk` (
  `id_keranjang_produk` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `keranjang_id` INT UNSIGNED NOT NULL,
  `produk_id` INT UNSIGNED NOT NULL,
  `jumlah` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id_keranjang_produk`),
  UNIQUE KEY `uk_keranjang_produk` (`keranjang_id`, `produk_id`),
  KEY `idx_kp_produk` (`produk_id`),
  CONSTRAINT `fk_kp_keranjang` FOREIGN KEY (`keranjang_id`) REFERENCES `keranjang` (`id_keranjang`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_kp_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `pesanan` (
  `id_pesanan` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pelanggan_id` INT UNSIGNED NOT NULL,
  `tanggal_pesanan` DATETIME NOT NULL,
  `total_pesanan` BIGINT UNSIGNED NOT NULL,
  `nama_penerima` VARCHAR(100) NOT NULL,
  `telp_penerima` VARCHAR(15) NOT NULL,
  `alamat_kirim` VARCHAR(255) NOT NULL,
  `kota_kirim` VARCHAR(100) NOT NULL,
  `provinsi_kirim` VARCHAR(100) NOT NULL,
  `kode_pos_kirim` CHAR(5) NOT NULL,
  PRIMARY KEY (`id_pesanan`),
  KEY `idx_pesanan_pelanggan` (`pelanggan_id`),
  KEY `idx_pesanan_tanggal` (`tanggal_pesanan`),
  CONSTRAINT `fk_pesanan_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `pesanan_produk` (
  `id_pesanan_produk` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pesanan_id` INT UNSIGNED NOT NULL,
  `produk_id` INT UNSIGNED NOT NULL,
  `nama_produk` VARCHAR(150) NOT NULL,
  `harga` INT UNSIGNED NOT NULL,
  `jumlah` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id_pesanan_produk`),
  UNIQUE KEY `uk_pesanan_produk` (`pesanan_id`, `produk_id`),
  KEY `idx_pp_produk` (`produk_id`),
  CONSTRAINT `fk_pp_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_pp_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id_produk`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `pembayaran` (
  `id_pembayaran` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pesanan_id` INT UNSIGNED NOT NULL,
  `tanggal_bayar` DATETIME DEFAULT NULL,
  `total_bayar` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `bukti_bayar` VARCHAR(100) DEFAULT NULL,
  `status` ENUM('Menunggu Pembayaran', 'Bayar') NOT NULL DEFAULT 'Menunggu Pembayaran',
  PRIMARY KEY (`id_pembayaran`),
  UNIQUE KEY `uk_pembayaran_pesanan` (`pesanan_id`),
  CONSTRAINT `fk_pembayaran_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `pengiriman` (
  `id_pengiriman` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pesanan_id` INT UNSIGNED NOT NULL,
  `tanggal_kirim` DATE NOT NULL,
  `ekspedisi` VARCHAR(50) NOT NULL,
  `no_resi` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id_pengiriman`),
  UNIQUE KEY `uk_pengiriman_pesanan` (`pesanan_id`),
  CONSTRAINT `fk_pengiriman_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `admin` (`id_admin`, `nama_admin`, `username`, `password`) VALUES
(1, 'Admin Step Station', 'admin', '$2y$10$z/1Id0e7v3MCLcEMWzLc1O7Y9vOTHbHs5GTz9od2ytOhJQtX7JthS');

INSERT INTO `pelanggan` (`id_pelanggan`, `nama_pelanggan`, `email`, `password`, `telp_pelanggan`, `alamat`, `kota`, `provinsi`, `kode_pos`) VALUES
(1, 'Pelanggan Demo', 'pelanggan@gmail.com', '$2y$10$d86/tbL2dF0yK9s1/RxQbeq6Czb7FQ9lbBwI3P/Fg2r8jpUZbepw2', '081200000001', 'Jalan Contoh No. 1', 'Pangkalpinang', 'Kepulauan Bangka Belitung', '33121');

INSERT INTO `kategori` (`id_kategori`, `nama`, `deskripsi`) VALUES
(1, 'Sneakers Kasual', 'Sneakers untuk dipakai sehari-hari.'),
(2, 'Sepatu Running', 'Sepatu lari untuk latihan di jalan raya.'),
(3, 'Klasik & Lifestyle', 'Model lama yang masih diproduksi sampai sekarang.');

INSERT INTO `produk` (`id_produk`, `kategori_id`, `nama`, `deskripsi`, `harga`, `stok`) VALUES
(1, 1, 'Nike Air Force 1 ''07 White', 'Sneakers kulit warna putih polos dengan sol karet tebal dan bantalan Nike Air di dalam midsole. Ujung depan berlubang kecil untuk sirkulasi udara.', 1549000, 12),
(2, 1, 'Adidas Samba OG White Black', 'Bagian atas kulit putih dengan tiga garis hitam dan lapisan suede abu-abu di ujung kaki. Sol karet cokelat, bentuknya rendah dan ramping.', 2200000, 10),
(3, 1, 'New Balance 530 White Silver', 'Model lari era 2000-an dengan bahan mesh putih dan aksen perak. Midsole memakai bantalan ABZORB.', 1699000, 14),
(4, 2, 'Nike Pegasus 41', 'Sepatu lari harian dengan busa ReactX dan dua unit Air Zoom di bagian depan dan tumit. Bagian atas mesh putih dengan logo hitam.', 2099000, 10),
(5, 2, 'Adidas Ultraboost Light', 'Sepatu lari dengan midsole Light Boost dan bagian atas rajut yang lentur. Warna krem muda dengan sol karet.', 2600000, 8),
(6, 2, 'ASICS Gel-Kayano 31', 'Sepatu lari stabilitas untuk pelari yang butuh penopang di sisi dalam kaki. Warna hijau muda dengan midsole tebal.', 2499000, 9),
(7, 3, 'Puma Speedcat OG Black White', 'Sepatu bersol tipis yang bentuknya diambil dari sepatu balap mobil. Bahan suede hitam dengan garis Puma putih.', 1899000, 11),
(8, 3, 'Converse Chuck Taylor All Star Low Black', 'Sepatu kanvas hitam potongan rendah dengan ujung karet putih dan tali putih.', 799000, 18),
(9, 3, 'Puma Suede Classic XXI Black White', 'Bagian atas suede hitam dengan garis Puma putih dan sol karet. Cocok dipakai dengan celana jeans atau chino.', 1299000, 15);

INSERT INTO `produk_gambar` (`id_gambar`, `produk_id`, `nama_gambar`, `is_utama`) VALUES
(1, 1, 'af1-1.jpg', 1),
(2, 1, 'af1-2.jpg', 0),
(3, 2, 'samba-1.jpg', 1),
(4, 2, 'samba-2.jpg', 0),
(5, 2, 'samba-3.jpg', 0),
(6, 3, 'nb530-1.jpg', 1),
(7, 3, 'nb530-2.jpg', 0),
(8, 3, 'nb530-3.jpg', 0),
(9, 4, 'pegasus-1.jpg', 1),
(10, 4, 'pegasus-2.jpg', 0),
(11, 5, 'ultraboost-1.jpg', 1),
(12, 5, 'ultraboost-2.jpg', 0),
(13, 6, 'kayano-1.jpg', 1),
(14, 6, 'kayano-2.jpg', 0),
(15, 7, 'speedcat-1.jpg', 1),
(16, 7, 'speedcat-2.jpg', 0),
(17, 8, 'converse-1.jpg', 1),
(18, 8, 'converse-2.jpg', 0),
(19, 9, 'suede-1.jpg', 1),
(20, 9, 'suede-2.jpg', 0);
