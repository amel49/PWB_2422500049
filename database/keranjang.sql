-- Jalankan di phpMyAdmin pada database dbpwb
CREATE TABLE IF NOT EXISTS `keranjang` (
  `id_keranjang` int(11) NOT NULL AUTO_INCREMENT,
  `pelanggan_id` int(11) NOT NULL,
  `total`        int(11) DEFAULT NULL,
  PRIMARY KEY (`id_keranjang`),
  KEY `pelanggan_id` (`pelanggan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `keranjang_produk` (
  `id_keranjang_produk` int(11) NOT NULL AUTO_INCREMENT,
  `keranjang_id`        int(11) NOT NULL,
  `produk_id`           int(11) NOT NULL,
  `jumlah`              int(11) NOT NULL,
  PRIMARY KEY (`id_keranjang_produk`),
  KEY `keranjang_id` (`keranjang_id`),
  KEY `produk_id` (`produk_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
