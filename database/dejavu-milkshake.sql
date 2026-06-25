/*
SQLyog Community v13.3.1 (64 bit)
MySQL - 10.4.32-MariaDB : Database - dejavu_milkshake
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`dejavu_milkshake` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `dejavu_milkshake`;

/*Table structure for table `carts` */

DROP TABLE IF EXISTS `carts`;

CREATE TABLE `carts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_cart_user` (`user_id`),
  KEY `fk_cart_product` (`product_id`),
  CONSTRAINT `fk_cart_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cart_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `carts` */

/*Table structure for table `categories` */

DROP TABLE IF EXISTS `categories`;

CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `categories` */

insert  into `categories`(`id`,`nama_kategori`) values 
(1,'Milkshake'),
(2,'Special'),
(3,'Promo'),
(4,'Milkshake'),
(5,'Chocolate'),
(6,'Coffee'),
(7,'Matcha'),
(8,'Taro'),
(9,'Promo');

/*Table structure for table `login_logs` */

DROP TABLE IF EXISTS `login_logs`;

CREATE TABLE `login_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `login_time` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `login_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `login_logs` */

/*Table structure for table `notifications` */

DROP TABLE IF EXISTS `notifications`;

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `pesan` text DEFAULT NULL,
  `status_baca` enum('Belum','Sudah') DEFAULT 'Belum',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `notifications` */

/*Table structure for table `order_details` */

DROP TABLE IF EXISTS `order_details`;

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `harga` decimal(12,2) DEFAULT NULL,
  `subtotal` decimal(12,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order_details_order` (`order_id`),
  KEY `idx_order_details_product` (`product_id`),
  CONSTRAINT `fk_order_details_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `order_details` */

insert  into `order_details`(`id`,`order_id`,`product_id`,`qty`,`harga`,`subtotal`) values 
(1,1,1,2,25000.00,50000.00),
(2,2,6,1,32000.00,32000.00),
(3,2,5,1,30000.00,30000.00),
(4,2,4,1,28000.00,28000.00),
(5,3,6,1,32000.00,32000.00),
(6,4,6,1,32000.00,32000.00),
(7,5,6,1,NULL,32000.00),
(8,6,6,1,NULL,32000.00),
(9,7,6,1,32000.00,32000.00),
(10,8,1,1,25000.00,25000.00);

/*Table structure for table `order_items` */

DROP TABLE IF EXISTS `order_items`;

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `order_items` */

/*Table structure for table `orders` */

DROP TABLE IF EXISTS `orders`;

CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `tanggal_pesanan` datetime DEFAULT current_timestamp(),
  `total_harga` decimal(12,2) DEFAULT NULL,
  `status_pesanan` enum('Diproses','Dikirim','Selesai','Dibatalkan') DEFAULT 'Diproses',
  `metode_pembayaran` enum('QRIS','Transfer','Cash') DEFAULT 'Transfer',
  PRIMARY KEY (`id`),
  KEY `idx_orders_user` (`user_id`),
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `orders` */

insert  into `orders`(`id`,`user_id`,`tanggal_pesanan`,`total_harga`,`status_pesanan`,`metode_pembayaran`) values 
(1,2,'2026-05-30 23:18:14',50000.00,'Selesai','QRIS'),
(2,2,'2026-05-31 17:24:09',90000.00,'Diproses','Cash'),
(3,2,'2026-05-31 17:29:35',32000.00,'Dikirim','Cash'),
(4,2,'2026-05-31 17:33:59',32000.00,'Selesai','Cash'),
(5,2,'2026-05-31 17:37:33',32000.00,'','Cash'),
(6,2,'2026-05-31 17:42:18',32000.00,'','Cash'),
(7,2,'2026-05-31 17:52:50',32000.00,'','Cash'),
(8,2,'2026-05-31 18:02:46',25000.00,'','');

/*Table structure for table `payments` */

DROP TABLE IF EXISTS `payments`;

CREATE TABLE `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `tanggal_bayar` datetime DEFAULT current_timestamp(),
  `status_pembayaran` enum('Pending','Lunas') DEFAULT 'Pending',
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `payments` */

insert  into `payments`(`id`,`order_id`,`tanggal_bayar`,`status_pembayaran`) values 
(1,1,'2026-05-30 23:18:14','Lunas');

/*Table structure for table `products` */

DROP TABLE IF EXISTS `products`;

CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL,
  `stok` int(11) DEFAULT 0,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_product_category` (`category_id`),
  CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `products` */

insert  into `products`(`id`,`category_id`,`nama_produk`,`deskripsi`,`harga`,`stok`,`gambar`,`created_at`) values 
(1,1,'Chocolate Milkshake','Milkshake coklat premium',25000.00,99,'produk_6a1c62a34cc80.webp','2026-05-30 23:18:14'),
(2,1,'Strawberry Milkshake','Milkshake strawberry segar',22000.00,100,'strawberry.jpg','2026-05-30 23:18:14'),
(3,1,'Vanilla Milkshake','Milkshake vanilla creamy',20000.00,100,'vanilla.jpg','2026-05-30 23:18:14'),
(4,1,'Matcha Milkshake','Milkshake matcha premium',28000.00,99,'matcha.jpg','2026-05-30 23:18:14'),
(5,2,'Oreo Milkshake','Milkshake oreo favorit',30000.00,99,'oreo.jpg','2026-05-30 23:18:14'),
(6,2,'Red Velvet Milkshake','Milkshake red velvet',32000.00,94,NULL,'2026-05-30 23:18:14');

/*Table structure for table `promos` */

DROP TABLE IF EXISTS `promos`;

CREATE TABLE `promos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `nama_promo` varchar(100) DEFAULT NULL,
  `jenis_diskon` enum('persen','nominal') DEFAULT 'persen',
  `nilai_diskon` decimal(12,2) DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Aktif',
  PRIMARY KEY (`id`),
  KEY `fk_promo_product` (`product_id`),
  CONSTRAINT `fk_promo_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `promos` */

insert  into `promos`(`id`,`product_id`,`nama_promo`,`jenis_diskon`,`nilai_diskon`,`tanggal_mulai`,`tanggal_selesai`,`status`) values 
(2,6,'promo awal bulan','persen',10.00,'2026-05-31','2026-06-16','Aktif');

/*Table structure for table `testimonials` */

DROP TABLE IF EXISTS `testimonials`;

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `komentar` text DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `testimonials_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `testimonials` */

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `foto` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `users` */

insert  into `users`(`id`,`nama`,`email`,`password`,`alamat`,`no_hp`,`role`,`created_at`,`foto`) values 
(1,'Administrator','admin@gmail.com','$2y$10$6x8Xv6wJ9MQ5jE9kAkYZ0e6TpA5qJrMsp4h7j3O8BfJxw5uHkY3bC','Kantor Dejavu Milkshake','081234567890','admin','2026-05-30 23:18:14',NULL),
(2,'Customer Demo','customer@gmail.com','$2y$10$kO7XzE8xj7m6bY7r0P8zAeJ4U9xQmZ2Y7w8m1QjzN1R7Q7K5QwL1a','Yogyakarta','081111111111','user','2026-05-30 23:18:14',NULL),
(7,'Admin','admin@dejavu.com','0192023a7bbd73250516f069df18b500','-','-','admin','2026-05-31 16:59:52',NULL),
(8,'User Demo','user@dejavu.com','6ad14ba9986e3615423dfca256d04e3f','-','-','user','2026-05-31 16:59:52',NULL),
(11,'sanjaya','sanjaya@gmail.com','$2y$10$zaxX.4GuAV9B3zXH5gIp6.30hHtj.TwK0Ml3UHcB0G3y/WA0IdQci','','','user','2026-06-01 00:28:38',NULL);

/*Table structure for table `grafik_penjualan` */

DROP TABLE IF EXISTS `grafik_penjualan`;

/*!50001 DROP VIEW IF EXISTS `grafik_penjualan` */;
/*!50001 DROP TABLE IF EXISTS `grafik_penjualan` */;

/*!50001 CREATE TABLE  `grafik_penjualan`(
 `tanggal` date ,
 `total_penjualan` decimal(34,2) 
)*/;

/*Table structure for table `laporan_penjualan` */

DROP TABLE IF EXISTS `laporan_penjualan`;

/*!50001 DROP VIEW IF EXISTS `laporan_penjualan` */;
/*!50001 DROP TABLE IF EXISTS `laporan_penjualan` */;

/*!50001 CREATE TABLE  `laporan_penjualan`(
 `id_pesanan` int(11) ,
 `nama` varchar(100) ,
 `tanggal_pesanan` datetime ,
 `total_harga` decimal(12,2) ,
 `status_pesanan` enum('Diproses','Dikirim','Selesai','Dibatalkan') ,
 `metode_pembayaran` enum('QRIS','Transfer','Cash') 
)*/;

/*View structure for view grafik_penjualan */

/*!50001 DROP TABLE IF EXISTS `grafik_penjualan` */;
/*!50001 DROP VIEW IF EXISTS `grafik_penjualan` */;

/*!50001 CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `grafik_penjualan` AS select cast(`orders`.`tanggal_pesanan` as date) AS `tanggal`,sum(`orders`.`total_harga`) AS `total_penjualan` from `orders` group by cast(`orders`.`tanggal_pesanan` as date) */;

/*View structure for view laporan_penjualan */

/*!50001 DROP TABLE IF EXISTS `laporan_penjualan` */;
/*!50001 DROP VIEW IF EXISTS `laporan_penjualan` */;

/*!50001 CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `laporan_penjualan` AS select `o`.`id` AS `id_pesanan`,`u`.`nama` AS `nama`,`o`.`tanggal_pesanan` AS `tanggal_pesanan`,`o`.`total_harga` AS `total_harga`,`o`.`status_pesanan` AS `status_pesanan`,`o`.`metode_pembayaran` AS `metode_pembayaran` from (`orders` `o` join `users` `u` on(`o`.`user_id` = `u`.`id`)) */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
