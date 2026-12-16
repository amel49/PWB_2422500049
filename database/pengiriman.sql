-- Pertemuan 14: tabel pengiriman (jalankan di database dbpwb)
CREATE TABLE IF NOT EXISTS `pengiriman` (
  `id_pengiriman` int NOT NULL AUTO_INCREMENT,
  `pesanan_id` int NOT NULL,
  `tanggal_kirim` date DEFAULT NULL,
  `ekspedisi` varchar(100) DEFAULT NULL,
  `no_resi` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_pengiriman`),
  KEY `kirim_FK` (`pesanan_id`),
  CONSTRAINT `kirim_FK` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
