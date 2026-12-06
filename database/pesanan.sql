-- Jalankan di phpMyAdmin pada database dbpwb
CREATE TABLE IF NOT EXISTS `pesanan` (
  `id_pesanan`      int(11)      NOT NULL AUTO_INCREMENT,
  `pelanggan_id`    int(11)      NOT NULL,
  `total_pesanan`   int(11)      NOT NULL,
  `tanggal_pesanan` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_pesanan`),
  KEY `pelanggan_id` (`pelanggan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pesanan_produk` (
  `id_pesanan_produk` int(11) NOT NULL AUTO_INCREMENT,
  `pesanan_id`        int(11) NOT NULL,
  `produk_id`         int(11) NOT NULL,
  `jumlah`            int(11) DEFAULT NULL,
  PRIMARY KEY (`id_pesanan_produk`),
  KEY `pesanan_id` (`pesanan_id`),
  KEY `produk_id` (`produk_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
