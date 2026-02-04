-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 03, 2026 at 02:21 PM
-- Server version: 10.1.38-MariaDB
-- PHP Version: 7.3.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sembako_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) NOT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL,
  `stok` int(11) DEFAULT '0',
  `satuan` varchar(50) NOT NULL,
  `deskripsi` text,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `nama_produk`, `kategori`, `harga`, `stok`, `satuan`, `deskripsi`, `gambar`, `created_at`, `updated_at`) VALUES
(1, 'Beras Premium 5kg', 'Beras & Makanan Pokok', '65000.00', 39, 'kg', 'Beras premium berkualitas tinggi', 'products/2lwba5mkqFwOXmdm4pgSrM9NkKqZrsF65jxlOOiL.jpg', '2025-10-26 19:10:08', '2026-02-03 06:03:50'),
(2, 'Mie Instan Indomie', 'Makanan Instan', '3000.00', 83, 'pcs', 'Mie instan rasa Ayam Bawang', 'products/mqQkf2iLlVOC7iBNoSmi3fCgYP09Fq8s7GImWGIq.jpg', '2025-10-26 19:10:08', '2026-01-22 07:52:49'),
(3, 'Minyak Goreng Bimoli 2L', 'Minyak & Lemak', '35000.00', 72, 'liter', 'Minyak goreng berkualitas', 'products/OHWaQRtUiJ2Ib6V2ZCYtuPin7xckukgmii64QwY0.webp', '2025-10-26 19:10:08', '2026-01-22 07:53:03'),
(4, 'Gula Pasir 1kg', 'Bumbu & Penyedap', '15000.00', 80, 'kg', 'Gula pasir putih kristal', 'products/WEZqYzzDNf41u5W7ZEVAjDKrIg1yeKeRSz1Sa5zL.jpg', '2025-10-26 19:10:08', '2026-01-22 07:53:12'),
(5, 'Garam Halus 1kg', 'Bumbu & Penyedap', '5000.00', 90, 'kg', 'Garam halus untuk masakan', 'products/6UF0jHVsOHWX5k6JoGZBJB3jWBtNjhEX7X5wnep2.jpg', '2025-10-26 19:10:08', '2026-01-22 07:53:22'),
(6, 'Bawang Merah 1kg', 'Sayuran', '25000.00', 46, 'kg', 'Bawang merah segar', 'products/yVejpwRqRxpJ0DtLRhSZA6U60d9QfBaelVndySNi.jpg', '2025-10-26 19:10:08', '2026-01-22 07:53:29'),
(7, 'Bawang Putih 250gr', 'Sayuran', '15000.00', 70, 'gr', 'Bawang putih kualitas baik', 'products/lakxyr0K3Ji5j10XqLDsFZNlpDDZm88YMeCR3B69.jpg', '2025-10-26 19:10:08', '2026-01-22 07:53:39'),
(8, 'Telur Ayam Ras 1kg', 'Protein Hewani', '28000.00', 99, 'kg', 'Telur ayam ras segar', 'products/VPOypJdr28ykmRS2uL3MOmRF8QsERG5VjgQYcRo9.webp', '2025-10-26 19:10:08', '2026-02-03 06:03:50'),
(9, 'Ayam Potong 1kg', 'Protein Hewani', '45000.00', 35, 'kg', 'Ayam potong segar', 'products/6dyKtqR8JQ3gsJPGece4vZJeUqMGTzYshQYfTb25.jpg', '2025-10-26 19:10:08', '2026-02-03 05:32:13'),
(10, 'Kecap Manis Bango 600ml', 'Bumbu & Penyedap', '18000.00', 80, 'botol', 'Kecap manis Bango', 'products/q16TmzHBiHmGUFvFpXeYagqilLZ9VLQtavA2NUhh.jpg', '2025-10-26 19:10:08', '2026-01-22 07:54:11'),
(11, 'Kecap Asin 200ml', 'Bumbu & Penyedap', '8000.00', 84, 'botol', 'Kecap asin', 'products/rFKvrxDKdbMVs0M0c54j6oqFS6B6hSiWveyEH7O9.jpg', '2025-10-26 19:10:08', '2026-02-03 06:15:02'),
(12, 'Sambal ABC Extra Pedas', 'Bumbu & Penyedap', '7000.00', 90, 'botol', 'Sambal ABC extra pedas', 'products/xQmliXBVqo8ZvumHnhd9Qe4rSNzBTYxuRnd8pBYK.webp', '2025-10-26 19:10:08', '2026-01-22 07:54:33'),
(13, 'Mie Sedap Goreng', 'Makanan Instan', '3500.00', 83, 'pcs', 'Mie sedap goreng', 'products/7Ss0BOiq3wNrMRwQyfbDmuZmPdNeGZSa5grE93Ui.jpg', '2025-10-26 19:10:08', '2026-02-03 06:03:51'),
(14, 'Susu UHT Frisian Flag', 'Susu & Minuman', '12000.00', 100, 'pcs', 'Susu UHT rasa cokelat', 'products/ivGQNdKx6TBhEOBh0Fp9oppz4898HKE8eCxDwZj8.webp', '2025-10-26 19:10:08', '2026-01-22 07:55:07'),
(15, 'Air Mineral Aqua 1,5L', 'Minuman', '5000.00', 272, 'botol', 'Air mineral Aqua', 'products/ybXBfErOjAkBouXWLzZy3yh8uMiK8P3ErvViRWha.webp', '2025-10-26 19:10:08', '2026-02-03 05:32:13'),
(16, 'Beras IR64 10kg', 'Beras & Makanan Pokok', '120000.00', 42, 'karung', 'Beras IR64 kualitas super, cocok untuk konsumsi sehari-hari', 'products/Y2cYTRkmqxwmPEB1oEsyXok7REFf6OZis6kdl8qP.jpg', '2026-02-02 06:54:32', '2026-02-03 05:56:56'),
(17, 'Beras Pandan Wangi 5kg', 'Beras & Makanan Pokok', '75000.00', 27, 'kg', 'Beras pandan wangi aroma harum alami', 'products/FWJxFZ3vAaGKu5ktA3YgK3QATplXGoMVVSEtWIfO.jpg', '2026-02-02 06:54:32', '2026-02-03 05:17:41'),
(18, 'Tepung Terigu Segitiga Biru 1kg', 'Beras & Makanan Pokok', '12000.00', 63, 'kg', 'Tepung terigu serbaguna untuk kue dan gorengan', 'products/uZ69VC2BXZ0AixOIp04KiFGDOm1m2jkyMCX2OXFW.jpg', '2026-02-02 06:54:32', '2026-02-03 06:00:01'),
(19, 'Tepung Beras Rose Brand 500gr', 'Beras & Makanan Pokok', '8500.00', 45, 'pcs', 'Tepung beras untuk membuat kue tradisional', 'products/kW90evep4eT3O6Nl8Fx6Ruw77omD2NSa9Tuoe27o.jpg', '2026-02-02 06:54:32', '2026-02-02 07:02:40'),
(20, 'Minyak Goreng Tropical 1L', 'Minyak & Lemak', '18000.00', 85, 'liter', 'Minyak goreng kelapa sawit berkualitas', 'products/Oa4uROTb3BjgNSBu0aUl45u16RAcemiBQo7mct98.jpg', '2026-02-02 06:54:32', '2026-02-02 07:02:49'),
(21, 'Minyak Goreng Sania 2L', 'Minyak & Lemak', '32000.00', 55, 'liter', 'Minyak goreng 2x penyaringan', 'products/Bhx7KvWh39r8FEkiHC4z9wNT19gq6FigXDf0Mk19.jpg', '2026-02-02 06:54:32', '2026-02-02 07:02:59'),
(22, 'Mentega Blue Band 200gr', 'Minyak & Lemak', '15000.00', 40, 'pcs', 'Margarin untuk olesan roti dan kue', 'products/3KRaDWQvSRPjkEZyRiogi7kewg5OmoilvnmAWZ8W.jpg', '2026-02-02 06:54:32', '2026-02-02 07:03:09'),
(23, 'Royco Penyedap Rasa 230gr', 'Bumbu & Penyedap', '8500.00', 75, 'pcs', 'Penyedap rasa ayam untuk masakan lezat', 'products/WpnWBZxY7sqcictpw9g5W8IWgkuzjVBFiU1jFQBX.png', '2026-02-02 06:54:32', '2026-02-02 07:03:17'),
(24, 'Masako Sapi 250gr', 'Bumbu & Penyedap', '12000.00', 60, 'pcs', 'Penyedap rasa sapi asli', 'products/GD0LTVLrjpYkSm8SZSXT3lDRXhj1Ley7K5k1uSaG.jpg', '2026-02-02 06:54:32', '2026-02-02 07:03:29'),
(25, 'Lada Putih Bubuk 50gr', 'Bumbu & Penyedap', '15000.00', 50, 'pcs', 'Lada putih bubuk untuk masakan', 'products/7NFOoE9u4mqgQlAjL5JQOEB9GIn55iukphdqTgzJ.png', '2026-02-02 06:54:32', '2026-02-02 07:03:44'),
(26, 'Merica Bubuk Cap Jempol 40gr', 'Bumbu & Penyedap', '5500.00', 65, 'pcs', 'Merica bubuk wangi dan pedas', 'products/BUR3S8NBNVaUlEIObBYt29XGjNNLNZNFksEMhqh5.webp', '2026-02-02 06:54:32', '2026-02-02 07:03:52'),
(27, 'Ketumbar Bubuk 50gr', 'Bumbu & Penyedap', '4000.00', 55, 'pcs', 'Ketumbar bubuk untuk bumbu masak', 'products/X81t0fnmA3aaHr3oEgP2YHGDW8laowK83ZMn9JCh.jpg', '2026-02-02 06:54:32', '2026-02-02 07:04:01'),
(28, 'Saus Tiram Lee Kum Kee 255gr', 'Bumbu & Penyedap', '28000.00', 35, 'botol', 'Saus tiram premium untuk tumisan', 'products/1fxx1jHfWFq9JHbVJqrdmblf6vi7AieqJ0TZijWX.jpg', '2026-02-02 06:54:32', '2026-02-02 07:04:09'),
(29, 'Saus Tomat ABC 335ml', 'Bumbu & Penyedap', '12000.00', 70, 'botol', 'Saus tomat untuk gorengan dan mie', 'products/JatvdH0kvDDWnoJdBkJcIIIphMWTPiXex1EeAGoC.jpg', '2026-02-02 06:54:32', '2026-02-02 07:04:15'),
(30, 'Cuka Makan 650ml', 'Bumbu & Penyedap', '8000.00', 45, 'botol', 'Cuka makan untuk acar dan masakan asam', 'products/HlVAxEk0LwmIguLw3XV83JCtdAqX9ScBdSw0Wx0M.jpg', '2026-02-02 06:54:32', '2026-02-02 07:04:24'),
(31, 'Sarimi Rasa Ayam Bawang', 'Makanan Instan', '2500.00', 120, 'pcs', 'Mie instan ekonomis', 'products/cUkn7S0bgxaehZMOoTdmqqiRN1O0j11SlF90l6X4.webp', '2026-02-02 06:54:32', '2026-02-02 07:09:28'),
(32, 'Pop Mie Goreng', 'Makanan Instan', '5500.00', 80, 'pcs', 'Mie cup praktis siap saji', 'products/r2yoXI4XMUk9nTgmizM2PQFoNUv44XPxe1cASMMn.jpg', '2026-02-02 06:54:32', '2026-02-02 07:09:44'),
(33, 'Sarden ABC 155gr', 'Makanan Instan', '13500.00', 55, 'kaleng', 'Ikan sarden dalam saus tomat', 'products/Y13HxDAhyUUytoz6n6KQmAVWsPk0Xs58X0eeMVqw.webp', '2026-02-02 06:54:32', '2026-02-02 07:09:55'),
(34, 'Kornet Pronas 198gr', 'Makanan Instan', '28000.00', 30, 'kaleng', 'Kornet sapi siap saji', 'products/93vox7HHSyVoNAE5GVyV7Tv72pOT4zvFFvL1M2H7.jpg', '2026-02-02 06:54:32', '2026-02-02 07:10:06'),
(35, 'Susu Kental Manis Frisian Flag 370gr', 'Susu & Minuman', '12500.00', 65, 'kaleng', 'Susu kental manis untuk minuman dan kue', 'products/TbgwMBj4xMYVSNeg344ZcF4R1bkfcJsfxKmj43Kp.jpg', '2026-02-02 06:54:32', '2026-02-02 07:10:17'),
(36, 'Susu Bubuk Dancow 400gr', 'Susu & Minuman', '48000.00', 25, 'kotak', 'Susu bubuk bergizi untuk keluarga', 'products/NIGB8CKiVMwPObX43axrh5EApzXQ689YEwBwz1kn.jpg', '2026-02-02 06:54:32', '2026-02-02 07:10:27'),
(37, 'Teh Celup SariWangi isi 25', 'Susu & Minuman', '6500.00', 90, 'kotak', 'Teh celup aroma melati', 'products/lX3GrzlCRDnG80biidRe5z91gUUSuT7lits70K2M.jpg', '2026-02-02 06:54:32', '2026-02-02 07:10:37'),
(38, 'Kopi Kapal Api Special 165gr', 'Susu & Minuman', '18000.00', 45, 'pcs', 'Kopi bubuk asli pilihan', 'products/1AObXYEP05S7ezgFNRpwdl3viwF0gYeH4JZj1kOC.webp', '2026-02-02 06:54:32', '2026-02-03 05:32:13'),
(39, 'Sirup Marjan Cocopandan 460ml', 'Susu & Minuman', '22000.00', 40, 'botol', 'Sirup rasa cocopandan untuk es', 'products/PMhHrGLLKMCbiBxWJQHnde5fzKRIntRk3iaZNcgt.jpg', '2026-02-02 06:54:32', '2026-02-02 07:10:57'),
(40, 'Teh Botol Sosro 450ml', 'Minuman', '5000.00', 100, 'botol', 'Teh manis botol siap minum', 'products/VxIf6KQBof2yXNbuOV3GVHKI6EAVOaJUMQJVX2nU.webp', '2026-02-02 06:54:32', '2026-02-02 07:11:07'),
(41, 'Coca Cola 390ml', 'Minuman', '6000.00', 77, 'botol', 'Minuman bersoda menyegarkan', 'products/PTcLBMxVIgQMouv9COG7g0mnUT6bBGC60U0bo6H0.jpg', '2026-02-02 06:54:32', '2026-02-03 05:32:13'),
(42, 'Sprite 390ml', 'Minuman', '6000.00', 75, 'botol', 'Minuman soda lemon lime', 'products/2crywU61YHkPRWRK8UVVXffMS8BXXWiV93xWiZiF.jpg', '2026-02-02 06:54:32', '2026-02-02 07:11:25'),
(43, 'Pocari Sweat 500ml', 'Minuman', '8500.00', 60, 'botol', 'Minuman isotonik pengganti ion', 'products/wKQOTrD5W4DlH1BSWtjaSVhhpNRUJxcGzuMAdMWr.webp', '2026-02-02 06:54:32', '2026-02-02 07:11:33'),
(44, 'Kentang 1kg', 'Sayuran', '18000.00', 50, 'kg', 'Kentang segar untuk goreng dan sup', 'products/KlEwsrIEE9zIDNexqSDZh6YN2WGbZ3q8jA4x8vIW.jpg', '2026-02-02 06:54:32', '2026-02-02 07:11:42'),
(45, 'Wortel 500gr', 'Sayuran', '8000.00', 45, 'pcs', 'Wortel segar berkualitas', 'products/2GY6JUZlUPHGix02xRzz5O7Ls7LbahKSWOFs1imv.jpg', '2026-02-02 06:54:32', '2026-02-02 07:12:42'),
(50, 'Bakso Sapi 500gr', 'Protein Hewani', '38000.00', 20, 'pcs', 'Bakso sapi siap masak', 'products/0LSZI0ay2IF1N9NCsQBqz7G1kR8w8mkKSgsJF1X4.jpg', '2026-02-02 06:54:32', '2026-02-02 07:16:26'),
(51, 'Sosis Ayam So Nice isi 10', 'Protein Hewani', '22000.00', 35, 'pcs', 'Sosis ayam siap goreng', 'products/ZcLWOu5w5X2SbmoU7U4Vv9qvOmFu37MskdCSfft9.jpg', '2026-02-02 06:54:32', '2026-02-02 07:16:35'),
(52, 'Nugget Fiesta 500gr', 'Protein Hewani', '42000.00', 25, 'pcs', 'Nugget ayam beku siap goreng', 'products/F3s7LTulkFZ7qLhTL4tZ7PmXkOhl2DXZ9wjqqq73.jpg', '2026-02-02 06:54:32', '2026-02-02 07:16:43'),
(53, 'Sabun Cuci Piring Sunlight 800ml', 'Kebutuhan Dapur', '18000.00', 60, 'botol', 'Sabun cuci piring anti bakteri', 'products/DmxoAW3crrDroVYk8hhbDCIMgumJUorxhvo9iKDd.jpg', '2026-02-02 06:54:32', '2026-02-02 07:16:53'),
(54, 'Spons Cuci Piring 3in1', 'Kebutuhan Dapur', '5000.00', 79, 'pcs', 'Spons cuci piring serbaguna', 'products/bK2myRyejd1scUSZayg2ec0DMvJKuDiGqIMydH2U.jpg', '2026-02-02 06:54:32', '2026-02-03 06:03:50');

-- --------------------------------------------------------

--
-- Table structure for table `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` bigint(20) NOT NULL,
  `product_id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `comment` text,
  `admin_reply` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `no_po` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_po` datetime NOT NULL,
  `tanggal_terima` datetime DEFAULT NULL,
  `total` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status` enum('draft','ordered','received','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`id`, `supplier_id`, `no_po`, `tanggal_po`, `tanggal_terima`, `total`, `status`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 'PO-20260122155622-1', '2026-01-17 15:56:22', NULL, '41000.00', 'draft', 'Pembelian barang rutin dari PT Mitra Logistik Indonesia', '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(2, 1, 'PO-20260121155622-1', '2026-01-16 15:56:22', NULL, '524300.00', 'ordered', 'Pembelian barang rutin dari PT Mitra Logistik Indonesia', '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(3, 2, 'PO-20260122155622-2', '2026-01-17 15:56:22', NULL, '307500.00', 'draft', 'Pembelian barang rutin dari CV Berkah Bersama', '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(4, 2, 'PO-20260121155622-2', '2026-01-16 15:56:22', NULL, '168600.00', 'ordered', 'Pembelian barang rutin dari CV Berkah Bersama', '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(5, 3, 'PO-20260122155622-3', '2026-01-17 15:56:22', NULL, '1186500.00', 'draft', 'Pembelian barang rutin dari Toko Sembako Maju', '2026-01-22 08:56:22', '2026-01-22 08:56:23'),
(6, 3, 'PO-20260121155623-3', '2026-01-16 15:56:23', NULL, '657000.00', 'ordered', 'Pembelian barang rutin dari Toko Sembako Maju', '2026-01-22 08:56:23', '2026-01-22 08:56:23'),
(7, 1, 'PO-20260122160352254461-1', '2026-01-22 16:03:52', NULL, '0.00', 'draft', 'aa', '2026-01-22 09:03:52', '2026-01-22 09:03:52'),
(8, 1, 'PO-20260122162225940473-1', '2026-01-22 16:22:25', NULL, '650500.00', 'ordered', NULL, '2026-01-22 09:22:25', '2026-01-22 09:24:45');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_items`
--

CREATE TABLE `purchase_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `purchase_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) NOT NULL,
  `qty` int(11) NOT NULL,
  `hpp` decimal(15,2) NOT NULL,
  `subtotal` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_items`
--

INSERT INTO `purchase_items` (`id`, `purchase_id`, `product_id`, `qty`, `hpp`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 8, '2500.00', '20000.00', '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(2, 1, 2, 6, '3500.00', '21000.00', '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(3, 2, 1, 8, '2500.00', '20000.00', '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(4, 2, 2, 17, '3500.00', '59500.00', '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(5, 2, 3, 16, '2800.00', '44800.00', '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(6, 2, 4, 8, '50000.00', '400000.00', '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(7, 3, 1, 8, '2600.00', '20800.00', '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(8, 3, 2, 7, '3400.00', '23800.00', '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(9, 3, 3, 11, '2900.00', '31900.00', '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(10, 3, 5, 11, '21000.00', '231000.00', '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(11, 4, 1, 19, '2600.00', '49400.00', '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(12, 4, 2, 18, '3400.00', '61200.00', '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(13, 4, 3, 20, '2900.00', '58000.00', '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(14, 5, 4, 17, '48000.00', '816000.00', '2026-01-22 08:56:23', '2026-01-22 08:56:23'),
(15, 5, 5, 19, '19500.00', '370500.00', '2026-01-22 08:56:23', '2026-01-22 08:56:23'),
(16, 6, 4, 8, '48000.00', '384000.00', '2026-01-22 08:56:23', '2026-01-22 08:56:23'),
(17, 6, 5, 14, '19500.00', '273000.00', '2026-01-22 08:56:23', '2026-01-22 08:56:23'),
(18, 8, 1, 10, '45000.00', '450000.00', '2026-01-22 09:22:25', '2026-01-22 09:22:25'),
(19, 8, 2, 5, '2500.00', '12500.00', '2026-01-22 09:22:25', '2026-01-22 09:22:25'),
(20, 8, 3, 10, '2800.00', '28000.00', '2026-01-22 09:22:25', '2026-01-22 09:22:25'),
(21, 8, 4, 2, '50000.00', '100000.00', '2026-01-22 09:22:25', '2026-01-22 09:22:25'),
(22, 8, 5, 3, '20000.00', '60000.00', '2026-01-22 09:22:25', '2026-01-22 09:22:25');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('ue7diwYPfs3O9MV7XoY3uBVP5eSuKBYVESw5mIbx', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVjluSlN6QktEalRmdW1ocW1ndWU4OXJwUzFuVXpQSHhINkh2YXJMTSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9rYXNpci9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6MTU6Imthc2lyLmRhc2hib2FyZCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7fQ==', 1770124520);

-- --------------------------------------------------------

--
-- Table structure for table `stok_barang`
--

CREATE TABLE `stok_barang` (
  `id` bigint(20) NOT NULL,
  `product_id` bigint(20) NOT NULL,
  `tipe` enum('masuk','keluar') NOT NULL,
  `jumlah` int(11) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `tanggal` datetime DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `stok_barang`
--

INSERT INTO `stok_barang` (`id`, `product_id`, `tipe`, `jumlah`, `keterangan`, `tanggal`, `created_at`, `updated_at`) VALUES
(1, 15, 'keluar', 3, 'Transaksi Offline - POS-20251027023133-2', '2025-10-27 09:31:33', '2025-10-26 19:31:34', '2025-10-26 19:31:34'),
(2, 3, 'keluar', 2, 'Transaksi Offline - POS-20251027023133-2', '2025-10-27 09:31:34', '2025-10-26 19:31:34', '2025-10-26 19:31:34'),
(3, 1, 'keluar', 1, 'Penjualan - TRX-20251027035343709909-3', '2025-10-27 10:53:43', '2025-10-26 20:53:43', '2025-10-26 20:53:43'),
(4, 3, 'keluar', 1, 'Penjualan - TRX-20251027035343709909-3', '2025-10-27 10:53:43', '2025-10-26 20:53:43', '2025-10-26 20:53:43'),
(5, 2, 'keluar', 5, 'Penjualan - TRX-20251027035343709909-3', '2025-10-27 10:53:43', '2025-10-26 20:53:43', '2025-10-26 20:53:43'),
(6, 1, 'keluar', 1, 'Penjualan - TRX-20251027041706774165-3', '2025-10-27 11:26:19', '2025-10-26 21:26:19', '2025-10-26 21:26:19'),
(7, 1, 'keluar', 1, 'Penjualan - TRX-20251027042010598340-3', '2025-10-27 11:27:32', '2025-10-26 21:27:32', '2025-10-26 21:27:32'),
(8, 1, 'keluar', 1, 'Penjualan - TRX-20251027045040002632-3', '2025-10-27 11:50:54', '2025-10-26 21:50:54', '2025-10-26 21:50:54'),
(9, 2, 'keluar', 1, 'Penjualan - TRX-20251027045346754698-3', '2025-10-27 11:53:59', '2025-10-26 21:53:59', '2025-10-26 21:53:59'),
(10, 9, 'keluar', 12, 'Transaksi Offline - POS-20251027045856000101-2', '2025-10-27 11:58:56', '2025-10-26 21:58:56', '2025-10-26 21:58:56'),
(11, 6, 'keluar', 12, 'Transaksi Offline - POS-20251027045856000101-2', '2025-10-27 11:58:56', '2025-10-26 21:58:56', '2025-10-26 21:58:56'),
(12, 15, 'keluar', 10, 'Transaksi Offline - POS-20251027050519115105-2', '2025-10-27 12:05:19', '2025-10-26 22:05:19', '2025-10-26 22:05:19'),
(13, 13, 'keluar', 10, 'Transaksi Offline - POS-20251027050550774516-2', '2025-10-27 12:05:50', '2025-10-26 22:05:50', '2025-10-26 22:05:50'),
(14, 2, 'keluar', 10, 'Transaksi Offline - POS-20251027050550774516-2', '2025-10-27 12:05:50', '2025-10-26 22:05:50', '2025-10-26 22:05:50'),
(15, 15, 'masuk', 100, NULL, '2025-10-27 05:06:22', '2025-10-26 22:06:22', '2025-10-26 22:06:22'),
(16, 9, 'keluar', 1, 'Transaksi Offline - POS-20251027050643937053-2', '2025-10-27 12:06:43', '2025-10-26 22:06:43', '2025-10-26 22:06:43'),
(17, 6, 'keluar', 1, 'Transaksi Offline - POS-20251027050643937053-2', '2025-10-27 12:06:43', '2025-10-26 22:06:43', '2025-10-26 22:06:43'),
(18, 6, 'keluar', 1, 'Transaksi Offline - POS-20251027050704733745-2', '2025-10-27 12:07:04', '2025-10-26 22:07:04', '2025-10-26 22:07:04'),
(19, 13, 'keluar', 1, 'Transaksi Offline - POS-20251027050704733745-2', '2025-10-27 12:07:04', '2025-10-26 22:07:04', '2025-10-26 22:07:04'),
(20, 1, 'keluar', 4, 'Penjualan - TRX-20251027051059112217-3', '2025-10-27 12:11:42', '2025-10-26 22:11:42', '2025-10-26 22:11:42'),
(21, 2, 'keluar', 1, 'Penjualan - TRX-20251027051059112217-3', '2025-10-27 12:11:42', '2025-10-26 22:11:42', '2025-10-26 22:11:42'),
(22, 1, 'keluar', 1, 'Penjualan - TRX-20260122150301612470-3', '2026-01-22 22:03:23', '2026-01-22 08:03:23', '2026-01-22 08:03:23'),
(23, 1, 'keluar', 1, 'Penjualan - TRX-20260122150516687368-5', '2026-01-22 22:05:27', '2026-01-22 08:05:27', '2026-01-22 08:05:27'),
(24, 15, 'keluar', 10, 'Transaksi Offline - POS-20260122151156783125-2', '2026-01-22 22:11:56', '2026-01-22 08:11:56', '2026-01-22 08:11:56'),
(25, 16, 'keluar', 1, 'Penjualan - TRX-20260203121548412553-6', '2026-02-03 19:17:41', '2026-02-03 05:17:41', '2026-02-03 05:17:41'),
(26, 17, 'keluar', 1, 'Penjualan - TRX-20260203121548412553-6', '2026-02-03 19:17:41', '2026-02-03 05:17:41', '2026-02-03 05:17:41'),
(27, 18, 'keluar', 1, 'Penjualan - TRX-20260203121548412553-6', '2026-02-03 19:17:41', '2026-02-03 05:17:41', '2026-02-03 05:17:41'),
(28, 38, 'keluar', 10, 'Transaksi Offline - POS-20260203123213529744-2', '2026-02-03 19:32:13', '2026-02-03 05:32:13', '2026-02-03 05:32:13'),
(29, 15, 'keluar', 2, 'Transaksi Offline - POS-20260203123213529744-2', '2026-02-03 19:32:13', '2026-02-03 05:32:13', '2026-02-03 05:32:13'),
(30, 9, 'keluar', 2, 'Transaksi Offline - POS-20260203123213529744-2', '2026-02-03 19:32:13', '2026-02-03 05:32:13', '2026-02-03 05:32:13'),
(31, 41, 'keluar', 3, 'Transaksi Offline - POS-20260203123213529744-2', '2026-02-03 19:32:13', '2026-02-03 05:32:13', '2026-02-03 05:32:13'),
(32, 16, 'masuk', 10, 'aaa', '2026-02-03 12:33:28', '2026-02-03 05:33:28', '2026-02-03 05:33:28'),
(33, 16, 'keluar', 1, 'Penjualan - TRX-20260203124143672557-3', '2026-02-03 19:42:26', '2026-02-03 05:42:26', '2026-02-03 05:42:26'),
(34, 16, 'keluar', 1, 'Penjualan - TRX-20260203125554818631-3', '2026-02-03 19:56:56', '2026-02-03 05:56:56', '2026-02-03 05:56:56'),
(35, 18, 'keluar', 1, 'Penjualan - TRX-20260203125816913476-3', '2026-02-03 20:00:01', '2026-02-03 06:00:01', '2026-02-03 06:00:01'),
(36, 54, 'keluar', 1, 'Penjualan - TRX-20260203130257789591-7', '2026-02-03 20:03:50', '2026-02-03 06:03:50', '2026-02-03 06:03:50'),
(37, 1, 'keluar', 1, 'Penjualan - TRX-20260203130257789591-7', '2026-02-03 20:03:50', '2026-02-03 06:03:50', '2026-02-03 06:03:50'),
(38, 8, 'keluar', 1, 'Penjualan - TRX-20260203130257789591-7', '2026-02-03 20:03:51', '2026-02-03 06:03:51', '2026-02-03 06:03:51'),
(39, 13, 'keluar', 1, 'Penjualan - TRX-20260203130257789591-7', '2026-02-03 20:03:51', '2026-02-03 06:03:51', '2026-02-03 06:03:51'),
(40, 11, 'keluar', 1, 'Transaksi Offline - POS-20260203131502263479-2', '2026-02-03 20:15:02', '2026-02-03 06:15:02', '2026-02-03 06:15:02');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_supplier` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kontak` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kota` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_account` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `nama_supplier`, `kontak`, `alamat`, `kota`, `email`, `bank_account`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'PT Mitra Logistik Indonesia', '0812-3456-7890', 'Jl. Gatot Subroto No. 456', 'Jakarta', 'mitralogistik@gmail.com', 'BCA 1234567890', 'Supplier utama untuk produk makanan', '2026-01-21 17:00:00', '2026-01-21 17:00:00'),
(2, 'CV Berkah Bersama', '0852-9876-5432', 'Jl. Ahmad Yani No. 123', 'Surabaya', 'berkahbersama@yahoo.com', 'Mandiri 9876543210', 'Supplier minuman dan snack', '2026-01-21 17:00:00', '2026-01-21 17:00:00'),
(3, 'Toko Sembako Maju', '0821-5555-6666', 'Jl. Diponegoro No. 789', 'Bandung', 'sembakumaju@gmail.com', 'BNI 5555666677', 'Distributor resmi beras premium', '2026-01-21 17:00:00', '2026-01-21 17:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `supplier_products`
--

CREATE TABLE `supplier_products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) NOT NULL,
  `hpp` decimal(15,2) NOT NULL,
  `min_order` int(11) NOT NULL DEFAULT '1',
  `delivery_days` int(11) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supplier_products`
--

INSERT INTO `supplier_products` (`id`, `supplier_id`, `product_id`, `hpp`, `min_order`, `delivery_days`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '45000.00', 10, 2, '2026-01-21 17:00:00', '2026-01-22 09:14:38'),
(2, 1, 2, '2500.00', 5, 3, '2026-01-21 17:00:00', '2026-01-22 09:19:56'),
(3, 1, 3, '2800.00', 10, 2, '2026-01-21 17:00:00', '2026-01-21 17:00:00'),
(4, 1, 4, '50000.00', 2, 4, '2026-01-21 17:00:00', '2026-01-21 17:00:00'),
(5, 1, 5, '20000.00', 3, 2, '2026-01-21 17:00:00', '2026-01-21 17:00:00'),
(6, 2, 1, '45000.00', 20, 1, '2026-01-21 17:00:00', '2026-01-22 09:09:21'),
(7, 2, 2, '2500.00', 6, 2, '2026-01-21 17:00:00', '2026-01-22 09:20:08'),
(8, 2, 3, '2900.00', 15, 1, '2026-01-21 17:00:00', '2026-01-21 17:00:00'),
(9, 2, 5, '21000.00', 2, 1, '2026-01-21 17:00:00', '2026-01-21 17:00:00'),
(10, 3, 4, '48000.00', 5, 3, '2026-01-21 17:00:00', '2026-01-21 17:00:00'),
(11, 3, 5, '19500.00', 4, 2, '2026-01-21 17:00:00', '2026-01-21 17:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `kode_transaksi` varchar(50) NOT NULL,
  `tanggal_transaksi` datetime DEFAULT CURRENT_TIMESTAMP,
  `total_harga` decimal(12,2) DEFAULT '0.00',
  `ongkir` decimal(12,2) DEFAULT '0.00',
  `total_bayar` decimal(12,2) DEFAULT '0.00',
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `status_pembayaran` enum('pending','paid','failed') DEFAULT 'pending',
  `status_pengiriman` enum('menunggu','dikemas','dikirim','selesai') DEFAULT 'menunggu',
  `alamat_pengiriman` text,
  `resi_pengiriman` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `kode_transaksi`, `tanggal_transaksi`, `total_harga`, `ongkir`, `total_bayar`, `metode_pembayaran`, `status_pembayaran`, `status_pengiriman`, `alamat_pengiriman`, `resi_pengiriman`, `created_at`, `updated_at`) VALUES
(3, 2, 'POS-20251027023048-2', '2025-10-27 02:30:48', '85000.00', '0.00', '85000.00', 'cash', 'paid', 'selesai', 'Transaksi Offline di Toko', NULL, '2025-10-26 19:30:48', '2025-10-26 19:30:48'),
(4, 2, 'POS-20251027023133-2', '2025-10-27 02:31:33', '85000.00', '0.00', '85000.00', 'cash', 'paid', 'selesai', 'Transaksi Offline di Toko', NULL, '2025-10-26 19:31:33', '2025-10-26 19:31:33'),
(6, 3, 'TRX-20251027035343709909-3', '2025-10-27 03:53:43', '115000.00', '15000.00', '130000.00', 'transfer', 'paid', 'selesai', 'Jl. Pelanggan No. 789, Jakarta', NULL, '2025-10-26 20:53:43', '2025-10-26 21:55:07'),
(15, 3, 'TRX-20251027045040002632-3', '2025-10-27 04:50:40', '65000.00', '15000.00', '80000.00', 'transfer', 'paid', 'selesai', 'Jl. Pelanggan No. 789, Jakarta', NULL, '2025-10-26 21:50:40', '2025-10-26 21:55:00'),
(17, 3, 'TRX-20251027045346754698-3', '2025-10-27 04:53:46', '3000.00', '15000.00', '18000.00', 'transfer', 'paid', 'selesai', 'Jl. Pelanggan No. 789, Jakarta', NULL, '2025-10-26 21:53:46', '2025-10-26 21:54:49'),
(19, 2, 'POS-20251027050519115105-2', '2025-10-27 05:05:19', '50000.00', '0.00', '50000.00', 'cash', 'paid', 'selesai', 'Transaksi Offline di Toko', NULL, '2025-10-26 22:05:19', '2025-10-26 22:05:19'),
(20, 2, 'POS-20251027050550774516-2', '2025-10-27 05:05:50', '65000.00', '0.00', '65000.00', 'cash', 'paid', 'selesai', 'Transaksi Offline di Toko', NULL, '2025-10-26 22:05:50', '2025-10-26 22:05:50'),
(21, 2, 'POS-20251027050643937053-2', '2025-10-27 05:06:43', '70000.00', '0.00', '70000.00', 'cash', 'paid', 'selesai', 'Transaksi Offline di Toko', NULL, '2025-10-26 22:06:43', '2025-10-26 22:06:43'),
(22, 2, 'POS-20251027050704733745-2', '2025-10-27 05:07:04', '28500.00', '0.00', '28500.00', 'cash', 'paid', 'selesai', 'Transaksi Offline di Toko', NULL, '2025-10-26 22:07:04', '2025-10-26 22:07:04'),
(23, 3, 'TRX-20251027051059112217-3', '2025-10-27 05:10:59', '263000.00', '15000.00', '278000.00', 'transfer', 'paid', 'dikirim', 'Jl. Pelanggan No. 789, Jakarta', NULL, '2025-10-26 22:10:59', '2025-11-14 21:59:58'),
(24, 3, 'TRX-20260122150301612470-3', '2026-01-22 15:03:01', '65000.00', '5000.00', '70000.00', 'midtrans', 'paid', 'menunggu', 'Jl. Pelanggan No. 789, Jakarta', NULL, '2026-01-22 08:03:01', '2026-01-22 08:03:23'),
(25, 5, 'TRX-20260122150516687368-5', '2026-01-22 15:05:16', '65000.00', '5000.00', '70000.00', 'midtrans', 'paid', 'menunggu', 'aaa', NULL, '2026-01-22 08:05:16', '2026-01-22 08:05:27'),
(26, 2, 'POS-20260122151156783125-2', '2026-01-22 15:11:56', '50000.00', '0.00', '50000.00', 'cash', 'paid', 'selesai', 'Transaksi Offline di Toko', NULL, '2026-01-22 08:11:56', '2026-01-22 08:11:56'),
(27, 6, 'TRX-20260203121548412553-6', '2026-02-03 12:15:48', '207000.00', '5000.00', '212000.00', 'midtrans', 'paid', 'selesai', 'jepara', NULL, '2026-02-03 05:15:48', '2026-02-03 05:22:45'),
(28, 2, 'POS-20260203123213529744-2', '2026-02-03 12:32:13', '298000.00', '0.00', '298000.00', 'cash', 'paid', 'selesai', 'Transaksi Offline di Toko', NULL, '2026-02-03 05:32:13', '2026-02-03 05:32:13'),
(30, 3, 'TRX-20260203124143672557-3', '2026-02-03 12:41:43', '120000.00', '5000.00', '125000.00', 'midtrans', 'paid', 'menunggu', 'Jl. Pelanggan No. 789, Jakarta', NULL, '2026-02-03 05:41:43', '2026-02-03 05:42:26'),
(31, 3, 'TRX-20260203125554818631-3', '2026-02-03 12:55:54', '120000.00', '5000.00', '125000.00', 'midtrans', 'paid', 'menunggu', 'Jl. Pelanggan No. 789, Jakarta', NULL, '2026-02-03 05:55:54', '2026-02-03 05:56:55'),
(32, 3, 'TRX-20260203125703367007-3', '2026-02-03 12:57:03', '75000.00', '5000.00', '80000.00', 'midtrans', 'pending', 'menunggu', 'Jl. Pelanggan No. 789, Jakarta', NULL, '2026-02-03 05:57:03', '2026-02-03 05:57:03'),
(33, 3, 'TRX-20260203125816913476-3', '2026-02-03 12:58:16', '12000.00', '5000.00', '17000.00', 'midtrans', 'paid', 'menunggu', 'Jl. Pelanggan No. 789, Jakarta', NULL, '2026-02-03 05:58:16', '2026-02-03 06:00:01'),
(34, 7, 'TRX-20260203130257789591-7', '2026-02-03 13:02:57', '101500.00', '5000.00', '106500.00', 'midtrans', 'paid', 'selesai', 'kost putra amanah', NULL, '2026-02-03 06:02:57', '2026-02-03 06:05:49'),
(35, 2, 'POS-20260203131502263479-2', '2026-02-03 13:15:02', '8000.00', '0.00', '8000.00', 'cash', 'paid', 'selesai', 'Transaksi Offline di Toko', NULL, '2026-02-03 06:15:02', '2026-02-03 06:15:02');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_details`
--

CREATE TABLE `transaction_details` (
  `id` bigint(20) NOT NULL,
  `transaction_id` bigint(20) NOT NULL,
  `product_id` bigint(20) NOT NULL,
  `qty` int(11) DEFAULT '1',
  `harga_satuan` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transaction_details`
--

INSERT INTO `transaction_details` (`id`, `transaction_id`, `product_id`, `qty`, `harga_satuan`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 1, '65000.00', '65000.00', '2025-10-26 19:22:45', '2025-10-26 19:22:45'),
(2, 2, 2, 1, '3000.00', '3000.00', '2025-10-26 19:22:45', '2025-10-26 19:22:45'),
(3, 2, 3, 1, '35000.00', '35000.00', '2025-10-26 19:22:45', '2025-10-26 19:22:45'),
(4, 3, 15, 3, '5000.00', '15000.00', '2025-10-26 19:30:48', '2025-10-26 19:30:48'),
(5, 4, 15, 3, '5000.00', '15000.00', '2025-10-26 19:31:33', '2025-10-26 19:31:33'),
(6, 4, 3, 2, '35000.00', '70000.00', '2025-10-26 19:31:34', '2025-10-26 19:31:34'),
(7, 5, 1, 1, '65000.00', '65000.00', '2025-10-26 20:21:29', '2025-10-26 20:21:29'),
(8, 5, 2, 5, '3000.00', '15000.00', '2025-10-26 20:21:29', '2025-10-26 20:21:29'),
(9, 5, 4, 5, '15000.00', '75000.00', '2025-10-26 20:21:29', '2025-10-26 20:21:29'),
(10, 6, 1, 1, '65000.00', '65000.00', '2025-10-26 20:53:43', '2025-10-26 20:53:43'),
(11, 6, 3, 1, '35000.00', '35000.00', '2025-10-26 20:53:43', '2025-10-26 20:53:43'),
(12, 6, 2, 5, '3000.00', '15000.00', '2025-10-26 20:53:43', '2025-10-26 20:53:43'),
(15, 9, 1, 1, '65000.00', '65000.00', '2025-10-26 21:17:06', '2025-10-26 21:17:06'),
(16, 10, 1, 1, '65000.00', '65000.00', '2025-10-26 21:20:10', '2025-10-26 21:20:10'),
(17, 11, 1, 1, '65000.00', '65000.00', '2025-10-26 21:22:35', '2025-10-26 21:22:35'),
(18, 12, 1, 1, '65000.00', '65000.00', '2025-10-26 21:29:58', '2025-10-26 21:29:58'),
(19, 13, 1, 1, '65000.00', '65000.00', '2025-10-26 21:32:18', '2025-10-26 21:32:18'),
(20, 14, 1, 1, '65000.00', '65000.00', '2025-10-26 21:38:48', '2025-10-26 21:38:48'),
(21, 15, 1, 1, '65000.00', '65000.00', '2025-10-26 21:50:40', '2025-10-26 21:50:40'),
(22, 16, 2, 1, '3000.00', '3000.00', '2025-10-26 21:51:25', '2025-10-26 21:51:25'),
(23, 17, 2, 1, '3000.00', '3000.00', '2025-10-26 21:53:46', '2025-10-26 21:53:46'),
(26, 19, 15, 10, '5000.00', '50000.00', '2025-10-26 22:05:19', '2025-10-26 22:05:19'),
(27, 20, 13, 10, '3500.00', '35000.00', '2025-10-26 22:05:50', '2025-10-26 22:05:50'),
(28, 20, 2, 10, '3000.00', '30000.00', '2025-10-26 22:05:50', '2025-10-26 22:05:50'),
(29, 21, 9, 1, '45000.00', '45000.00', '2025-10-26 22:06:43', '2025-10-26 22:06:43'),
(30, 21, 6, 1, '25000.00', '25000.00', '2025-10-26 22:06:43', '2025-10-26 22:06:43'),
(31, 22, 6, 1, '25000.00', '25000.00', '2025-10-26 22:07:04', '2025-10-26 22:07:04'),
(32, 22, 13, 1, '3500.00', '3500.00', '2025-10-26 22:07:04', '2025-10-26 22:07:04'),
(33, 23, 1, 4, '65000.00', '260000.00', '2025-10-26 22:10:59', '2025-10-26 22:10:59'),
(34, 23, 2, 1, '3000.00', '3000.00', '2025-10-26 22:10:59', '2025-10-26 22:10:59'),
(35, 24, 1, 1, '65000.00', '65000.00', '2026-01-22 08:03:01', '2026-01-22 08:03:01'),
(36, 25, 1, 1, '65000.00', '65000.00', '2026-01-22 08:05:16', '2026-01-22 08:05:16'),
(37, 26, 15, 10, '5000.00', '50000.00', '2026-01-22 08:11:56', '2026-01-22 08:11:56'),
(38, 27, 16, 1, '120000.00', '120000.00', '2026-02-03 05:15:48', '2026-02-03 05:15:48'),
(39, 27, 17, 1, '75000.00', '75000.00', '2026-02-03 05:15:48', '2026-02-03 05:15:48'),
(40, 27, 18, 1, '12000.00', '12000.00', '2026-02-03 05:15:48', '2026-02-03 05:15:48'),
(41, 28, 38, 10, '18000.00', '180000.00', '2026-02-03 05:32:13', '2026-02-03 05:32:13'),
(42, 28, 15, 2, '5000.00', '10000.00', '2026-02-03 05:32:13', '2026-02-03 05:32:13'),
(43, 28, 9, 2, '45000.00', '90000.00', '2026-02-03 05:32:13', '2026-02-03 05:32:13'),
(44, 28, 41, 3, '6000.00', '18000.00', '2026-02-03 05:32:13', '2026-02-03 05:32:13'),
(46, 30, 16, 1, '120000.00', '120000.00', '2026-02-03 05:41:43', '2026-02-03 05:41:43'),
(47, 31, 16, 1, '120000.00', '120000.00', '2026-02-03 05:55:54', '2026-02-03 05:55:54'),
(48, 32, 17, 1, '75000.00', '75000.00', '2026-02-03 05:57:03', '2026-02-03 05:57:03'),
(49, 33, 18, 1, '12000.00', '12000.00', '2026-02-03 05:58:16', '2026-02-03 05:58:16'),
(50, 34, 54, 1, '5000.00', '5000.00', '2026-02-03 06:02:57', '2026-02-03 06:02:57'),
(51, 34, 1, 1, '65000.00', '65000.00', '2026-02-03 06:02:57', '2026-02-03 06:02:57'),
(52, 34, 8, 1, '28000.00', '28000.00', '2026-02-03 06:02:57', '2026-02-03 06:02:57'),
(53, 34, 13, 1, '3500.00', '3500.00', '2026-02-03 06:02:57', '2026-02-03 06:02:57'),
(54, 35, 11, 1, '8000.00', '8000.00', '2026-02-03 06:15:02', '2026-02-03 06:15:02');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','kasir','pelanggan') DEFAULT 'pelanggan',
  `alamat` text,
  `no_hp` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `alamat`, `no_hp`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@sembako.com', '$2y$12$Eb7/Lb/G.2SPy2GV3c5e0.zKROun.ruSSHxRREBuhJjoYpDFflwKu', 'admin', 'Jl. Admin No. 123, Jakarta', '08123456789', '2025-10-26 18:56:06', '2025-10-26 18:56:06'),
(2, 'Kasir Toko', 'kasir@sembako.com', '$2y$12$dK9NBgy6KPI8ZLtwH1INketEZkWK7pCL0MlyYcKObRJ4xdmHPGR8e', 'kasir', 'Jl. Kasir No. 456, Jakarta', '08198765432', '2025-10-26 18:56:06', '2025-10-26 18:56:06'),
(3, 'Pelanggan Satu', 'pelanggan1@sembako.com', '$2y$12$T/Uzd1QuHNSWsRurzA0pfeJDLLqHEebMAgXTBPgtxxeOxRG9u/pKu', 'pelanggan', 'Jl. Pelanggan No. 789, Jakarta', '087884658073', '2025-10-26 18:56:07', '2025-11-15 04:55:54'),
(4, 'Pelanggan Dua', 'pelanggan2@sembako.com', '$2y$12$.AysHr/LApicxFxjTAT1DudtD0Nuk40RWeUkEy2c/xCia57CZyaEK', 'pelanggan', 'Jl. Pelanggan No. 321, Jakarta', '08345678901', '2025-10-26 18:56:07', '2025-10-26 18:56:07'),
(5, 'alc', 'alc@sembako.com', '$2y$12$0m58J/2I6ECJ7.2DOqwbbu2St41jvlX6YBDB8Z53SU9tLk7jGYAnm', 'pelanggan', 'aaa', NULL, '2026-01-22 08:05:02', '2026-01-22 08:05:02'),
(6, 'Saka', 'saka@gmail.com', '$2y$12$5SGa9Ic4qF9AoNfA7o3N8eLkf582/fjCdzpQo7D10FMlSwJtLxkS6', 'pelanggan', 'jepara', '0816251625', '2026-02-03 05:15:13', '2026-02-03 05:15:13'),
(7, 'maman', 'maman@gmail.com', '$2y$12$ajw7Ce1yJOhk2oFM67CCuuXipywj4hWBegn9tJ/.0H7wtQVIUl7J6', 'pelanggan', 'kost putra amanah', '0888888888', '2026-02-03 06:01:41', '2026-02-03 06:01:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_po` (`no_po`),
  ADD KEY `idx_supplier` (`supplier_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_tanggal` (`tanggal_po`);

--
-- Indexes for table `purchase_items`
--
ALTER TABLE `purchase_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_purchase` (`purchase_id`),
  ADD KEY `idx_product` (`product_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `stok_barang`
--
ALTER TABLE `stok_barang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_nama` (`nama_supplier`(191));

--
-- Indexes for table `supplier_products`
--
ALTER TABLE `supplier_products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_supplier_product` (`supplier_id`,`product_id`),
  ADD KEY `idx_supplier` (`supplier_id`),
  ADD KEY `idx_product` (`product_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_transaksi` (`kode_transaksi`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `transaction_details`
--
ALTER TABLE `transaction_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_id` (`transaction_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `purchase_items`
--
ALTER TABLE `purchase_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `stok_barang`
--
ALTER TABLE `stok_barang`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `supplier_products`
--
ALTER TABLE `supplier_products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `transaction_details`
--
ALTER TABLE `transaction_details`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD CONSTRAINT `product_reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stok_barang`
--
ALTER TABLE `stok_barang`
  ADD CONSTRAINT `stok_barang_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

-- --------------------------------------------------------
--
-- Additional columns added for new features (Feb 2026)
-- 1. tipe_pengiriman - For pickup/delivery option
-- 2. min_stok - For minimum stock alert in products
-- --------------------------------------------------------

--
-- Add tipe_pengiriman column to transactions table
--
ALTER TABLE `transactions` 
  ADD COLUMN `tipe_pengiriman` ENUM('pickup', 'delivery') DEFAULT 'delivery' AFTER `status_pengiriman`;

--
-- Add min_stok column to products table
--
ALTER TABLE `products` 
  ADD COLUMN `min_stok` INT(11) DEFAULT 10 AFTER `stok`;

--
-- Update existing transactions to have proper tipe_pengiriman
-- POS transactions = pickup (offline at store)
-- TRX transactions = delivery (online order)
--
UPDATE `transactions` SET `tipe_pengiriman` = 'pickup' WHERE `kode_transaksi` LIKE 'POS%';
UPDATE `transactions` SET `tipe_pengiriman` = 'delivery' WHERE `kode_transaksi` LIKE 'TRX%';

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

