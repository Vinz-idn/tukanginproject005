-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 16 Jun 2026 pada 04.12
-- Versi server: 8.0.30
-- Versi PHP: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `tukanginproject_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('tukangin-cache-gian@gmail.com|127.0.0.1', 'i:1;', 1781009022),
('tukangin-cache-gian@gmail.com|127.0.0.1:timer', 'i:1781009022;', 1781009022),
('tukangin-cache-marsyarahayu289@gmail.com|127.0.0.1', 'i:1;', 1781582446),
('tukangin-cache-marsyarahayu289@gmail.com|127.0.0.1:timer', 'i:1781582446;', 1781582446);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_04_13_184447_add_column_to_users', 1),
(5, '2026_04_13_185007_add_column_to_users', 1),
(6, '2026_04_27_173559_create_service_categories_table', 1),
(7, '2026_04_27_173559_create_service_requests_table', 1),
(8, '2026_04_27_173559_create_worker_profiles_table', 1),
(9, '2026_04_28_000000_sync_user_roles_for_marketplace', 1),
(10, '2026_04_28_000100_add_worker_profile_foreign_key_to_service_requests_table', 1),
(11, '2026_05_05_052305_create_password_reset_codes_table', 1),
(12, '2026_05_05_052305_create_service_offerings_table', 1),
(13, '2026_05_05_052305_create_service_reviews_table', 1),
(14, '2026_05_05_052305_create_user_addresses_table', 1),
(15, '2026_05_05_052319_add_booking_and_payment_fields_to_service_requests_table', 1),
(16, '2026_05_05_052319_add_marketplace_fields_to_users_table', 1),
(17, '2026_05_05_052319_add_portfolio_and_capacity_fields_to_worker_profiles_table', 1),
(18, '2026_05_05_060821_add_snap_fields_to_service_requests_table', 1),
(19, '2026_05_05_060821_create_payment_transactions_table', 1),
(20, '2026_05_05_060821_create_worker_galleries_table', 1),
(21, '2026_05_05_094427_sync_user_addresses_columns', 1),
(22, '2026_05_05_094427_sync_worker_and_payment_columns', 1),
(23, '2026_05_10_193834_add_phone_and_otp_to_users_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_codes`
--

CREATE TABLE `password_reset_codes` (
  `id` bigint UNSIGNED NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(6) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `payment_transactions`
--

CREATE TABLE `payment_transactions` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `service_request_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `amount` int UNSIGNED NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payload` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `payment_transactions`
--

INSERT INTO `payment_transactions` (`id`, `order_id`, `service_request_id`, `user_id`, `amount`, `status`, `payment_type`, `transaction_id`, `payload`, `created_at`, `updated_at`) VALUES
(1, 'TUKANGIN-REQ-1-20260609133009', 1, 4, 300000, 'pending', 'bank_transfer', NULL, '{\"token\": \"defd9f6c-583c-4b9d-93b6-f64e7f7de917\", \"redirect_url\": \"https://app.sandbox.midtrans.com/snap/v4/redirection/defd9f6c-583c-4b9d-93b6-f64e7f7de917\"}', '2026-06-09 06:30:10', '2026-06-09 06:30:10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `service_categories`
--

CREATE TABLE `service_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `service_categories`
--

INSERT INTO `service_categories` (`id`, `name`, `slug`, `icon`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Bangunan', 'bangunan', NULL, 'memperbaiki kerusakan bangunan', 1, '2026-06-09 06:21:49', '2026-06-09 06:21:49'),
(2, 'Service', 'service', NULL, 'service apapun', 1, '2026-06-09 06:22:05', '2026-06-09 06:22:05'),
(3, 'Kebun', 'kebun', NULL, NULL, 1, '2026-06-09 06:22:12', '2026-06-09 06:22:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `service_offerings`
--

CREATE TABLE `service_offerings` (
  `id` bigint UNSIGNED NOT NULL,
  `worker_profile_id` bigint UNSIGNED NOT NULL,
  `service_category_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `base_price` int UNSIGNED NOT NULL DEFAULT '0',
  `estimated_duration` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `service_requests`
--

CREATE TABLE `service_requests` (
  `id` bigint UNSIGNED NOT NULL,
  `customer_id` bigint UNSIGNED NOT NULL,
  `user_address_id` bigint UNSIGNED DEFAULT NULL,
  `worker_profile_id` bigint UNSIGNED DEFAULT NULL,
  `service_category_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `service_date` date DEFAULT NULL,
  `budget_estimate` int UNSIGNED DEFAULT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cash',
  `payment_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `midtrans_order_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `snap_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `snap_redirect_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cancellation_reason` text COLLATE utf8mb4_unicode_ci,
  `cancelled_by` bigint UNSIGNED DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'submitted',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `service_requests`
--

INSERT INTO `service_requests` (`id`, `customer_id`, `user_address_id`, `worker_profile_id`, `service_category_id`, `title`, `description`, `location`, `service_date`, `budget_estimate`, `payment_method`, `payment_status`, `midtrans_order_id`, `snap_token`, `snap_redirect_url`, `cancellation_reason`, `cancelled_by`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, NULL, NULL, 1, 'Mengecat tembok', 'mengacat tembok luas kamar 10x10', 'Jl. DR. Taruno Suhud Hidayat No.23, RT.1/RW.1, Adiarsa Bar., Kec. Karawang Bar., Karawang, Jawa Barat 41311, Indonesia, Karawang', '2026-10-09', 300000, 'bank_transfer', 'pending', NULL, NULL, NULL, NULL, NULL, 'submitted', '2026-06-09 06:30:03', '2026-06-09 06:30:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `service_reviews`
--

CREATE TABLE `service_reviews` (
  `id` bigint UNSIGNED NOT NULL,
  `service_request_id` bigint UNSIGNED NOT NULL,
  `worker_profile_id` bigint UNSIGNED DEFAULT NULL,
  `customer_id` bigint UNSIGNED DEFAULT NULL,
  `reviewer_id` bigint UNSIGNED NOT NULL,
  `direction` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` tinyint UNSIGNED NOT NULL,
  `quality_rating` tinyint UNSIGNED DEFAULT NULL,
  `communication_rating` tinyint UNSIGNED DEFAULT NULL,
  `timeliness_rating` tinyint UNSIGNED DEFAULT NULL,
  `attitude_rating` tinyint UNSIGNED DEFAULT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('1kubB1LqzepZTyPh7WgNuaioNvN7O62lI9iT9xWY', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.123.0 Chrome/148.0.7778.97 Electron/42.2.0 Safari/537.36', 'eyJfdG9rZW4iOiJDZVlCVGIyRGhVUW8zSzZqbVFldnhuUVo5bXpPNjNBZ3FVa3V5VDNVIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJpbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1781010024),
('7UZGK7n2WpP8IaeDXNSruPHyqmlJ0VK5XW2qgjvM', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.123.0 Chrome/148.0.7778.97 Electron/42.2.0 Safari/537.36', 'eyJfdG9rZW4iOiJIVWJvVktUWjFzVmVKY3Q3dGpJb2NaSGRJOVZ6bVk0bmxSZTc1d2pWIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJpbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1781581775),
('wLD9D3kCeMJlQnZ1b48ghhwwVQEP4ncfrbxLXzqv', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.123.0 Chrome/148.0.7778.97 Electron/42.2.0 Safari/537.36', 'eyJfdG9rZW4iOiJ3TG9jZDRUQXNUaVpyeVpvYm9GN1pvem55eW95U1A2SlF1Sk9PdW1GIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJpbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1781581731),
('WOGPLddkYMmLZSl5oEyxwcBoIGpr3fdboU3Pqg8r', 5, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'eyJfdG9rZW4iOiJsbFByTWdVUVZKaFlLS3kyQjl2RlJyYVF5b053cG9FTEc1UkJmWVVRIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9kYXNoYm9hcmRcL2N1c3RvbWVyIiwicm91dGUiOiJkYXNoYm9hcmQuY3VzdG9tZXIifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6NX0=', 1781583039),
('xJjTqD5QVUg7UNiJ79Id1lrJHcGebJqKTmNWA8a6', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'eyJfdG9rZW4iOiJET0dKeDZseVNNMDhVYjU5YzhHTXlFelF0NUU5WWhaR0Y2SnhYcU5lIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3Byb2ZpbGUiLCJyb3V0ZSI6InByb2ZpbGUuZWRpdCJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6NH0=', 1781012220);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `otp_token` varchar(6) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `otp_expires_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `customer_rating` decimal(3,1) NOT NULL DEFAULT '5.0',
  `customer_rating_count` int UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone_number`, `photo_path`, `email_verified_at`, `password`, `otp_token`, `otp_expires_at`, `remember_token`, `created_at`, `updated_at`, `user_type`, `customer_rating`, `customer_rating_count`) VALUES
(1, 'admin1', 'admin1@tukangin.test', NULL, NULL, NULL, '$2y$12$w2Fh9DimfnOaWQosf27/PO/CI2bwhNAiSOPP7yB6ysuBY3IezjNX2', NULL, NULL, NULL, '2026-06-09 05:44:40', '2026-06-09 05:44:40', 'admin', 5.0, 0),
(2, 'adi', 'adi@gmail.com', NULL, 'profile-photos/15cdefa1-b3d7-4243-ab1d-e69df83d1c25.png', NULL, '$2y$12$Pa3RigD2QASdc3A4GLfS6e3T0Bemdo6a/qz1usi4pI4pP0oYNkSKK', NULL, NULL, NULL, '2026-06-09 05:46:27', '2026-06-09 05:47:17', 'worker', 5.0, 0),
(3, 'tukang abang', 'tukang1@gmail.com', NULL, NULL, NULL, '$2y$12$R7KOJMChySmtQ3I8XI80iOaEsAxg1IEo4idVls3OrQEQLP0DrAnsa', NULL, NULL, NULL, '2026-06-09 06:23:45', '2026-06-09 06:23:45', 'worker', 5.0, 0),
(4, 'adam mambo', 'adam1212@gmail.com', NULL, NULL, NULL, '$2y$12$0TdD4GqWOEbrkZwP4vYX0.NfX64gIOm7vcVcYGTibDf8fJw61XUC6', NULL, NULL, NULL, '2026-06-09 06:27:48', '2026-06-09 06:27:48', 'customer', 5.0, 0),
(5, 'marsya rahayu', 'marsyarahayu289@gmail.com', NULL, 'profile-photos/591e3bec-d756-4cdc-8f56-38c613d07264.png', NULL, '$2y$12$b4rqI7x/REmB0QI5mKbt1.yMsz3GOu0YZn6NujPJ.mY/14gBLGWTi', NULL, NULL, NULL, '2026-06-15 21:00:25', '2026-06-15 21:10:35', 'customer', 5.0, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_addresses`
--

CREATE TABLE `user_addresses` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `postal_code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `worker_galleries`
--

CREATE TABLE `worker_galleries` (
  `id` bigint UNSIGNED NOT NULL,
  `worker_profile_id` bigint UNSIGNED NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `worker_galleries`
--

INSERT INTO `worker_galleries` (`id`, `worker_profile_id`, `image_path`, `title`, `description`, `created_at`, `updated_at`) VALUES
(1, 3, 'worker-galleries/008abe39-3e21-44c5-b24e-f346f064a96b.png', 'renov kamar mandi', 'renov kamar mandi', '2026-06-09 06:26:47', '2026-06-09 06:26:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `worker_profiles`
--

CREATE TABLE `worker_profiles` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `service_category_id` bigint UNSIGNED DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `service_area` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `years_experience` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `starting_price` int UNSIGNED NOT NULL DEFAULT '0',
  `max_active_orders` tinyint UNSIGNED NOT NULL DEFAULT '3',
  `rating` decimal(3,1) NOT NULL DEFAULT '4.8',
  `rating_count` int UNSIGNED NOT NULL DEFAULT '0',
  `verification_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gallery` json DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `worker_profiles`
--

INSERT INTO `worker_profiles` (`id`, `user_id`, `service_category_id`, `bio`, `service_area`, `years_experience`, `starting_price`, `max_active_orders`, `rating`, `rating_count`, `verification_status`, `photo_path`, `gallery`, `is_featured`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, NULL, NULL, 0, 0, 3, 4.8, 0, 'pending', NULL, NULL, 0, '2026-06-09 05:44:40', '2026-06-09 05:44:40'),
(2, 2, NULL, NULL, NULL, 0, 0, 3, 4.8, 0, 'pending', NULL, NULL, 0, '2026-06-09 05:46:27', '2026-06-09 05:46:27'),
(3, 3, 1, 'GOAT', 'Karawang', 5, 200000, 1, 4.8, 0, 'pending', NULL, NULL, 0, '2026-06-09 06:23:45', '2026-06-09 06:27:17');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_codes`
--
ALTER TABLE `password_reset_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `password_reset_codes_email_index` (`email`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `payment_transactions`
--
ALTER TABLE `payment_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_transactions_order_id_unique` (`order_id`),
  ADD KEY `payment_transactions_service_request_id_foreign` (`service_request_id`),
  ADD KEY `payment_transactions_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `service_categories`
--
ALTER TABLE `service_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `service_categories_slug_unique` (`slug`);

--
-- Indeks untuk tabel `service_offerings`
--
ALTER TABLE `service_offerings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_offerings_worker_profile_id_foreign` (`worker_profile_id`),
  ADD KEY `service_offerings_service_category_id_foreign` (`service_category_id`);

--
-- Indeks untuk tabel `service_requests`
--
ALTER TABLE `service_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_requests_customer_id_foreign` (`customer_id`),
  ADD KEY `service_requests_service_category_id_foreign` (`service_category_id`),
  ADD KEY `service_requests_worker_profile_id_index` (`worker_profile_id`),
  ADD KEY `service_requests_user_address_id_foreign` (`user_address_id`),
  ADD KEY `service_requests_cancelled_by_foreign` (`cancelled_by`);

--
-- Indeks untuk tabel `service_reviews`
--
ALTER TABLE `service_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `service_reviews_service_request_id_direction_unique` (`service_request_id`,`direction`),
  ADD KEY `service_reviews_worker_profile_id_foreign` (`worker_profile_id`),
  ADD KEY `service_reviews_customer_id_foreign` (`customer_id`),
  ADD KEY `service_reviews_reviewer_id_foreign` (`reviewer_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indeks untuk tabel `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_addresses_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `worker_galleries`
--
ALTER TABLE `worker_galleries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `worker_galleries_worker_profile_id_foreign` (`worker_profile_id`);

--
-- Indeks untuk tabel `worker_profiles`
--
ALTER TABLE `worker_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `worker_profiles_user_id_unique` (`user_id`),
  ADD KEY `worker_profiles_service_category_id_foreign` (`service_category_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `password_reset_codes`
--
ALTER TABLE `password_reset_codes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `payment_transactions`
--
ALTER TABLE `payment_transactions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `service_categories`
--
ALTER TABLE `service_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `service_offerings`
--
ALTER TABLE `service_offerings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `service_requests`
--
ALTER TABLE `service_requests`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `service_reviews`
--
ALTER TABLE `service_reviews`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `worker_galleries`
--
ALTER TABLE `worker_galleries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `worker_profiles`
--
ALTER TABLE `worker_profiles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `payment_transactions`
--
ALTER TABLE `payment_transactions`
  ADD CONSTRAINT `payment_transactions_service_request_id_foreign` FOREIGN KEY (`service_request_id`) REFERENCES `service_requests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payment_transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `service_offerings`
--
ALTER TABLE `service_offerings`
  ADD CONSTRAINT `service_offerings_service_category_id_foreign` FOREIGN KEY (`service_category_id`) REFERENCES `service_categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_offerings_worker_profile_id_foreign` FOREIGN KEY (`worker_profile_id`) REFERENCES `worker_profiles` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `service_requests`
--
ALTER TABLE `service_requests`
  ADD CONSTRAINT `service_requests_cancelled_by_foreign` FOREIGN KEY (`cancelled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `service_requests_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_requests_service_category_id_foreign` FOREIGN KEY (`service_category_id`) REFERENCES `service_categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_requests_user_address_id_foreign` FOREIGN KEY (`user_address_id`) REFERENCES `user_addresses` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `service_requests_worker_profile_id_foreign` FOREIGN KEY (`worker_profile_id`) REFERENCES `worker_profiles` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `service_reviews`
--
ALTER TABLE `service_reviews`
  ADD CONSTRAINT `service_reviews_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `service_reviews_reviewer_id_foreign` FOREIGN KEY (`reviewer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_reviews_service_request_id_foreign` FOREIGN KEY (`service_request_id`) REFERENCES `service_requests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_reviews_worker_profile_id_foreign` FOREIGN KEY (`worker_profile_id`) REFERENCES `worker_profiles` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD CONSTRAINT `user_addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `worker_galleries`
--
ALTER TABLE `worker_galleries`
  ADD CONSTRAINT `worker_galleries_worker_profile_id_foreign` FOREIGN KEY (`worker_profile_id`) REFERENCES `worker_profiles` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `worker_profiles`
--
ALTER TABLE `worker_profiles`
  ADD CONSTRAINT `worker_profiles_service_category_id_foreign` FOREIGN KEY (`service_category_id`) REFERENCES `service_categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `worker_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
