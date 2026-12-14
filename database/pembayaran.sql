-- Jalankan di phpMyAdmin pada database dbpwb
CREATE TABLE IF NOT EXISTS `pembayaran` (
  `id_pembayaran` int(11)      NOT NULL AUTO_INCREMENT,
  `pesanan_id`    int(11)      NOT NULL,
  `total_bayar`   int(11)      NOT NULL,
  `bukti_bayar`   varchar(100) NOT NULL,
  `status`        enum('Bayar','Menunggu Pembayaran') DEFAULT NULL,
  PRIMARY KEY (`id_pembayaran`),
  KEY `pesanan_id` (`pesanan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- OPSIONAL: Foreign Key ke pesanan.id_pesanan (jalankan terpisah; kalau error, lewati saja)
-- ALTER TABLE `pembayaran`
--   ADD CONSTRAINT `fk_pembayaran_pesanan` FOREIGN KEY (`pesanan_id`)
--   REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE;
