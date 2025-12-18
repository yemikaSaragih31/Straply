-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               10.4.32-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             12.5.0.6677
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for straply_db
CREATE DATABASE IF NOT EXISTS `straply_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `straply_db`;

-- Dumping structure for table straply_db.cart
CREATE TABLE IF NOT EXISTS `cart` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `color` varchar(50) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_cart_item` (`user_id`,`product_id`,`color`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table straply_db.cart: ~1 rows (approximately)
INSERT INTO `cart` (`id`, `user_id`, `product_id`, `color`, `quantity`, `created_at`) VALUES
	(36, 3, 2, 'Baby Pink', 1, '2025-12-17 10:48:08');

-- Dumping structure for table straply_db.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table straply_db.categories: ~4 rows (approximately)
INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`) VALUES
	(1, 'Modern', 'modern', '2025-12-16 06:58:27'),
	(2, 'Vintage', 'vintage', '2025-12-16 06:58:27'),
	(3, 'Cute', 'cute', '2025-12-16 06:58:27'),
	(4, 'Elegant', 'elegant', '2025-12-16 06:58:27');

-- Dumping structure for table straply_db.contact_messages
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('unread','read','replied') DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table straply_db.contact_messages: ~0 rows (approximately)

-- Dumping structure for table straply_db.newsletter_subscribers
CREATE TABLE IF NOT EXISTS `newsletter_subscribers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table straply_db.newsletter_subscribers: ~0 rows (approximately)

-- Dumping structure for table straply_db.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `shipping_cost` decimal(10,2) DEFAULT 0.00,
  `delivery_fee` decimal(10,2) DEFAULT 0.00,
  `discount` decimal(10,2) DEFAULT 0.00,
  `status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `shipping_address` text NOT NULL,
  `phone` varchar(20) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table straply_db.orders: ~2 rows (approximately)
INSERT INTO `orders` (`id`, `user_id`, `order_number`, `total_price`, `shipping_cost`, `delivery_fee`, `discount`, `status`, `shipping_address`, `phone`, `notes`, `created_at`, `updated_at`) VALUES
	(1, 3, 'ORD20251217E154C2', 100000.00, 15000.00, 10000.00, 0.00, 'processing', 'medan', '8779', '', '2025-12-17 03:33:18', '2025-12-17 04:17:58'),
	(2, 4, 'ORD20251217A1041F', 105000.00, 15000.00, 10000.00, 0.00, 'processing', 'vgvgv', '765', 'bgg', '2025-12-17 04:09:30', '2025-12-17 04:17:51');

-- Dumping structure for table straply_db.order_items
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `color` varchar(50) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table straply_db.order_items: ~3 rows (approximately)
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `color`, `quantity`) VALUES
	(1, 1, 2, 'Strap HP Aesthetic Pink Bow', 40000.00, 'Baby Pink', 1),
	(2, 1, 5, 'Strap HP Aesthetic White Classic', 35000.00, 'Pearl', 1),
	(3, 2, 2, 'Strap HP Aesthetic Pink Bow', 40000.00, 'Baby Pink', 2);

-- Dumping structure for table straply_db.products
CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `short_description` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `original_price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `featured` tinyint(1) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table straply_db.products: ~12 rows (approximately)
INSERT INTO `products` (`id`, `name`, `slug`, `description`, `short_description`, `price`, `original_price`, `image`, `category_id`, `stock`, `featured`, `status`, `created_at`) VALUES
	(1, 'Strap HP Aesthetic Rose White', 'strap-hp-aesthetic-rose-white', 'Phone strap elegan dengan rose charm putih, butterfly, dan seashell charms. Desain klasik yang timeless dengan kombinasi clear dan white beads.', 'Rose White Elegant', 35000.00, 50000.00, 'assets/images/rose-white.jpg', 3, 50, 1, 'active', '2025-12-16 06:58:27'),
	(2, 'Strap HP Aesthetic Pink Bow', 'strap-hp-aesthetic-pink-bow', 'Phone strap pink yang cute dengan bow charm iridescent, bunga, heart, tulip, dan butterfly charms. Perfect untuk gaya yang manis dan playful.', 'Pink Bow Cute', 40000.00, 55000.00, 'assets/images/pink-bow.jpg', 3, 45, 1, 'active', '2025-12-16 06:58:27'),
	(3, 'Strap HP Aesthetic Pink Kawaii', 'strap-hp-aesthetic-pink-kawaii', 'Phone strap pink dengan bow iridescent, teddy bear charm, heart dengan heart di dalamnya, star, dan butterfly. Desain kawaii yang sangat adorable!', 'Pink Kawaii Adorable', 45000.00, 60000.00, 'assets/images/pink-kawaii.jpg', 3, 40, 1, 'active', '2025-12-16 06:58:27'),
	(4, 'Strap HP Aesthetic Black White', 'strap-hp-aesthetic-black-white', 'Phone strap monochrome dengan Pompompurin charm, bow putih, dan berbagai beads hitam-putih dengan charms seperti dice, heart, star, dan 8-ball.', 'Black White Monochrome', 40000.00, 55000.00, 'assets/images/black-white.jpg', 2, 35, 1, 'active', '2025-12-16 06:58:27'),
	(5, 'Strap HP Aesthetic White Classic', 'strap-hp-aesthetic-white-classic', 'Phone strap putih elegan dengan star, shell, butterfly, dan bow charms. Desain clean dan minimalis yang sangat klasik.', 'White Classic Elegant', 35000.00, 50000.00, 'assets/images/white-classic.jpg', 1, 50, 1, 'active', '2025-12-16 06:58:27'),
	(6, 'Strap HP Aesthetic White Delicate', 'strap-hp-aesthetic-white-delicate', 'Phone strap putih delicate dengan berbagai clear dan white beads, bows, butterflies, hearts, dan stars. Sangat feminin dan elegan.', 'White Delicate Feminine', 38000.00, 52000.00, 'assets/images/white-delicate.jpg', 1, 45, 1, 'active', '2025-12-16 06:58:27'),
	(7, 'Strap HP Aesthetic Blue White', 'strap-hp-aesthetic-blue-white', 'Phone strap dengan kombinasi blue periwinkle dan white pearls. Menampilkan blue bows dan white stars untuk tampilan yang soft dan calming.', 'Blue White Soft', 37000.00, 51000.00, 'assets/images/blue-white.jpg', 1, 40, 1, 'active', '2025-12-16 06:58:27'),
	(8, 'Strap HP Aesthetic Pink Initial', 'strap-hp-aesthetic-pink-initial', 'Phone strap pink dengan bow iridescent besar dan initial charm "S". Kombinasi pink dan white beads dengan star dan butterfly charms.', 'Pink Initial Personalized', 42000.00, 57000.00, 'assets/images/pink-initial.jpg', 3, 30, 1, 'active', '2025-12-16 06:58:27'),
	(34, 'Strap Hitam Pucu', 'strap-hitam-pucu', 'Fitur\r\nBusur, Serbaguna, Tahan Lama, Nyaman, Imut, Segar\r\nDesain Lucu: Rantai ponsel ini bertema merah muda dan menampilkan manik-manik berwarna terang yang dipadukan dengan manik-manik busur. Ponsel Anda terlihat lebih halus dan akan memberi Anda suasana hati yang baik setiap kali Anda menggunakannya.\r\n\r\nEfisien: Tali telepon dapat dengan mudah diamankan ke casing ponsel atau ponsel untuk melindungi ponsel kita agar tidak jatuh atau hilang, dan Anda juga dapat menggantung kunci untuk berbagai keperluan.\r\n\r\nKualitas Tinggi: Manik-manik rantai terbuat dari resin berkualitas tinggi, ringan, tahan lama, dan mudah dibawa dan disimpan. Lanyard kami adalah pilihan sempurna untuk menghias ponsel, kamera, AirPods, dan tas tangan Anda untuk mengekspresikan kepribadian Anda.\r\n\r\nHadiah Sempurna: Rantai telepon yang bergaya juga dapat digunakan sebagai hadiah untuk ibu, istri, orang yang dicintai, dan teman pada hari ulang tahun, hari jadi, Hari Ibu, dan acara-acara khusus lainnya. Itu juga dapat digunakan untuk menghargai diri sendiri.', 'Strap HP unik dengan design yang sederhana dan elegan', 38000.00, NULL, 'uploads/products/1765972510_69429a1e8aed3.jpg', 2, 10, 1, 'active', '2025-12-17 11:55:10'),
	(35, 'Gantungan hp Korea motif Love &amp; pita , gantungan gelang', 'gantungan-hp-korea-motif-love-&amp;-pita-,-gantungan-gelang', 'Fitur\r\n\r\nHigh-end, anti kehilangan, busur perak, mode, indah, serbaguna, universal\r\n\r\nBebaskan tangan Anda: Saat berbelanja, berjalan anjing Anda, menghadiri pameran, berjalan -jalan atau hiking, lanyard ponsel ini dapat membebaskan tangan Anda untuk melakukan hal -hal lain.\r\n\r\nMudah diinstal: Saat menggunakan rantai telepon ini, Anda tidak memerlukan alat apa pun. Anda hanya perlu menghubungkan lanyard ke case telepon untuk menggunakannya.\r\n\r\nHadiah Sempurna: Lanyard modis juga dapat digunakan sebagai hadiah untuk ibu, istri, orang yang dicintai, dan teman -teman pada hari ulang tahun, hari jadi, Hari Ibu, dan acara -acara khusus lainnya. Itu juga dapat digunakan untuk memberi penghargaan.', 'Strap HP unik dengan design yang sederhana dan elegan', 45000.00, 10.00, 'uploads/products/1765972641_69429aa1bd493.jpg', 1, 5, 0, 'active', '2025-12-17 11:57:21'),
	(36, 'CHAIN CHARMS', 'chain-charms', 'Fitur Kreativitas, manik-manik simpul busur, serbaguna, tahan lama, high-end, nyaman, lucu\r\n\r\nDesain Lucu: Tali ponsel ini dihiasi dengan manik -manik busur dan manik -manik berwarna -warni, membuat ponsel Anda terlihat lebih indah dan membawa Anda suasana hati yang baik setiap kali Anda menggunakannya.\r\n\r\nEfisien: Tali telepon dapat dengan mudah ditetapkan ke kasing telepon atau telepon untuk melindungi telepon kami dari jatuh atau kalah.\r\n\r\n\r\n\r\nPada saat yang sama, Anda dapat membebaskan tangan Anda untuk minum kopi, bekerja dengan elegan, atau bermain dengan anak -anak. Kualitas Tinggi: Manik-manik rantai gantung terbuat dari resin berkualitas tinggi, ringan, tahan lama, dan mudah dibawa dan disimpan. Lanyard kami adalah pilihan yang sempurna untuk mendekorasi ponsel, kamera, AirPod, dan tas tangan Anda untuk mengekspresikan kepribadian Anda. \r\n\r\n\r\n\r\nHadiah Sempurna: Gantungan telepon yang bergaya juga dapat digunakan sebagai hadiah untuk ibu, istri, orang yang dicintai, dan teman -teman pada hari ulang tahun, hari jadi, Hari Ibu, dan acara -acara khusus lainnya. Itu juga dapat digunakan untuk memberi penghargaan.\r\n\r\nSpesifikasi Bahan: Akrilik, plastik, resin', 'Strap HP unik dengan design yang lucu dan menarik', 40000.00, NULL, 'uploads/products/1765972738_69429b02c7a2d.jpg', 3, 0, 0, 'active', '2025-12-17 11:58:58'),
	(37, 'Phone Strap Kupu-kupu', 'phone-strap-kupu-kupu', 'toko baru dibuka dan banyak manfaatnya\r\n\r\n100% produk baru berkualitas tinggi &amp; harga murah\r\n\r\nIkuti kami untuk mendapatkan lebih banyak manfaat, dan Anda dapat menghubungi kami kapan saja\r\n\r\nKami akan mengirimkan barang dalam 1-2 hari kerja setelah pembayaran.\r\n\r\nHappy shopping\r\nKartun Star Phone Case Lanyard Camera Beaded Pendant Anti Loss Earphones Rantai telpon\r\n\r\nFitur\r\nLucu, Warna-warni, Kartun, Anti Mundhut, Kreatif, Nyegah Karat\r\nEfisien: Tali telpon bisa gampang diamanake menyang kasus telpon utawa telpon kanggo nglindhungi telpon supaya ora tiba utawa ilang, lan sampeyan uga bisa nggantung tombol kanggo macem-macem tujuan.', 'Strap HP unik dengan design yang lucu dan menarik', 50000.00, NULL, 'uploads/products/1765972869_69429b8568d5f.jpg', 3, 0, 1, 'active', '2025-12-17 12:01:09');

-- Dumping structure for table straply_db.product_colors
CREATE TABLE IF NOT EXISTS `product_colors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `color_name` varchar(50) NOT NULL,
  `color_code` varchar(7) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `product_colors_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=126 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table straply_db.product_colors: ~45 rows (approximately)
INSERT INTO `product_colors` (`id`, `product_id`, `color_name`, `color_code`) VALUES
	(81, 1, 'White', '#FFFFFF'),
	(82, 1, 'Ivory', '#FFFFF0'),
	(83, 1, 'Light Pink', '#FFB6C1'),
	(84, 1, 'Rose Gold', '#B76E79'),
	(85, 1, 'Champagne', '#F7E7CE'),
	(86, 2, 'Baby Pink', '#FFC0CB'),
	(87, 2, 'Hot Pink', '#FF69B4'),
	(88, 2, 'Lavender', '#E6E6FA'),
	(89, 2, 'Peach', '#FFDAB9'),
	(90, 2, 'Coral', '#FF7F50'),
	(91, 2, 'Rose', '#FF007F'),
	(92, 3, 'Pastel Pink', '#FFD1DC'),
	(93, 3, 'Bubblegum', '#FFC1CC'),
	(94, 3, 'Lilac', '#C8A2C8'),
	(95, 3, 'Mint', '#98FF98'),
	(96, 3, 'Sky Blue', '#87CEEB'),
	(97, 3, 'Lemon', '#FFF44F'),
	(98, 4, 'Black', '#000000'),
	(99, 4, 'White', '#FFFFFF'),
	(100, 4, 'Gray', '#808080'),
	(101, 4, 'Silver', '#C0C0C0'),
	(102, 4, 'Charcoal', '#36454F'),
	(103, 5, 'Pure White', '#FFFFFF'),
	(104, 5, 'Cream', '#FFFDD0'),
	(105, 5, 'Pearl', '#F0EAD6'),
	(106, 5, 'Beige', '#F5F5DC'),
	(107, 5, 'Platinum', '#E5E4E2'),
	(108, 6, 'Snow White', '#FFFAFA'),
	(109, 6, 'Blush', '#FFE4E1'),
	(110, 6, 'Powder Pink', '#FFE5E5'),
	(111, 6, 'Vanilla', '#F3E5AB'),
	(112, 6, 'Champagne', '#F7E7CE'),
	(113, 6, 'Gold', '#FFD700'),
	(114, 7, 'Baby Blue', '#89CFF0'),
	(115, 7, 'Periwinkle', '#CCCCFF'),
	(116, 7, 'White', '#FFFFFF'),
	(117, 7, 'Aqua', '#00FFFF'),
	(118, 7, 'Turquoise', '#40E0D0'),
	(119, 7, 'Navy', '#000080'),
	(120, 8, 'Soft Pink', '#FFB6C1'),
	(121, 8, 'Magenta', '#FF00FF'),
	(122, 8, 'White', '#FFFFFF'),
	(123, 8, 'Purple', '#800080'),
	(124, 8, 'Violet', '#EE82EE'),
	(125, 8, 'Fuchsia', '#FF00FF');

-- Dumping structure for table straply_db.product_images
CREATE TABLE IF NOT EXISTS `product_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table straply_db.product_images: ~0 rows (approximately)

-- Dumping structure for table straply_db.reviews
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table straply_db.reviews: ~0 rows (approximately)

-- Dumping structure for table straply_db.testimonials
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `rating` int(11) DEFAULT 5,
  `comment` text NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `testimonials_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table straply_db.testimonials: ~3 rows (approximately)
INSERT INTO `testimonials` (`id`, `user_id`, `name`, `rating`, `comment`, `avatar`, `status`, `created_at`) VALUES
	(1, NULL, 'Santi Tia', 5, 'Produknya sangat bagus dan sesuai dengan gambar. Pengiriman juga cepat!', 'images/avatars/santi.jpg', 'active', '2025-12-16 06:58:27'),
	(2, NULL, 'Rifky Rai', 5, 'Kualitas produk premium dan harganya sangat terjangkau. Recommended!', 'images/avatars/rifky.jpg', 'active', '2025-12-16 06:58:27'),
	(3, NULL, 'Budi Rio', 5, 'Sangat puas dengan pembelian. Strap-nya cantik dan awet!', 'images/avatars/budi.jpg', 'active', '2025-12-16 06:58:27');

-- Dumping structure for table straply_db.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table straply_db.users: ~3 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `address`, `profile_photo`, `role`, `created_at`) VALUES
	(1, 'Admin', 'admin@straply.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, NULL, NULL, 'admin', '2025-12-16 06:58:27'),
	(3, 'Yemika Saragih', 'mikasaragih08@gmail.com', 'mika123', '081372207421', 'Jl.Marakas No.32', 'profile_3_1765971790.jpeg', 'user', '2025-12-17 03:32:22'),
	(4, 'Super Admin', 'superadmin@straply.com', 'superadmin123', NULL, NULL, NULL, 'admin', '2025-12-17 03:36:01');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
