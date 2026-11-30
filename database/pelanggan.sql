-- Jalankan di phpMyAdmin pada database dbpwb
CREATE TABLE IF NOT EXISTS `pelanggan` (
  `id_pelanggan`   int(11)      NOT NULL AUTO_INCREMENT,
  `email`          varchar(100) NOT NULL,
  `password`       varchar(100) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `telp_pelanggan` varchar(100) DEFAULT NULL,
  `alamat`         varchar(100) NOT NULL,
  `kota`           varchar(100) NOT NULL,
  `kode_pos`       int(11)      NOT NULL,
  `provinsi`       varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_pelanggan`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
