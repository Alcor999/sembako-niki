-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Waktu pembuatan: 11 Feb 2026 pada 13.45
-- Versi server: 11.8.3-MariaDB-log
-- Versi PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u160324411_sembako_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` bigint(20) NOT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL,
  `stok` int(11) DEFAULT 0,
  `min_stok` int(11) DEFAULT 10,
  `satuan` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `nama_produk`, `kategori`, `harga`, `stok`, `min_stok`, `satuan`, `deskripsi`, `gambar`, `created_at`, `updated_at`) VALUES
(1, 'Beras Premium 5kg', 'Beras & Makanan Pokok', 65000.00, 39, 10, 'kg', 'Beras premium berkualitas tinggi', 'products/2lwba5mkqFwOXmdm4pgSrM9NkKqZrsF65jxlOOiL.jpg', '2025-10-26 19:10:08', '2026-02-03 06:03:50'),
(2, 'Mie Instan Indomie', 'Makanan Instan', 3000.00, 83, 10, 'pcs', 'Mie instan rasa Ayam Bawang', 'products/mqQkf2iLlVOC7iBNoSmi3fCgYP09Fq8s7GImWGIq.jpg', '2025-10-26 19:10:08', '2026-01-22 07:52:49'),
(3, 'Minyak Goreng Bimoli 2L', 'Minyak & Lemak', 35000.00, 72, 10, 'liter', 'Minyak goreng berkualitas', 'products/OHWaQRtUiJ2Ib6V2ZCYtuPin7xckukgmii64QwY0.webp', '2025-10-26 19:10:08', '2026-01-22 07:53:03'),
(4, 'Gula Pasir 1kg', 'Bumbu & Penyedap', 15000.00, 80, 10, 'kg', 'Gula pasir putih kristal', 'products/WEZqYzzDNf41u5W7ZEVAjDKrIg1yeKeRSz1Sa5zL.jpg', '2025-10-26 19:10:08', '2026-01-22 07:53:12'),
(5, 'Garam Halus 1kg', 'Bumbu & Penyedap', 5000.00, 90, 10, 'kg', 'Garam halus untuk masakan', 'products/6UF0jHVsOHWX5k6JoGZBJB3jWBtNjhEX7X5wnep2.jpg', '2025-10-26 19:10:08', '2026-01-22 07:53:22'),
(6, 'Bawang Merah 1kg', 'Sayuran', 25000.00, 46, 10, 'kg', 'Bawang merah segar', 'products/yVejpwRqRxpJ0DtLRhSZA6U60d9QfBaelVndySNi.jpg', '2025-10-26 19:10:08', '2026-01-22 07:53:29'),
(7, 'Bawang Putih 250gr', 'Sayuran', 15000.00, 70, 10, 'gr', 'Bawang putih kualitas baik', 'products/lakxyr0K3Ji5j10XqLDsFZNlpDDZm88YMeCR3B69.jpg', '2025-10-26 19:10:08', '2026-01-22 07:53:39'),
(8, 'Telur Ayam Ras 1kg', 'Protein Hewani', 28000.00, 99, 10, 'kg', 'Telur ayam ras segar', 'products/VPOypJdr28ykmRS2uL3MOmRF8QsERG5VjgQYcRo9.webp', '2025-10-26 19:10:08', '2026-02-03 06:03:50'),
(9, 'Ayam Potong 1kg', 'Protein Hewani', 45000.00, 35, 10, 'kg', 'Ayam potong segar', 'products/6dyKtqR8JQ3gsJPGece4vZJeUqMGTzYshQYfTb25.jpg', '2025-10-26 19:10:08', '2026-02-03 05:32:13'),
(10, 'Kecap Manis Bango 600ml', 'Bumbu & Penyedap', 18000.00, 80, 10, 'botol', 'Kecap manis Bango', 'products/q16TmzHBiHmGUFvFpXeYagqilLZ9VLQtavA2NUhh.jpg', '2025-10-26 19:10:08', '2026-01-22 07:54:11'),
(11, 'Kecap Asin 200ml', 'Bumbu & Penyedap', 8000.00, 84, 10, 'botol', 'Kecap asin', 'products/rFKvrxDKdbMVs0M0c54j6oqFS6B6hSiWveyEH7O9.jpg', '2025-10-26 19:10:08', '2026-02-03 06:15:02'),
(12, 'Sambal ABC Extra Pedas', 'Bumbu & Penyedap', 7000.00, 90, 10, 'botol', 'Sambal ABC extra pedas', 'products/xQmliXBVqo8ZvumHnhd9Qe4rSNzBTYxuRnd8pBYK.webp', '2025-10-26 19:10:08', '2026-01-22 07:54:33'),
(13, 'Mie Sedap Goreng', 'Makanan Instan', 3500.00, 83, 10, 'pcs', 'Mie sedap goreng', 'products/7Ss0BOiq3wNrMRwQyfbDmuZmPdNeGZSa5grE93Ui.jpg', '2025-10-26 19:10:08', '2026-02-03 06:03:51'),
(14, 'Susu UHT Frisian Flag', 'Susu & Minuman', 12000.00, 100, 10, 'pcs', 'Susu UHT rasa cokelat', 'products/ivGQNdKx6TBhEOBh0Fp9oppz4898HKE8eCxDwZj8.webp', '2025-10-26 19:10:08', '2026-01-22 07:55:07'),
(15, 'Air Mineral Aqua 1,5L', 'Minuman', 5000.00, 272, 10, 'botol', 'Air mineral Aqua', 'products/ybXBfErOjAkBouXWLzZy3yh8uMiK8P3ErvViRWha.webp', '2025-10-26 19:10:08', '2026-02-03 05:32:13'),
(17, 'Beras Pandan Wangi 5kg', 'Beras & Makanan Pokok', 75000.00, 25, 10, 'kg', 'Beras pandan wangi aroma harum alami', 'products/FWJxFZ3vAaGKu5ktA3YgK3QATplXGoMVVSEtWIfO.jpg', '2026-02-02 06:54:32', '2026-02-04 03:02:54'),
(18, 'Tepung Terigu Segitiga Biru 1kg', 'Beras & Makanan Pokok', 12000.00, 63, 10, 'kg', 'Tepung terigu serbaguna untuk kue dan gorengan', 'products/uZ69VC2BXZ0AixOIp04KiFGDOm1m2jkyMCX2OXFW.jpg', '2026-02-02 06:54:32', '2026-02-03 06:00:01'),
(19, 'Tepung Beras Rose Brand 500gr', 'Beras & Makanan Pokok', 8500.00, 45, 10, 'pcs', 'Tepung beras untuk membuat kue tradisional', 'products/kW90evep4eT3O6Nl8Fx6Ruw77omD2NSa9Tuoe27o.jpg', '2026-02-02 06:54:32', '2026-02-02 07:02:40'),
(20, 'Minyak Goreng Tropical 1L', 'Minyak & Lemak', 18000.00, 85, 10, 'liter', 'Minyak goreng kelapa sawit berkualitas', 'products/Oa4uROTb3BjgNSBu0aUl45u16RAcemiBQo7mct98.jpg', '2026-02-02 06:54:32', '2026-02-02 07:02:49'),
(21, 'Minyak Goreng Sania 2L', 'Minyak & Lemak', 32000.00, 55, 10, 'liter', 'Minyak goreng 2x penyaringan', 'products/Bhx7KvWh39r8FEkiHC4z9wNT19gq6FigXDf0Mk19.jpg', '2026-02-02 06:54:32', '2026-02-02 07:02:59'),
(22, 'Mentega Blue Band 200gr', 'Minyak & Lemak', 15000.00, 40, 10, 'pcs', 'Margarin untuk olesan roti dan kue', 'products/3KRaDWQvSRPjkEZyRiogi7kewg5OmoilvnmAWZ8W.jpg', '2026-02-02 06:54:32', '2026-02-02 07:03:09'),
(23, 'Royco Penyedap Rasa 230gr', 'Bumbu & Penyedap', 8500.00, 75, 10, 'pcs', 'Penyedap rasa ayam untuk masakan lezat', 'products/WpnWBZxY7sqcictpw9g5W8IWgkuzjVBFiU1jFQBX.png', '2026-02-02 06:54:32', '2026-02-02 07:03:17'),
(24, 'Masako Sapi 250gr', 'Bumbu & Penyedap', 12000.00, 60, 10, 'pcs', 'Penyedap rasa sapi asli', 'products/GD0LTVLrjpYkSm8SZSXT3lDRXhj1Ley7K5k1uSaG.jpg', '2026-02-02 06:54:32', '2026-02-02 07:03:29'),
(25, 'Lada Putih Bubuk 50gr', 'Bumbu & Penyedap', 15000.00, 50, 10, 'pcs', 'Lada putih bubuk untuk masakan', 'products/7NFOoE9u4mqgQlAjL5JQOEB9GIn55iukphdqTgzJ.png', '2026-02-02 06:54:32', '2026-02-02 07:03:44'),
(26, 'Merica Bubuk Cap Jempol 40gr', 'Bumbu & Penyedap', 5500.00, 65, 10, 'pcs', 'Merica bubuk wangi dan pedas', 'products/BUR3S8NBNVaUlEIObBYt29XGjNNLNZNFksEMhqh5.webp', '2026-02-02 06:54:32', '2026-02-02 07:03:52'),
(27, 'Ketumbar Bubuk 50gr', 'Bumbu & Penyedap', 4000.00, 55, 10, 'pcs', 'Ketumbar bubuk untuk bumbu masak', 'products/X81t0fnmA3aaHr3oEgP2YHGDW8laowK83ZMn9JCh.jpg', '2026-02-02 06:54:32', '2026-02-02 07:04:01'),
(28, 'Saus Tiram Lee Kum Kee 255gr', 'Bumbu & Penyedap', 28000.00, 35, 10, 'botol', 'Saus tiram premium untuk tumisan', 'products/1fxx1jHfWFq9JHbVJqrdmblf6vi7AieqJ0TZijWX.jpg', '2026-02-02 06:54:32', '2026-02-02 07:04:09'),
(29, 'Saus Tomat ABC 335ml', 'Bumbu & Penyedap', 12000.00, 70, 10, 'botol', 'Saus tomat untuk gorengan dan mie', 'products/JatvdH0kvDDWnoJdBkJcIIIphMWTPiXex1EeAGoC.jpg', '2026-02-02 06:54:32', '2026-02-02 07:04:15'),
(30, 'Cuka Makan 650ml', 'Bumbu & Penyedap', 8000.00, 45, 10, 'botol', 'Cuka makan untuk acar dan masakan asam', 'products/HlVAxEk0LwmIguLw3XV83JCtdAqX9ScBdSw0Wx0M.jpg', '2026-02-02 06:54:32', '2026-02-02 07:04:24'),
(31, 'Sarimi Rasa Ayam Bawang', 'Makanan Instan', 2500.00, 120, 10, 'pcs', 'Mie instan ekonomis', 'products/cUkn7S0bgxaehZMOoTdmqqiRN1O0j11SlF90l6X4.webp', '2026-02-02 06:54:32', '2026-02-02 07:09:28'),
(32, 'Pop Mie Goreng', 'Makanan Instan', 5500.00, 80, 10, 'pcs', 'Mie cup praktis siap saji', 'products/r2yoXI4XMUk9nTgmizM2PQFoNUv44XPxe1cASMMn.jpg', '2026-02-02 06:54:32', '2026-02-02 07:09:44'),
(33, 'Sarden ABC 155gr', 'Makanan Instan', 13500.00, 55, 10, 'kaleng', 'Ikan sarden dalam saus tomat', 'products/Y13HxDAhyUUytoz6n6KQmAVWsPk0Xs58X0eeMVqw.webp', '2026-02-02 06:54:32', '2026-02-02 07:09:55'),
(34, 'Kornet Pronas 198gr', 'Makanan Instan', 28000.00, 30, 10, 'kaleng', 'Kornet sapi siap saji', 'products/93vox7HHSyVoNAE5GVyV7Tv72pOT4zvFFvL1M2H7.jpg', '2026-02-02 06:54:32', '2026-02-02 07:10:06'),
(35, 'Susu Kental Manis Frisian Flag 370gr', 'Susu & Minuman', 12500.00, 65, 10, 'kaleng', 'Susu kental manis untuk minuman dan kue', 'products/TbgwMBj4xMYVSNeg344ZcF4R1bkfcJsfxKmj43Kp.jpg', '2026-02-02 06:54:32', '2026-02-02 07:10:17'),
(36, 'Susu Bubuk Dancow 400gr', 'Susu & Minuman', 48000.00, 25, 10, 'kotak', 'Susu bubuk bergizi untuk keluarga', 'products/NIGB8CKiVMwPObX43axrh5EApzXQ689YEwBwz1kn.jpg', '2026-02-02 06:54:32', '2026-02-02 07:10:27'),
(37, 'Teh Celup SariWangi isi 25', 'Susu & Minuman', 6500.00, 90, 10, 'kotak', 'Teh celup aroma melati', 'products/lX3GrzlCRDnG80biidRe5z91gUUSuT7lits70K2M.jpg', '2026-02-02 06:54:32', '2026-02-02 07:10:37'),
(38, 'Kopi Kapal Api Special 165gr', 'Susu & Minuman', 18000.00, 45, 10, 'pcs', 'Kopi bubuk asli pilihan', 'products/1AObXYEP05S7ezgFNRpwdl3viwF0gYeH4JZj1kOC.webp', '2026-02-02 06:54:32', '2026-02-03 05:32:13'),
(39, 'Sirup Marjan Cocopandan 460ml', 'Susu & Minuman', 22000.00, 40, 10, 'botol', 'Sirup rasa cocopandan untuk es', 'products/PMhHrGLLKMCbiBxWJQHnde5fzKRIntRk3iaZNcgt.jpg', '2026-02-02 06:54:32', '2026-02-02 07:10:57'),
(40, 'Teh Botol Sosro 450ml', 'Minuman', 5000.00, 100, 10, 'botol', 'Teh manis botol siap minum', 'products/VxIf6KQBof2yXNbuOV3GVHKI6EAVOaJUMQJVX2nU.webp', '2026-02-02 06:54:32', '2026-02-02 07:11:07'),
(41, 'Coca Cola 390ml', 'Minuman', 6000.00, 77, 10, 'botol', 'Minuman bersoda menyegarkan', 'products/PTcLBMxVIgQMouv9COG7g0mnUT6bBGC60U0bo6H0.jpg', '2026-02-02 06:54:32', '2026-02-03 05:32:13'),
(42, 'Sprite 390ml', 'Minuman', 6000.00, 75, 10, 'botol', 'Minuman soda lemon lime', 'products/2crywU61YHkPRWRK8UVVXffMS8BXXWiV93xWiZiF.jpg', '2026-02-02 06:54:32', '2026-02-02 07:11:25'),
(43, 'Pocari Sweat 500ml', 'Minuman', 8500.00, 60, 10, 'botol', 'Minuman isotonik pengganti ion', 'products/wKQOTrD5W4DlH1BSWtjaSVhhpNRUJxcGzuMAdMWr.webp', '2026-02-02 06:54:32', '2026-02-02 07:11:33'),
(44, 'Kentang 1kg', 'Sayuran', 18000.00, 50, 10, 'kg', 'Kentang segar untuk goreng dan sup', 'products/KlEwsrIEE9zIDNexqSDZh6YN2WGbZ3q8jA4x8vIW.jpg', '2026-02-02 06:54:32', '2026-02-02 07:11:42'),
(50, 'Bakso Sapi 500gr', 'Protein Hewani', 38000.00, 20, 10, 'pcs', 'Bakso sapi siap masak', 'products/0LSZI0ay2IF1N9NCsQBqz7G1kR8w8mkKSgsJF1X4.jpg', '2026-02-02 06:54:32', '2026-02-02 07:16:26'),
(51, 'Sosis Ayam So Nice isi 10', 'Protein Hewani', 22000.00, 35, 10, 'pcs', 'Sosis ayam siap goreng', 'products/ZcLWOu5w5X2SbmoU7U4Vv9qvOmFu37MskdCSfft9.jpg', '2026-02-02 06:54:32', '2026-02-02 07:16:35'),
(52, 'Nugget Fiesta 500gr', 'Protein Hewani', 42000.00, 25, 10, 'pcs', 'Nugget ayam beku siap goreng', 'products/F3s7LTulkFZ7qLhTL4tZ7PmXkOhl2DXZ9wjqqq73.jpg', '2026-02-02 06:54:32', '2026-02-02 07:16:43'),
(53, 'Sabun Cuci Piring Sunlight 800ml', 'Kebutuhan Dapur', 18000.00, 60, 10, 'botol', 'Sabun cuci piring anti bakteri', 'products/DmxoAW3crrDroVYk8hhbDCIMgumJUorxhvo9iKDd.jpg', '2026-02-02 06:54:32', '2026-02-02 07:16:53'),
(54, 'Spons Cuci Piring 3in1', 'Kebutuhan Dapur', 5000.00, 79, 10, 'pcs', 'Spons cuci piring serbaguna', 'products/bK2myRyejd1scUSZayg2ec0DMvJKuDiGqIMydH2U.jpg', '2026-02-02 06:54:32', '2026-02-03 06:03:50'),
(55, 'Filma', 'Minyak Goreng', 39000.00, 40, 10, 'Liter', NULL, 'products/wPfgf7VMMkNGYY216iNgFFlmP8QpkrkfaQdWnjW4.jpg', '2026-02-10 19:29:22', '2026-02-10 19:29:22'),
(56, 'Sunco', 'Minyak Goreng', 37000.00, 40, 10, 'Liter', NULL, 'products/lr77JPKWyBQSO5QvUAjggvpEbEyPnp6ety3MbB8f.jpg', '2026-02-10 19:30:23', '2026-02-10 19:30:23'),
(57, 'Amago 2L', 'Minyak Goreng', 39500.00, 40, 10, 'Liter', NULL, 'products/kCc3vlvOVla81YyfnDyxLWg03ONfWTc3PUCLDcE3.jpg', '2026-02-10 19:32:15', '2026-02-10 19:32:15'),
(58, 'Fortune 2L', 'Minyak Goreng', 39500.00, 40, 10, 'Liter', NULL, 'products/FOGMM1ys87rOshhLAsqxPlDBmo1UmeYsPUmTSxhw.jpg', '2026-02-10 19:32:47', '2026-02-10 19:32:47'),
(59, 'Tabura Ketumbar Bubuk', 'Ketumbar Bubuk', 500.00, 100, 10, 'Gram', NULL, 'products/PuOkqtilj2fLdJtbYGPFzHrMC1ycSwwANhR7Iw3u.jpg', '2026-02-10 19:33:41', '2026-02-10 19:33:41'),
(60, 'Tabura Pala Bubuk', 'Pala Bubuk', 500.00, 100, 10, 'Gram', NULL, 'products/YVPKPm37LcLe8C74QVv2b8q5w3iD77UDU0UX6Bv2.jpg', '2026-02-10 19:34:16', '2026-02-10 19:34:16'),
(61, 'Tabura Kunyit Bubuk', 'Kunyit Bubuk', 500.00, 100, 10, 'Gram', NULL, 'products/DbtHaDYKXkAg8O06ECoKMWuMgtjC1xL62dFY5Uhh.jpg', '2026-02-10 19:34:47', '2026-02-10 19:34:47'),
(62, 'Tabura Jahe Bubuk', 'Jahe Bubuk', 500.00, 100, 10, 'Gram', NULL, 'products/8pMA8Bbr5qpxsE5t38OD4gLXjWI8g4gOB2Nynoyy.jpg', '2026-02-10 19:35:44', '2026-02-10 19:35:44'),
(63, 'Uleg Sambal Udang', 'Sambal', 1500.00, 50, 10, 'Gram', NULL, 'products/zJuq1LZlijUh77Mq3Ig1ad3Lrm7xNmT0fiBdtZbn.jpg', '2026-02-10 19:36:39', '2026-02-10 19:36:39'),
(64, 'Uleg Sambal Bawang', 'Sambal', 1500.00, 50, 10, 'Gram', NULL, 'products/q4izaGl60gqoffxXdYW97zRX2BQMOLhWnBrnuRZI.jpg', '2026-02-10 19:37:09', '2026-02-10 19:37:09'),
(65, 'Tabura Jinten Bubuk', 'Jinten Bubuk', 500.00, 100, 10, 'Gram', NULL, 'products/6QsERUO8WSobeMLwHGRQE37XneqcVZHNCWAcviXf.jpg', '2026-02-10 19:37:36', '2026-02-10 19:37:36'),
(66, 'Desaku Kari', 'Kari Bubuk', 2500.00, 100, 10, 'Gram', NULL, 'products/63BXEroFwfh2ryNdka8oKdXNnLlCSTUmeRLXRIYO.jpg', '2026-02-10 19:38:25', '2026-02-10 19:38:25'),
(67, 'Desaku Balado', 'Balado Bubuk', 2500.00, 100, 10, 'Gram', NULL, 'products/qGpTQLcdfI9081Y3rlbNuQjui1iJiVCHDEdvEczn.jpg', '2026-02-10 19:38:52', '2026-02-10 19:38:52'),
(68, 'Tabura Kayu Manis Bubuk', 'Kayu Manis Bubuk', 500.00, 100, 10, 'Gram', NULL, 'products/oQG4jbe3902eLnlRy3l483NRi0D5px8e2yb9DWwZ.jpg', '2026-02-10 19:39:40', '2026-02-10 19:39:40'),
(69, 'Uleg Sambal Terasi', 'Sambal', 1500.00, 100, 10, 'Gram', NULL, 'products/IVTiKAKHe3Jy80d0Vx6PBXwN1NA7nQGFPOUlbejt.jpg', '2026-02-10 19:40:12', '2026-02-10 19:40:12'),
(70, 'Tabura Kencur Bubuk', 'Kencur Bubuk', 50.00, 100, 10, 'Gram', NULL, 'products/3ZjDutA1yjvUPAU210O0Qom98vEwk6LqyOIKwQ8f.jpg', '2026-02-10 19:40:40', '2026-02-10 19:40:40'),
(71, 'Desaku Ketumbar Bubuk', 'Ketumbar Bubuk', 2500.00, 100, 10, 'Gram', NULL, 'products/6AekI1U6ux9dmRnGXrO6e02DBWIfIKP94JXTvnQf.jpg', '2026-02-10 19:41:20', '2026-02-10 19:41:20'),
(72, 'Desaku Bawang Putih', 'Bawang Putih Bubuk', 2500.00, 100, 10, 'Gram', NULL, 'products/5SQbNEP42X35IcafeJeg3U3XH49hcyS9Li8PHwkh.jpg', '2026-02-10 19:41:55', '2026-02-10 19:41:55'),
(73, 'Desaku Kunyit Bubuk', 'Kunyit Bubuk', 1500.00, 100, 10, 'Gram', NULL, 'products/3Igg2P7vrxGuceoSHat4WMVBjYYzVD4FP909M0XF.jpg', '2026-02-10 19:42:34', '2026-02-10 19:42:34'),
(74, 'Desaku Cabe Bubuk', 'Cabe Bubuk', 2500.00, 100, 10, 'Gram', NULL, 'products/aqW9pJQ7kIId8sFkkdywUPcH9J6s1WGY8aUjIuKT.jpg', '2026-02-10 19:43:25', '2026-02-10 19:43:25'),
(75, 'Hansaplast Kain Elastis', 'Hansaplast', 10000.00, 100, 10, 'Gram', NULL, 'products/tGx2EO1WahzAhhcg84kL4HdQW1h9sYgX6D2KwPFM.jpg', '2026-02-10 19:45:43', '2026-02-10 19:45:43'),
(76, 'Bonita', 'Sprei', 115000.00, 20, 10, 'Gram', NULL, 'products/w2lMveEikUpNrd6hmE6wzJlaf7AiMQG8pMBvLrEe.jpg', '2026-02-10 19:46:17', '2026-02-10 19:46:17'),
(77, 'My Baby', 'Baby Powder', 7500.00, 40, 10, 'Gram', NULL, 'products/ZxwficCO9FuVlUBIbdWjwO7GrUtrcV65OHLe7cHj.jpg', '2026-02-10 19:46:50', '2026-02-10 19:46:50'),
(78, 'Casablanca', 'Deodorant', 13000.00, 20, 10, 'Gram', NULL, 'products/TJSens53V2icx7NaSwG58i61FP8JCyKHZgYJXe0n.jpg', '2026-02-10 19:47:21', '2026-02-10 19:47:21'),
(79, 'Kahf', 'Face Wash', 40000.00, 30, 10, 'Gram', NULL, 'products/G1H35TrY2bLVmtvi53oqiObcHy2ynjCdqK22hU2Z.jpg', '2026-02-10 19:48:43', '2026-02-10 19:48:43'),
(80, 'Rexona', 'Deodorant', 15000.00, 40, 10, 'Gram', NULL, 'products/6kIuCMQbIgTaM9hMSs26vBOpUeJfCHdt37WZdkNv.jpg', '2026-02-10 19:49:35', '2026-02-10 20:14:36'),
(81, 'Castol', 'Lem', 12000.00, 100, 10, 'Gram', NULL, 'products/1xGR4N9DGWXvYaIQo7FEpNJO02dypy1rMs6A9iot.jpg', '2026-02-10 19:50:13', '2026-02-10 19:50:13'),
(82, 'Pop Mie Goreng', 'Mie Cup', 8000.00, 30, 10, 'Gram', NULL, 'products/g69X2UyQvk6CVtpYjqPxxl6Zuqachw4YzYb9pi5o.jpg', '2026-02-10 19:50:47', '2026-02-10 19:50:47'),
(83, 'Sedaap Ramen', 'Mie Instant', 7000.00, 40, 10, 'Gram', NULL, 'products/P61CX2MaC5oCQOW2kbGIrIfHGJuHYR7F0Z10pwr3.jpg', '2026-02-10 19:51:22', '2026-02-10 19:51:22'),
(84, 'Sasa Kentucky', 'Tepung Bumbu', 7000.00, 40, 10, 'Gram', NULL, 'products/v5SdaGIolPWiN2iYUZbu9MPjgTvhWYSM4AbHC210.jpg', '2026-02-10 19:52:08', '2026-02-10 19:52:08'),
(85, 'Sasa Pisang Goreng', 'Tepung Bumbu', 7500.00, 40, 10, 'Gram', NULL, 'products/pMSVqF51yH8JEDlwFGDPJjBs11gEWbUQ6zaOgQOf.jpg', '2026-02-10 19:53:09', '2026-02-10 19:53:09'),
(86, 'Martani', 'Mie Gepeng', 10000.00, 20, 10, 'Gram', NULL, 'products/qKD7bbUVhAsj53IlI9TgZqCePrpvL4l7izXHZtoq.jpg', '2026-02-10 19:53:36', '2026-02-10 19:53:36'),
(87, 'Sajiku Serbaguna', 'Tepung Bumbu', 9000.00, 30, 10, 'Gram', NULL, 'products/3TyDkJCrwg3VLUrO7UzKR0U3lYSk6IfqLiyMyPz9.jpg', '2026-02-10 19:54:09', '2026-02-10 19:54:09'),
(88, 'Kobe Pisang Crispy', 'Tepung Bumbu', 8000.00, 25, 10, 'Gram', NULL, 'products/v8FJbqOIqoxgokiiyp7HOBYosmqxST7sh90PxVo6.jpg', '2026-02-10 19:54:39', '2026-02-10 19:54:39'),
(89, 'Kecap cap Ikan Lele', 'Kecap', 3500.00, 25, 10, 'Gram', NULL, 'products/DHxczbQxgLjEF54wn7gBJAvIBQUuzEe3teqdvfTt.jpg', '2026-02-10 19:55:33', '2026-02-10 19:55:33'),
(90, 'Bango', 'Kecap', 500.00, 100, 10, 'Gram', NULL, 'products/1drsSatCahi1t7SgQiXj55JADVyAUfKNfI5MWDXP.jpg', '2026-02-10 19:55:53', '2026-02-10 19:55:53'),
(91, 'Bango', 'Kecap', 5000.00, 40, 10, 'Gram', NULL, 'products/nFH5NsAXWliJVrZEKO5PHPcRo3EcCWa0wgmck8ua.jpg', '2026-02-10 19:56:15', '2026-02-10 19:56:15'),
(92, 'Harmony', 'Sabun Batang', 3000.00, 40, 10, 'Gram', NULL, 'products/o28SCTEiHGJVztdYK4iRSE23c0Xe3faa6TgEf8TQ.jpg', '2026-02-10 19:57:18', '2026-02-10 19:57:18'),
(93, 'Fres', 'Sabun Batang', 3500.00, 35, 10, 'Gram', NULL, 'products/iXXTAatzYsxiABHiCPPNPGCGXgflZ9REVo5e0tFr.jpg', '2026-02-10 19:57:44', '2026-02-10 19:57:44'),
(94, 'Shinzui', 'Sabun Batang', 3500.00, 100, 10, 'Gram', NULL, 'products/14jXjDDLDshYDiOA3q8YxJBKh8EzAXgPFLMUfxhm.jpg', '2026-02-10 19:58:08', '2026-02-10 19:58:08'),
(95, 'Citra Fresh Glow', 'Sabun Batang', 4000.00, 29, 10, 'Gram', NULL, 'products/xBJIZ2Hsw9L3XCFlrZla0WE5y8FRh8zDSdLHzxvw.jpg', '2026-02-10 19:58:39', '2026-02-10 19:58:39'),
(96, 'Zwitsal', 'Sabun Batang', 4500.00, 30, 10, 'Gram', NULL, 'products/y80WUzDKk2Fbo5mYmZL5wexsHLPyO9PruswFLZbo.jpg', '2026-02-10 19:59:05', '2026-02-10 19:59:05'),
(97, 'Paseo', 'Tisu', 12000.00, 30, 10, 'Gram', NULL, 'products/mJINkpBilckYNBGxtPH5J1oPxZZbkxf91zvUQXvx.jpg', '2026-02-10 20:00:16', '2026-02-10 20:00:16'),
(98, 'Tessa', 'Tisu', 12000.00, 30, 10, 'Gram', NULL, 'products/uz7xZHxeM68OajNPWpRWlm3C3KaTkdLLXUVchXIs.jpg', '2026-02-10 20:00:40', '2026-02-10 20:00:40'),
(99, 'Rinso', 'Sabun Cuci', 18000.00, 100, 10, 'Gram', NULL, 'products/Own5yBM7OcEgIB03wDkVgJmSwhw4Ba0dqpBMkV9F.jpg', '2026-02-10 20:01:37', '2026-02-10 20:01:37'),
(100, 'So Klin Liquid', 'Sabun Cuci', 19000.00, 30, 10, 'Gram', NULL, 'products/HlLEWnx4BdhTEgot5itI8nPSDWBw6lRkAJKY4VDV.jpg', '2026-02-10 20:02:03', '2026-02-10 20:02:03'),
(101, 'Ekonomi', 'Sabun Cuci Piring', 20000.00, 40, 10, 'Gram', NULL, 'products/f9FWpKamxnEceajaSIAAlkt50v2p6rs9KTLtKmBl.jpg', '2026-02-10 20:02:37', '2026-02-10 20:02:37'),
(102, 'Lifeboy', 'Sabun Cair', 20000.00, 40, 10, 'Liter', NULL, 'products/4ihAn9cYlx5bGAVQwYDIHkFIWhg98bioPqdxe69Y.jpg', '2026-02-10 20:03:39', '2026-02-10 20:03:39'),
(103, 'Nuvo', 'Sabun Cair', 15000.00, 50, 10, 'Gram', NULL, 'products/2SYJzdUFQed29YorTw9vtxKwPOYazpxTtuJ1VmxV.jpg', '2026-02-10 20:04:09', '2026-02-10 20:04:09'),
(104, 'Kispray', 'Pengharum', 15000.00, 50, 10, 'Liter', NULL, 'products/lbgmOzp5ByofE4vF0fWnWGcxSmG2Nz0kTKncnyeN.jpg', '2026-02-10 20:05:39', '2026-02-10 20:05:39'),
(105, 'Super Pel', 'Pembersih Lantai', 20000.00, 60, 10, 'Gram', NULL, 'products/ShDbJfPrLQBMbhot2DGwmQqDoJ6wKNml7OfSDa6Q.jpg', '2026-02-10 20:06:28', '2026-02-10 20:06:28'),
(106, 'Mami Poko', 'Pants', 28000.00, 40, 10, 'Gram', NULL, 'products/1SJOlcnBqDzyuouBTT3eSKaigCVqxok3rayMnljn.jpg', '2026-02-10 20:07:26', '2026-02-10 20:13:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` bigint(20) NOT NULL,
  `product_id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `comment` text DEFAULT NULL,
  `admin_reply` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `purchases`
--

CREATE TABLE `purchases` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `no_po` varchar(100) NOT NULL,
  `tanggal_po` datetime NOT NULL,
  `tanggal_terima` datetime DEFAULT NULL,
  `total` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` enum('draft','ordered','received','cancelled') NOT NULL DEFAULT 'draft',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `purchases`
--

INSERT INTO `purchases` (`id`, `supplier_id`, `no_po`, `tanggal_po`, `tanggal_terima`, `total`, `status`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 'PO-20260122155622-1', '2026-01-17 15:56:22', NULL, 41000.00, 'draft', 'Pembelian barang rutin dari PT Mitra Logistik Indonesia', '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(2, 1, 'PO-20260121155622-1', '2026-01-16 15:56:22', NULL, 524300.00, 'ordered', 'Pembelian barang rutin dari PT Mitra Logistik Indonesia', '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(3, 2, 'PO-20260122155622-2', '2026-01-17 15:56:22', NULL, 307500.00, 'draft', 'Pembelian barang rutin dari CV Berkah Bersama', '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(4, 2, 'PO-20260121155622-2', '2026-01-16 15:56:22', NULL, 168600.00, 'ordered', 'Pembelian barang rutin dari CV Berkah Bersama', '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(5, 3, 'PO-20260122155622-3', '2026-01-17 15:56:22', NULL, 1186500.00, 'draft', 'Pembelian barang rutin dari Toko Sembako Maju', '2026-01-22 08:56:22', '2026-01-22 08:56:23'),
(6, 3, 'PO-20260121155623-3', '2026-01-16 15:56:23', NULL, 657000.00, 'ordered', 'Pembelian barang rutin dari Toko Sembako Maju', '2026-01-22 08:56:23', '2026-01-22 08:56:23'),
(7, 1, 'PO-20260122160352254461-1', '2026-01-22 16:03:52', NULL, 0.00, 'draft', 'aa', '2026-01-22 09:03:52', '2026-01-22 09:03:52'),
(8, 1, 'PO-20260122162225940473-1', '2026-01-22 16:22:25', NULL, 650500.00, 'ordered', NULL, '2026-01-22 09:22:25', '2026-01-22 09:24:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `purchase_items`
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
-- Dumping data untuk tabel `purchase_items`
--

INSERT INTO `purchase_items` (`id`, `purchase_id`, `product_id`, `qty`, `hpp`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 8, 2500.00, 20000.00, '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(2, 1, 2, 6, 3500.00, 21000.00, '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(3, 2, 1, 8, 2500.00, 20000.00, '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(4, 2, 2, 17, 3500.00, 59500.00, '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(5, 2, 3, 16, 2800.00, 44800.00, '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(6, 2, 4, 8, 50000.00, 400000.00, '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(7, 3, 1, 8, 2600.00, 20800.00, '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(8, 3, 2, 7, 3400.00, 23800.00, '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(9, 3, 3, 11, 2900.00, 31900.00, '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(10, 3, 5, 11, 21000.00, 231000.00, '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(11, 4, 1, 19, 2600.00, 49400.00, '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(12, 4, 2, 18, 3400.00, 61200.00, '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(13, 4, 3, 20, 2900.00, 58000.00, '2026-01-22 08:56:22', '2026-01-22 08:56:22'),
(14, 5, 4, 17, 48000.00, 816000.00, '2026-01-22 08:56:23', '2026-01-22 08:56:23'),
(15, 5, 5, 19, 19500.00, 370500.00, '2026-01-22 08:56:23', '2026-01-22 08:56:23'),
(16, 6, 4, 8, 48000.00, 384000.00, '2026-01-22 08:56:23', '2026-01-22 08:56:23'),
(17, 6, 5, 14, 19500.00, 273000.00, '2026-01-22 08:56:23', '2026-01-22 08:56:23'),
(18, 8, 1, 10, 45000.00, 450000.00, '2026-01-22 09:22:25', '2026-01-22 09:22:25'),
(19, 8, 2, 5, 2500.00, 12500.00, '2026-01-22 09:22:25', '2026-01-22 09:22:25'),
(20, 8, 3, 10, 2800.00, 28000.00, '2026-01-22 09:22:25', '2026-01-22 09:22:25'),
(21, 8, 4, 2, 50000.00, 100000.00, '2026-01-22 09:22:25', '2026-01-22 09:22:25'),
(22, 8, 5, 3, 20000.00, 60000.00, '2026-01-22 09:22:25', '2026-01-22 09:22:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(80) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('9vSH9z9KY63LiB9R895ArAIUbGrnUCVC8slqpf8c', NULL, '18.237.107.80', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/70.0.3538.102 Safari/537.36 Edge/18.19582', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiU0JXRXpNZ2ozNzhFZ1JQWUNOM3d6UzlMaVBuZjNac2xLdWhBTWhTMyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vbXVyaWFtdWx5YS50ZWdhbGFydW0wMS5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770776117),
('b5m30Yhj9lz5kL45oP3Z1mEu23NwiGkEh8em8A3C', NULL, '38.103.250.221', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMW1ydGsyQjdieW9NcTdJTGFHNWRJNWFGMzdUTFdQM3JpOHpXWTM4ZyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vbXVyaWFtdWx5YS50ZWdhbGFydW0wMS5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770817456),
('Cyu9pLqwFPF27QOG8u98onA4mNTy7oJPkPLzHaOt', NULL, '149.57.180.19', 'Mozilla/5.0 (X11; Linux i686; rv:109.0) Gecko/20100101 Firefox/120.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZmVEclhtZmxyb0ZzRmZTbWxVaEtIR2k4RFp4TWE3eVpjaUp0TXRneCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vbXVyaWFtdWx5YS50ZWdhbGFydW0wMS5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770780191),
('e6cCqOVjR6NgkiDAg8EplWIG0yHmS5DqHvdNjt2f', 1, '2402:5680:89ca:8db2:1057:a3fe:2ab3:212d', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiTng3cndQaVJQSFdKcUQ0NVoybUtFRVU0NlBNdHJrcEplNmFUUFVKYyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vbXVyaWFtdWx5YS50ZWdhbGFydW0wMS5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1770730444),
('emx7OhtNyVZhSqfAojttV9zP7ZXb4zJOf9kGNS7J', NULL, '182.2.53.68', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidENsb1FJcG5ZNlZ1dnZGblhkaTVrREN6cHo1MTltWkVUcUtkOUtoWSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDA6Imh0dHBzOi8vbXVyaWFtdWx5YS50ZWdhbGFydW0wMS5jb20vbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1770725869),
('fKdqCFN63uuW5cV4nu8eg9SFExkbn3jmvkHQDZUW', NULL, '54.162.53.4', 'Mozilla/5.0 (X11; Linux i686; rv:124.0) Gecko/20100101 Firefox/124.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic0RkSXRkMk8zYUMxUk9CaVlZY25zM2hrb0lYSWZIRWQzSWFEN3pFQyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vbXVyaWFtdWx5YS50ZWdhbGFydW0wMS5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770736980),
('lAPs5eMuHglTHvBh5t2eRlB0gauxgHCORS2yM0mb', 1, '114.10.20.199', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.2 Mobile/15E148 Safari/604.1', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiOEptaFBNTEhneFVycTVHRkhYblJjdUNyWk1ZYjd0ZGhOTURGR3VzMSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTY6Imh0dHBzOi8vbXVyaWFtdWx5YS50ZWdhbGFydW0wMS5jb20vYWRtaW4vcHJvZHVjdHM/cGFnZT00IjtzOjU6InJvdXRlIjtzOjE0OiJhZG1pbi5wcm9kdWN0cyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1770729356),
('lqmDyHGcUWymzYPK8Qeblkj3wPspAL5iHuIxMTwM', NULL, '52.43.233.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.7559.132 Safari/537.36 Edge/18.19582', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRFhBN1NFMWRRRW5PYU1jdm0xVVNabXJ3aHlWVGJlbzlTdmdqdDlaNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vbXVyaWFtdWx5YS50ZWdhbGFydW0wMS5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770778235),
('ObEgYBDrvJvFbD1b3CqW9ERgSlsBT0qLsguzdAGx', NULL, '2a02:4780:6:c0de::8', 'Go-http-client/2.0', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiR000dEtzc3dSdUJ3YnFVWUt0aHlsRGN3UlBPUUI2N3hGbTFJS1BPcSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1770797673),
('oOUZs9eah0jNlBDbBfAord0qBuFByUnqtW07LLZ5', NULL, '205.169.39.119', 'Mozilla/5.0 (Windows NT 6.1; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/83.0.4103.61 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWkE0QU1mbXgzUktkQngyUlpKQzZRZ3NmaHRySUt2ZE9BclhMUXRkdCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vbXVyaWFtdWx5YS50ZWdhbGFydW0wMS5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770750830),
('PsU6b9CUmK8TVGcVYX37uhnjmeDLoY4NItkx2BZt', NULL, '38.103.250.221', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.2 Mobile/15E148 Safari/604.1', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiamRhVldqWEFYaHN6bXhMR1RTMnZnQ01rdWo1YTYxTVJNTVlYaXREQyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0OToiaHR0cHM6Ly9tdXJpYW11bHlhLnRlZ2FsYXJ1bTAxLmNvbS9hZG1pbi9wcm9kdWN0cyI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQ5OiJodHRwczovL211cmlhbXVseWEudGVnYWxhcnVtMDEuY29tL2FkbWluL3Byb2R1Y3RzIjtzOjU6InJvdXRlIjtzOjE0OiJhZG1pbi5wcm9kdWN0cyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770813107),
('PyUvjtxEuqEOPxhJMarxv9RNO5i4PSWLpc1IFsbS', NULL, '34.41.47.135', 'Mozilla/5.0 (compatible; CMS-Checker/1.0; +https://example.com)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZHVTVHV2d2NmSTV3ckJ0TVB2WXk4OU1ET3NUNEpkNW42enFacTJRUyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vbXVyaWFtdWx5YS50ZWdhbGFydW0wMS5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770736138),
('QrABaT8D4j7UjbMQf7WOEPnrZcvKCQYlAWCboJPF', NULL, '38.103.250.221', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.2 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiczdEVXVHb1loZVRsd0tCbDBOZGtqdktVemdzdXNlb1VremZ0ZkRuTSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDA6Imh0dHBzOi8vbXVyaWFtdWx5YS50ZWdhbGFydW0wMS5jb20vbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1770813108),
('TR6oNXx0fU1EgDVa4Kx0gazXPpxHZVfM53e7MaKg', NULL, '205.169.39.119', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/79.0.3945.79 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidTVSeTl6QzZUU0JOWTBrSktUVjB6c014cW5EdkpwZjJDVUk0S3lLaCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vbXVyaWFtdWx5YS50ZWdhbGFydW0wMS5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770750841),
('WhBivpJHvw6xYj9Cx5EOIIUvv52mEOEIRfBz5Ql9', NULL, '90.215.235.109', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/70.0.3538.102 Safari/537.36 Edge/18.19582', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic1NNSzhkWGxWY1VEQWVISWdWTHhmZjVJV0VKVGY1YmNFQkFYZHptUSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vbXVyaWFtdWx5YS50ZWdhbGFydW0wMS5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770776118),
('wQhFc0mWgOd6Zbl2BKbyg7upuvDYozmrVoy5Vj0v', NULL, '31.185.245.78', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.7559.132 Safari/537.36 Edge/18.19582', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUVZZNEZIeDJIbU5ZaEp3V0tWbkV1WVpNTnNLenJncU9SY3k1cFFncyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vbXVyaWFtdWx5YS50ZWdhbGFydW0wMS5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770778294);

-- --------------------------------------------------------

--
-- Struktur dari tabel `stok_barang`
--

CREATE TABLE `stok_barang` (
  `id` bigint(20) NOT NULL,
  `product_id` bigint(20) NOT NULL,
  `tipe` enum('masuk','keluar') NOT NULL,
  `jumlah` int(11) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `tanggal` datetime DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `stok_barang`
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
(26, 17, 'keluar', 1, 'Penjualan - TRX-20260203121548412553-6', '2026-02-03 19:17:41', '2026-02-03 05:17:41', '2026-02-03 05:17:41'),
(27, 18, 'keluar', 1, 'Penjualan - TRX-20260203121548412553-6', '2026-02-03 19:17:41', '2026-02-03 05:17:41', '2026-02-03 05:17:41'),
(28, 38, 'keluar', 10, 'Transaksi Offline - POS-20260203123213529744-2', '2026-02-03 19:32:13', '2026-02-03 05:32:13', '2026-02-03 05:32:13'),
(29, 15, 'keluar', 2, 'Transaksi Offline - POS-20260203123213529744-2', '2026-02-03 19:32:13', '2026-02-03 05:32:13', '2026-02-03 05:32:13'),
(30, 9, 'keluar', 2, 'Transaksi Offline - POS-20260203123213529744-2', '2026-02-03 19:32:13', '2026-02-03 05:32:13', '2026-02-03 05:32:13'),
(31, 41, 'keluar', 3, 'Transaksi Offline - POS-20260203123213529744-2', '2026-02-03 19:32:13', '2026-02-03 05:32:13', '2026-02-03 05:32:13'),
(35, 18, 'keluar', 1, 'Penjualan - TRX-20260203125816913476-3', '2026-02-03 20:00:01', '2026-02-03 06:00:01', '2026-02-03 06:00:01'),
(36, 54, 'keluar', 1, 'Penjualan - TRX-20260203130257789591-7', '2026-02-03 20:03:50', '2026-02-03 06:03:50', '2026-02-03 06:03:50'),
(37, 1, 'keluar', 1, 'Penjualan - TRX-20260203130257789591-7', '2026-02-03 20:03:50', '2026-02-03 06:03:50', '2026-02-03 06:03:50'),
(38, 8, 'keluar', 1, 'Penjualan - TRX-20260203130257789591-7', '2026-02-03 20:03:51', '2026-02-03 06:03:51', '2026-02-03 06:03:51'),
(39, 13, 'keluar', 1, 'Penjualan - TRX-20260203130257789591-7', '2026-02-03 20:03:51', '2026-02-03 06:03:51', '2026-02-03 06:03:51'),
(40, 11, 'keluar', 1, 'Transaksi Offline - POS-20260203131502263479-2', '2026-02-03 20:15:02', '2026-02-03 06:15:02', '2026-02-03 06:15:02'),
(43, 17, 'keluar', 1, 'Penjualan Cash - TRX-20260204095817019339-3', '2026-02-04 10:02:03', '2026-02-04 03:02:03', '2026-02-04 03:02:03'),
(44, 17, 'keluar', 1, 'Penjualan Cash - TRX-20260204100233632051-3', '2026-02-04 10:02:54', '2026-02-04 03:02:54', '2026-02-04 03:02:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_supplier` varchar(255) NOT NULL,
  `kontak` varchar(255) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `kota` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `bank_account` varchar(100) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `suppliers`
--

INSERT INTO `suppliers` (`id`, `nama_supplier`, `kontak`, `alamat`, `kota`, `email`, `bank_account`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'PT Mitra Logistik Indonesia', '0812-3456-7890', 'Jl. Gatot Subroto No. 456', 'Jakarta', 'mitralogistik@gmail.com', 'BCA 1234567890', 'Supplier utama untuk produk makanan', '2026-01-21 17:00:00', '2026-01-21 17:00:00'),
(2, 'CV Berkah Bersama', '0852-9876-5432', 'Jl. Ahmad Yani No. 123', 'Surabaya', 'berkahbersama@yahoo.com', 'Mandiri 9876543210', 'Supplier minuman dan snack', '2026-01-21 17:00:00', '2026-01-21 17:00:00'),
(3, 'Toko Sembako Maju', '0821-5555-6666', 'Jl. Diponegoro No. 789', 'Bandung', 'sembakumaju@gmail.com', 'BNI 5555666677', 'Distributor resmi beras premium', '2026-01-21 17:00:00', '2026-01-21 17:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `supplier_products`
--

CREATE TABLE `supplier_products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) NOT NULL,
  `hpp` decimal(15,2) NOT NULL,
  `min_order` int(11) NOT NULL DEFAULT 1,
  `delivery_days` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `supplier_products`
--

INSERT INTO `supplier_products` (`id`, `supplier_id`, `product_id`, `hpp`, `min_order`, `delivery_days`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 45000.00, 10, 2, '2026-01-21 17:00:00', '2026-01-22 09:14:38'),
(2, 1, 2, 2500.00, 5, 3, '2026-01-21 17:00:00', '2026-01-22 09:19:56'),
(3, 1, 3, 2800.00, 10, 2, '2026-01-21 17:00:00', '2026-01-21 17:00:00'),
(4, 1, 4, 50000.00, 2, 4, '2026-01-21 17:00:00', '2026-01-21 17:00:00'),
(5, 1, 5, 20000.00, 3, 2, '2026-01-21 17:00:00', '2026-01-21 17:00:00'),
(6, 2, 1, 45000.00, 20, 1, '2026-01-21 17:00:00', '2026-01-22 09:09:21'),
(7, 2, 2, 2500.00, 6, 2, '2026-01-21 17:00:00', '2026-01-22 09:20:08'),
(8, 2, 3, 2900.00, 15, 1, '2026-01-21 17:00:00', '2026-01-21 17:00:00'),
(9, 2, 5, 21000.00, 2, 1, '2026-01-21 17:00:00', '2026-01-21 17:00:00'),
(10, 3, 4, 48000.00, 5, 3, '2026-01-21 17:00:00', '2026-01-21 17:00:00'),
(11, 3, 5, 19500.00, 4, 2, '2026-01-21 17:00:00', '2026-01-21 17:00:00'),
(12, 1, 82, 7000.00, 10, 1, '2026-02-10 20:11:20', '2026-02-10 20:11:20'),
(13, 1, 55, 35000.00, 10, 1, '2026-02-10 20:12:22', '2026-02-10 20:12:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `kode_transaksi` varchar(50) NOT NULL,
  `tanggal_transaksi` datetime DEFAULT current_timestamp(),
  `total_harga` decimal(12,2) DEFAULT 0.00,
  `ongkir` decimal(12,2) DEFAULT 0.00,
  `total_bayar` decimal(12,2) DEFAULT 0.00,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `status_pembayaran` enum('pending','paid','failed') DEFAULT 'pending',
  `status_pengiriman` enum('menunggu','dikemas','dikirim','selesai') DEFAULT 'menunggu',
  `tipe_pengiriman` enum('pickup','delivery') DEFAULT 'delivery',
  `alamat_pengiriman` text DEFAULT NULL,
  `resi_pengiriman` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `kode_transaksi`, `tanggal_transaksi`, `total_harga`, `ongkir`, `total_bayar`, `metode_pembayaran`, `status_pembayaran`, `status_pengiriman`, `tipe_pengiriman`, `alamat_pengiriman`, `resi_pengiriman`, `created_at`, `updated_at`) VALUES
(3, 2, 'POS-20251027023048-2', '2025-10-27 02:30:48', 85000.00, 0.00, 85000.00, 'cash', 'paid', 'selesai', 'pickup', 'Transaksi Offline di Toko', NULL, '2025-10-26 19:30:48', '2026-02-04 02:25:37'),
(4, 2, 'POS-20251027023133-2', '2025-10-27 02:31:33', 85000.00, 0.00, 85000.00, 'cash', 'paid', 'selesai', 'pickup', 'Transaksi Offline di Toko', NULL, '2025-10-26 19:31:33', '2026-02-04 02:25:37'),
(6, 3, 'TRX-20251027035343709909-3', '2025-10-27 03:53:43', 115000.00, 15000.00, 130000.00, 'transfer', 'paid', 'selesai', 'delivery', 'Jl. Pelanggan No. 789, Jakarta', NULL, '2025-10-26 20:53:43', '2025-10-26 21:55:07'),
(15, 3, 'TRX-20251027045040002632-3', '2025-10-27 04:50:40', 65000.00, 15000.00, 80000.00, 'transfer', 'paid', 'selesai', 'delivery', 'Jl. Pelanggan No. 789, Jakarta', NULL, '2025-10-26 21:50:40', '2025-10-26 21:55:00'),
(17, 3, 'TRX-20251027045346754698-3', '2025-10-27 04:53:46', 3000.00, 15000.00, 18000.00, 'transfer', 'paid', 'selesai', 'delivery', 'Jl. Pelanggan No. 789, Jakarta', NULL, '2025-10-26 21:53:46', '2025-10-26 21:54:49'),
(19, 2, 'POS-20251027050519115105-2', '2025-10-27 05:05:19', 50000.00, 0.00, 50000.00, 'cash', 'paid', 'selesai', 'pickup', 'Transaksi Offline di Toko', NULL, '2025-10-26 22:05:19', '2026-02-04 02:25:37'),
(20, 2, 'POS-20251027050550774516-2', '2025-10-27 05:05:50', 65000.00, 0.00, 65000.00, 'cash', 'paid', 'selesai', 'pickup', 'Transaksi Offline di Toko', NULL, '2025-10-26 22:05:50', '2026-02-04 02:25:37'),
(21, 2, 'POS-20251027050643937053-2', '2025-10-27 05:06:43', 70000.00, 0.00, 70000.00, 'cash', 'paid', 'selesai', 'pickup', 'Transaksi Offline di Toko', NULL, '2025-10-26 22:06:43', '2026-02-04 02:25:37'),
(22, 2, 'POS-20251027050704733745-2', '2025-10-27 05:07:04', 28500.00, 0.00, 28500.00, 'cash', 'paid', 'selesai', 'pickup', 'Transaksi Offline di Toko', NULL, '2025-10-26 22:07:04', '2026-02-04 02:25:37'),
(23, 3, 'TRX-20251027051059112217-3', '2025-10-27 05:10:59', 263000.00, 15000.00, 278000.00, 'transfer', 'paid', 'dikirim', 'delivery', 'Jl. Pelanggan No. 789, Jakarta', NULL, '2025-10-26 22:10:59', '2025-11-14 21:59:58'),
(24, 3, 'TRX-20260122150301612470-3', '2026-01-22 15:03:01', 65000.00, 5000.00, 70000.00, 'midtrans', 'paid', 'menunggu', 'delivery', 'Jl. Pelanggan No. 789, Jakarta', NULL, '2026-01-22 08:03:01', '2026-01-22 08:03:23'),
(25, 5, 'TRX-20260122150516687368-5', '2026-01-22 15:05:16', 65000.00, 5000.00, 70000.00, 'midtrans', 'paid', 'menunggu', 'delivery', 'aaa', NULL, '2026-01-22 08:05:16', '2026-01-22 08:05:27'),
(26, 2, 'POS-20260122151156783125-2', '2026-01-22 15:11:56', 50000.00, 0.00, 50000.00, 'cash', 'paid', 'selesai', 'pickup', 'Transaksi Offline di Toko', NULL, '2026-01-22 08:11:56', '2026-02-04 02:25:37'),
(27, 6, 'TRX-20260203121548412553-6', '2026-02-03 12:15:48', 207000.00, 5000.00, 212000.00, 'midtrans', 'paid', 'selesai', 'delivery', 'jepara', NULL, '2026-02-03 05:15:48', '2026-02-03 05:22:45'),
(28, 2, 'POS-20260203123213529744-2', '2026-02-03 12:32:13', 298000.00, 0.00, 298000.00, 'cash', 'paid', 'selesai', 'pickup', 'Transaksi Offline di Toko', NULL, '2026-02-03 05:32:13', '2026-02-04 02:25:37'),
(30, 3, 'TRX-20260203124143672557-3', '2026-02-03 12:41:43', 120000.00, 5000.00, 125000.00, 'midtrans', 'paid', 'menunggu', 'delivery', 'Jl. Pelanggan No. 789, Jakarta', NULL, '2026-02-03 05:41:43', '2026-02-03 05:42:26'),
(31, 3, 'TRX-20260203125554818631-3', '2026-02-03 12:55:54', 120000.00, 5000.00, 125000.00, 'midtrans', 'paid', 'menunggu', 'delivery', 'Jl. Pelanggan No. 789, Jakarta', NULL, '2026-02-03 05:55:54', '2026-02-03 05:56:55'),
(32, 3, 'TRX-20260203125703367007-3', '2026-02-03 12:57:03', 75000.00, 5000.00, 80000.00, 'midtrans', 'pending', 'menunggu', 'delivery', 'Jl. Pelanggan No. 789, Jakarta', NULL, '2026-02-03 05:57:03', '2026-02-03 05:57:03'),
(33, 3, 'TRX-20260203125816913476-3', '2026-02-03 12:58:16', 12000.00, 5000.00, 17000.00, 'midtrans', 'paid', 'menunggu', 'delivery', 'Jl. Pelanggan No. 789, Jakarta', NULL, '2026-02-03 05:58:16', '2026-02-03 06:00:01'),
(34, 7, 'TRX-20260203130257789591-7', '2026-02-03 13:02:57', 101500.00, 5000.00, 106500.00, 'midtrans', 'paid', 'selesai', 'delivery', 'kost putra amanah', NULL, '2026-02-03 06:02:57', '2026-02-03 06:05:49'),
(35, 2, 'POS-20260203131502263479-2', '2026-02-03 13:15:02', 8000.00, 0.00, 8000.00, 'cash', 'paid', 'selesai', 'pickup', 'Transaksi Offline di Toko', NULL, '2026-02-03 06:15:02', '2026-02-04 02:25:37'),
(36, 3, 'TRX-20260204092644588345-3', '2026-02-04 09:26:44', 120000.00, 0.00, 120000.00, 'cash', 'paid', 'dikemas', 'pickup', 'Ambil di Toko', NULL, '2026-02-04 02:26:44', '2026-02-04 02:27:07'),
(37, 3, 'TRX-20260204094753259182-3', '2026-02-04 09:47:53', 120000.00, 0.00, 120000.00, 'midtrans', 'paid', 'menunggu', 'pickup', 'Ambil di Toko', NULL, '2026-02-04 02:47:53', '2026-02-04 02:47:53'),
(38, 3, 'TRX-20260204095817019339-3', '2026-02-04 09:58:17', 75000.00, 0.00, 75000.00, 'cash', 'paid', 'dikemas', 'pickup', 'Ambil di Toko', NULL, '2026-02-04 02:58:17', '2026-02-04 03:02:03'),
(39, 3, 'TRX-20260204100233632051-3', '2026-02-04 10:02:33', 75000.00, 0.00, 75000.00, 'cash', 'paid', 'dikemas', 'pickup', 'Ambil di Toko', NULL, '2026-02-04 03:02:33', '2026-02-04 03:02:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaction_details`
--

CREATE TABLE `transaction_details` (
  `id` bigint(20) NOT NULL,
  `transaction_id` bigint(20) NOT NULL,
  `product_id` bigint(20) NOT NULL,
  `qty` int(11) DEFAULT 1,
  `harga_satuan` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `transaction_details`
--

INSERT INTO `transaction_details` (`id`, `transaction_id`, `product_id`, `qty`, `harga_satuan`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 1, 65000.00, 65000.00, '2025-10-26 19:22:45', '2025-10-26 19:22:45'),
(2, 2, 2, 1, 3000.00, 3000.00, '2025-10-26 19:22:45', '2025-10-26 19:22:45'),
(3, 2, 3, 1, 35000.00, 35000.00, '2025-10-26 19:22:45', '2025-10-26 19:22:45'),
(4, 3, 15, 3, 5000.00, 15000.00, '2025-10-26 19:30:48', '2025-10-26 19:30:48'),
(5, 4, 15, 3, 5000.00, 15000.00, '2025-10-26 19:31:33', '2025-10-26 19:31:33'),
(6, 4, 3, 2, 35000.00, 70000.00, '2025-10-26 19:31:34', '2025-10-26 19:31:34'),
(7, 5, 1, 1, 65000.00, 65000.00, '2025-10-26 20:21:29', '2025-10-26 20:21:29'),
(8, 5, 2, 5, 3000.00, 15000.00, '2025-10-26 20:21:29', '2025-10-26 20:21:29'),
(9, 5, 4, 5, 15000.00, 75000.00, '2025-10-26 20:21:29', '2025-10-26 20:21:29'),
(10, 6, 1, 1, 65000.00, 65000.00, '2025-10-26 20:53:43', '2025-10-26 20:53:43'),
(11, 6, 3, 1, 35000.00, 35000.00, '2025-10-26 20:53:43', '2025-10-26 20:53:43'),
(12, 6, 2, 5, 3000.00, 15000.00, '2025-10-26 20:53:43', '2025-10-26 20:53:43'),
(15, 9, 1, 1, 65000.00, 65000.00, '2025-10-26 21:17:06', '2025-10-26 21:17:06'),
(16, 10, 1, 1, 65000.00, 65000.00, '2025-10-26 21:20:10', '2025-10-26 21:20:10'),
(17, 11, 1, 1, 65000.00, 65000.00, '2025-10-26 21:22:35', '2025-10-26 21:22:35'),
(18, 12, 1, 1, 65000.00, 65000.00, '2025-10-26 21:29:58', '2025-10-26 21:29:58'),
(19, 13, 1, 1, 65000.00, 65000.00, '2025-10-26 21:32:18', '2025-10-26 21:32:18'),
(20, 14, 1, 1, 65000.00, 65000.00, '2025-10-26 21:38:48', '2025-10-26 21:38:48'),
(21, 15, 1, 1, 65000.00, 65000.00, '2025-10-26 21:50:40', '2025-10-26 21:50:40'),
(22, 16, 2, 1, 3000.00, 3000.00, '2025-10-26 21:51:25', '2025-10-26 21:51:25'),
(23, 17, 2, 1, 3000.00, 3000.00, '2025-10-26 21:53:46', '2025-10-26 21:53:46'),
(26, 19, 15, 10, 5000.00, 50000.00, '2025-10-26 22:05:19', '2025-10-26 22:05:19'),
(27, 20, 13, 10, 3500.00, 35000.00, '2025-10-26 22:05:50', '2025-10-26 22:05:50'),
(28, 20, 2, 10, 3000.00, 30000.00, '2025-10-26 22:05:50', '2025-10-26 22:05:50'),
(29, 21, 9, 1, 45000.00, 45000.00, '2025-10-26 22:06:43', '2025-10-26 22:06:43'),
(30, 21, 6, 1, 25000.00, 25000.00, '2025-10-26 22:06:43', '2025-10-26 22:06:43'),
(31, 22, 6, 1, 25000.00, 25000.00, '2025-10-26 22:07:04', '2025-10-26 22:07:04'),
(32, 22, 13, 1, 3500.00, 3500.00, '2025-10-26 22:07:04', '2025-10-26 22:07:04'),
(33, 23, 1, 4, 65000.00, 260000.00, '2025-10-26 22:10:59', '2025-10-26 22:10:59'),
(34, 23, 2, 1, 3000.00, 3000.00, '2025-10-26 22:10:59', '2025-10-26 22:10:59'),
(35, 24, 1, 1, 65000.00, 65000.00, '2026-01-22 08:03:01', '2026-01-22 08:03:01'),
(36, 25, 1, 1, 65000.00, 65000.00, '2026-01-22 08:05:16', '2026-01-22 08:05:16'),
(37, 26, 15, 10, 5000.00, 50000.00, '2026-01-22 08:11:56', '2026-01-22 08:11:56'),
(38, 27, 16, 1, 120000.00, 120000.00, '2026-02-03 05:15:48', '2026-02-03 05:15:48'),
(39, 27, 17, 1, 75000.00, 75000.00, '2026-02-03 05:15:48', '2026-02-03 05:15:48'),
(40, 27, 18, 1, 12000.00, 12000.00, '2026-02-03 05:15:48', '2026-02-03 05:15:48'),
(41, 28, 38, 10, 18000.00, 180000.00, '2026-02-03 05:32:13', '2026-02-03 05:32:13'),
(42, 28, 15, 2, 5000.00, 10000.00, '2026-02-03 05:32:13', '2026-02-03 05:32:13'),
(43, 28, 9, 2, 45000.00, 90000.00, '2026-02-03 05:32:13', '2026-02-03 05:32:13'),
(44, 28, 41, 3, 6000.00, 18000.00, '2026-02-03 05:32:13', '2026-02-03 05:32:13'),
(46, 30, 16, 1, 120000.00, 120000.00, '2026-02-03 05:41:43', '2026-02-03 05:41:43'),
(47, 31, 16, 1, 120000.00, 120000.00, '2026-02-03 05:55:54', '2026-02-03 05:55:54'),
(48, 32, 17, 1, 75000.00, 75000.00, '2026-02-03 05:57:03', '2026-02-03 05:57:03'),
(49, 33, 18, 1, 12000.00, 12000.00, '2026-02-03 05:58:16', '2026-02-03 05:58:16'),
(50, 34, 54, 1, 5000.00, 5000.00, '2026-02-03 06:02:57', '2026-02-03 06:02:57'),
(51, 34, 1, 1, 65000.00, 65000.00, '2026-02-03 06:02:57', '2026-02-03 06:02:57'),
(52, 34, 8, 1, 28000.00, 28000.00, '2026-02-03 06:02:57', '2026-02-03 06:02:57'),
(53, 34, 13, 1, 3500.00, 3500.00, '2026-02-03 06:02:57', '2026-02-03 06:02:57'),
(54, 35, 11, 1, 8000.00, 8000.00, '2026-02-03 06:15:02', '2026-02-03 06:15:02'),
(55, 36, 16, 1, 120000.00, 120000.00, '2026-02-04 02:26:44', '2026-02-04 02:26:44'),
(56, 37, 16, 1, 120000.00, 120000.00, '2026-02-04 02:47:53', '2026-02-04 02:47:53'),
(57, 38, 17, 1, 75000.00, 75000.00, '2026-02-04 02:58:17', '2026-02-04 02:58:17'),
(58, 39, 17, 1, 75000.00, 75000.00, '2026-02-04 03:02:33', '2026-02-04 03:02:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','kasir','pelanggan') DEFAULT 'pelanggan',
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `users`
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
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_po` (`no_po`),
  ADD KEY `idx_supplier` (`supplier_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_tanggal` (`tanggal_po`);

--
-- Indeks untuk tabel `purchase_items`
--
ALTER TABLE `purchase_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_purchase` (`purchase_id`),
  ADD KEY `idx_product` (`product_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `stok_barang`
--
ALTER TABLE `stok_barang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indeks untuk tabel `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_nama` (`nama_supplier`(191));

--
-- Indeks untuk tabel `supplier_products`
--
ALTER TABLE `supplier_products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_supplier_product` (`supplier_id`,`product_id`),
  ADD KEY `idx_supplier` (`supplier_id`),
  ADD KEY `idx_product` (`product_id`);

--
-- Indeks untuk tabel `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_transaksi` (`kode_transaksi`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `transaction_details`
--
ALTER TABLE `transaction_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_id` (`transaction_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT untuk tabel `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `purchase_items`
--
ALTER TABLE `purchase_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `stok_barang`
--
ALTER TABLE `stok_barang`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT untuk tabel `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `supplier_products`
--
ALTER TABLE `supplier_products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT untuk tabel `transaction_details`
--
ALTER TABLE `transaction_details`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD CONSTRAINT `product_reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `stok_barang`
--
ALTER TABLE `stok_barang`
  ADD CONSTRAINT `stok_barang_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
