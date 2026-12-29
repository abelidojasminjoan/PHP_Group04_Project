-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 29, 2026 at 12:10 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `purevia_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `account_lockout_logs`
--

CREATE TABLE `account_lockout_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `source_attempt_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name_snapshot` varchar(210) NOT NULL,
  `email_snapshot` varchar(255) NOT NULL,
  `failed_attempts` smallint(5) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `browser` varchar(255) NOT NULL,
  `locked_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `module` varchar(100) NOT NULL,
  `record_id` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `browser` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `record_id`, `description`, `ip_address`, `browser`, `created_at`) VALUES
(1, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 12:23:44'),
(2, 1, 'CREATE', 'Users', '2', 'Created pending staff account for jasminabelido475@gmail.com', '::1', 'Chrome 156 · Windows', '2026-10-30 12:27:56'),
(3, 1, 'LOGOUT', 'Auth', '1', 'Signed out from the admin session', '::1', 'Chrome 156 · Windows', '2026-10-30 12:29:48'),
(4, 2, 'LOGIN', 'Auth', '2', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 12:32:39'),
(5, 2, 'LOGOUT', 'Auth', '2', 'Signed out from the staff session', '::1', 'Chrome 156 · Windows', '2026-10-30 12:32:45'),
(6, 2, 'LOGIN', 'Auth', '2', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 12:33:10'),
(7, 2, 'LOGOUT', 'Auth', '2', 'Signed out from the staff session', '::1', 'Chrome 156 · Windows', '2026-10-30 12:38:46'),
(8, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 12:48:56'),
(9, 1, 'LOGOUT', 'Auth', '1', 'Signed out from the admin session', '::1', 'Chrome 156 · Windows', '2026-10-30 13:01:54'),
(10, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 13:02:30'),
(11, 1, 'LOGOUT', 'Auth', '1', 'Signed out from the admin session', '::1', 'Chrome 156 · Windows', '2026-10-30 13:30:32'),
(12, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 14:26:52'),
(13, 1, 'CREATE', 'Categories', '1', 'Added category \"Cleansers\".', '::1', NULL, '2026-10-30 14:29:14'),
(14, 1, 'CREATE', 'Categories', '2', 'Added category \"Toners\".', '::1', NULL, '2026-10-30 14:29:21'),
(15, 1, 'CREATE', 'Categories', '3', 'Added category \"Serums\".', '::1', NULL, '2026-10-30 14:29:26'),
(16, 1, 'CREATE', 'Categories', '4', 'Added category \"Moisturizers\".', '::1', NULL, '2026-10-30 14:29:33'),
(17, 1, 'CREATE', 'Categories', '5', 'Added category \"Sunscreen\".', '::1', NULL, '2026-10-30 14:29:40'),
(18, 1, 'CREATE', 'Ingredients', '1', 'Added ingredient \"Niacinamide\".', '::1', NULL, '2026-10-30 14:30:01'),
(19, 1, 'CREATE', 'Ingredients', '2', 'Added ingredient \"Hyaluronic Acid\".', '::1', NULL, '2026-10-30 14:30:12'),
(20, 1, 'CREATE', 'Ingredients', '3', 'Added ingredient \"Retinol\".', '::1', NULL, '2026-10-30 14:30:21'),
(21, 1, 'CREATE', 'Ingredients', '4', 'Added ingredient \"Vitamin C\".', '::1', NULL, '2026-10-30 14:30:30'),
(22, 1, 'CREATE', 'Ingredients', '5', 'Added ingredient \"Salicylic Acid\".', '::1', NULL, '2026-10-30 14:30:39'),
(23, 1, 'CREATE', 'Ingredients', '6', 'Added ingredient \"Glycolic Acid\".', '::1', NULL, '2026-10-30 14:30:48'),
(24, 1, 'CREATE', 'Ingredients', '7', 'Added ingredient \"Ceramides\".', '::1', NULL, '2026-10-30 14:30:56'),
(25, 1, 'CREATE', 'Ingredients', '8', 'Added ingredient \"Centella Asiatica\".', '::1', NULL, '2026-10-30 14:31:04'),
(26, 1, 'CREATE', 'Ingredients', '9', 'Added ingredient \"Peptides\".', '::1', NULL, '2026-10-30 14:31:15'),
(27, 1, 'CREATE', 'Skin Concerns', '1', 'Added concern \"Acne\".', '::1', NULL, '2026-10-30 14:31:26'),
(28, 1, 'CREATE', 'Skin Concerns', '2', 'Added concern \"Aging\".', '::1', NULL, '2026-10-30 14:31:31'),
(29, 1, 'CREATE', 'Skin Concerns', '3', 'Added concern \"Brightening\".', '::1', NULL, '2026-10-30 14:31:37'),
(30, 1, 'CREATE', 'Skin Concerns', '4', 'Added concern \"Dark Spots\".', '::1', NULL, '2026-10-30 14:31:43'),
(31, 1, 'CREATE', 'Skin Concerns', '5', 'Added concern \"Dryness\".', '::1', NULL, '2026-10-30 14:31:50'),
(32, 1, 'CREATE', 'Skin Concerns', '6', 'Added concern \"Enlarged Pores\".', '::1', NULL, '2026-10-30 14:31:55'),
(33, 1, 'CREATE', 'Skin Concerns', '7', 'Added concern \"Hyperpigmentation\".', '::1', NULL, '2026-10-30 14:32:01'),
(34, 1, 'CREATE', 'Skin Concerns', '8', 'Added concern \"Redness\".', '::1', NULL, '2026-10-30 14:32:07'),
(35, 1, 'CREATE', 'Skin Types', '1', 'Create Skin Types record.', '::1', NULL, '2026-10-30 14:32:33'),
(36, 1, 'CREATE', 'Skin Types', '2', 'Create Skin Types record.', '::1', NULL, '2026-10-30 14:32:38'),
(37, 1, 'CREATE', 'Skin Types', '3', 'Create Skin Types record.', '::1', NULL, '2026-10-30 14:32:44'),
(38, 1, 'CREATE', 'Skin Types', '4', 'Create Skin Types record.', '::1', NULL, '2026-10-30 14:32:51'),
(39, 1, 'CREATE', 'Skin Types', '5', 'Create Skin Types record.', '::1', NULL, '2026-10-30 14:32:59'),
(40, 1, 'CREATE', 'Suitability Tags', '1', 'Create Suitability Tags record.', '::1', NULL, '2026-10-30 14:33:12'),
(41, 1, 'CREATE', 'Suitability Tags', '2', 'Create Suitability Tags record.', '::1', NULL, '2026-10-30 14:33:20'),
(42, 1, 'CREATE', 'Suitability Tags', '3', 'Create Suitability Tags record.', '::1', NULL, '2026-10-30 14:33:30'),
(43, 1, 'CREATE', 'Suitability Tags', '4', 'Create Suitability Tags record.', '::1', NULL, '2026-10-30 14:33:35'),
(44, 1, 'CREATE', 'Suitability Tags', '5', 'Create Suitability Tags record.', '::1', NULL, '2026-10-30 14:33:41'),
(45, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 14:34:42'),
(46, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 15:26:10'),
(47, 1, 'CREATE', 'Products', '1', 'Created product \"PureVia Aloe Vera Soothe Moisturizer\" (PRD-000001).', '::1', NULL, '2026-10-30 15:38:02'),
(48, 1, 'LOGOUT', 'Auth', '1', 'Signed out from the admin session', '::1', 'Chrome 156 · Windows', '2026-10-30 15:39:36'),
(49, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 16:13:13'),
(50, 1, 'LOGOUT', 'Auth', '1', 'Signed out from the admin session', '::1', 'Chrome 156 · Windows', '2026-10-30 16:16:11'),
(51, 2, 'LOGIN', 'Auth', '2', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 16:16:53'),
(52, 2, 'LOGOUT', 'Auth', '2', 'Signed out from the staff session', '::1', 'Chrome 156 · Windows', '2026-10-30 16:17:26'),
(53, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 16:17:55'),
(54, 1, 'LOGOUT', 'Auth', '1', 'Signed out from the admin session', '::1', 'Chrome 156 · Windows', '2026-10-30 16:19:05'),
(55, 2, 'LOGIN', 'Auth', '2', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 16:19:25'),
(56, 2, 'LOGOUT', 'Auth', '2', 'Signed out from the staff session', '::1', 'Chrome 156 · Windows', '2026-10-30 16:20:08'),
(57, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 16:20:25'),
(58, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 17:00:56'),
(59, 1, 'LOGOUT', 'Auth', '1', 'Signed out from the admin session', '::1', 'Chrome 156 · Windows', '2026-10-30 17:16:35'),
(60, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 17:18:15'),
(61, 1, 'LOGOUT', 'Auth', '1', 'Signed out from the admin session', '::1', 'Chrome 156 · Windows', '2026-10-30 17:22:19'),
(62, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 17:22:29'),
(63, 1, 'LOGOUT', 'Auth', '1', 'Signed out from the admin session', '::1', 'Chrome 156 · Windows', '2026-10-30 17:30:25'),
(64, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 17:33:35'),
(65, 1, 'LOGOUT', 'Auth', '1', 'Signed out from the admin session', '::1', 'Chrome 156 · Windows', '2026-10-30 17:51:04'),
(66, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 18:14:10'),
(67, 1, 'LOGOUT', 'Auth', '1', 'Signed out from the admin session', '::1', 'Chrome 156 · Windows', '2026-10-30 18:34:55'),
(68, 3, 'LOGIN', 'Auth', '3', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 18:36:26'),
(69, 3, 'LOGOUT', 'Auth', '3', 'Signed out from the customer session', '::1', 'Chrome 156 · Windows', '2026-10-30 18:39:56'),
(70, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 18:46:07'),
(71, 1, 'CREATE', 'Products', '2', 'Created product \"PureVia Chamomile Comfort Serum\" (PRD-000002).', '::1', NULL, '2026-10-30 18:52:06'),
(72, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Edge 156 · Windows', '2026-10-30 19:48:02'),
(73, 1, 'LOGOUT', 'Auth', '1', 'Signed out from the admin session', '::1', 'Edge 156 · Windows', '2026-10-30 19:53:32'),
(74, 3, 'LOGIN', 'Auth', '3', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 20:02:03'),
(75, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 20:12:23'),
(76, 1, 'LOGOUT', 'Auth', '1', 'Signed out from the admin session', '::1', 'Chrome 156 · Windows', '2026-10-30 21:19:03'),
(77, 3, 'LOGIN', 'Auth', '3', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 21:19:35'),
(78, 3, 'LOGOUT', 'Auth', '3', 'Signed out from the customer session', '::1', 'Chrome 156 · Windows', '2026-10-30 21:24:54'),
(79, 3, 'LOGIN', 'Auth', '3', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-30 23:11:13'),
(80, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-31 01:24:11'),
(81, 1, 'LOGOUT', 'Auth', '1', 'Signed out from the admin session', '::1', 'Chrome 156 · Windows', '2026-10-31 01:25:05'),
(82, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-31 02:59:25'),
(83, 1, 'LOGOUT', 'Auth', '1', 'Signed out from the admin session', '::1', 'Chrome 156 · Windows', '2026-10-31 02:59:29'),
(84, 3, 'LOGIN', 'Auth', '3', 'Successful login', '::1', 'Chrome 156 · Windows', '2026-10-31 02:59:42'),
(85, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Chrome 159 · Windows', '2026-12-13 11:08:55'),
(86, 1, 'CREATE', 'Users', '4', 'Created pending rider account for th3sis2026@gmail.com', '::1', 'Chrome 159 · Windows', '2026-12-13 11:11:07'),
(87, 4, 'LOGIN', 'Auth', '4', 'Successful login', '::1', 'Chrome 159 · Windows', '2026-12-13 11:13:16'),
(88, 4, 'LOGOUT', 'Auth', '4', 'Signed out from the customer session', '::1', 'Chrome 159 · Windows', '2026-12-13 11:14:50'),
(89, NULL, 'IMPORT', 'catalog', NULL, 'CLI import: 34 active concept catalog products; generated ingredients, illustrative skin tags, suggested PHP prices, and random starting stock. Existing products preserved.', NULL, NULL, '2026-12-13 11:51:32'),
(90, NULL, 'UPDATE', 'catalog', NULL, 'Updated 24 matching product galleries: product, model, lineup; linked 144 photos and added 67 pictured sizes with suggested prices and random starting inventory. Existing variant IDs, prices, and quantities preserved.', NULL, NULL, '2026-12-13 12:16:32'),
(99, NULL, 'UPDATE', 'catalog', NULL, 'Added generated model, size-lineup, and size photos for six cleansers and six masks. Created 36 size variants with suggested prices and random starting stock; existing variant IDs, prices and quantities preserved.', NULL, NULL, '2026-12-13 14:17:36'),
(100, NULL, 'UPDATE', 'catalog', NULL, 'Updated 36 product descriptions, benefits, usage directions and target concerns; expanded concern descriptions for customer and admin views.', NULL, NULL, '2026-12-13 15:19:20'),
(101, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Chrome 159 · Windows', '2026-12-27 10:10:53'),
(102, 1, 'LOGOUT', 'Auth', '1', 'Signed out from the admin session', '::1', 'Chrome 159 · Windows', '2026-12-27 10:11:37'),
(103, 1, 'LOGIN', 'Auth', '1', 'Successful login', '::1', 'Chrome 159 · Windows', '2026-12-28 17:25:52'),
(104, 1, 'LOGOUT', 'Auth', '1', 'Signed out from the admin session', '::1', 'Chrome 159 · Windows', '2026-12-28 19:19:53');

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `created_at`) VALUES
(1, 3, '2026-10-30 20:02:07');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `cart_id` int(10) UNSIGNED NOT NULL,
  `product_variant_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `cart_id`, `product_variant_id`, `quantity`) VALUES
(2, 1, 5, 1);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Cleansers', 'Facial cleansers and micellar waters', 'active', '2026-10-30 14:29:14', '2026-10-30 14:29:14'),
(2, 'Toners', 'Balancing and hydrating toners', 'active', '2026-10-30 14:29:20', '2026-10-30 14:29:20'),
(3, 'Serums', 'Targeted treatment serums', 'active', '2026-10-30 14:29:26', '2026-10-30 14:29:26'),
(4, 'Moisturizers', 'Day and night creams', 'active', '2026-10-30 14:29:33', '2026-10-30 14:29:33'),
(5, 'Sunscreen', 'SPF protection products', 'active', '2026-10-30 14:29:40', '2026-10-30 14:29:40'),
(6, 'Masks', 'Wash-off, clay, and gel skincare masks.', 'active', '2026-12-13 11:51:32', '2026-12-13 11:51:32');

-- --------------------------------------------------------

--
-- Table structure for table `email_verification_tokens`
--

CREATE TABLE `email_verification_tokens` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `token_hash` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `email_verification_tokens`
--

INSERT INTO `email_verification_tokens` (`id`, `user_id`, `token_hash`, `expires_at`, `used_at`, `created_at`) VALUES
(1, 1, '3547a93e6eeb1cc163a7c5dde10983e50b2d0235d217feb5a68039616cb0e5b6', '2026-10-30 20:47:39', '2026-10-30 20:17:57', '2026-10-30 12:17:39'),
(2, 2, '7bbb4c313215229db943e6aafc0ce13dea3f48faf7203ff92ff6d102bc79df80', '2026-10-30 21:02:06', '2026-10-30 20:32:19', '2026-10-30 12:32:06'),
(3, 3, 'eaad3491c1aada7a960af385b5790c4b1304e03adb1f885e4275785e917ade90', '2026-10-31 03:06:07', '2026-10-31 02:36:20', '2026-10-30 18:36:07'),
(4, 4, '9f35db6b7f35b0a341d7952c357e3e221eed549dca339cec973e77bade52508a', '2026-12-13 19:42:12', '2026-12-13 19:12:24', '2026-12-13 11:12:12');

-- --------------------------------------------------------

--
-- Table structure for table `ingredients`
--

CREATE TABLE `ingredients` (
  `id` int(10) UNSIGNED NOT NULL,
  `ingredient_name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `common_in` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ingredients`
--

INSERT INTO `ingredients` (`id`, `ingredient_name`, `description`, `common_in`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Niacinamide', 'A form of vitamin B3 used in cosmetic skin-conditioning products.', 'Toners, Serums, Moisturizers, Sunscreen, Cleansers, Masks', 'active', '2026-10-30 14:30:01', '2026-12-13 14:48:58'),
(2, 'Hyaluronic Acid', 'Binds water and helps give a cosmetic product a hydrated, cushioned feel.', 'Toners, Serums, Moisturizers, Sunscreen, Cleansers, Masks', 'active', '2026-10-30 14:30:12', '2026-12-13 14:48:58'),
(3, 'Retinol', 'Vitamin A derivative for anti-aging', 'Serums, Night Creams', 'active', '2026-10-30 14:30:21', '2026-10-30 14:30:21'),
(4, 'Vitamin C', 'A general name for vitamin C ingredients used in cosmetic antioxidant and tone-focused products; the exact derivative matters.', 'Toners', 'active', '2026-10-30 14:30:29', '2026-12-13 14:48:58'),
(5, 'Salicylic Acid', 'A BHA used in cosmetic exfoliating products; suitability depends on concentration and the finished formula.', 'Toners', 'active', '2026-10-30 14:30:39', '2026-12-13 14:48:58'),
(6, 'Glycolic Acid', 'AHA that resurfaces skin texture', 'Toners, Exfoliants', 'active', '2026-10-30 14:30:48', '2026-10-30 14:30:48'),
(7, 'Ceramides', 'A family of lipids used in barrier-focused cosmetic moisturizers.', 'Toners, Moisturizers', 'active', '2026-10-30 14:30:56', '2026-12-13 14:48:58'),
(8, 'Centella Asiatica', 'A centella-derived cosmetic ingredient used in skin-conditioning blends.', 'Toners, Moisturizers', 'active', '2026-10-30 14:31:04', '2026-12-13 14:48:58'),
(9, 'Peptides', 'Amino acid chains that signal collagen production', 'Serums, Eye Creams', 'active', '2026-10-30 14:31:15', '2026-10-30 14:31:15'),
(10, 'Water', 'Provides a liquid base that dissolves or disperses other cosmetic ingredients.', 'Toners, Serums, Moisturizers, Sunscreen, Cleansers, Masks', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(11, 'Glycerin', 'Helps a cosmetic formula retain water and supports a hydrated skin feel.', 'Toners, Serums, Moisturizers, Sunscreen, Cleansers, Masks', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(12, 'Panthenol', 'A provitamin B5 ingredient used to support moisture retention and skin feel.', 'Toners, Serums, Moisturizers, Sunscreen, Cleansers, Masks', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(13, 'Disodium EDTA', 'Binds certain metal ions to help support cosmetic formula stability.', 'Toners, Cleansers', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(14, 'Phenoxyethanol', 'Used as part of a properly tested cosmetic preservation system.', 'Toners, Serums, Moisturizers, Sunscreen, Cleansers, Masks', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(15, 'Ethylhexylglycerin', 'Used in cosmetic formulas for skin feel and to support a suitable preservation system.', 'Toners, Serums, Moisturizers, Sunscreen, Cleansers, Masks', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(16, 'Aloe Vera Extract', 'An aloe-derived cosmetic ingredient used in moisture-focused skin-conditioning blends.', 'Toners, Moisturizers', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(17, 'Allantoin', 'Used in cosmetics to support a soft, comfortable skin feel.', 'Toners, Serums, Moisturizers, Sunscreen, Cleansers, Masks', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(18, 'Green Tea Extract', 'A tea-derived extract used in cosmetic antioxidant and skin-conditioning blends.', 'Toners, Serums, Moisturizers, Sunscreen, Cleansers, Masks', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(19, 'Rice Extract', 'A rice-derived extract used in cosmetic skin-conditioning and texture-focused products.', 'Toners, Serums, Sunscreen, Cleansers, Masks', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(20, 'Carbomer', 'Adjusts the thickness and gel texture of a cosmetic formula.', 'Serums, Masks', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(21, 'Cucumber Extract', 'A cucumber-derived cosmetic ingredient used in moisture-focused botanical blends.', 'Serums', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(22, 'Peach Extract', 'A peach-derived extract used in cosmetic botanical blends.', 'Serums', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(23, 'Pomegranate Extract', 'A pomegranate-derived cosmetic extract used in botanical skin-conditioning blends.', 'Serums, Sunscreen, Cleansers, Masks', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(24, 'Tocopherol', 'A form of vitamin E used to help protect the oily phase of cosmetic formulas from oxidation.', 'Serums, Moisturizers, Sunscreen', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(25, 'Caprylic/Capric Triglyceride', 'Helps soften skin feel and spread the oily portion of a cosmetic product.', 'Moisturizers, Sunscreen', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(26, 'Cetearyl Alcohol', 'A fatty alcohol used to give creams body and a soft texture; different from ethanol.', 'Moisturizers, Cleansers', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(27, 'Glyceryl Stearate', 'Helps oil and water components stay mixed and contributes a creamy texture.', 'Moisturizers, Cleansers', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(28, 'Honey', 'Used in cosmetic formulas for water-binding and skin-conditioning properties.', 'Moisturizers', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(29, 'Squalane', 'Adds slip and softness to a cosmetic formula.', 'Moisturizers', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(30, 'Lavender Extract', 'A lavender-derived cosmetic ingredient that may contribute scent; it is not automatically suitable for reactive skin.', 'Moisturizers', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(31, 'Rose Water', 'A rose-derived water used as a cosmetic liquid base and aromatic skin-conditioning ingredient.', 'Moisturizers', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(32, 'Zinc Oxide', 'A UV-filter ingredient used in tested sunscreen formulations. Its presence alone does not establish SPF.', 'Sunscreen', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(33, 'Titanium Dioxide', 'Used as a pigment and in tested UV-filter formulations. A finished product requires its own SPF testing.', 'Sunscreen', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(34, 'Chamomile Extract', 'A chamomile-derived cosmetic extract used for skin-conditioning purposes; plant extracts are not automatically allergy-free.', 'Serums, Sunscreen, Cleansers, Masks', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(35, 'Watermelon Extract', 'A watermelon-derived extract used in cosmetic skin-conditioning blends.', 'Sunscreen, Cleansers, Masks', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(36, 'Yuzu Extract', 'A citrus-derived cosmetic extract used in botanical blends; it is not equivalent to a verified vitamin C concentration.', 'Sunscreen, Cleansers, Masks', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(37, 'Coco-Glucoside', 'Helps mix oily residues with water so they can be rinsed away.', 'Cleansers', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(38, 'Cocamidopropyl Betaine', 'Used in rinse-off cleansers to contribute cleansing and foam.', 'Cleansers', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(39, 'Sodium Cocoyl Glutamate', 'An amino-acid-derived surfactant used in rinse-off cosmetic cleansers.', 'Cleansers', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(40, 'Citric Acid', 'Used to adjust the acidity of a finished cosmetic formula.', 'Cleansers', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(41, 'Kaolin', 'A clay used in wash-off cosmetic masks for an absorbent texture.', 'Masks', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58'),
(42, 'Bentonite', 'A swelling clay used to thicken cosmetic masks and contribute absorbency.', 'Masks', 'active', '2026-12-13 11:51:32', '2026-12-13 14:48:58');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_adjustments`
--

CREATE TABLE `inventory_adjustments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `variant_id` int(10) UNSIGNED DEFAULT NULL,
  `product_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `adjustment_type` enum('add','remove') NOT NULL,
  `reason` varchar(40) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `stock_before` int(10) UNSIGNED NOT NULL,
  `stock_after` int(10) UNSIGNED NOT NULL,
  `threshold_before` int(10) UNSIGNED NOT NULL,
  `threshold_after` int(10) UNSIGNED NOT NULL,
  `notes` text NOT NULL,
  `request_key` char(64) NOT NULL,
  `request_fingerprint` char(64) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `browser` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `email_attempted` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `browser` varchar(100) DEFAULT NULL,
  `successful` tinyint(1) NOT NULL DEFAULT 0,
  `failure_reason` varchar(255) DEFAULT NULL,
  `attempted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_attempts`
--

INSERT INTO `login_attempts` (`id`, `user_id`, `email_attempted`, `ip_address`, `browser`, `successful`, `failure_reason`, `attempted_at`) VALUES
(1, 1, 'purevia10@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 12:23:44'),
(2, 2, 'jasminabelido475@gmail.com', '::1', 'Chrome', 0, 'Staff email verification required.', '2026-10-30 12:31:57'),
(3, 2, 'jasminabelido475@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 12:32:39'),
(4, 2, 'jasminabelido475@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 12:33:10'),
(5, 1, 'purevia10@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 12:48:56'),
(6, 1, 'purevia10@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 13:02:30'),
(7, 1, 'purevia10@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 14:26:52'),
(8, 1, 'purevia10@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 14:34:42'),
(9, 1, 'purevia10@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 15:26:10'),
(10, 1, 'purevia10@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 16:13:13'),
(11, 2, 'jasminabelido475@gmail.com', '::1', 'Chrome', 0, 'Invalid email or password.', '2026-10-30 16:16:19'),
(12, 2, 'jasminabelido475@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 16:16:53'),
(13, 1, 'purevia10@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 16:17:55'),
(14, 2, 'jasminabelido475@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 16:19:25'),
(15, 1, 'purevia10@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 16:20:25'),
(16, 1, 'purevia10@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 17:00:56'),
(17, 1, 'purevia10@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 17:18:15'),
(18, 1, 'purevia10@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 17:22:29'),
(19, 1, 'purevia10@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 17:33:35'),
(20, 1, 'purevia10@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 18:14:10'),
(21, 3, 'jasjoan16@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 18:36:26'),
(22, 1, 'purevia10@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 18:46:07'),
(23, 1, 'purevia10@gmail.com', '::1', 'Edge', 1, NULL, '2026-10-30 19:48:02'),
(24, 3, 'jasjoan16@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 20:02:03'),
(25, 1, 'purevia10@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 20:12:23'),
(26, 3, 'jasjoan16@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 21:19:35'),
(27, 3, 'jasjoan16@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-30 23:11:13'),
(28, 1, 'purevia10@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-31 01:24:11'),
(29, 1, 'purevia10@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-31 02:59:25'),
(30, 3, 'jasjoan16@gmail.com', '::1', 'Chrome', 1, NULL, '2026-10-31 02:59:42'),
(31, 1, 'purevia10@gmail.com', '::1', 'Chrome', 1, NULL, '2026-12-13 11:08:55'),
(32, 4, 'th3sis2026@gmail.com', '::1', 'Chrome', 0, 'Team account email verification required.', '2026-12-13 11:11:50'),
(33, 4, 'th3sis2026@gmail.com', '::1', 'Chrome', 1, NULL, '2026-12-13 11:13:16'),
(34, 1, 'purevia10@gmail.com', '::1', 'Chrome', 1, NULL, '2026-12-27 10:10:53'),
(36, NULL, 'purevia10@gmail.com', '::1', 'Chrome', 0, 'Invalid email or password.', '2026-12-28 14:33:57'),
(37, NULL, 'purevia10@gmail.com', '::1', 'Chrome', 0, 'Invalid email or password.', '2026-12-28 14:34:11'),
(38, 1, 'purevia10@gmail.com', '::1', 'Chrome', 1, NULL, '2026-12-28 17:25:52');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `address_line1` varchar(255) NOT NULL,
  `address_line2` varchar(255) DEFAULT NULL,
  `barangay` varchar(100) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `province` varchar(100) NOT NULL,
  `postal_code` varchar(20) NOT NULL,
  `country` varchar(100) NOT NULL DEFAULT 'Philippines',
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `shipping_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_status` enum('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `order_status` enum('pending','confirmed','preparing','shipping','delivered','completed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `cancellation_reason` varchar(100) DEFAULT NULL,
  `cancellation_details` text DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_deliveries`
--

CREATE TABLE `order_deliveries` (
  `order_id` int(10) UNSIGNED NOT NULL,
  `rider_id` int(10) UNSIGNED NOT NULL,
  `assigned_by` int(10) UNSIGNED NOT NULL,
  `status` enum('assigned','out_for_delivery','delivered','failed') NOT NULL DEFAULT 'assigned',
  `note` varchar(1000) NOT NULL DEFAULT '',
  `revision` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `assigned_at` datetime NOT NULL DEFAULT current_timestamp(),
  `started_at` datetime DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED DEFAULT NULL,
  `product_name` varchar(200) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_return_items`
--

CREATE TABLE `order_return_items` (
  `return_request_id` int(10) UNSIGNED NOT NULL,
  `order_item_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_return_requests`
--

CREATE TABLE `order_return_requests` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `reason` varchar(100) NOT NULL,
  `resolution` enum('refund','replacement') NOT NULL,
  `details` text NOT NULL,
  `status` enum('pending','approved','rejected','completed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `return_method` enum('courier','dropoff') NOT NULL DEFAULT 'courier',
  `evidence_json` text DEFAULT NULL,
  `internal_note` text DEFAULT NULL,
  `resolution_reference` varchar(200) DEFAULT NULL,
  `revision` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `restocked_at` datetime DEFAULT NULL,
  `reviewed_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `otp_codes`
--

CREATE TABLE `otp_codes` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `otp_hash` varchar(255) NOT NULL,
  `purpose` enum('login','email_verification','password_reset') NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `attempt_count` tinyint(3) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `otp_codes`
--

INSERT INTO `otp_codes` (`id`, `user_id`, `otp_hash`, `purpose`, `expires_at`, `used_at`, `created_at`, `attempt_count`) VALUES
(1, 1, '$2y$10$xtiZHn9miPDtcU4C0iClXuszSesrCIJ3FVLs8BW5HvQsmpu.Ysi02', 'email_verification', '2026-10-30 20:27:23', '2026-10-30 20:17:39', '2026-10-30 12:17:23', 0),
(2, 2, '$2y$10$AJLZbxECZ97oJKM0Dwm.Ru/JWEMDQeY8.KGnWiioy9d3.EcLa9YiK', 'email_verification', '2026-10-30 20:41:52', '2026-10-30 20:32:06', '2026-10-30 12:31:52', 0),
(3, 3, '$2y$10$fd8dBIP4m4T2Yj0S050FeuEGnwPymdzdYFtJlvol4e41E.QPQcX.y', 'email_verification', '2026-10-31 02:45:40', '2026-10-31 02:36:07', '2026-10-30 18:35:40', 0),
(4, 4, '$2y$10$4GdjwKhZXkLD9MMmJa7.yOXsRHa00fZkz00IGv/3FXXFc63/sCs7W', 'email_verification', '2026-12-13 19:21:45', '2026-12-13 19:12:12', '2026-12-13 11:11:45', 0);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_limits`
--

CREATE TABLE `password_reset_limits` (
  `key_hash` char(64) NOT NULL,
  `requests` smallint(5) UNSIGNED NOT NULL DEFAULT 1,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `token_hash` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `payment_method` enum('cod','online') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `transaction_reference` varchar(255) DEFAULT NULL,
  `gateway_reference` varchar(255) DEFAULT NULL,
  `verified_by` int(10) UNSIGNED DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `paypal_checkouts`
--

CREATE TABLE `paypal_checkouts` (
  `order_id` int(10) UNSIGNED NOT NULL,
  `request_key` char(40) NOT NULL,
  `environment` enum('sandbox','live') NOT NULL,
  `paypal_order_id` varchar(32) DEFAULT NULL,
  `approval_url` varchar(512) DEFAULT NULL,
  `capture_id` varchar(64) DEFAULT NULL,
  `items_snapshot` longtext NOT NULL,
  `state` enum('pending','paid','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `product_code` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `usage_instructions` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','out_of_stock') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `product_name`, `product_code`, `description`, `usage_instructions`, `price`, `stock_quantity`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 'PureVia Aloe Vera Soothe Moisturizer', 'PRD-000001', 'Aloe Vera Soothe is a lightweight moisturizer for skin that feels dry or tight. Its fresh, soft finish makes it easy to layer after serum and before daytime sunscreen.', 'Apply after cleansing and any toner or serum.\nSmooth a small amount over your face and neck, avoiding the eyes.\nGently massage until evenly distributed.\nUse morning and evening as needed. Follow with sunscreen in the morning.', 79.00, 110, 'uploads/products/purevia-gallery-1-50g.png', 'active', '2026-10-30 15:38:02', '2026-12-13 15:19:20'),
(2, 3, 'PureVia Chamomile Comfort Serum', 'PRD-000002', 'Chamomile Comfort is a facial serum for a soft, comfort-focused skincare routine. Use this lightweight step before moisturizer when your skin feels dry or looks flushed.', 'Apply after cleansing and toning.\nSmooth a small amount over your face and neck, avoiding the eyes and lips.\nGently pat until absorbed, then follow with moisturizer.\nFor a morning routine, finish with sunscreen.', 79.00, 97, 'uploads/products/purevia-gallery-2-30ml.png', 'active', '2026-10-30 18:52:06', '2026-12-13 15:19:20'),
(3, 2, 'PureVia Aloe Barrier Toner', 'PRD-000003', 'Aloe Barrier Toner adds a refreshing layer between cleansing and moisturizing. It fits a moisture-focused routine when skin feels tight after washing and needs a softer finish.', 'Cleanse your face and gently pat dry.\nApply a small amount with clean hands or a cotton pad, avoiding the eyes and lips.\nGently pat over the face without rubbing.\nFollow with serum and moisturizer. Use sunscreen during the day.', 229.00, 189, 'uploads/products/purevia-gallery-3-150ml.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(4, 2, 'PureVia BHA Pore Care Toner', 'PRD-000004', 'BHA Pore Care Toner is an exfoliating step for routines focused on clogged-looking pores, excess oil, and uneven texture. Use it after cleansing according to the product label, then follow with moisturizer.', 'Apply after cleansing to dry skin, avoiding the eyes, lips, broken skin, and irritated areas.\nUse only the amount and frequency directed on the product label; start with the lowest recommended frequency.\nFollow with moisturizer and avoid layering with other exfoliants in the same routine.\nUse sunscreen during the day. Stop use if persistent irritation develops.', 279.00, 316, 'uploads/products/purevia-gallery-4-150ml.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(5, 2, 'PureVia Brightening Toner', 'PRD-000005', 'Brightening Toner is a light post-cleanse step for dull-looking skin and an uneven-looking complexion. Layer it before serum and moisturizer as part of a consistent radiance-focused routine.', 'Cleanse your face and gently pat dry.\nApply a small amount with clean hands or a cotton pad, avoiding the eyes and lips.\nGently pat over the face without rubbing.\nFollow with serum and moisturizer. Use sunscreen during the day.', 249.00, 226, 'uploads/products/purevia-gallery-5-150ml.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(6, 2, 'PureVia Cica Calming Toner', 'PRD-000006', 'Cica Calming Toner brings a gentle-feeling, refreshing step to a comfort-focused routine. It is suited to skincare goals involving dry-feeling skin and the appearance of redness.', 'Cleanse your face and gently pat dry.\nApply a small amount with clean hands or a cotton pad, avoiding the eyes and lips.\nGently pat over the face without rubbing.\nFollow with serum and moisturizer. Use sunscreen during the day.', 249.00, 285, 'uploads/products/purevia-gallery-6-150ml.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(7, 2, 'PureVia Clarifying Toner', 'PRD-000007', 'Clarifying Toner is a light, fresh-feeling layer for a routine focused on surface oil and visible pores. Apply it after cleansing to prepare your skin for serum and moisturizer.', 'Cleanse your face and gently pat dry.\nApply a small amount with clean hands or a cotton pad, avoiding the eyes and lips.\nGently pat over the face without rubbing.\nFollow with serum and moisturizer. Use sunscreen during the day.', 229.00, 242, 'uploads/products/purevia-gallery-7-150ml.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(8, 2, 'PureVia Hydrating Toner', 'PRD-000008', 'Hydrating Toner is a lightweight step for skin that feels thirsty or tight after cleansing. Its fresh texture layers easily with serum and moisturizer for a comfortable daily routine.', 'Cleanse your face and gently pat dry.\nApply a small amount with clean hands or a cotton pad, avoiding the eyes and lips.\nGently pat over the face without rubbing.\nFollow with serum and moisturizer. Use sunscreen during the day.', 219.00, 271, 'uploads/products/purevia-gallery-8-150ml.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(9, 3, 'PureVia Cucumber Aqua Serum', 'PRD-000009', 'Cucumber Aqua is a fresh-feeling serum for skin that needs a lightweight moisture step. Layer it under moisturizer for a soft, comfortable finish without a heavy routine.', 'Apply after cleansing and toning.\nSmooth a small amount over your face and neck, avoiding the eyes and lips.\nGently pat until absorbed, then follow with moisturizer.\nFor a morning routine, finish with sunscreen.', 279.00, 283, 'uploads/products/purevia-gallery-9-30ml.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(10, 3, 'PureVia Green Tea Balance Serum', 'PRD-000010', 'Green Tea Balance is a lightweight serum for a routine focused on excess oil and the look of visible pores. It fits between toner and moisturizer when you prefer a fresh, light finish.', 'Apply after cleansing and toning.\nSmooth a small amount over your face and neck, avoiding the eyes and lips.\nGently pat until absorbed, then follow with moisturizer.\nFor a morning routine, finish with sunscreen.', 299.00, 162, 'uploads/products/purevia-gallery-10-30ml.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(11, 3, 'PureVia Peach Radiance Serum', 'PRD-000011', 'Peach Radiance is a lightweight serum for a routine focused on dullness and a fresher-looking complexion. Smooth it on before moisturizer to complete a simple glow-focused skincare ritual.', 'Apply after cleansing and toning.\nSmooth a small amount over your face and neck, avoiding the eyes and lips.\nGently pat until absorbed, then follow with moisturizer.\nFor a morning routine, finish with sunscreen.', 299.00, 242, 'uploads/products/purevia-gallery-11-30ml.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(12, 3, 'PureVia Pomegranate Renewal Serum', 'PRD-000012', 'Pomegranate Renewal is a facial serum for a routine focused on dry-feeling skin and the appearance of fine lines. Layer it beneath moisturizer for a soft, supple-looking finish.', 'Apply after cleansing and toning.\nSmooth a small amount over your face and neck, avoiding the eyes and lips.\nGently pat until absorbed, then follow with moisturizer.\nFor a morning routine, finish with sunscreen.', 329.00, 290, 'uploads/products/purevia-gallery-12-30ml.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(13, 3, 'PureVia Rice Glow Serum', 'PRD-000013', 'Rice Glow is a facial serum for a routine focused on dullness, dark spots, and an uneven-looking complexion. Use it consistently before moisturizer and pair your morning routine with sunscreen.', 'Apply after cleansing and toning.\nSmooth a small amount over your face and neck, avoiding the eyes and lips.\nGently pat until absorbed, then follow with moisturizer.\nFor a morning routine, finish with sunscreen.', 299.00, 250, 'uploads/products/purevia-gallery-13-30ml.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(14, 4, 'PureVia Centella Repair Moisturizer', 'PRD-000014', 'Centella Repair is a daily moisturizer for skin that feels dry or uncomfortable. Its comforting cream texture fits a simple routine focused on softness and the appearance of redness.', 'Apply after cleansing and any toner or serum.\nSmooth a small amount over your face and neck, avoiding the eyes.\nGently massage until evenly distributed.\nUse morning and evening as needed. Follow with sunscreen in the morning.', 299.00, 261, 'uploads/products/purevia-gallery-14-50g.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(15, 4, 'PureVia Honey Nourish Moisturizer', 'PRD-000015', 'Honey Nourish is a rich-feeling moisturizer for skin that needs extra comfort after cleansing. Smooth it on as your moisturizing step for a soft, cushioned finish.', 'Apply after cleansing and any toner or serum.\nSmooth a small amount over your face and neck, avoiding the eyes.\nGently massage until evenly distributed.\nUse morning and evening as needed. Follow with sunscreen in the morning.', 279.00, 287, 'uploads/products/purevia-gallery-15-50g.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(16, 4, 'PureVia Lavender Calm Moisturizer', 'PRD-000016', 'Lavender Calm is a lavender-inspired moisturizer for a relaxed daily skincare ritual. Its soft cream texture complements a routine focused on dry-feeling skin and a comfortable finish.', 'Apply after cleansing and any toner or serum.\nSmooth a small amount over your face and neck, avoiding the eyes.\nGently massage until evenly distributed.\nUse morning and evening as needed. Follow with sunscreen in the morning.', 269.00, 352, 'uploads/products/purevia-gallery-16-50g.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(17, 4, 'PureVia Matcha Clarify Moisturizer', 'PRD-000017', 'Matcha Clarify is a fresh-feeling moisturizer for a routine focused on surface oil and the look of visible pores. Use it after lighter skincare steps for a comfortable, balanced-feeling finish.', 'Apply after cleansing and any toner or serum.\nSmooth a small amount over your face and neck, avoiding the eyes.\nGently massage until evenly distributed.\nUse morning and evening as needed. Follow with sunscreen in the morning.', 279.00, 215, 'uploads/products/purevia-gallery-17-50g.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(18, 4, 'PureVia Rose Hydrate Moisturizer', 'PRD-000018', 'Rose Hydrate is a rose-inspired moisturizer for skin that feels dry and looks tired. Its soft cream texture finishes your routine with a smooth, comfortable feel.', 'Apply after cleansing and any toner or serum.\nSmooth a small amount over your face and neck, avoiding the eyes.\nGently massage until evenly distributed.\nUse morning and evening as needed. Follow with sunscreen in the morning.', 269.00, 183, 'uploads/products/purevia-gallery-18-50g.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(19, 5, 'PureVia Chamomile Soothe Sunscreen', 'PRD-000019', 'Chamomile Soothe is a chamomile-inspired sunscreen for the final step of your morning skincare routine. Its place is after moisturizer, with even application and regular reapplication during time outdoors.', 'Apply generously and evenly to dry skin as the last skincare step, before makeup.\nCover your face, ears, neck, and other exposed areas, following the amount directed on the product label.\nApply about 15 minutes before going outdoors.\nWhen outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.\nUse alongside shade, a hat, and protective clothing.', 329.00, 300, 'uploads/products/purevia-gallery-19-50g.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(20, 5, 'PureVia Green Tea Anti-Oxidant Sunscreen', 'PRD-000020', 'Green Tea Anti-Oxidant is a green-tea-inspired sunscreen for an easy daytime skincare routine. Apply it after moisturizer and make reapplication part of your outdoor plans.', 'Apply generously and evenly to dry skin as the last skincare step, before makeup.\nCover your face, ears, neck, and other exposed areas, following the amount directed on the product label.\nApply about 15 minutes before going outdoors.\nWhen outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.\nUse alongside shade, a hat, and protective clothing.', 329.00, 232, 'uploads/products/purevia-gallery-20-50g.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(21, 5, 'PureVia Pomegranate Renew Sunscreen', 'PRD-000021', 'Pomegranate Renew is a pomegranate-inspired sunscreen for daily daytime skincare. Use it as your final morning step, before makeup, and keep it available for reapplication outdoors.', 'Apply generously and evenly to dry skin as the last skincare step, before makeup.\nCover your face, ears, neck, and other exposed areas, following the amount directed on the product label.\nApply about 15 minutes before going outdoors.\nWhen outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.\nUse alongside shade, a hat, and protective clothing.', 349.00, 289, 'uploads/products/purevia-gallery-21-50g.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(22, 5, 'PureVia Rice Radiance Sunscreen', 'PRD-000022', 'Rice Radiance is a rice-inspired sunscreen for a consistent daytime skincare ritual. Apply it after your moisturizer and before makeup, remembering to reapply while outdoors.', 'Apply generously and evenly to dry skin as the last skincare step, before makeup.\nCover your face, ears, neck, and other exposed areas, following the amount directed on the product label.\nApply about 15 minutes before going outdoors.\nWhen outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.\nUse alongside shade, a hat, and protective clothing.', 329.00, 161, 'uploads/products/purevia-gallery-22-50g.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(23, 5, 'PureVia Watermelon Hydrate Sunscreen', 'PRD-000023', 'Watermelon Hydrate is a watermelon-inspired sunscreen for your daytime skincare lineup. Use it after moisturizer on exposed skin and reapply regularly during outdoor activities.', 'Apply generously and evenly to dry skin as the last skincare step, before makeup.\nCover your face, ears, neck, and other exposed areas, following the amount directed on the product label.\nApply about 15 minutes before going outdoors.\nWhen outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.\nUse alongside shade, a hat, and protective clothing.', 329.00, 202, 'uploads/products/purevia-gallery-23-50g.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(24, 5, 'PureVia Yuzu Bright Sunscreen', 'PRD-000024', 'Yuzu Bright is a citrus-inspired sunscreen for a fresh daytime skincare ritual. Make it the final step before makeup and include regular reapplication in your outdoor routine.', 'Apply generously and evenly to dry skin as the last skincare step, before makeup.\nCover your face, ears, neck, and other exposed areas, following the amount directed on the product label.\nApply about 15 minutes before going outdoors.\nWhen outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.\nUse alongside shade, a hat, and protective clothing.', 349.00, 302, 'uploads/products/purevia-gallery-24-50g.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(25, 1, 'PureVia Chamomile Comfort Cream Cleanser', 'PRD-000025', 'Chamomile Comfort Cream Cleanser is a creamy daily wash for skin that feels dry or tight. Massage it over damp skin and rinse away daily buildup for a soft, comfortable start to your routine.', 'Wet your face with lukewarm water.\nMassage a small amount over your skin with your fingertips, avoiding the eyes.\nRinse thoroughly and gently pat dry.\nFollow with your serum or moisturizer. Use in the morning and evening as needed.', 219.00, 262, 'uploads/products/purevia-chamomile-comfort-cleanser.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(26, 1, 'PureVia Green Tea Fresh Gel Cleanser', 'PRD-000026', 'Green Tea Fresh Gel Cleanser is a refreshing gel wash for a routine focused on surface oil. Its rinse-off format makes it a practical first step before toner, serum, and moisturizer.', 'Wet your face with lukewarm water.\nMassage a small amount over your skin with your fingertips, avoiding the eyes.\nRinse thoroughly and gently pat dry.\nFollow with your serum or moisturizer. Use in the morning and evening as needed.', 229.00, 339, 'uploads/products/purevia-green-tea-fresh-cleanser.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(27, 1, 'PureVia Pomegranate Glow Foam Cleanser', 'PRD-000027', 'Pomegranate Glow Foam Cleanser is a fresh foaming wash for skin that looks dull after a long day. Use it to rinse away everyday buildup before your radiance-focused skincare steps.', 'Wet your face with lukewarm water.\nMassage a small amount over your skin with your fingertips, avoiding the eyes.\nRinse thoroughly and gently pat dry.\nFollow with your serum or moisturizer. Use in the morning and evening as needed.', 239.00, 219, 'uploads/products/purevia-pomegranate-glow-cleanser.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(28, 1, 'PureVia Rice Soft Milk Cleanser', 'PRD-000028', 'Rice Soft Milk Cleanser is a creamy milk-texture wash for a comfort-focused cleansing routine. It is a gentle-feeling option when you prefer a soft finish before moisturizing.', 'Wet your face with lukewarm water.\nMassage a small amount over your skin with your fingertips, avoiding the eyes.\nRinse thoroughly and gently pat dry.\nFollow with your serum or moisturizer. Use in the morning and evening as needed.', 219.00, 251, 'uploads/products/purevia-rice-soft-milk-cleanser.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(29, 1, 'PureVia Watermelon Dew Gel Cleanser', 'PRD-000029', 'Watermelon Dew Gel Cleanser is a fresh gel wash for a simple, moisture-focused skincare routine. Massage it over damp skin to rinse away daily buildup before your next skincare step.', 'Wet your face with lukewarm water.\nMassage a small amount over your skin with your fingertips, avoiding the eyes.\nRinse thoroughly and gently pat dry.\nFollow with your serum or moisturizer. Use in the morning and evening as needed.', 229.00, 329, 'uploads/products/purevia-watermelon-dew-cleanser.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(30, 1, 'PureVia Yuzu Fresh Foam Cleanser', 'PRD-000030', 'Yuzu Fresh Foam Cleanser is a citrus-inspired foaming wash for a fresh start to your skincare ritual. Use it to remove everyday surface buildup before toner and moisturizer.', 'Wet your face with lukewarm water.\nMassage a small amount over your skin with your fingertips, avoiding the eyes.\nRinse thoroughly and gently pat dry.\nFollow with your serum or moisturizer. Use in the morning and evening as needed.', 239.00, 268, 'uploads/products/purevia-yuzu-fresh-foam-cleanser.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(31, 6, 'PureVia Chamomile Comfort Wash-Off Mask', 'PRD-000031', 'Chamomile Comfort Wash-Off Mask is a creamy mask for an occasional comfort-focused skincare step. Smooth on a thin layer, then rinse as directed before finishing with moisturizer.', 'Cleanse your face and gently pat dry.\nApply a thin, even layer, avoiding the eyes, lips, and irritated areas.\nLeave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.\nPat dry and follow with moisturizer. Follow the label for how often to use.', 199.00, 271, 'uploads/products/purevia-chamomile-comfort-mask.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(32, 6, 'PureVia Green Tea Balance Clay Mask', 'PRD-000032', 'Green Tea Balance Clay Mask is a rinse-off mask for a routine focused on surface oil and the look of visible pores. Use a thin layer on the areas you want to focus on, then rinse as directed.', 'Apply a thin, even layer to clean, dry skin, focusing on oily areas if desired.\nAvoid the eyes, lips, and irritated or broken skin.\nLeave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.\nPat dry and follow with moisturizer. Follow the label for how often to use.', 229.00, 204, 'uploads/products/purevia-green-tea-clay-mask.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(33, 6, 'PureVia Pomegranate Glow Wash-Off Mask', 'PRD-000033', 'Pomegranate Glow Wash-Off Mask adds an occasional radiance-focused step to your routine. Its creamy rinse-off format suits a skincare ritual for dull-looking skin and a fresh finish.', 'Cleanse your face and gently pat dry.\nApply a thin, even layer, avoiding the eyes, lips, and irritated areas.\nLeave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.\nPat dry and follow with moisturizer. Follow the label for how often to use.', 219.00, 289, 'uploads/products/purevia-pomegranate-glow-mask.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(34, 6, 'PureVia Rice Soft Wash-Off Mask', 'PRD-000034', 'Rice Soft Wash-Off Mask is a creamy mask for a routine focused on dry-feeling, dull-looking skin. Rinse it off as directed and follow with moisturizer for a soft, comfortable finish.', 'Cleanse your face and gently pat dry.\nApply a thin, even layer, avoiding the eyes, lips, and irritated areas.\nLeave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.\nPat dry and follow with moisturizer. Follow the label for how often to use.', 199.00, 208, 'uploads/products/purevia-rice-soft-mask.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(35, 6, 'PureVia Watermelon Dew Gel Mask', 'PRD-000035', 'Watermelon Dew Gel Mask is a fresh-feeling gel mask for an occasional moisture-focused skincare step. Its rinse-off texture fits between cleansing and moisturizing when you want a light skincare ritual.', 'Cleanse your face and gently pat dry.\nApply a thin, even layer, avoiding the eyes, lips, and irritated areas.\nLeave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.\nPat dry and follow with moisturizer. Follow the label for how often to use.', 199.00, 187, 'uploads/products/purevia-watermelon-dew-mask.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20'),
(36, 6, 'PureVia Yuzu Fresh Wash-Off Mask', 'PRD-000036', 'Yuzu Fresh Wash-Off Mask adds a citrus-inspired, radiance-focused step to your skincare ritual. Apply a thin layer and rinse as directed before continuing with moisturizer.', 'Cleanse your face and gently pat dry.\nApply a thin, even layer, avoiding the eyes, lips, and irritated areas.\nLeave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.\nPat dry and follow with moisturizer. Follow the label for how often to use.', 219.00, 185, 'uploads/products/purevia-yuzu-fresh-mask.png', 'active', '2026-12-13 11:51:32', '2026-12-13 15:19:20');

-- --------------------------------------------------------

--
-- Table structure for table `product_benefits`
--

CREATE TABLE `product_benefits` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `benefit_text` varchar(500) NOT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_benefits`
--

INSERT INTO `product_benefits` (`id`, `product_id`, `benefit_text`, `sort_order`) VALUES
(62, 1, 'Lightweight daily moisture', 0),
(63, 1, 'Soft, comfortable skin feel', 1),
(64, 1, 'Easy to layer with serum and sunscreen', 2),
(65, 2, 'Lightweight serum step', 0),
(66, 2, 'Comfort-focused daily care', 1),
(67, 2, 'Layers comfortably under moisturizer', 2),
(68, 3, 'Refreshing post-cleanse step', 0),
(69, 3, 'Moisture-focused daily care', 1),
(70, 3, 'Prepares skin for serum and moisturizer', 2),
(71, 4, 'Exfoliation-focused skincare step', 0),
(72, 4, 'For a pore-care routine', 1),
(73, 4, 'Designed for oil and texture concerns', 2),
(74, 5, 'Radiance-focused daily care', 0),
(75, 5, 'Light toner texture', 1),
(76, 5, 'Complements an even-tone routine', 2),
(77, 6, 'Comfort-focused toner step', 0),
(78, 6, 'Refreshing skin feel', 1),
(79, 6, 'Pairs with a simple moisturizing routine', 2),
(80, 7, 'Light post-cleanse texture', 0),
(81, 7, 'For an oil-conscious routine', 1),
(82, 7, 'Supports a fresh, clean skin feel', 2),
(83, 8, 'Lightweight hydration-focused step', 0),
(84, 8, 'Comfortable layering texture', 1),
(85, 8, 'For dry-feeling skin after cleansing', 2),
(86, 9, 'Fresh serum texture', 0),
(87, 9, 'Moisture-focused skin feel', 1),
(88, 9, 'Easy to layer under moisturizer', 2),
(89, 10, 'Lightweight serum step', 0),
(90, 10, 'For an oil-conscious routine', 1),
(91, 10, 'Fresh finish before moisturizer', 2),
(92, 11, 'Radiance-focused daily care', 0),
(93, 11, 'Light serum texture', 1),
(94, 11, 'Layers easily into a simple routine', 2),
(95, 12, 'For a supple-looking skin finish', 0),
(96, 12, 'Moisture-focused serum step', 1),
(97, 12, 'Complements fine-line skincare goals', 2),
(98, 13, 'Even-tone skincare focus', 0),
(99, 13, 'Radiance-focused serum step', 1),
(100, 13, 'Complements a consistent daytime routine', 2),
(101, 14, 'Comforting cream texture', 0),
(102, 14, 'Soft, moisturized skin feel', 1),
(103, 14, 'Fits a simple daily routine', 2),
(104, 15, 'Rich, comforting skin feel', 0),
(105, 15, 'Soft, cushioned finish', 1),
(106, 15, 'For moisture-focused daily care', 2),
(107, 16, 'Soft cream texture', 0),
(108, 16, 'Comfort-focused moisture step', 1),
(109, 16, 'Lavender-inspired skincare ritual', 2),
(110, 17, 'Fresh-feeling moisture step', 0),
(111, 17, 'For an oil-conscious routine', 1),
(112, 17, 'Comfortable layering finish', 2),
(113, 18, 'Soft cream finish', 0),
(114, 18, 'Moisture-focused daily care', 1),
(115, 18, 'For a smooth, refreshed skin feel', 2),
(116, 19, 'Final daytime skincare step', 0),
(117, 19, 'For face, neck, and exposed areas', 1),
(118, 19, 'Fits a regular reapplication routine', 2),
(119, 20, 'Daytime skincare essential', 0),
(120, 20, 'Green-tea-inspired product range', 1),
(121, 20, 'For a consistent outdoor routine', 2),
(122, 21, 'Final morning skincare step', 0),
(123, 21, 'Pomegranate-inspired product range', 1),
(124, 21, 'Convenient to keep in your daytime routine', 2),
(125, 22, 'Fits before daytime makeup', 0),
(126, 22, 'Rice-inspired product range', 1),
(127, 22, 'For consistent daytime application', 2),
(128, 23, 'Final daytime skincare layer', 0),
(129, 23, 'Watermelon-inspired product range', 1),
(130, 23, 'For face, neck, and other exposed areas', 2),
(131, 24, 'Daytime routine companion', 0),
(132, 24, 'Yuzu-inspired product range', 1),
(133, 24, 'Fits before makeup and outdoor reapplication', 2),
(134, 25, 'Creamy cleansing texture', 0),
(135, 25, 'Rinses away daily buildup', 1),
(136, 25, 'Comfort-focused cleansing step', 2),
(137, 26, 'Fresh gel cleansing texture', 0),
(138, 26, 'Rinses away surface oil and daily buildup', 1),
(139, 26, 'Easy first step in a daily routine', 2),
(140, 27, 'Foaming cleansing texture', 0),
(141, 27, 'Rinses away everyday buildup', 1),
(142, 27, 'Fresh start for a glow-focused routine', 2),
(143, 28, 'Creamy milk cleansing texture', 0),
(144, 28, 'Soft-feeling rinse-off finish', 1),
(145, 28, 'Complements a moisture-focused routine', 2),
(146, 29, 'Fresh gel wash texture', 0),
(147, 29, 'Rinses away daily buildup', 1),
(148, 29, 'Light-feeling start to skincare', 2),
(149, 30, 'Fresh foaming wash', 0),
(150, 30, 'Rinses away surface buildup', 1),
(151, 30, 'Citrus-inspired cleansing ritual', 2),
(152, 31, 'Creamy wash-off texture', 0),
(153, 31, 'Comfort-focused skincare ritual', 1),
(154, 31, 'Pairs with a moisturizing finish', 2),
(155, 32, 'Clay mask texture', 0),
(156, 32, 'For an oil-conscious routine', 1),
(157, 32, 'Can be applied to selected facial areas', 2),
(158, 33, 'Radiance-focused mask step', 0),
(159, 33, 'Creamy rinse-off texture', 1),
(160, 33, 'Fresh finish before moisturizer', 2),
(161, 34, 'Creamy wash-off texture', 0),
(162, 34, 'Moisture-focused skincare ritual', 1),
(163, 34, 'Soft, comfortable skin finish', 2),
(164, 35, 'Fresh gel mask texture', 0),
(165, 35, 'Light-feeling skincare step', 1),
(166, 35, 'Pairs with a moisturizing finish', 2),
(167, 36, 'Citrus-inspired mask ritual', 0),
(168, 36, 'Radiance-focused skincare step', 1),
(169, 36, 'Rinse-off format before moisturizer', 2);

-- --------------------------------------------------------

--
-- Table structure for table `product_concerns`
--

CREATE TABLE `product_concerns` (
  `product_id` int(10) UNSIGNED NOT NULL,
  `concern_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_concerns`
--

INSERT INTO `product_concerns` (`product_id`, `concern_id`) VALUES
(1, 5),
(1, 8),
(2, 5),
(2, 8),
(3, 5),
(4, 1),
(4, 6),
(4, 17),
(4, 19),
(5, 3),
(5, 4),
(5, 18),
(6, 5),
(6, 8),
(7, 6),
(7, 17),
(8, 5),
(9, 5),
(10, 6),
(10, 17),
(11, 3),
(11, 18),
(12, 2),
(12, 5),
(13, 3),
(13, 4),
(13, 7),
(13, 18),
(14, 5),
(14, 8),
(15, 5),
(16, 5),
(17, 6),
(17, 17),
(18, 5),
(18, 18),
(19, 20),
(20, 20),
(21, 20),
(22, 20),
(23, 20),
(24, 20),
(25, 5),
(26, 17),
(27, 18),
(28, 5),
(29, 5),
(30, 18),
(31, 5),
(31, 8),
(32, 6),
(32, 17),
(33, 3),
(33, 18),
(34, 5),
(34, 18),
(35, 5),
(36, 3),
(36, 18);

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `image_path` varchar(2048) NOT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `sort_order`) VALUES
(1, 1, 'uploads/products/purevia-gallery-1-50g.png', 0),
(2, 1, 'uploads/products/purevia-gallery-1-model.png', 1),
(3, 1, 'uploads/products/purevia-gallery-1-lineup.png', 2),
(4, 2, 'uploads/products/purevia-gallery-2-30ml.png', 0),
(5, 2, 'uploads/products/purevia-gallery-2-model.png', 1),
(6, 2, 'uploads/products/purevia-gallery-2-lineup.png', 2),
(7, 2, 'uploads/products/purevia-gallery-2-50ml.png', 3),
(8, 3, 'uploads/products/purevia-gallery-3-150ml.png', 0),
(9, 4, 'uploads/products/purevia-gallery-4-150ml.png', 0),
(10, 5, 'uploads/products/purevia-gallery-5-150ml.png', 0),
(11, 6, 'uploads/products/purevia-gallery-6-150ml.png', 0),
(12, 7, 'uploads/products/purevia-gallery-7-150ml.png', 0),
(13, 8, 'uploads/products/purevia-gallery-8-150ml.png', 0),
(14, 9, 'uploads/products/purevia-gallery-9-30ml.png', 0),
(15, 10, 'uploads/products/purevia-gallery-10-30ml.png', 0),
(16, 11, 'uploads/products/purevia-gallery-11-30ml.png', 0),
(17, 12, 'uploads/products/purevia-gallery-12-30ml.png', 0),
(18, 13, 'uploads/products/purevia-gallery-13-30ml.png', 0),
(19, 14, 'uploads/products/purevia-gallery-14-50g.png', 0),
(20, 15, 'uploads/products/purevia-gallery-15-50g.png', 0),
(21, 16, 'uploads/products/purevia-gallery-16-50g.png', 0),
(22, 17, 'uploads/products/purevia-gallery-17-50g.png', 0),
(23, 18, 'uploads/products/purevia-gallery-18-50g.png', 0),
(24, 19, 'uploads/products/purevia-gallery-19-50g.png', 0),
(25, 20, 'uploads/products/purevia-gallery-20-50g.png', 0),
(26, 21, 'uploads/products/purevia-gallery-21-50g.png', 0),
(27, 22, 'uploads/products/purevia-gallery-22-50g.png', 0),
(28, 23, 'uploads/products/purevia-gallery-23-50g.png', 0),
(29, 24, 'uploads/products/purevia-gallery-24-50g.png', 0),
(30, 25, 'uploads/products/purevia-chamomile-comfort-cleanser.png', 0),
(31, 26, 'uploads/products/purevia-green-tea-fresh-cleanser.png', 0),
(32, 27, 'uploads/products/purevia-pomegranate-glow-cleanser.png', 0),
(33, 28, 'uploads/products/purevia-rice-soft-milk-cleanser.png', 0),
(34, 29, 'uploads/products/purevia-watermelon-dew-cleanser.png', 0),
(35, 30, 'uploads/products/purevia-yuzu-fresh-foam-cleanser.png', 0),
(36, 31, 'uploads/products/purevia-chamomile-comfort-mask.png', 0),
(37, 32, 'uploads/products/purevia-green-tea-clay-mask.png', 0),
(38, 33, 'uploads/products/purevia-pomegranate-glow-mask.png', 0),
(39, 34, 'uploads/products/purevia-rice-soft-mask.png', 0),
(40, 35, 'uploads/products/purevia-watermelon-dew-mask.png', 0),
(41, 36, 'uploads/products/purevia-yuzu-fresh-mask.png', 0),
(42, 1, 'uploads/products/purevia-gallery-1-100g.png', 3),
(43, 1, 'uploads/products/purevia-gallery-1-150g.png', 4),
(44, 1, 'uploads/products/purevia-gallery-1-500g.png', 5),
(45, 2, 'uploads/products/purevia-gallery-2-100ml.png', 4),
(46, 2, 'uploads/products/purevia-gallery-2-150ml.png', 5),
(47, 3, 'uploads/products/purevia-gallery-3-model.png', 1),
(48, 3, 'uploads/products/purevia-gallery-3-lineup.png', 2),
(49, 3, 'uploads/products/purevia-gallery-3-100ml.png', 3),
(50, 3, 'uploads/products/purevia-gallery-3-250ml.png', 4),
(51, 3, 'uploads/products/purevia-gallery-3-500ml.png', 5),
(52, 4, 'uploads/products/purevia-gallery-4-model.png', 1),
(53, 4, 'uploads/products/purevia-gallery-4-lineup.png', 2),
(54, 4, 'uploads/products/purevia-gallery-4-100ml.png', 3),
(55, 4, 'uploads/products/purevia-gallery-4-250ml.png', 4),
(56, 4, 'uploads/products/purevia-gallery-4-500ml.png', 5),
(57, 5, 'uploads/products/purevia-gallery-5-model.png', 1),
(58, 5, 'uploads/products/purevia-gallery-5-lineup.png', 2),
(59, 5, 'uploads/products/purevia-gallery-5-100ml.png', 3),
(60, 5, 'uploads/products/purevia-gallery-5-250ml.png', 4),
(61, 5, 'uploads/products/purevia-gallery-5-500ml.png', 5),
(62, 6, 'uploads/products/purevia-gallery-6-model.png', 1),
(63, 6, 'uploads/products/purevia-gallery-6-lineup.png', 2),
(64, 6, 'uploads/products/purevia-gallery-6-100ml.png', 3),
(65, 6, 'uploads/products/purevia-gallery-6-250ml.png', 4),
(66, 6, 'uploads/products/purevia-gallery-6-500ml.png', 5),
(67, 7, 'uploads/products/purevia-gallery-7-model.png', 1),
(68, 7, 'uploads/products/purevia-gallery-7-lineup.png', 2),
(69, 7, 'uploads/products/purevia-gallery-7-100ml.png', 3),
(70, 7, 'uploads/products/purevia-gallery-7-250ml.png', 4),
(71, 7, 'uploads/products/purevia-gallery-7-500ml.png', 5),
(72, 8, 'uploads/products/purevia-gallery-8-model.png', 1),
(73, 8, 'uploads/products/purevia-gallery-8-lineup.png', 2),
(74, 8, 'uploads/products/purevia-gallery-8-100ml.png', 3),
(75, 8, 'uploads/products/purevia-gallery-8-250ml.png', 4),
(76, 8, 'uploads/products/purevia-gallery-8-500ml.png', 5),
(77, 9, 'uploads/products/purevia-gallery-9-model.png', 1),
(78, 9, 'uploads/products/purevia-gallery-9-lineup.png', 2),
(79, 9, 'uploads/products/purevia-gallery-9-50ml.png', 3),
(80, 9, 'uploads/products/purevia-gallery-9-100ml.png', 4),
(81, 9, 'uploads/products/purevia-gallery-9-150ml.png', 5),
(82, 10, 'uploads/products/purevia-gallery-10-model.png', 1),
(83, 10, 'uploads/products/purevia-gallery-10-lineup.png', 2),
(84, 10, 'uploads/products/purevia-gallery-10-50ml.png', 3),
(85, 10, 'uploads/products/purevia-gallery-10-100ml.png', 4),
(86, 10, 'uploads/products/purevia-gallery-10-150ml.png', 5),
(87, 11, 'uploads/products/purevia-gallery-11-model.png', 1),
(88, 11, 'uploads/products/purevia-gallery-11-lineup.png', 2),
(89, 11, 'uploads/products/purevia-gallery-11-50ml.png', 3),
(90, 11, 'uploads/products/purevia-gallery-11-100ml.png', 4),
(91, 11, 'uploads/products/purevia-gallery-11-150ml.png', 5),
(92, 12, 'uploads/products/purevia-gallery-12-model.png', 1),
(93, 12, 'uploads/products/purevia-gallery-12-lineup.png', 2),
(94, 12, 'uploads/products/purevia-gallery-12-50ml.png', 3),
(95, 12, 'uploads/products/purevia-gallery-12-100ml.png', 4),
(96, 12, 'uploads/products/purevia-gallery-12-150ml.png', 5),
(97, 13, 'uploads/products/purevia-gallery-13-model.png', 1),
(98, 13, 'uploads/products/purevia-gallery-13-lineup.png', 2),
(99, 13, 'uploads/products/purevia-gallery-13-50ml.png', 3),
(100, 13, 'uploads/products/purevia-gallery-13-100ml.png', 4),
(101, 13, 'uploads/products/purevia-gallery-13-150ml.png', 5),
(102, 14, 'uploads/products/purevia-gallery-14-model.png', 1),
(103, 14, 'uploads/products/purevia-gallery-14-lineup.png', 2),
(104, 14, 'uploads/products/purevia-gallery-14-100g.png', 3),
(105, 14, 'uploads/products/purevia-gallery-14-150g.png', 4),
(106, 14, 'uploads/products/purevia-gallery-14-500g.png', 5),
(107, 15, 'uploads/products/purevia-gallery-15-model.png', 1),
(108, 15, 'uploads/products/purevia-gallery-15-lineup.png', 2),
(109, 15, 'uploads/products/purevia-gallery-15-100g.png', 3),
(110, 15, 'uploads/products/purevia-gallery-15-150g.png', 4),
(111, 15, 'uploads/products/purevia-gallery-15-500g.png', 5),
(112, 16, 'uploads/products/purevia-gallery-16-model.png', 1),
(113, 16, 'uploads/products/purevia-gallery-16-lineup.png', 2),
(114, 16, 'uploads/products/purevia-gallery-16-100g.png', 3),
(115, 16, 'uploads/products/purevia-gallery-16-150g.png', 4),
(116, 16, 'uploads/products/purevia-gallery-16-500g.png', 5),
(117, 17, 'uploads/products/purevia-gallery-17-model.png', 1),
(118, 17, 'uploads/products/purevia-gallery-17-lineup.png', 2),
(119, 17, 'uploads/products/purevia-gallery-17-100g.png', 3),
(120, 17, 'uploads/products/purevia-gallery-17-150g.png', 4),
(121, 17, 'uploads/products/purevia-gallery-17-500g.png', 5),
(122, 18, 'uploads/products/purevia-gallery-18-model.png', 1),
(123, 18, 'uploads/products/purevia-gallery-18-lineup.png', 2),
(124, 18, 'uploads/products/purevia-gallery-18-100g.png', 3),
(125, 18, 'uploads/products/purevia-gallery-18-150g.png', 4),
(126, 18, 'uploads/products/purevia-gallery-18-500g.png', 5),
(127, 19, 'uploads/products/purevia-gallery-19-model.png', 1),
(128, 19, 'uploads/products/purevia-gallery-19-lineup.png', 2),
(129, 19, 'uploads/products/purevia-gallery-19-100g.png', 3),
(130, 19, 'uploads/products/purevia-gallery-19-150g.png', 4),
(131, 19, 'uploads/products/purevia-gallery-19-500g.png', 5),
(132, 20, 'uploads/products/purevia-gallery-20-model.png', 1),
(133, 20, 'uploads/products/purevia-gallery-20-lineup.png', 2),
(134, 20, 'uploads/products/purevia-gallery-20-100g.png', 3),
(135, 20, 'uploads/products/purevia-gallery-20-150g.png', 4),
(136, 20, 'uploads/products/purevia-gallery-20-500g.png', 5),
(137, 21, 'uploads/products/purevia-gallery-21-model.png', 1),
(138, 21, 'uploads/products/purevia-gallery-21-lineup.png', 2),
(139, 21, 'uploads/products/purevia-gallery-21-100g.png', 3),
(140, 21, 'uploads/products/purevia-gallery-21-150g.png', 4),
(141, 21, 'uploads/products/purevia-gallery-21-500g.png', 5),
(142, 22, 'uploads/products/purevia-gallery-22-model.png', 1),
(143, 22, 'uploads/products/purevia-gallery-22-lineup.png', 2),
(144, 22, 'uploads/products/purevia-gallery-22-100g.png', 3),
(145, 22, 'uploads/products/purevia-gallery-22-150g.png', 4),
(146, 22, 'uploads/products/purevia-gallery-22-500g.png', 5),
(147, 23, 'uploads/products/purevia-gallery-23-model.png', 1),
(148, 23, 'uploads/products/purevia-gallery-23-lineup.png', 2),
(149, 23, 'uploads/products/purevia-gallery-23-100g.png', 3),
(150, 23, 'uploads/products/purevia-gallery-23-150g.png', 4),
(151, 23, 'uploads/products/purevia-gallery-23-500g.png', 5),
(152, 24, 'uploads/products/purevia-gallery-24-model.png', 1),
(153, 24, 'uploads/products/purevia-gallery-24-lineup.png', 2),
(154, 24, 'uploads/products/purevia-gallery-24-100g.png', 3),
(155, 24, 'uploads/products/purevia-gallery-24-150g.png', 4),
(156, 24, 'uploads/products/purevia-gallery-24-500g.png', 5),
(205, 25, 'uploads/products/purevia-gallery-25-model.png', 1),
(206, 25, 'uploads/products/purevia-gallery-25-lineup.png', 2),
(207, 25, 'uploads/products/purevia-gallery-25-150ml.png', 3),
(208, 25, 'uploads/products/purevia-gallery-25-250ml.png', 4),
(209, 25, 'uploads/products/purevia-gallery-25-500ml.png', 5),
(210, 26, 'uploads/products/purevia-gallery-26-model.png', 1),
(211, 26, 'uploads/products/purevia-gallery-26-lineup.png', 2),
(212, 26, 'uploads/products/purevia-gallery-26-150ml.png', 3),
(213, 26, 'uploads/products/purevia-gallery-26-250ml.png', 4),
(214, 26, 'uploads/products/purevia-gallery-26-500ml.png', 5),
(215, 27, 'uploads/products/purevia-gallery-27-model.png', 1),
(216, 27, 'uploads/products/purevia-gallery-27-lineup.png', 2),
(217, 27, 'uploads/products/purevia-gallery-27-150ml.png', 3),
(218, 27, 'uploads/products/purevia-gallery-27-250ml.png', 4),
(219, 27, 'uploads/products/purevia-gallery-27-500ml.png', 5),
(220, 28, 'uploads/products/purevia-gallery-28-model.png', 1),
(221, 28, 'uploads/products/purevia-gallery-28-lineup.png', 2),
(222, 28, 'uploads/products/purevia-gallery-28-150ml.png', 3),
(223, 28, 'uploads/products/purevia-gallery-28-250ml.png', 4),
(224, 28, 'uploads/products/purevia-gallery-28-500ml.png', 5),
(225, 29, 'uploads/products/purevia-gallery-29-model.png', 1),
(226, 29, 'uploads/products/purevia-gallery-29-lineup.png', 2),
(227, 29, 'uploads/products/purevia-gallery-29-150ml.png', 3),
(228, 29, 'uploads/products/purevia-gallery-29-250ml.png', 4),
(229, 29, 'uploads/products/purevia-gallery-29-500ml.png', 5),
(230, 30, 'uploads/products/purevia-gallery-30-model.png', 1),
(231, 30, 'uploads/products/purevia-gallery-30-lineup.png', 2),
(232, 30, 'uploads/products/purevia-gallery-30-150ml.png', 3),
(233, 30, 'uploads/products/purevia-gallery-30-250ml.png', 4),
(234, 30, 'uploads/products/purevia-gallery-30-500ml.png', 5),
(235, 31, 'uploads/products/purevia-gallery-31-model.png', 1),
(236, 31, 'uploads/products/purevia-gallery-31-lineup.png', 2),
(237, 31, 'uploads/products/purevia-gallery-31-100g.png', 3),
(238, 31, 'uploads/products/purevia-gallery-31-150g.png', 4),
(239, 31, 'uploads/products/purevia-gallery-31-500g.png', 5),
(240, 32, 'uploads/products/purevia-gallery-32-model.png', 1),
(241, 32, 'uploads/products/purevia-gallery-32-lineup.png', 2),
(242, 32, 'uploads/products/purevia-gallery-32-100g.png', 3),
(243, 32, 'uploads/products/purevia-gallery-32-150g.png', 4),
(244, 32, 'uploads/products/purevia-gallery-32-500g.png', 5),
(245, 33, 'uploads/products/purevia-gallery-33-model.png', 1),
(246, 33, 'uploads/products/purevia-gallery-33-lineup.png', 2),
(247, 33, 'uploads/products/purevia-gallery-33-100g.png', 3),
(248, 33, 'uploads/products/purevia-gallery-33-150g.png', 4),
(249, 33, 'uploads/products/purevia-gallery-33-500g.png', 5),
(250, 34, 'uploads/products/purevia-gallery-34-model.png', 1),
(251, 34, 'uploads/products/purevia-gallery-34-lineup.png', 2),
(252, 34, 'uploads/products/purevia-gallery-34-100g.png', 3),
(253, 34, 'uploads/products/purevia-gallery-34-150g.png', 4),
(254, 34, 'uploads/products/purevia-gallery-34-500g.png', 5),
(255, 35, 'uploads/products/purevia-gallery-35-model.png', 1),
(256, 35, 'uploads/products/purevia-gallery-35-lineup.png', 2),
(257, 35, 'uploads/products/purevia-gallery-35-100g.png', 3),
(258, 35, 'uploads/products/purevia-gallery-35-150g.png', 4),
(259, 35, 'uploads/products/purevia-gallery-35-500g.png', 5),
(260, 36, 'uploads/products/purevia-gallery-36-model.png', 1),
(261, 36, 'uploads/products/purevia-gallery-36-lineup.png', 2),
(262, 36, 'uploads/products/purevia-gallery-36-100g.png', 3),
(263, 36, 'uploads/products/purevia-gallery-36-150g.png', 4),
(264, 36, 'uploads/products/purevia-gallery-36-500g.png', 5);

-- --------------------------------------------------------

--
-- Table structure for table `product_ingredients`
--

CREATE TABLE `product_ingredients` (
  `product_id` int(10) UNSIGNED NOT NULL,
  `ingredient_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_ingredients`
--

INSERT INTO `product_ingredients` (`product_id`, `ingredient_id`) VALUES
(1, 1),
(2, 1),
(3, 7),
(3, 10),
(3, 11),
(3, 12),
(3, 13),
(3, 14),
(3, 15),
(3, 16),
(3, 17),
(4, 1),
(4, 5),
(4, 10),
(4, 11),
(4, 12),
(4, 13),
(4, 14),
(4, 15),
(4, 18),
(5, 1),
(5, 4),
(5, 10),
(5, 11),
(5, 12),
(5, 13),
(5, 14),
(5, 15),
(5, 19),
(6, 8),
(6, 10),
(6, 11),
(6, 12),
(6, 13),
(6, 14),
(6, 15),
(6, 16),
(6, 17),
(7, 1),
(7, 10),
(7, 11),
(7, 12),
(7, 13),
(7, 14),
(7, 15),
(7, 17),
(7, 18),
(8, 2),
(8, 10),
(8, 11),
(8, 12),
(8, 13),
(8, 14),
(8, 15),
(8, 16),
(8, 17),
(9, 2),
(9, 10),
(9, 11),
(9, 12),
(9, 14),
(9, 15),
(9, 17),
(9, 20),
(9, 21),
(10, 1),
(10, 2),
(10, 10),
(10, 11),
(10, 12),
(10, 14),
(10, 15),
(10, 18),
(10, 20),
(11, 1),
(11, 2),
(11, 10),
(11, 11),
(11, 12),
(11, 14),
(11, 15),
(11, 20),
(11, 22),
(12, 2),
(12, 10),
(12, 11),
(12, 12),
(12, 14),
(12, 15),
(12, 20),
(12, 23),
(12, 24),
(13, 1),
(13, 2),
(13, 10),
(13, 11),
(13, 12),
(13, 14),
(13, 15),
(13, 19),
(13, 20),
(14, 7),
(14, 8),
(14, 10),
(14, 11),
(14, 12),
(14, 14),
(14, 15),
(14, 24),
(14, 25),
(14, 26),
(14, 27),
(15, 10),
(15, 11),
(15, 12),
(15, 14),
(15, 15),
(15, 24),
(15, 25),
(15, 26),
(15, 27),
(15, 28),
(15, 29),
(16, 10),
(16, 11),
(16, 14),
(16, 15),
(16, 17),
(16, 24),
(16, 25),
(16, 26),
(16, 27),
(16, 29),
(16, 30),
(17, 1),
(17, 10),
(17, 11),
(17, 12),
(17, 14),
(17, 15),
(17, 18),
(17, 24),
(17, 25),
(17, 26),
(17, 27),
(18, 2),
(18, 10),
(18, 11),
(18, 14),
(18, 15),
(18, 24),
(18, 25),
(18, 26),
(18, 27),
(18, 29),
(18, 31),
(19, 10),
(19, 11),
(19, 12),
(19, 14),
(19, 15),
(19, 17),
(19, 24),
(19, 25),
(19, 32),
(19, 33),
(19, 34),
(20, 1),
(20, 10),
(20, 11),
(20, 14),
(20, 15),
(20, 18),
(20, 24),
(20, 25),
(20, 32),
(20, 33),
(21, 10),
(21, 11),
(21, 12),
(21, 14),
(21, 15),
(21, 23),
(21, 24),
(21, 25),
(21, 32),
(21, 33),
(22, 1),
(22, 10),
(22, 11),
(22, 14),
(22, 15),
(22, 19),
(22, 24),
(22, 25),
(22, 32),
(22, 33),
(23, 2),
(23, 10),
(23, 11),
(23, 14),
(23, 15),
(23, 24),
(23, 25),
(23, 32),
(23, 33),
(23, 35),
(24, 1),
(24, 10),
(24, 11),
(24, 14),
(24, 15),
(24, 24),
(24, 25),
(24, 32),
(24, 33),
(24, 36),
(25, 10),
(25, 11),
(25, 12),
(25, 13),
(25, 14),
(25, 15),
(25, 17),
(25, 26),
(25, 27),
(25, 34),
(25, 37),
(25, 38),
(25, 39),
(25, 40),
(26, 1),
(26, 10),
(26, 11),
(26, 13),
(26, 14),
(26, 15),
(26, 18),
(26, 37),
(26, 38),
(26, 39),
(26, 40),
(27, 1),
(27, 10),
(27, 11),
(27, 13),
(27, 14),
(27, 15),
(27, 23),
(27, 37),
(27, 38),
(27, 39),
(27, 40),
(28, 10),
(28, 11),
(28, 12),
(28, 13),
(28, 14),
(28, 15),
(28, 19),
(28, 26),
(28, 27),
(28, 37),
(28, 38),
(28, 39),
(28, 40),
(29, 2),
(29, 10),
(29, 11),
(29, 13),
(29, 14),
(29, 15),
(29, 35),
(29, 37),
(29, 38),
(29, 39),
(29, 40),
(30, 1),
(30, 10),
(30, 11),
(30, 13),
(30, 14),
(30, 15),
(30, 36),
(30, 37),
(30, 38),
(30, 39),
(30, 40),
(31, 10),
(31, 11),
(31, 12),
(31, 14),
(31, 15),
(31, 17),
(31, 20),
(31, 34),
(32, 1),
(32, 10),
(32, 11),
(32, 12),
(32, 14),
(32, 15),
(32, 18),
(32, 20),
(32, 41),
(32, 42),
(33, 1),
(33, 10),
(33, 11),
(33, 12),
(33, 14),
(33, 15),
(33, 20),
(33, 23),
(34, 10),
(34, 11),
(34, 12),
(34, 14),
(34, 15),
(34, 19),
(34, 20),
(35, 2),
(35, 10),
(35, 11),
(35, 12),
(35, 14),
(35, 15),
(35, 20),
(35, 35),
(36, 1),
(36, 10),
(36, 11),
(36, 12),
(36, 14),
(36, 15),
(36, 20),
(36, 36);

-- --------------------------------------------------------

--
-- Table structure for table `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `review_text` text NOT NULL,
  `skin_type` varchar(50) DEFAULT NULL,
  `verified_purchase` tinyint(1) NOT NULL DEFAULT 0,
  `helpful_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_skin_types`
--

CREATE TABLE `product_skin_types` (
  `product_id` int(10) UNSIGNED NOT NULL,
  `skin_type_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_skin_types`
--

INSERT INTO `product_skin_types` (`product_id`, `skin_type_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(3, 2),
(3, 4),
(4, 1),
(4, 3),
(5, 3),
(5, 4),
(6, 2),
(6, 4),
(7, 1),
(7, 3),
(8, 2),
(8, 4),
(9, 2),
(9, 3),
(9, 4),
(10, 1),
(10, 3),
(11, 2),
(11, 4),
(12, 2),
(12, 4),
(13, 3),
(13, 4),
(14, 2),
(14, 4),
(15, 2),
(15, 4),
(16, 2),
(16, 4),
(17, 1),
(17, 3),
(18, 2),
(18, 4),
(19, 2),
(19, 4),
(20, 1),
(20, 3),
(21, 2),
(21, 4),
(22, 3),
(22, 4),
(23, 2),
(23, 4),
(24, 3),
(24, 4),
(25, 2),
(25, 4),
(26, 1),
(26, 3),
(27, 2),
(27, 4),
(28, 2),
(28, 4),
(29, 2),
(29, 3),
(29, 4),
(30, 3),
(30, 4),
(31, 2),
(31, 4),
(32, 1),
(32, 3),
(33, 2),
(33, 4),
(34, 2),
(34, 4),
(35, 2),
(35, 3),
(35, 4),
(36, 3),
(36, 4);

-- --------------------------------------------------------

--
-- Table structure for table `product_suitability`
--

CREATE TABLE `product_suitability` (
  `product_id` int(10) UNSIGNED NOT NULL,
  `ingredients_complete` tinyint(1) NOT NULL DEFAULT 0,
  `routine_role` enum('none','cleanser','moisturizer','sunscreen','treatment') NOT NULL DEFAULT 'none',
  `usage_period` enum('am','pm','both') NOT NULL DEFAULT 'both',
  `routine_instructions` text DEFAULT NULL,
  `gentle` tinyint(1) NOT NULL DEFAULT 0,
  `targeted_approved` tinyint(1) NOT NULL DEFAULT 0,
  `sunscreen_verified` tinyint(1) NOT NULL DEFAULT 0,
  `revision` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_suitability`
--

INSERT INTO `product_suitability` (`product_id`, `ingredients_complete`, `routine_role`, `usage_period`, `routine_instructions`, `gentle`, `targeted_approved`, `sunscreen_verified`, `revision`, `updated_at`) VALUES
(1, 0, 'moisturizer', 'both', 'Apply after cleansing and any toner or serum.\nSmooth a small amount over your face and neck, avoiding the eyes.\nGently massage until evenly distributed.\nUse morning and evening as needed. Follow with sunscreen in the morning.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(2, 0, 'treatment', 'both', 'Apply after cleansing and toning.\nSmooth a small amount over your face and neck, avoiding the eyes and lips.\nGently pat until absorbed, then follow with moisturizer.\nFor a morning routine, finish with sunscreen.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(3, 0, 'none', 'both', 'Cleanse your face and gently pat dry.\nApply a small amount with clean hands or a cotton pad, avoiding the eyes and lips.\nGently pat over the face without rubbing.\nFollow with serum and moisturizer. Use sunscreen during the day.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(4, 0, 'none', 'pm', 'Apply after cleansing to dry skin, avoiding the eyes, lips, broken skin, and irritated areas.\nUse only the amount and frequency directed on the product label; start with the lowest recommended frequency.\nFollow with moisturizer and avoid layering with other exfoliants in the same routine.\nUse sunscreen during the day. Stop use if persistent irritation develops.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(5, 0, 'none', 'both', 'Cleanse your face and gently pat dry.\nApply a small amount with clean hands or a cotton pad, avoiding the eyes and lips.\nGently pat over the face without rubbing.\nFollow with serum and moisturizer. Use sunscreen during the day.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(6, 0, 'none', 'both', 'Cleanse your face and gently pat dry.\nApply a small amount with clean hands or a cotton pad, avoiding the eyes and lips.\nGently pat over the face without rubbing.\nFollow with serum and moisturizer. Use sunscreen during the day.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(7, 0, 'none', 'both', 'Cleanse your face and gently pat dry.\nApply a small amount with clean hands or a cotton pad, avoiding the eyes and lips.\nGently pat over the face without rubbing.\nFollow with serum and moisturizer. Use sunscreen during the day.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(8, 0, 'none', 'both', 'Cleanse your face and gently pat dry.\nApply a small amount with clean hands or a cotton pad, avoiding the eyes and lips.\nGently pat over the face without rubbing.\nFollow with serum and moisturizer. Use sunscreen during the day.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(9, 0, 'none', 'both', 'Apply after cleansing and toning.\nSmooth a small amount over your face and neck, avoiding the eyes and lips.\nGently pat until absorbed, then follow with moisturizer.\nFor a morning routine, finish with sunscreen.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(10, 0, 'none', 'both', 'Apply after cleansing and toning.\nSmooth a small amount over your face and neck, avoiding the eyes and lips.\nGently pat until absorbed, then follow with moisturizer.\nFor a morning routine, finish with sunscreen.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(11, 0, 'none', 'both', 'Apply after cleansing and toning.\nSmooth a small amount over your face and neck, avoiding the eyes and lips.\nGently pat until absorbed, then follow with moisturizer.\nFor a morning routine, finish with sunscreen.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(12, 0, 'none', 'both', 'Apply after cleansing and toning.\nSmooth a small amount over your face and neck, avoiding the eyes and lips.\nGently pat until absorbed, then follow with moisturizer.\nFor a morning routine, finish with sunscreen.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(13, 0, 'none', 'both', 'Apply after cleansing and toning.\nSmooth a small amount over your face and neck, avoiding the eyes and lips.\nGently pat until absorbed, then follow with moisturizer.\nFor a morning routine, finish with sunscreen.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(14, 0, 'moisturizer', 'both', 'Apply after cleansing and any toner or serum.\nSmooth a small amount over your face and neck, avoiding the eyes.\nGently massage until evenly distributed.\nUse morning and evening as needed. Follow with sunscreen in the morning.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(15, 0, 'moisturizer', 'both', 'Apply after cleansing and any toner or serum.\nSmooth a small amount over your face and neck, avoiding the eyes.\nGently massage until evenly distributed.\nUse morning and evening as needed. Follow with sunscreen in the morning.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(16, 0, 'moisturizer', 'both', 'Apply after cleansing and any toner or serum.\nSmooth a small amount over your face and neck, avoiding the eyes.\nGently massage until evenly distributed.\nUse morning and evening as needed. Follow with sunscreen in the morning.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(17, 0, 'moisturizer', 'both', 'Apply after cleansing and any toner or serum.\nSmooth a small amount over your face and neck, avoiding the eyes.\nGently massage until evenly distributed.\nUse morning and evening as needed. Follow with sunscreen in the morning.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(18, 0, 'moisturizer', 'both', 'Apply after cleansing and any toner or serum.\nSmooth a small amount over your face and neck, avoiding the eyes.\nGently massage until evenly distributed.\nUse morning and evening as needed. Follow with sunscreen in the morning.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(19, 0, 'sunscreen', 'am', 'Apply generously and evenly to dry skin as the last skincare step, before makeup.\nCover your face, ears, neck, and other exposed areas, following the amount directed on the product label.\nApply about 15 minutes before going outdoors.\nWhen outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.\nUse alongside shade, a hat, and protective clothing.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(20, 0, 'sunscreen', 'am', 'Apply generously and evenly to dry skin as the last skincare step, before makeup.\nCover your face, ears, neck, and other exposed areas, following the amount directed on the product label.\nApply about 15 minutes before going outdoors.\nWhen outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.\nUse alongside shade, a hat, and protective clothing.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(21, 0, 'sunscreen', 'am', 'Apply generously and evenly to dry skin as the last skincare step, before makeup.\nCover your face, ears, neck, and other exposed areas, following the amount directed on the product label.\nApply about 15 minutes before going outdoors.\nWhen outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.\nUse alongside shade, a hat, and protective clothing.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(22, 0, 'sunscreen', 'am', 'Apply generously and evenly to dry skin as the last skincare step, before makeup.\nCover your face, ears, neck, and other exposed areas, following the amount directed on the product label.\nApply about 15 minutes before going outdoors.\nWhen outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.\nUse alongside shade, a hat, and protective clothing.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(23, 0, 'sunscreen', 'am', 'Apply generously and evenly to dry skin as the last skincare step, before makeup.\nCover your face, ears, neck, and other exposed areas, following the amount directed on the product label.\nApply about 15 minutes before going outdoors.\nWhen outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.\nUse alongside shade, a hat, and protective clothing.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(24, 0, 'sunscreen', 'am', 'Apply generously and evenly to dry skin as the last skincare step, before makeup.\nCover your face, ears, neck, and other exposed areas, following the amount directed on the product label.\nApply about 15 minutes before going outdoors.\nWhen outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.\nUse alongside shade, a hat, and protective clothing.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(25, 0, 'cleanser', 'both', 'Wet your face with lukewarm water.\nMassage a small amount over your skin with your fingertips, avoiding the eyes.\nRinse thoroughly and gently pat dry.\nFollow with your serum or moisturizer. Use in the morning and evening as needed.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(26, 0, 'cleanser', 'both', 'Wet your face with lukewarm water.\nMassage a small amount over your skin with your fingertips, avoiding the eyes.\nRinse thoroughly and gently pat dry.\nFollow with your serum or moisturizer. Use in the morning and evening as needed.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(27, 0, 'cleanser', 'both', 'Wet your face with lukewarm water.\nMassage a small amount over your skin with your fingertips, avoiding the eyes.\nRinse thoroughly and gently pat dry.\nFollow with your serum or moisturizer. Use in the morning and evening as needed.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(28, 0, 'cleanser', 'both', 'Wet your face with lukewarm water.\nMassage a small amount over your skin with your fingertips, avoiding the eyes.\nRinse thoroughly and gently pat dry.\nFollow with your serum or moisturizer. Use in the morning and evening as needed.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(29, 0, 'cleanser', 'both', 'Wet your face with lukewarm water.\nMassage a small amount over your skin with your fingertips, avoiding the eyes.\nRinse thoroughly and gently pat dry.\nFollow with your serum or moisturizer. Use in the morning and evening as needed.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(30, 0, 'cleanser', 'both', 'Wet your face with lukewarm water.\nMassage a small amount over your skin with your fingertips, avoiding the eyes.\nRinse thoroughly and gently pat dry.\nFollow with your serum or moisturizer. Use in the morning and evening as needed.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(31, 0, 'none', 'both', 'Cleanse your face and gently pat dry.\nApply a thin, even layer, avoiding the eyes, lips, and irritated areas.\nLeave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.\nPat dry and follow with moisturizer. Follow the label for how often to use.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(32, 0, 'none', 'both', 'Apply a thin, even layer to clean, dry skin, focusing on oily areas if desired.\nAvoid the eyes, lips, and irritated or broken skin.\nLeave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.\nPat dry and follow with moisturizer. Follow the label for how often to use.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(33, 0, 'none', 'both', 'Cleanse your face and gently pat dry.\nApply a thin, even layer, avoiding the eyes, lips, and irritated areas.\nLeave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.\nPat dry and follow with moisturizer. Follow the label for how often to use.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(34, 0, 'none', 'both', 'Cleanse your face and gently pat dry.\nApply a thin, even layer, avoiding the eyes, lips, and irritated areas.\nLeave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.\nPat dry and follow with moisturizer. Follow the label for how often to use.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(35, 0, 'none', 'both', 'Cleanse your face and gently pat dry.\nApply a thin, even layer, avoiding the eyes, lips, and irritated areas.\nLeave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.\nPat dry and follow with moisturizer. Follow the label for how often to use.', 0, 0, 0, 2, '2026-12-13 15:19:20'),
(36, 0, 'none', 'both', 'Cleanse your face and gently pat dry.\nApply a thin, even layer, avoiding the eyes, lips, and irritated areas.\nLeave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.\nPat dry and follow with moisturizer. Follow the label for how often to use.', 0, 0, 0, 2, '2026-12-13 15:19:20');

-- --------------------------------------------------------

--
-- Table structure for table `product_suitability_tags`
--

CREATE TABLE `product_suitability_tags` (
  `product_id` int(10) UNSIGNED NOT NULL,
  `suitability_tag_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_suitability_tags`
--

INSERT INTO `product_suitability_tags` (`product_id`, `suitability_tag_id`) VALUES
(2, 1),
(2, 2),
(2, 3),
(2, 5);

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `size_capacity` varchar(100) NOT NULL,
  `variant_label` varchar(100) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `variant_sku` varchar(100) DEFAULT NULL,
  `low_stock_threshold` int(10) UNSIGNED NOT NULL DEFAULT 15,
  `last_restocked_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `size_capacity`, `variant_label`, `image_path`, `price`, `stock_quantity`, `created_at`, `updated_at`, `variant_sku`, `low_stock_threshold`, `last_restocked_at`) VALUES
(1, 1, '50g', 'Mini', 'uploads/products/purevia-gallery-1-50g.png', 79.00, 30, '2026-10-30 15:38:02', '2026-12-13 12:16:31', NULL, 15, NULL),
(2, 1, '100g', 'Regular', 'uploads/products/purevia-gallery-1-100g.png', 129.00, 30, '2026-10-30 15:38:02', '2026-12-13 12:16:31', NULL, 15, NULL),
(3, 1, '150g', NULL, 'uploads/products/purevia-gallery-1-150g.png', 179.00, 25, '2026-10-30 15:38:02', '2026-12-13 12:16:31', NULL, 15, NULL),
(4, 1, '500g', NULL, 'uploads/products/purevia-gallery-1-500g.png', 399.00, 25, '2026-10-30 15:38:02', '2026-12-13 12:16:31', NULL, 15, NULL),
(5, 2, '30ml', NULL, 'uploads/products/purevia-gallery-2-30ml.png', 79.00, 20, '2026-10-30 18:52:06', '2026-12-13 12:16:31', NULL, 15, NULL),
(6, 2, '50ml', NULL, 'uploads/products/purevia-gallery-2-50ml.png', 119.00, 20, '2026-10-30 18:52:06', '2026-12-13 12:16:31', NULL, 15, NULL),
(7, 2, '100ml', NULL, 'uploads/products/purevia-gallery-2-100ml.png', 199.00, 20, '2026-10-30 18:52:06', '2026-12-13 12:16:31', NULL, 15, NULL),
(8, 3, '150 mL', NULL, 'uploads/products/purevia-gallery-3-150ml.png', 229.00, 24, '2026-12-13 11:51:32', '2026-12-13 12:16:31', 'PRD-000003-001', 15, NULL),
(9, 4, '150 mL', NULL, 'uploads/products/purevia-gallery-4-150ml.png', 279.00, 95, '2026-12-13 11:51:32', '2026-12-13 12:16:31', 'PRD-000004-001', 15, NULL),
(10, 5, '150 mL', NULL, 'uploads/products/purevia-gallery-5-150ml.png', 249.00, 38, '2026-12-13 11:51:32', '2026-12-13 12:16:31', 'PRD-000005-001', 15, NULL),
(11, 6, '150 mL', NULL, 'uploads/products/purevia-gallery-6-150ml.png', 249.00, 86, '2026-12-13 11:51:32', '2026-12-13 12:16:31', 'PRD-000006-001', 15, NULL),
(12, 7, '150 mL', NULL, 'uploads/products/purevia-gallery-7-150ml.png', 229.00, 61, '2026-12-13 11:51:32', '2026-12-13 12:16:31', 'PRD-000007-001', 15, NULL),
(13, 8, '150 mL', NULL, 'uploads/products/purevia-gallery-8-150ml.png', 219.00, 57, '2026-12-13 11:51:32', '2026-12-13 12:16:31', 'PRD-000008-001', 15, NULL),
(14, 9, '30 mL', NULL, 'uploads/products/purevia-gallery-9-30ml.png', 279.00, 75, '2026-12-13 11:51:32', '2026-12-13 12:16:31', 'PRD-000009-001', 15, NULL),
(15, 10, '30 mL', NULL, 'uploads/products/purevia-gallery-10-30ml.png', 299.00, 40, '2026-12-13 11:51:32', '2026-12-13 12:16:31', 'PRD-000010-001', 15, NULL),
(16, 11, '30 mL', NULL, 'uploads/products/purevia-gallery-11-30ml.png', 299.00, 66, '2026-12-13 11:51:32', '2026-12-13 12:16:31', 'PRD-000011-001', 15, NULL),
(17, 12, '30 mL', NULL, 'uploads/products/purevia-gallery-12-30ml.png', 329.00, 71, '2026-12-13 11:51:32', '2026-12-13 12:16:31', 'PRD-000012-001', 15, NULL),
(18, 13, '30 mL', NULL, 'uploads/products/purevia-gallery-13-30ml.png', 299.00, 51, '2026-12-13 11:51:32', '2026-12-13 12:16:31', 'PRD-000013-001', 15, NULL),
(19, 14, '50 g', NULL, 'uploads/products/purevia-gallery-14-50g.png', 299.00, 46, '2026-12-13 11:51:32', '2026-12-13 12:16:31', 'PRD-000014-001', 15, NULL),
(20, 15, '50 g', NULL, 'uploads/products/purevia-gallery-15-50g.png', 279.00, 96, '2026-12-13 11:51:32', '2026-12-13 12:16:31', 'PRD-000015-001', 15, NULL),
(21, 16, '50 g', NULL, 'uploads/products/purevia-gallery-16-50g.png', 269.00, 85, '2026-12-13 11:51:32', '2026-12-13 12:16:31', 'PRD-000016-001', 15, NULL),
(22, 17, '50 g', NULL, 'uploads/products/purevia-gallery-17-50g.png', 279.00, 60, '2026-12-13 11:51:32', '2026-12-13 12:16:31', 'PRD-000017-001', 15, NULL),
(23, 18, '50 g', NULL, 'uploads/products/purevia-gallery-18-50g.png', 269.00, 60, '2026-12-13 11:51:32', '2026-12-13 12:16:31', 'PRD-000018-001', 15, NULL),
(24, 19, '50 g', NULL, 'uploads/products/purevia-gallery-19-50g.png', 329.00, 40, '2026-12-13 11:51:32', '2026-12-13 12:16:31', 'PRD-000019-001', 15, NULL),
(25, 20, '50 g', NULL, 'uploads/products/purevia-gallery-20-50g.png', 329.00, 93, '2026-12-13 11:51:32', '2026-12-13 12:16:31', 'PRD-000020-001', 15, NULL),
(26, 21, '50 g', NULL, 'uploads/products/purevia-gallery-21-50g.png', 349.00, 69, '2026-12-13 11:51:32', '2026-12-13 12:16:31', 'PRD-000021-001', 15, NULL),
(27, 22, '50 g', NULL, 'uploads/products/purevia-gallery-22-50g.png', 329.00, 54, '2026-12-13 11:51:32', '2026-12-13 12:16:32', 'PRD-000022-001', 15, NULL),
(28, 23, '50 g', NULL, 'uploads/products/purevia-gallery-23-50g.png', 329.00, 25, '2026-12-13 11:51:32', '2026-12-13 12:16:32', 'PRD-000023-001', 15, NULL),
(29, 24, '50 g', NULL, 'uploads/products/purevia-gallery-24-50g.png', 349.00, 79, '2026-12-13 11:51:32', '2026-12-13 12:16:32', 'PRD-000024-001', 15, NULL),
(30, 25, '120 mL', NULL, 'uploads/products/purevia-chamomile-comfort-cleanser.png', 219.00, 32, '2026-12-13 11:51:32', '2026-12-13 14:17:36', 'PRD-000025-001', 15, NULL),
(31, 26, '120 mL', NULL, 'uploads/products/purevia-green-tea-fresh-cleanser.png', 229.00, 95, '2026-12-13 11:51:32', '2026-12-13 14:17:36', 'PRD-000026-001', 15, NULL),
(32, 27, '120 mL', NULL, 'uploads/products/purevia-pomegranate-glow-cleanser.png', 239.00, 27, '2026-12-13 11:51:32', '2026-12-13 14:17:36', 'PRD-000027-001', 15, NULL),
(33, 28, '120 mL', NULL, 'uploads/products/purevia-rice-soft-milk-cleanser.png', 219.00, 89, '2026-12-13 11:51:32', '2026-12-13 14:17:36', 'PRD-000028-001', 15, NULL),
(34, 29, '120 mL', NULL, 'uploads/products/purevia-watermelon-dew-cleanser.png', 229.00, 88, '2026-12-13 11:51:32', '2026-12-13 14:17:36', 'PRD-000029-001', 15, NULL),
(35, 30, '120 mL', NULL, 'uploads/products/purevia-yuzu-fresh-foam-cleanser.png', 239.00, 87, '2026-12-13 11:51:32', '2026-12-13 14:17:36', 'PRD-000030-001', 15, NULL),
(36, 31, '50 g', NULL, 'uploads/products/purevia-chamomile-comfort-mask.png', 199.00, 46, '2026-12-13 11:51:32', '2026-12-13 14:17:36', 'PRD-000031-001', 15, NULL),
(37, 32, '50 g', NULL, 'uploads/products/purevia-green-tea-clay-mask.png', 229.00, 40, '2026-12-13 11:51:32', '2026-12-13 14:17:36', 'PRD-000032-001', 15, NULL),
(38, 33, '50 g', NULL, 'uploads/products/purevia-pomegranate-glow-mask.png', 219.00, 80, '2026-12-13 11:51:32', '2026-12-13 14:17:36', 'PRD-000033-001', 15, NULL),
(39, 34, '50 g', NULL, 'uploads/products/purevia-rice-soft-mask.png', 199.00, 56, '2026-12-13 11:51:32', '2026-12-13 14:17:36', 'PRD-000034-001', 15, NULL),
(40, 35, '50 g', NULL, 'uploads/products/purevia-watermelon-dew-mask.png', 199.00, 71, '2026-12-13 11:51:32', '2026-12-13 14:17:36', 'PRD-000035-001', 15, NULL),
(41, 36, '50 g', NULL, 'uploads/products/purevia-yuzu-fresh-mask.png', 219.00, 62, '2026-12-13 11:51:32', '2026-12-13 14:17:36', 'PRD-000036-001', 15, NULL),
(42, 2, '150ml', NULL, 'uploads/products/purevia-gallery-2-150ml.png', 269.00, 37, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000002-150ML', 15, NULL),
(43, 3, '100ml', NULL, 'uploads/products/purevia-gallery-3-100ml.png', 169.00, 50, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000003-100ML', 15, NULL),
(44, 3, '250ml', NULL, 'uploads/products/purevia-gallery-3-250ml.png', 339.00, 26, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000003-250ML', 15, NULL),
(45, 3, '500ml', NULL, 'uploads/products/purevia-gallery-3-500ml.png', 569.00, 89, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000003-500ML', 15, NULL),
(46, 4, '100ml', NULL, 'uploads/products/purevia-gallery-4-100ml.png', 209.00, 77, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000004-100ML', 15, NULL),
(47, 4, '250ml', NULL, 'uploads/products/purevia-gallery-4-250ml.png', 409.00, 96, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000004-250ML', 15, NULL),
(48, 4, '500ml', NULL, 'uploads/products/purevia-gallery-4-500ml.png', 689.00, 48, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000004-500ML', 15, NULL),
(49, 5, '100ml', NULL, 'uploads/products/purevia-gallery-5-100ml.png', 179.00, 51, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000005-100ML', 15, NULL),
(50, 5, '250ml', NULL, 'uploads/products/purevia-gallery-5-250ml.png', 369.00, 84, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000005-250ML', 15, NULL),
(51, 5, '500ml', NULL, 'uploads/products/purevia-gallery-5-500ml.png', 619.00, 53, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000005-500ML', 15, NULL),
(52, 6, '100ml', NULL, 'uploads/products/purevia-gallery-6-100ml.png', 179.00, 96, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000006-100ML', 15, NULL),
(53, 6, '250ml', NULL, 'uploads/products/purevia-gallery-6-250ml.png', 369.00, 36, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000006-250ML', 15, NULL),
(54, 6, '500ml', NULL, 'uploads/products/purevia-gallery-6-500ml.png', 619.00, 67, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000006-500ML', 15, NULL),
(55, 7, '100ml', NULL, 'uploads/products/purevia-gallery-7-100ml.png', 169.00, 40, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000007-100ML', 15, NULL),
(56, 7, '250ml', NULL, 'uploads/products/purevia-gallery-7-250ml.png', 339.00, 82, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000007-250ML', 15, NULL),
(57, 7, '500ml', NULL, 'uploads/products/purevia-gallery-7-500ml.png', 569.00, 59, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000007-500ML', 15, NULL),
(58, 8, '100ml', NULL, 'uploads/products/purevia-gallery-8-100ml.png', 159.00, 94, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000008-100ML', 15, NULL),
(59, 8, '250ml', NULL, 'uploads/products/purevia-gallery-8-250ml.png', 319.00, 32, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000008-250ML', 15, NULL),
(60, 8, '500ml', NULL, 'uploads/products/purevia-gallery-8-500ml.png', 539.00, 88, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000008-500ML', 15, NULL),
(61, 9, '50ml', NULL, 'uploads/products/purevia-gallery-9-50ml.png', 409.00, 61, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000009-50ML', 15, NULL),
(62, 9, '100ml', NULL, 'uploads/products/purevia-gallery-9-100ml.png', 689.00, 58, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000009-100ML', 15, NULL),
(63, 9, '150ml', NULL, 'uploads/products/purevia-gallery-9-150ml.png', 929.00, 89, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000009-150ML', 15, NULL),
(64, 10, '50ml', NULL, 'uploads/products/purevia-gallery-10-50ml.png', 439.00, 36, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000010-50ML', 15, NULL),
(65, 10, '100ml', NULL, 'uploads/products/purevia-gallery-10-100ml.png', 739.00, 52, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000010-100ML', 15, NULL),
(66, 10, '150ml', NULL, 'uploads/products/purevia-gallery-10-150ml.png', 999.00, 34, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000010-150ML', 15, NULL),
(67, 11, '50ml', NULL, 'uploads/products/purevia-gallery-11-50ml.png', 439.00, 82, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000011-50ML', 15, NULL),
(68, 11, '100ml', NULL, 'uploads/products/purevia-gallery-11-100ml.png', 739.00, 27, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000011-100ML', 15, NULL),
(69, 11, '150ml', NULL, 'uploads/products/purevia-gallery-11-150ml.png', 999.00, 67, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000011-150ML', 15, NULL),
(70, 12, '50ml', NULL, 'uploads/products/purevia-gallery-12-50ml.png', 479.00, 92, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000012-50ML', 15, NULL),
(71, 12, '100ml', NULL, 'uploads/products/purevia-gallery-12-100ml.png', 809.00, 63, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000012-100ML', 15, NULL),
(72, 12, '150ml', NULL, 'uploads/products/purevia-gallery-12-150ml.png', 1099.00, 64, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000012-150ML', 15, NULL),
(73, 13, '50ml', NULL, 'uploads/products/purevia-gallery-13-50ml.png', 439.00, 79, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000013-50ML', 15, NULL),
(74, 13, '100ml', NULL, 'uploads/products/purevia-gallery-13-100ml.png', 739.00, 56, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000013-100ML', 15, NULL),
(75, 13, '150ml', NULL, 'uploads/products/purevia-gallery-13-150ml.png', 999.00, 64, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000013-150ML', 15, NULL),
(76, 14, '100g', NULL, 'uploads/products/purevia-gallery-14-100g.png', 499.00, 48, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000014-100G', 15, NULL),
(77, 14, '150g', NULL, 'uploads/products/purevia-gallery-14-150g.png', 679.00, 85, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000014-150G', 15, NULL),
(78, 14, '500g', NULL, 'uploads/products/purevia-gallery-14-500g.png', 1679.00, 82, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000014-500G', 15, NULL),
(79, 15, '100g', NULL, 'uploads/products/purevia-gallery-15-100g.png', 469.00, 63, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000015-100G', 15, NULL),
(80, 15, '150g', NULL, 'uploads/products/purevia-gallery-15-150g.png', 639.00, 79, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000015-150G', 15, NULL),
(81, 15, '500g', NULL, 'uploads/products/purevia-gallery-15-500g.png', 1569.00, 49, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000015-500G', 15, NULL),
(82, 16, '100g', NULL, 'uploads/products/purevia-gallery-16-100g.png', 449.00, 87, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000016-100G', 15, NULL),
(83, 16, '150g', NULL, 'uploads/products/purevia-gallery-16-150g.png', 609.00, 90, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000016-150G', 15, NULL),
(84, 16, '500g', NULL, 'uploads/products/purevia-gallery-16-500g.png', 1509.00, 90, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000016-500G', 15, NULL),
(85, 17, '100g', NULL, 'uploads/products/purevia-gallery-17-100g.png', 469.00, 48, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000017-100G', 15, NULL),
(86, 17, '150g', NULL, 'uploads/products/purevia-gallery-17-150g.png', 639.00, 75, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000017-150G', 15, NULL),
(87, 17, '500g', NULL, 'uploads/products/purevia-gallery-17-500g.png', 1569.00, 32, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000017-500G', 15, NULL),
(88, 18, '100g', NULL, 'uploads/products/purevia-gallery-18-100g.png', 449.00, 53, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000018-100G', 15, NULL),
(89, 18, '150g', NULL, 'uploads/products/purevia-gallery-18-150g.png', 609.00, 24, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000018-150G', 15, NULL),
(90, 18, '500g', NULL, 'uploads/products/purevia-gallery-18-500g.png', 1509.00, 46, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000018-500G', 15, NULL),
(91, 19, '100g', NULL, 'uploads/products/purevia-gallery-19-100g.png', 549.00, 75, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000019-100G', 15, NULL),
(92, 19, '150g', NULL, 'uploads/products/purevia-gallery-19-150g.png', 749.00, 90, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000019-150G', 15, NULL),
(93, 19, '500g', NULL, 'uploads/products/purevia-gallery-19-500g.png', 1849.00, 95, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000019-500G', 15, NULL),
(94, 20, '100g', NULL, 'uploads/products/purevia-gallery-20-100g.png', 549.00, 54, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000020-100G', 15, NULL),
(95, 20, '150g', NULL, 'uploads/products/purevia-gallery-20-150g.png', 749.00, 25, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000020-150G', 15, NULL),
(96, 20, '500g', NULL, 'uploads/products/purevia-gallery-20-500g.png', 1849.00, 60, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000020-500G', 15, NULL),
(97, 21, '100g', NULL, 'uploads/products/purevia-gallery-21-100g.png', 589.00, 82, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000021-100G', 15, NULL),
(98, 21, '150g', NULL, 'uploads/products/purevia-gallery-21-150g.png', 799.00, 63, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000021-150G', 15, NULL),
(99, 21, '500g', NULL, 'uploads/products/purevia-gallery-21-500g.png', 1959.00, 75, '2026-12-13 12:16:31', '2026-12-13 12:16:31', 'PRD-000021-500G', 15, NULL),
(100, 22, '100g', NULL, 'uploads/products/purevia-gallery-22-100g.png', 549.00, 32, '2026-12-13 12:16:32', '2026-12-13 12:16:32', 'PRD-000022-100G', 15, NULL),
(101, 22, '150g', NULL, 'uploads/products/purevia-gallery-22-150g.png', 749.00, 41, '2026-12-13 12:16:32', '2026-12-13 12:16:32', 'PRD-000022-150G', 15, NULL),
(102, 22, '500g', NULL, 'uploads/products/purevia-gallery-22-500g.png', 1849.00, 34, '2026-12-13 12:16:32', '2026-12-13 12:16:32', 'PRD-000022-500G', 15, NULL),
(103, 23, '100g', NULL, 'uploads/products/purevia-gallery-23-100g.png', 549.00, 71, '2026-12-13 12:16:32', '2026-12-13 12:16:32', 'PRD-000023-100G', 15, NULL),
(104, 23, '150g', NULL, 'uploads/products/purevia-gallery-23-150g.png', 749.00, 78, '2026-12-13 12:16:32', '2026-12-13 12:16:32', 'PRD-000023-150G', 15, NULL),
(105, 23, '500g', NULL, 'uploads/products/purevia-gallery-23-500g.png', 1849.00, 28, '2026-12-13 12:16:32', '2026-12-13 12:16:32', 'PRD-000023-500G', 15, NULL),
(106, 24, '100g', NULL, 'uploads/products/purevia-gallery-24-100g.png', 589.00, 81, '2026-12-13 12:16:32', '2026-12-13 12:16:32', 'PRD-000024-100G', 15, NULL),
(107, 24, '150g', NULL, 'uploads/products/purevia-gallery-24-150g.png', 799.00, 61, '2026-12-13 12:16:32', '2026-12-13 12:16:32', 'PRD-000024-150G', 15, NULL),
(108, 24, '500g', NULL, 'uploads/products/purevia-gallery-24-500g.png', 1959.00, 81, '2026-12-13 12:16:32', '2026-12-13 12:16:32', 'PRD-000024-500G', 15, NULL),
(113, 25, '150 mL', NULL, 'uploads/products/purevia-gallery-25-150ml.png', 259.00, 69, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000025-150ML', 15, NULL),
(114, 25, '250 mL', NULL, 'uploads/products/purevia-gallery-25-250ml.png', 379.00, 86, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000025-250ML', 15, NULL),
(115, 25, '500 mL', NULL, 'uploads/products/purevia-gallery-25-500ml.png', 639.00, 75, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000025-500ML', 15, NULL),
(116, 26, '150 mL', NULL, 'uploads/products/purevia-gallery-26-150ml.png', 269.00, 75, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000026-150ML', 15, NULL),
(117, 26, '250 mL', NULL, 'uploads/products/purevia-gallery-26-250ml.png', 399.00, 85, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000026-250ML', 15, NULL),
(118, 26, '500 mL', NULL, 'uploads/products/purevia-gallery-26-500ml.png', 669.00, 84, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000026-500ML', 15, NULL),
(119, 27, '150 mL', NULL, 'uploads/products/purevia-gallery-27-150ml.png', 279.00, 25, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000027-150ML', 15, NULL),
(120, 27, '250 mL', NULL, 'uploads/products/purevia-gallery-27-250ml.png', 419.00, 88, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000027-250ML', 15, NULL),
(121, 27, '500 mL', NULL, 'uploads/products/purevia-gallery-27-500ml.png', 699.00, 79, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000027-500ML', 15, NULL),
(122, 28, '150 mL', NULL, 'uploads/products/purevia-gallery-28-150ml.png', 259.00, 39, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000028-150ML', 15, NULL),
(123, 28, '250 mL', NULL, 'uploads/products/purevia-gallery-28-250ml.png', 379.00, 43, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000028-250ML', 15, NULL),
(124, 28, '500 mL', NULL, 'uploads/products/purevia-gallery-28-500ml.png', 639.00, 80, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000028-500ML', 15, NULL),
(125, 29, '150 mL', NULL, 'uploads/products/purevia-gallery-29-150ml.png', 269.00, 96, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000029-150ML', 15, NULL),
(126, 29, '250 mL', NULL, 'uploads/products/purevia-gallery-29-250ml.png', 399.00, 82, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000029-250ML', 15, NULL),
(127, 29, '500 mL', NULL, 'uploads/products/purevia-gallery-29-500ml.png', 669.00, 63, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000029-500ML', 15, NULL),
(128, 30, '150 mL', NULL, 'uploads/products/purevia-gallery-30-150ml.png', 279.00, 90, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000030-150ML', 15, NULL),
(129, 30, '250 mL', NULL, 'uploads/products/purevia-gallery-30-250ml.png', 419.00, 24, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000030-250ML', 15, NULL),
(130, 30, '500 mL', NULL, 'uploads/products/purevia-gallery-30-500ml.png', 699.00, 67, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000030-500ML', 15, NULL),
(131, 31, '100 g', NULL, 'uploads/products/purevia-gallery-31-100g.png', 339.00, 81, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000031-100G', 15, NULL),
(132, 31, '150 g', NULL, 'uploads/products/purevia-gallery-31-150g.png', 449.00, 89, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000031-150G', 15, NULL),
(133, 31, '500 g', NULL, 'uploads/products/purevia-gallery-31-500g.png', 1119.00, 55, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000031-500G', 15, NULL),
(134, 32, '100 g', NULL, 'uploads/products/purevia-gallery-32-100g.png', 389.00, 95, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000032-100G', 15, NULL),
(135, 32, '150 g', NULL, 'uploads/products/purevia-gallery-32-150g.png', 519.00, 39, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000032-150G', 15, NULL),
(136, 32, '500 g', NULL, 'uploads/products/purevia-gallery-32-500g.png', 1289.00, 30, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000032-500G', 15, NULL),
(137, 33, '100 g', NULL, 'uploads/products/purevia-gallery-33-100g.png', 369.00, 94, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000033-100G', 15, NULL),
(138, 33, '150 g', NULL, 'uploads/products/purevia-gallery-33-150g.png', 499.00, 76, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000033-150G', 15, NULL),
(139, 33, '500 g', NULL, 'uploads/products/purevia-gallery-33-500g.png', 1229.00, 39, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000033-500G', 15, NULL),
(140, 34, '100 g', NULL, 'uploads/products/purevia-gallery-34-100g.png', 339.00, 85, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000034-100G', 15, NULL),
(141, 34, '150 g', NULL, 'uploads/products/purevia-gallery-34-150g.png', 449.00, 40, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000034-150G', 15, NULL),
(142, 34, '500 g', NULL, 'uploads/products/purevia-gallery-34-500g.png', 1119.00, 27, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000034-500G', 15, NULL),
(143, 35, '100 g', NULL, 'uploads/products/purevia-gallery-35-100g.png', 339.00, 51, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000035-100G', 15, NULL),
(144, 35, '150 g', NULL, 'uploads/products/purevia-gallery-35-150g.png', 449.00, 30, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000035-150G', 15, NULL),
(145, 35, '500 g', NULL, 'uploads/products/purevia-gallery-35-500g.png', 1119.00, 35, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000035-500G', 15, NULL),
(146, 36, '100 g', NULL, 'uploads/products/purevia-gallery-36-100g.png', 369.00, 25, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000036-100G', 15, NULL),
(147, 36, '150 g', NULL, 'uploads/products/purevia-gallery-36-150g.png', 499.00, 38, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000036-150G', 15, NULL),
(148, 36, '500 g', NULL, 'uploads/products/purevia-gallery-36-500g.png', 1229.00, 60, '2026-12-13 14:17:36', '2026-12-13 14:17:36', 'PRD-000036-500G', 15, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `review_images`
--

CREATE TABLE `review_images` (
  `id` int(10) UNSIGNED NOT NULL,
  `review_id` int(10) UNSIGNED NOT NULL,
  `image_path` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `review_votes`
--

CREATE TABLE `review_votes` (
  `id` int(10) UNSIGNED NOT NULL,
  `review_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `vote` enum('up','down') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(10) UNSIGNED NOT NULL,
  `role_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`) VALUES
(1, 'admin'),
(3, 'customer'),
(4, 'rider'),
(2, 'staff');

-- --------------------------------------------------------

--
-- Table structure for table `security_settings`
--

CREATE TABLE `security_settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `max_login_attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT 3,
  `lockout_minutes` int(10) UNSIGNED NOT NULL DEFAULT 15,
  `session_timeout_minutes` int(10) UNSIGNED NOT NULL DEFAULT 30,
  `password_min_length` tinyint(3) UNSIGNED NOT NULL DEFAULT 12,
  `require_uppercase` tinyint(1) NOT NULL DEFAULT 1,
  `require_lowercase` tinyint(1) NOT NULL DEFAULT 1,
  `require_number` tinyint(1) NOT NULL DEFAULT 1,
  `require_special_character` tinyint(1) NOT NULL DEFAULT 1,
  `password_expiry_days` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `require_otp` tinyint(1) NOT NULL DEFAULT 1,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `min_uppercase` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `min_lowercase` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `min_number` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `min_special_character` tinyint(3) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `skin_assessments`
--

CREATE TABLE `skin_assessments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `submission_key` char(64) NOT NULL,
  `assessment_method` enum('manual','guided') NOT NULL,
  `origin` enum('quiz','profile_edit') NOT NULL DEFAULT 'quiz',
  `skin_type_id` int(10) UNSIGNED DEFAULT NULL,
  `skin_type_label` varchar(100) DEFAULT NULL,
  `clarity` enum('clear','ambiguous','insufficient') NOT NULL,
  `profile_snapshot` mediumtext NOT NULL,
  `usefulness` tinyint(3) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `skin_concerns`
--

CREATE TABLE `skin_concerns` (
  `id` int(10) UNSIGNED NOT NULL,
  `concern_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skin_concerns`
--

INSERT INTO `skin_concerns` (`id`, `concern_name`, `description`, `status`, `created_at`) VALUES
(1, 'Acne', 'Breakouts, blackheads, and blemish-prone areas. This concern helps organize a routine focused on cleansing and appropriate pore care.', 'active', '2026-10-30 14:31:26'),
(2, 'Aging', 'The appearance of fine lines and skin that looks less supple. A routine may focus on moisture, a smoother-looking finish, and daytime sun care.', 'active', '2026-10-30 14:31:31'),
(3, 'Brightening', 'A skincare goal for a fresher, more radiant-looking complexion. This label concerns appearance rather than changing your natural skin color.', 'active', '2026-10-30 14:31:37'),
(4, 'Dark Spots', 'Localized marks that look darker than the surrounding skin, including marks left after blemishes. The skincare goal is a more even-looking complexion.', 'active', '2026-10-30 14:31:43'),
(5, 'Dryness', 'Skin that feels tight, rough, or short of moisture, sometimes with flaky areas. A routine focuses on comfortable cleansing and regular moisturizing.', 'active', '2026-10-30 14:31:50'),
(6, 'Enlarged Pores', 'Pores that appear more noticeable, often around the nose and T-zone. A routine may focus on surface oil and buildup without promising to permanently shrink pores.', 'active', '2026-10-30 14:31:55'),
(7, 'Hyperpigmentation', 'Uneven-looking patches of darker pigment across the skin. This is a tone-related skincare goal and does not identify the cause of pigmentation.', 'active', '2026-10-30 14:32:01'),
(8, 'Redness', 'Skin that looks flushed or feels easily uncomfortable. A simple, comfort-focused routine may be preferred; this label does not establish a skin diagnosis.', 'active', '2026-10-30 14:32:07'),
(17, 'Excess Oil', 'Visible surface oil or shine, especially around the forehead, nose, and chin. A routine focuses on fresh cleansing and a comfortable skin feel.', 'active', '2026-12-13 15:19:20'),
(18, 'Dullness', 'Skin that looks tired or lacks radiance. A consistent cleansing and moisturizing routine can support a fresher-looking finish.', 'active', '2026-12-13 15:19:20'),
(19, 'Uneven Texture', 'Skin that feels rough or looks bumpy rather than smooth. This concern helps identify routines focused on surface buildup and a smoother-looking finish.', 'active', '2026-12-13 15:19:20'),
(20, 'Sun Exposure', 'Time outdoors or exposure to sunlight. A daytime routine includes appropriate labeled sunscreen, regular reapplication, shade, and protective clothing.', 'active', '2026-12-13 15:19:20');

-- --------------------------------------------------------

--
-- Table structure for table `skin_profiles`
--

CREATE TABLE `skin_profiles` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `skin_type_id` int(10) UNSIGNED DEFAULT NULL,
  `sensitivity_level` enum('low','moderate','high') DEFAULT NULL,
  `skin_type_source` enum('manual','finder') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `assessment_method` enum('manual','guided') DEFAULT NULL,
  `sensitivity_score` decimal(5,4) DEFAULT NULL,
  `main_concern_id` int(10) UNSIGNED DEFAULT NULL,
  `ingredient_preference` enum('selected','none','unsure') NOT NULL DEFAULT 'none',
  `avoidance_reason` varchar(40) DEFAULT NULL,
  `routine_preference` enum('basic','targeted','unsure') NOT NULL DEFAULT 'basic',
  `assessment_answers` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `skin_profile_concerns`
--

CREATE TABLE `skin_profile_concerns` (
  `skin_profile_id` int(10) UNSIGNED NOT NULL,
  `concern_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `skin_questions`
--

CREATE TABLE `skin_questions` (
  `id` int(10) UNSIGNED NOT NULL,
  `question_key` varchar(40) NOT NULL,
  `prompt` varchar(1000) NOT NULL,
  `options_json` text NOT NULL,
  `source_key` varchar(40) NOT NULL,
  `rationale` varchar(2000) NOT NULL,
  `concern_id` int(10) UNSIGNED DEFAULT NULL,
  `is_core` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `revision` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `question_kind` enum('skin_type','sensitivity','clarification','observation') DEFAULT NULL,
  `answer_scores_json` text DEFAULT NULL,
  `concern_ids_json` text DEFAULT NULL,
  `skin_type_ids_json` text DEFAULT NULL,
  `concern_answer` varchar(1) NOT NULL DEFAULT 'A',
  `source_title` varchar(1000) DEFAULT NULL,
  `source_author` varchar(500) DEFAULT NULL,
  `source_url` varchar(2048) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `skin_questions`
--

INSERT INTO `skin_questions` (`id`, `question_key`, `prompt`, `options_json`, `source_key`, `rationale`, `concern_id`, `is_core`, `status`, `revision`, `created_at`, `updated_at`, `question_kind`, `answer_scores_json`, `concern_ids_json`, `skin_type_ids_json`, `concern_answer`, `source_title`, `source_author`, `source_url`) VALUES
(1, 'q2', 'How does your face usually feel about 30 minutes after washing with a gentle cleanser, before applying skincare?', '[\"Tight or uncomfortable\",\"Comfortable and balanced\",\"Oily or shiny across most of my face\",\"Tight on my cheeks but oily around my nose or forehead\",\"Not sure\"]', 'sos2014', 'Adapted observation for PureVia; not an original validated instrument item. Preserve answer meanings and order when editing.', NULL, 1, 'active', 1, '2026-10-30 13:12:59', '2026-10-30 18:08:22', 'skin_type', '{\"A\":{\"dry\":1},\"B\":{\"normal\":1},\"C\":{\"oily\":1},\"D\":{\"combination\":1},\"E\":[]}', '[]', '[]', 'A', NULL, NULL, NULL),
(2, 'q3', 'How does your skin usually look by midday?', '[\"Mostly dry or matte, sometimes flaky\",\"Neither especially dry nor oily\",\"Shiny across most of my face\",\"Shiny mainly on my forehead, nose, and chin\",\"Not sure\"]', 'sos2014', 'Adapted observation for PureVia; not an original validated instrument item. Preserve answer meanings and order when editing.', NULL, 1, 'active', 1, '2026-10-30 13:12:59', '2026-10-30 18:08:22', 'skin_type', '{\"A\":{\"dry\":1},\"B\":{\"normal\":1},\"C\":{\"oily\":1},\"D\":{\"combination\":1},\"E\":[]}', '[]', '[]', 'A', NULL, NULL, NULL),
(3, 'q4', 'How would you describe your cheeks most days?', '[\"Dry, tight, or rough\",\"Comfortable and balanced\",\"Oily or shiny\",\"Usually normal or dry while my T-zone is oily\",\"Not sure\"]', 'sos2014', 'Adapted observation for PureVia; not an original validated instrument item. Preserve answer meanings and order when editing.', NULL, 1, 'active', 1, '2026-10-30 13:12:59', '2026-10-30 18:08:22', 'skin_type', '{\"A\":{\"dry\":1},\"B\":{\"normal\":1},\"C\":{\"oily\":1},\"D\":{\"combination\":1},\"E\":[]}', '[]', '[]', 'A', NULL, NULL, NULL),
(4, 'q5', 'How does your forehead, nose, and chin (T-zone) usually behave?', '[\"Often dry or tight\",\"Usually balanced\",\"Very oily, along with my cheeks\",\"Oily while my cheeks are noticeably less oily\",\"Not sure\"]', 'sos2014', 'Adapted observation for PureVia; not an original validated instrument item. Preserve answer meanings and order when editing.', NULL, 1, 'active', 1, '2026-10-30 13:12:59', '2026-10-30 18:08:22', 'skin_type', '{\"A\":{\"dry\":1},\"B\":{\"normal\":1},\"C\":{\"oily\":1},\"D\":{\"combination\":1},\"E\":[]}', '[]', '[]', 'A', NULL, NULL, NULL),
(5, 'q6', 'How frequently do you notice dry patches or flaking?', '[\"Frequently across several facial areas\",\"Rarely or never\",\"Rarely, because my face is usually oily\",\"Sometimes, especially on my cheeks\",\"Not sure\"]', 'sos2014', 'Adapted observation for PureVia; not an original validated instrument item. Preserve answer meanings and order when editing.', NULL, 1, 'active', 1, '2026-10-30 13:12:59', '2026-10-30 18:08:22', 'skin_type', '{\"A\":{\"dry\":1},\"B\":{\"normal\":1},\"C\":{\"oily\":1},\"D\":{\"combination\":1},\"E\":[]}', '[]', '[]', 'A', NULL, NULL, NULL),
(6, 'q7', 'Which description best matches your skin throughout a typical day?', '[\"Often feels dry and needs moisturizing\",\"Usually feels comfortable and balanced\",\"Produces noticeable oil over most of my face\",\"Has both oily and dry or normal areas\",\"Changes significantly or I\'m not sure\"]', 'sos2014', 'Adapted observation for PureVia; not an original validated instrument item. Preserve answer meanings and order when editing.', NULL, 1, 'active', 1, '2026-10-30 13:12:59', '2026-10-30 18:08:22', 'skin_type', '{\"A\":{\"dry\":1},\"B\":{\"normal\":1},\"C\":{\"oily\":1},\"D\":{\"combination\":1},\"E\":[]}', '[]', '[]', 'A', NULL, NULL, NULL),
(7, 'q8', 'When you gently blot your face with clean tissue around midday, where do you usually notice oil?', '[\"Little or no oil anywhere\",\"A small amount distributed evenly\",\"Noticeable oil from both my T-zone and cheeks\",\"Oil mainly from my T-zone\",\"I haven\'t checked \\/ Not sure\"]', 'sos2014', 'Adapted observation for PureVia; not an original validated instrument item. Preserve answer meanings and order when editing.', NULL, 1, 'active', 1, '2026-10-30 13:12:59', '2026-10-30 18:08:22', 'skin_type', '{\"A\":{\"dry\":1},\"B\":{\"normal\":1},\"C\":{\"oily\":1},\"D\":{\"combination\":1},\"E\":[]}', '[]', '[]', 'A', NULL, NULL, NULL),
(8, 'q9', 'How often does your skin sting, burn, or become irritated after applying skincare products?', '[\"Never or rarely\",\"Occasionally\",\"Frequently\",\"Not sure\"]', 'bstq2025', 'Adapted observation for PureVia; not an original validated instrument item. Preserve answer meanings and order when editing.', NULL, 1, 'active', 1, '2026-10-30 13:12:59', '2026-10-30 18:08:22', 'sensitivity', '{\"A\":{\"sensitivity\":0},\"B\":{\"sensitivity\":1},\"C\":{\"sensitivity\":2},\"D\":[]}', '[]', '[]', 'A', NULL, NULL, NULL),
(9, 'q10', 'How often do you experience redness, itching, or discomfort after using new products?', '[\"Never or rarely\",\"Sometimes\",\"Frequently\",\"Not sure\"]', 'bstq2025', 'Adapted observation for PureVia; not an original validated instrument item. Preserve answer meanings and order when editing.', NULL, 1, 'active', 1, '2026-10-30 13:12:59', '2026-10-30 18:08:22', 'sensitivity', '{\"A\":{\"sensitivity\":0},\"B\":{\"sensitivity\":1},\"C\":{\"sensitivity\":2},\"D\":[]}', '[]', '[]', 'A', NULL, NULL, NULL),
(10, 'q11', 'How would you describe your skin\'s response to fragrances or strong skincare formulas?', '[\"Usually no noticeable reaction\",\"Occasional discomfort\",\"Frequent irritation or discomfort\",\"I haven\'t used these \\/ Not sure\"]', 'bstq2025', 'Adapted observation for PureVia; not an original validated instrument item. Preserve answer meanings and order when editing.', NULL, 1, 'active', 1, '2026-10-30 13:12:59', '2026-10-30 18:08:22', 'sensitivity', '{\"A\":{\"sensitivity\":0},\"B\":{\"sensitivity\":1},\"C\":{\"sensitivity\":2},\"D\":[]}', '[]', '[]', 'A', NULL, NULL, NULL),
(11, 'f1', 'Which areas of your face are consistently oily?', '[\"None \\u2014 my skin is mostly dry\",\"No specific area \\u2014 my skin feels balanced\",\"Most of my face, including cheeks\",\"Mainly my forehead, nose, and chin\"]', 'sos2014', 'Adapted observation for PureVia; not an original validated instrument item. Clarifies regional oil distribution.', NULL, 1, 'active', 1, '2026-10-30 13:12:59', '2026-10-30 18:08:22', 'clarification', '{\"A\":{\"dry\":1},\"B\":{\"normal\":1},\"C\":{\"oily\":1},\"D\":{\"combination\":1}}', '[]', '[]', 'A', NULL, NULL, NULL),
(12, 'f2', 'Compared with your forehead and nose, how do your cheeks usually feel?', '[\"Both areas are dry\",\"Both areas are balanced\",\"Both areas are oily\",\"My cheeks are noticeably less oily\"]', 'sos2014', 'Adapted observation for PureVia; not an original validated instrument item. Clarifies regional oil distribution.', NULL, 1, 'active', 1, '2026-10-30 13:12:59', '2026-10-30 18:08:22', 'clarification', '{\"A\":{\"dry\":1},\"B\":{\"normal\":1},\"C\":{\"oily\":1},\"D\":{\"combination\":1}}', '[]', '[]', 'A', NULL, NULL, NULL),
(13, 'obs_breakouts', 'Over the past four weeks, have you noticed recurring pimples, blackheads or whiteheads?', '[\"Yes\",\"No\",\"Not sure\"]', 'baumann', 'Original PureVia observation, informed by the supplied reference. A Yes answer suggests a concern for customer confirmation, not a diagnosis; it has no skin-type scoring weight.', NULL, 0, 'active', 1, '2026-10-30 13:12:59', '2026-10-30 18:08:22', 'observation', '{\"A\":[],\"B\":[],\"C\":[]}', '[]', '[]', 'A', NULL, NULL, NULL),
(14, 'obs_marks', 'Over the past four weeks, have you noticed persistent dark marks or patches of uneven skin tone?', '[\"Yes\",\"No\",\"Not sure\"]', 'classification', 'Original PureVia observation, informed by the supplied reference. A Yes answer suggests a concern for customer confirmation, not a diagnosis; it has no skin-type scoring weight.', NULL, 0, 'active', 1, '2026-10-30 13:12:59', '2026-10-30 18:08:22', 'observation', '{\"A\":[],\"B\":[],\"C\":[]}', '[]', '[]', 'A', NULL, NULL, NULL),
(15, 'obs_redness', 'Over the past four weeks, have you noticed recurring facial redness, itching or burning?', '[\"Yes\",\"No\",\"Not sure\"]', 'baumann', 'Original PureVia observation, informed by the supplied reference. A Yes answer suggests a concern for customer confirmation, not a diagnosis; it has no skin-type scoring weight.', NULL, 0, 'active', 1, '2026-10-30 13:12:59', '2026-10-30 18:08:22', 'observation', '{\"A\":[],\"B\":[],\"C\":[]}', '[]', '[]', 'A', NULL, NULL, NULL),
(16, 'obs_lines', 'Over the past four weeks, have you noticed fine lines that remain visible when your face is relaxed?', '[\"Yes\",\"No\",\"Not sure\"]', 'classification', 'Original PureVia observation, informed by the supplied reference. A Yes answer suggests a concern for customer confirmation, not a diagnosis; it has no skin-type scoring weight.', NULL, 0, 'active', 1, '2026-10-30 13:12:59', '2026-10-30 18:08:22', 'observation', '{\"A\":[],\"B\":[],\"C\":[]}', '[]', '[]', 'A', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `skin_types`
--

CREATE TABLE `skin_types` (
  `id` int(10) UNSIGNED NOT NULL,
  `skin_type_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `assessment_key` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skin_types`
--

INSERT INTO `skin_types` (`id`, `skin_type_name`, `description`, `status`, `created_at`, `assessment_key`) VALUES
(1, 'Oily', 'Skin with excess sebum, shine, and congestion.', 'active', '2026-10-30 14:32:33', 'oily'),
(2, 'Dry', 'Skin that needs richer moisture and barrier support.', 'active', '2026-10-30 14:32:38', 'dry'),
(3, 'Combination', 'Oily in some areas and dry or balanced in others.', 'active', '2026-10-30 14:32:44', 'combination'),
(4, 'Normal', 'Generally balanced skin with minimal sensitivity.', 'active', '2026-10-30 14:32:51', 'normal'),
(5, 'Sensitive', 'Skin prone to redness, discomfort, or reactivity.', 'active', '2026-10-30 14:32:59', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `suitability_tags`
--

CREATE TABLE `suitability_tags` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suitability_tags`
--

INSERT INTO `suitability_tags` (`id`, `name`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Daily Use', 'Appropriate for consistent everyday routines.', 'active', '2026-10-30 14:33:12', '2026-10-30 14:33:12'),
(2, 'Beginner Friendly', 'Suitable for customers new to active skincare.', 'active', '2026-10-30 14:33:20', '2026-10-30 14:33:20'),
(3, 'Sensitive Skin Friendly', 'Formulated with reactive skin in mind.', 'active', '2026-10-30 14:33:30', '2026-10-30 14:33:30'),
(4, 'Pregnancy Friendly', 'Free from ingredients commonly avoided during pregnancy.', 'active', '2026-10-30 14:33:35', '2026-10-30 14:33:35'),
(5, 'Fragrance Free', 'Made without added fragrance.', 'active', '2026-10-30 14:33:41', '2026-10-30 14:33:41');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `role_id` int(10) UNSIGNED NOT NULL DEFAULT 3,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `password_changed_at` datetime DEFAULT NULL,
  `status` enum('pending','active','inactive','locked') NOT NULL DEFAULT 'pending',
  `email_verified_at` datetime DEFAULT NULL,
  `failed_login_attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `gender` varchar(30) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `totp_secret` text DEFAULT NULL,
  `totp_enabled_at` datetime DEFAULT NULL,
  `totp_last_step` bigint(20) NOT NULL DEFAULT -1,
  `session_version` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `first_name`, `last_name`, `email`, `phone`, `password`, `password_changed_at`, `status`, `email_verified_at`, `failed_login_attempts`, `locked_until`, `last_login_at`, `created_at`, `updated_at`, `gender`, `birth_date`, `profile_photo`, `totp_secret`, `totp_enabled_at`, `totp_last_step`, `session_version`) VALUES
(1, 1, 'Admin', 'Owner', 'purevia10@gmail.com', NULL, '$2y$10$sja/kKpUPRXR9H1LoL7iZeRrnVTzq2VrKy652VXqYlh/UQR54zeLq', NULL, 'active', '2026-10-30 20:17:39', 0, NULL, '2026-12-29 01:25:52', '2026-10-30 12:17:23', '2026-12-28 17:25:52', NULL, NULL, NULL, 'Dxzsn9WZPE0VeYxcZ8vPSCL0//pEuLfd9RCKVMX1HCg7ewQ62PexcRx59e5lDxco18TjBj9zWbs9MqNr', '2026-12-13 19:08:55', 59905337, 0),
(2, 2, 'Jasminabelido475', '', 'jasminabelido475@gmail.com', NULL, '$2y$10$U6wNSwRBkWTDTFYnh0m1HOm2rh3orVGrri0hnFHgm0hjE5rvNcNza', NULL, 'active', '2026-10-30 20:32:06', 0, NULL, '2026-10-31 00:19:25', '2026-10-30 12:27:56', '2026-10-30 16:19:25', NULL, NULL, NULL, NULL, NULL, -1, 0),
(3, 3, 'Ami', 'Macadato', 'jasjoan16@gmail.com', NULL, '$2y$10$6/q4pch1FQ0PQjlLD31sZ.UviXCyJwFMoqhcYXAwnmEBZH1f9pdk2', NULL, 'active', '2026-10-31 02:36:07', 0, NULL, '2026-10-31 10:59:42', '2026-10-30 18:35:40', '2026-10-31 02:59:42', NULL, NULL, NULL, NULL, NULL, -1, 0),
(4, 4, 'Th3Sis2026', '', 'th3sis2026@gmail.com', NULL, '$2y$10$FcEzlFM.CeFZevz/fCU.M.c9wdwPYWZcpHnPGPvHivJsRdHaU5kuW', NULL, 'active', '2026-12-13 19:12:12', 0, NULL, '2026-12-13 19:13:16', '2026-12-13 11:11:07', '2026-12-13 11:13:16', NULL, NULL, NULL, 'rLfsPKBsQE1/YdHhdCZ1Det8yD7N5TVeKuvgn+IHCplq4z0adKjjdzgTS6HRD/EAyBI23STT0cilkDJc', '2026-12-13 19:13:16', 59905346, 0);

-- --------------------------------------------------------

--
-- Table structure for table `user_addresses`
--

CREATE TABLE `user_addresses` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `address_label` varchar(50) NOT NULL DEFAULT 'Home',
  `recipient_first_name` varchar(100) NOT NULL,
  `recipient_last_name` varchar(100) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `address_line1` varchar(255) NOT NULL,
  `address_line2` varchar(255) DEFAULT NULL,
  `barangay` varchar(100) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `province` varchar(100) NOT NULL,
  `postal_code` varchar(20) NOT NULL,
  `country` varchar(100) NOT NULL DEFAULT 'Philippines',
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_avoided_ingredients`
--

CREATE TABLE `user_avoided_ingredients` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `ingredient_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_totp_recovery_codes`
--

CREATE TABLE `user_totp_recovery_codes` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `code_hash` varchar(255) NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_totp_recovery_codes`
--

INSERT INTO `user_totp_recovery_codes` (`id`, `user_id`, `code_hash`, `used_at`, `created_at`) VALUES
(1, 1, '$2y$10$0c4y3SSP36rluft0qzNDquHOngClcbB0rdG29tM4RBUoroh5kuiza', '2026-12-27 18:10:53', '2026-12-13 11:08:55'),
(2, 1, '$2y$10$ldeJcfnoq.ReGhn6aGcLVeLdNqFd3IaBx9XrhrpAGYGZk2cSsDUTa', '2026-12-28 22:33:24', '2026-12-13 11:08:55'),
(3, 1, '$2y$10$sNYNl/QmtgxJFqDUy6qCXeQoOXvujf3KuRMzSdH53zpbXAanILwzK', '2026-12-29 01:25:52', '2026-12-13 11:08:55'),
(4, 1, '$2y$10$MUdB/14cbjDDvVSuM9lgvuILkBQqp2bNkxZ5gGyYelhZyIhjkt8jq', NULL, '2026-12-13 11:08:55'),
(5, 1, '$2y$10$1UldYLO8aYhWRS.fyXEE.exOn9YM1VH26Y2bG.aHBgdo2/zxD.PY2', NULL, '2026-12-13 11:08:55'),
(6, 1, '$2y$10$uZhyZ1u9OkaCFs5UNaqzA.JE1CrBdXc.1JBBqny7KBnW7TorGbc2S', NULL, '2026-12-13 11:08:55'),
(7, 1, '$2y$10$PcGKkD.LRvdXVGP10LAS3uJ9et7J.CHqVzG0x8ODU2qbX2OAJzxFC', NULL, '2026-12-13 11:08:55'),
(8, 1, '$2y$10$DGRaWtdI/6f.fjFEqmLgr.bOh8ceqBmJUWQjIYcLOYMSLb3YN/2OS', NULL, '2026-12-13 11:08:55'),
(9, 4, '$2y$10$AeHnRKlON38rBgQx7DsOpOPfrfoYLxHGJCjNvH/uVF7.5CGKhGUN6', NULL, '2026-12-13 11:13:16'),
(10, 4, '$2y$10$fDpHfhPLzXUDwySYHs2itulCnWKtiTzDeGCY3Xh.T/HHyJVMSV/.q', NULL, '2026-12-13 11:13:16'),
(11, 4, '$2y$10$XU2nT5.DpMZ9ipfakTb5ZeXau.eB0mXf08JeVWr1sPDARa3xkssw2', NULL, '2026-12-13 11:13:16'),
(12, 4, '$2y$10$/ETB3n4aNp5s6voWqFrIaeSJSqoEs2B5hKWazDiYQ8WdE5C7uHoiu', NULL, '2026-12-13 11:13:16'),
(13, 4, '$2y$10$Yv7CRIOEsul8vnrqU2JvAeDBJNA8w.LrH76jO991ti60e8nHevIl2', NULL, '2026-12-13 11:13:16'),
(14, 4, '$2y$10$bDClPr4snTjDM/nx7fZqQej8pQbZfdb1d4FmAkmQuIKYEjFNf2Yx2', NULL, '2026-12-13 11:13:16'),
(15, 4, '$2y$10$/an7STOmLRqLbEXEWIaZmefTAOcfWa25aaXEjEOmCx/3.pOB2lTs.', NULL, '2026-12-13 11:13:16'),
(16, 4, '$2y$10$kpak1O8QY7gz5VmcfGLxk.reaK4PU6Px6bAA6GqI7DoqpQ7fTDPnu', NULL, '2026-12-13 11:13:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account_lockout_logs`
--
ALTER TABLE `account_lockout_logs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `source_attempt_id` (`source_attempt_id`),
  ADD KEY `idx_lockout_time` (`locked_at`,`id`),
  ADD KEY `idx_lockout_user` (`user_id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_audit_user` (`user_id`),
  ADD KEY `idx_audit_module` (`module`),
  ADD KEY `idx_audit_action` (`action`),
  ADD KEY `idx_audit_created` (`created_at`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `uq_carts_user` (`user_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cart_variant` (`cart_id`,`product_variant_id`),
  ADD UNIQUE KEY `uq_cart_variant` (`cart_id`,`product_variant_id`),
  ADD KEY `product_variant_id` (`product_variant_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `email_verification_tokens`
--
ALTER TABLE `email_verification_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token_hash` (`token_hash`),
  ADD KEY `idx_email_verification_user` (`user_id`);

--
-- Indexes for table `ingredients`
--
ALTER TABLE `ingredients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ingredient_name` (`ingredient_name`);

--
-- Indexes for table `inventory_adjustments`
--
ALTER TABLE `inventory_adjustments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `request_key` (`request_key`),
  ADD KEY `idx_adjustment_variant` (`variant_id`,`created_at`),
  ADD KEY `fk_inventory_adjustment_product` (`product_id`),
  ADD KEY `fk_inventory_adjustment_actor` (`user_id`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_login_attempt_user` (`user_id`),
  ADD KEY `idx_login_attempt_email` (`email_attempted`),
  ADD KEY `idx_login_attempt_date` (`attempted_at`),
  ADD KEY `idx_login_attempt_successful` (`successful`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `idx_orders_user` (`user_id`),
  ADD KEY `idx_orders_status` (`order_status`),
  ADD KEY `idx_orders_payment_status` (`payment_status`),
  ADD KEY `idx_orders_created` (`created_at`);

--
-- Indexes for table `order_deliveries`
--
ALTER TABLE `order_deliveries`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `idx_delivery_rider_status` (`rider_id`,`status`),
  ADD KEY `fk_delivery_assigner` (`assigned_by`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_items_product` (`product_id`),
  ADD KEY `idx_order_items_order` (`order_id`);

--
-- Indexes for table `order_return_items`
--
ALTER TABLE `order_return_items`
  ADD PRIMARY KEY (`return_request_id`,`order_item_id`),
  ADD KEY `fk_return_order_item` (`order_item_id`);

--
-- Indexes for table `order_return_requests`
--
ALTER TABLE `order_return_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_return_order` (`order_id`);

--
-- Indexes for table `otp_codes`
--
ALTER TABLE `otp_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_otp_user` (`user_id`),
  ADD KEY `idx_otp_expires` (`expires_at`);

--
-- Indexes for table `password_reset_limits`
--
ALTER TABLE `password_reset_limits`
  ADD PRIMARY KEY (`key_hash`),
  ADD KEY `idx_reset_limit_expiry` (`expires_at`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token_hash` (`token_hash`),
  ADD KEY `idx_password_reset_user` (`user_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_payments_verified_by` (`verified_by`),
  ADD KEY `idx_payments_order` (`order_id`),
  ADD KEY `idx_payments_status` (`payment_status`);

--
-- Indexes for table `paypal_checkouts`
--
ALTER TABLE `paypal_checkouts`
  ADD PRIMARY KEY (`order_id`),
  ADD UNIQUE KEY `request_key` (`request_key`),
  ADD UNIQUE KEY `paypal_order_id` (`paypal_order_id`),
  ADD UNIQUE KEY `capture_id` (`capture_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_code` (`product_code`),
  ADD KEY `idx_products_category` (`category_id`),
  ADD KEY `idx_products_status` (`status`),
  ADD KEY `idx_products_name` (`product_name`);

--
-- Indexes for table `product_benefits`
--
ALTER TABLE `product_benefits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_benefits_product` (`product_id`);

--
-- Indexes for table `product_concerns`
--
ALTER TABLE `product_concerns`
  ADD PRIMARY KEY (`product_id`,`concern_id`),
  ADD KEY `fk_product_concerns_concern` (`concern_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_images_product` (`product_id`);

--
-- Indexes for table `product_ingredients`
--
ALTER TABLE `product_ingredients`
  ADD PRIMARY KEY (`product_id`,`ingredient_id`),
  ADD KEY `fk_product_ingredients_ingredient` (`ingredient_id`);

--
-- Indexes for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_review_user` (`user_id`),
  ADD KEY `idx_review_product_status` (`product_id`,`status`);

--
-- Indexes for table `product_skin_types`
--
ALTER TABLE `product_skin_types`
  ADD PRIMARY KEY (`product_id`,`skin_type_id`),
  ADD KEY `fk_product_skin_type` (`skin_type_id`);

--
-- Indexes for table `product_suitability`
--
ALTER TABLE `product_suitability`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `product_suitability_tags`
--
ALTER TABLE `product_suitability_tags`
  ADD PRIMARY KEY (`product_id`,`suitability_tag_id`),
  ADD KEY `fk_product_suitability_tag_label` (`suitability_tag_id`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `variant_sku` (`variant_sku`),
  ADD KEY `idx_product_variants_product` (`product_id`);

--
-- Indexes for table `review_images`
--
ALTER TABLE `review_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_review_image` (`review_id`);

--
-- Indexes for table `review_votes`
--
ALTER TABLE `review_votes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_review_vote` (`review_id`,`user_id`),
  ADD KEY `fk_vote_user` (`user_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_name` (`role_name`);

--
-- Indexes for table `security_settings`
--
ALTER TABLE `security_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `skin_assessments`
--
ALTER TABLE `skin_assessments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `submission_key` (`submission_key`),
  ADD KEY `idx_assessments_date` (`origin`,`created_at`),
  ADD KEY `idx_assessments_user` (`user_id`),
  ADD KEY `fk_assessment_type` (`skin_type_id`);

--
-- Indexes for table `skin_concerns`
--
ALTER TABLE `skin_concerns`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `concern_name` (`concern_name`);

--
-- Indexes for table `skin_profiles`
--
ALTER TABLE `skin_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `idx_skin_profile_type` (`skin_type_id`);

--
-- Indexes for table `skin_profile_concerns`
--
ALTER TABLE `skin_profile_concerns`
  ADD PRIMARY KEY (`skin_profile_id`,`concern_id`),
  ADD KEY `fk_profile_concerns_concern` (`concern_id`);

--
-- Indexes for table `skin_questions`
--
ALTER TABLE `skin_questions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `question_key` (`question_key`);

--
-- Indexes for table `skin_types`
--
ALTER TABLE `skin_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `skin_type_name` (`skin_type_name`),
  ADD UNIQUE KEY `uq_skin_assessment_key` (`assessment_key`);

--
-- Indexes for table `suitability_tags`
--
ALTER TABLE `suitability_tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_role` (`role_id`),
  ADD KEY `idx_users_status` (`status`);

--
-- Indexes for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_addresses_user` (`user_id`);

--
-- Indexes for table `user_avoided_ingredients`
--
ALTER TABLE `user_avoided_ingredients`
  ADD PRIMARY KEY (`user_id`,`ingredient_id`),
  ADD KEY `fk_avoided_ingredient` (`ingredient_id`);

--
-- Indexes for table `user_totp_recovery_codes`
--
ALTER TABLE `user_totp_recovery_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_totp_recovery_user` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account_lockout_logs`
--
ALTER TABLE `account_lockout_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=105;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `email_verification_tokens`
--
ALTER TABLE `email_verification_tokens`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ingredients`
--
ALTER TABLE `ingredients`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `inventory_adjustments`
--
ALTER TABLE `inventory_adjustments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_return_requests`
--
ALTER TABLE `order_return_requests`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `otp_codes`
--
ALTER TABLE `otp_codes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `product_benefits`
--
ALTER TABLE `product_benefits`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=170;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=265;

--
-- AUTO_INCREMENT for table `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=149;

--
-- AUTO_INCREMENT for table `review_images`
--
ALTER TABLE `review_images`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `review_votes`
--
ALTER TABLE `review_votes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `security_settings`
--
ALTER TABLE `security_settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `skin_assessments`
--
ALTER TABLE `skin_assessments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `skin_concerns`
--
ALTER TABLE `skin_concerns`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `skin_profiles`
--
ALTER TABLE `skin_profiles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `skin_questions`
--
ALTER TABLE `skin_questions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `skin_types`
--
ALTER TABLE `skin_types`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `suitability_tags`
--
ALTER TABLE `suitability_tags`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_totp_recovery_codes`
--
ALTER TABLE `user_totp_recovery_codes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `account_lockout_logs`
--
ALTER TABLE `account_lockout_logs`
  ADD CONSTRAINT `fk_account_lockout_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `email_verification_tokens`
--
ALTER TABLE `email_verification_tokens`
  ADD CONSTRAINT `fk_email_verification_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `inventory_adjustments`
--
ALTER TABLE `inventory_adjustments`
  ADD CONSTRAINT `fk_inventory_adjustment_actor` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_inventory_adjustment_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_inventory_adjustment_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD CONSTRAINT `fk_login_attempt_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_deliveries`
--
ALTER TABLE `order_deliveries`
  ADD CONSTRAINT `fk_delivery_assigner` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_delivery_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `fk_delivery_rider` FOREIGN KEY (`rider_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_return_items`
--
ALTER TABLE `order_return_items`
  ADD CONSTRAINT `fk_return_item_request` FOREIGN KEY (`return_request_id`) REFERENCES `order_return_requests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_return_order_item` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_return_requests`
--
ALTER TABLE `order_return_requests`
  ADD CONSTRAINT `fk_return_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `otp_codes`
--
ALTER TABLE `otp_codes`
  ADD CONSTRAINT `fk_otp_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD CONSTRAINT `fk_password_reset_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `fk_payments_verified_by` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `paypal_checkouts`
--
ALTER TABLE `paypal_checkouts`
  ADD CONSTRAINT `fk_paypal_checkout_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `product_benefits`
--
ALTER TABLE `product_benefits`
  ADD CONSTRAINT `fk_benefits_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_concerns`
--
ALTER TABLE `product_concerns`
  ADD CONSTRAINT `fk_product_concerns_concern` FOREIGN KEY (`concern_id`) REFERENCES `skin_concerns` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_product_concerns_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `fk_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_ingredients`
--
ALTER TABLE `product_ingredients`
  ADD CONSTRAINT `fk_product_ingredients_ingredient` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_product_ingredients_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD CONSTRAINT `fk_review_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_review_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_skin_types`
--
ALTER TABLE `product_skin_types`
  ADD CONSTRAINT `fk_product_skin_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_product_skin_type` FOREIGN KEY (`skin_type_id`) REFERENCES `skin_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_suitability`
--
ALTER TABLE `product_suitability`
  ADD CONSTRAINT `fk_suitability_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_suitability_tags`
--
ALTER TABLE `product_suitability_tags`
  ADD CONSTRAINT `fk_product_suitability_tag_label` FOREIGN KEY (`suitability_tag_id`) REFERENCES `suitability_tags` (`id`),
  ADD CONSTRAINT `fk_product_suitability_tag_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `fk_product_variants_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `review_images`
--
ALTER TABLE `review_images`
  ADD CONSTRAINT `fk_review_image` FOREIGN KEY (`review_id`) REFERENCES `product_reviews` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `review_votes`
--
ALTER TABLE `review_votes`
  ADD CONSTRAINT `fk_vote_review` FOREIGN KEY (`review_id`) REFERENCES `product_reviews` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_vote_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `skin_assessments`
--
ALTER TABLE `skin_assessments`
  ADD CONSTRAINT `fk_assessment_type` FOREIGN KEY (`skin_type_id`) REFERENCES `skin_types` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_assessment_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `skin_profiles`
--
ALTER TABLE `skin_profiles`
  ADD CONSTRAINT `fk_skin_profiles_type` FOREIGN KEY (`skin_type_id`) REFERENCES `skin_types` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_skin_profiles_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `skin_profile_concerns`
--
ALTER TABLE `skin_profile_concerns`
  ADD CONSTRAINT `fk_profile_concerns_concern` FOREIGN KEY (`concern_id`) REFERENCES `skin_concerns` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_profile_concerns_profile` FOREIGN KEY (`skin_profile_id`) REFERENCES `skin_profiles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD CONSTRAINT `fk_addresses_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_avoided_ingredients`
--
ALTER TABLE `user_avoided_ingredients`
  ADD CONSTRAINT `fk_avoided_ingredient` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_avoided_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_totp_recovery_codes`
--
ALTER TABLE `user_totp_recovery_codes`
  ADD CONSTRAINT `fk_totp_recovery_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
