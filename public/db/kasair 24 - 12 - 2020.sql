-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 24 Des 2020 pada 10.22
-- Versi server: 10.3.16-MariaDB
-- Versi PHP: 7.3.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kasair`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `absences`
--

CREATE TABLE `absences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `come_time` time NOT NULL,
  `return_time` time DEFAULT NULL,
  `come_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `return_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `banks`
--

CREATE TABLE `banks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `banks`
--

INSERT INTO `banks` (`id`, `name`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'BCA', 'Bank BCA', NULL, '2020-12-24 09:59:29', '2020-12-24 09:59:29'),
(2, 'BRI', 'Bank BRI', NULL, '2020-12-24 09:59:29', '2020-12-24 09:59:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `billings`
--

CREATE TABLE `billings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` int(11) NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `subscription_package_id` int(11) NOT NULL,
  `workstate_id` int(11) NOT NULL,
  `outlet_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `proof_of_payment` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `subscription_package_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subscription_package_duration` int(11) NOT NULL,
  `subscription_package_price` int(11) NOT NULL,
  `workstate_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `billing_image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `confirmed_at` datetime NOT NULL,
  `approved_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cash_flows`
--

CREATE TABLE `cash_flows` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `expense_category_id` int(11) NOT NULL DEFAULT 1,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `is_debit` int(11) NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `account_balance` decimal(8,2) NOT NULL,
  `transaction_date` datetime NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cash_flows`
--

INSERT INTO `cash_flows` (`id`, `outlet_id`, `expense_category_id`, `name`, `description`, `is_debit`, `amount`, `account_balance`, `transaction_date`, `image`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 1, '4U7lj', 'Mollitia blanditiis ut iusto accusantium aperiam exercitationem exercitationem omnis. Quia quo libero qui ut laboriosam ipsum. Necessitatibus qui sint ut aut officiis ullam quibusdam.', 0, '10000.00', '22435.00', '1997-06-16 04:35:54', 'vvTDD.jpg', NULL, '2020-12-24 10:00:06', '2020-12-24 10:00:06'),
(2, 2, 1, 'B1LBF', 'Totam et minima officiis in voluptatibus facilis iste laborum. Et earum ea praesentium consectetur dolorum neque debitis. Accusantium odit nesciunt tempore est qui quibusdam aut.', 1, '10000.00', '35985.00', '1973-06-19 11:16:30', 'KXtU9.jpg', NULL, '2020-12-24 10:00:06', '2020-12-24 10:00:06'),
(3, 2, 1, 'rk1p0', 'Quia cupiditate quis accusantium animi. Pariatur autem optio neque modi et dolores nulla. Voluptatem enim et incidunt mollitia tenetur sint voluptas. Eum et quia qui sequi doloribus dolorem est.', 1, '10000.00', '43465.00', '2019-09-18 19:43:42', 'qNTq8.jpg', NULL, '2020-12-24 10:00:06', '2020-12-24 10:00:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `companies`
--

CREATE TABLE `companies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `longitude` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `latitude` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dummy-img.png',
  `splash_screen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `companies`
--

INSERT INTO `companies` (`id`, `name`, `address`, `longitude`, `latitude`, `image`, `splash_screen`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Vendor Kasair', '', '', '', 'dummy-img.png', '', 'Vendor Kasair', NULL, '2020-12-24 09:59:15', '2020-12-24 09:59:15'),
(2, 'CV Bangun Ahong Sejahtera', 'Tanah Abang, Jakarta', '', '', 'dummy-img.png', '', 'Company Pak Ahong', NULL, '2020-12-24 09:59:15', '2020-12-24 09:59:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `coupons`
--

CREATE TABLE `coupons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `max_amount` decimal(8,2) NOT NULL DEFAULT 0.00,
  `amount` decimal(8,2) NOT NULL,
  `is_percent` int(11) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `coupons`
--

INSERT INTO `coupons` (`id`, `outlet_id`, `name`, `max_amount`, `amount`, `is_percent`, `description`, `start_date`, `end_date`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'Tanpa Kupon', '0.00', '0.00', 1, 'Tanpa Kupon', '2020-12-24 09:59:58', '2020-12-25 00:00:00', NULL, '2020-12-24 09:59:58', '2020-12-24 09:59:58'),
(2, 2, 'Belanja Terus', '0.00', '5000.00', 0, 'Belanja Tak Habis Habis', '2020-12-24 09:59:58', '2020-12-25 00:00:00', NULL, '2020-12-24 09:59:58', '2020-12-24 09:59:58'),
(3, 2, 'Belanja Begadang', '7000.00', '0.30', 1, 'Belanja Malam', '2020-12-24 09:59:58', '2020-12-25 00:00:00', NULL, '2020-12-24 09:59:58', '2020-12-24 09:59:58');

-- --------------------------------------------------------

--
-- Struktur dari tabel `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `customer_type_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `customers`
--

INSERT INTO `customers` (`id`, `outlet_id`, `customer_type_id`, `name`, `email`, `phone`, `address`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'Walk in Customer', 'test1@email.com', '', '', 'Walk in Customer', NULL, '2020-12-24 10:09:19', '2020-12-24 10:09:19'),
(2, 2, 1, 'Andra', 'test2@email.com', '023874892312', 'Tangerang', 'Pengguna', NULL, '2020-12-24 10:09:19', '2020-12-24 10:09:19'),
(3, 2, 2, 'Rizal', 'test3@email.com', '023874892312', 'Bekasi', 'Pengguna', NULL, '2020-12-24 10:09:19', '2020-12-24 10:09:19'),
(4, 2, 3, 'Hana', 'test4@email.com', '023874892312', 'Bogor', 'Pengguna', NULL, '2020-12-24 10:09:19', '2020-12-24 10:09:19'),
(5, 2, 2, 'Anton', 'test5@email.com', '023874892312', 'Jakarta', 'Pengguna', NULL, '2020-12-24 10:09:19', '2020-12-24 10:09:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `customer_types`
--

CREATE TABLE `customer_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `customer_types`
--

INSERT INTO `customer_types` (`id`, `outlet_id`, `name`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'Pelanggan', 'Customer yang sudah terdaftar dalam system', NULL, '2020-12-24 09:59:57', '2020-12-24 09:59:57'),
(2, 2, 'Non Pelanggan', 'Customer yang belum terdaftar dalam system', NULL, '2020-12-24 09:59:57', '2020-12-24 09:59:57');

-- --------------------------------------------------------

--
-- Struktur dari tabel `email_activation_codes`
--

CREATE TABLE `email_activation_codes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expired_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `employees`
--

CREATE TABLE `employees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `npwp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `salary` bigint(20) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `employees`
--

INSERT INTO `employees` (`id`, `user_id`, `npwp`, `salary`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 4, 'RRnOAY', 2000000, NULL, '2020-12-24 09:59:46', '2020-12-24 09:59:46'),
(2, 5, 'UmYDYO', 2000000, NULL, '2020-12-24 09:59:46', '2020-12-24 09:59:46'),
(3, 6, '5H51k0', 2000000, NULL, '2020-12-24 09:59:46', '2020-12-24 09:59:46'),
(4, 7, 'EVH8pD', 1000000, NULL, '2020-12-24 09:59:46', '2020-12-24 09:59:46'),
(5, 8, 'eZjiQP', 1500000, NULL, '2020-12-24 09:59:46', '2020-12-24 09:59:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `expenses`
--

CREATE TABLE `expenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `expense_category_id` int(11) NOT NULL DEFAULT 4,
  `explanation` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `amount` int(11) NOT NULL,
  `expense_date` datetime NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `expenses`
--

INSERT INTO `expenses` (`id`, `outlet_id`, `expense_category_id`, `explanation`, `description`, `amount`, `expense_date`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'Belanja Harian', 'description', 20000, '2020-12-24 09:59:56', NULL, '2020-12-24 09:59:56', '2020-12-24 09:59:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `expense_categories`
--

CREATE TABLE `expense_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `expense_categories`
--

INSERT INTO `expense_categories` (`id`, `name`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Kategori Umum', '', NULL, NULL, NULL),
(2, 'Kategori Stok Material', '', NULL, NULL, NULL),
(3, 'kategori Penggajian', '', NULL, NULL, NULL),
(4, 'Kategori Lainnya', '', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `inventories`
--

CREATE TABLE `inventories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `product_material_id` int(10) UNSIGNED DEFAULT NULL,
  `uom_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `unit_price` decimal(8,2) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `inventories`
--

INSERT INTO `inventories` (`id`, `outlet_id`, `product_material_id`, `uom_id`, `quantity`, `unit_price`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 2, 102, '2000.00', NULL, '2020-12-24 09:59:59', '2020-12-24 09:59:59'),
(2, 2, 2, 4, 100, '1000.00', NULL, '2020-12-24 09:59:59', '2020-12-24 09:59:59'),
(3, 2, 3, 4, 100, '1500.00', NULL, '2020-12-24 09:59:59', '2020-12-24 09:59:59'),
(4, 2, 4, 4, 100, '5000.00', NULL, '2020-12-24 09:59:59', '2020-12-24 09:59:59'),
(5, 2, 5, 1, 100, '1500.00', NULL, '2020-12-24 09:59:59', '2020-12-24 09:59:59'),
(6, 2, 6, 4, 20, '15000.00', NULL, '2020-12-24 10:00:00', '2020-12-24 10:00:00'),
(7, 2, 7, 4, 30, '75000.00', NULL, '2020-12-24 10:00:00', '2020-12-24 10:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `login_splash_screens`
--

CREATE TABLE `login_splash_screens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_selected` int(11) NOT NULL DEFAULT 0,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `login_splash_screens`
--

INSERT INTO `login_splash_screens` (`id`, `name`, `is_selected`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'pexels-andrea-piacquadio-3907119-min.jpg', 1, '', NULL, '2020-12-24 09:59:17', '2020-12-24 09:59:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `menus`
--

CREATE TABLE `menus` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `menu_type_id` int(11) NOT NULL,
  `navigation_to` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order` int(11) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `menus`
--

INSERT INTO `menus` (`id`, `name`, `description`, `menu_type_id`, `navigation_to`, `icon_url`, `order`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Billing Outlet', '', 1, '/manage-billing/', 'fa-file-invoice-dollar', 1, NULL, NULL, NULL),
(2, 'Pesan', '', 1, '/message-vendor/', 'fa-envelope', 3, NULL, NULL, NULL),
(3, 'Manage Outlet', '', 1, '/manage-outlet/', 'fa-store-alt', 2, NULL, NULL, NULL),
(4, 'Login Image', '', 1, '/splash-screen-image/', 'fa-file-image', 4, NULL, NULL, NULL),
(5, 'Pengaturan', '', 1, '/outlet/', 'fa-cog', 6, NULL, NULL, NULL),
(6, 'Dashboard', '', 2, '/dashboard/', 'fa-tachometer-alt', 1, NULL, NULL, NULL),
(7, 'Kasir', '', 2, '/cashier/', 'fa-cash-register', 2, NULL, NULL, NULL),
(8, 'Pelanggan', '', 2, '/customer/', 'fa-users', 4, NULL, NULL, NULL),
(9, 'Produk', '', 2, '/product/', 'fa-shopping-basket', 6, NULL, NULL, NULL),
(10, 'Pembelian', '', 2, '/po/', 'fa-box', 10, NULL, NULL, NULL),
(11, 'Penjualan Lain', '', 2, '/other-transaction/', 'fa-shopping-cart', 3, NULL, NULL, NULL),
(12, 'Kas Kasir', '', 2, '/cashflow/', 'fa-money-bill-wave', 9, NULL, NULL, NULL),
(13, 'Stok Inventori', '', 2, '/inventory/', 'fa-boxes', 8, NULL, NULL, NULL),
(14, 'Material Produk', '', 2, '/product-material/', 'fa-archive', 7, NULL, NULL, NULL),
(15, 'Absensi', '', 2, '/absence/', 'fa-user-check', 13, NULL, NULL, NULL),
(16, 'Laporan', '', 2, '/reporting/selling-report.php', 'fa-file-pdf', 11, NULL, NULL, NULL),
(17, 'Pesan', '', 2, '/message/', 'fa-envelope', 5, NULL, NULL, NULL),
(18, 'Pengaturan', '', 2, '/outlet/', 'fa-cog', 14, NULL, NULL, NULL),
(19, 'Bantuan', '', 2, '/help/', 'fa-question-circle', 15, NULL, NULL, NULL),
(20, 'Info Outlet', '', 3, '/outlet/', 'fa-store', 1, NULL, NULL, NULL),
(21, 'Daftar Pengguna', '', 3, '/user-management/', 'fa-users', 2, NULL, NULL, NULL),
(22, 'Profile Akun', '', 3, '/profile-management/', 'fa-user-tie', 3, NULL, NULL, NULL),
(23, 'Struk dan Biaya', '', 3, '/struct/', 'fa-file-invoice', 3, NULL, NULL, NULL),
(24, 'Metode Pembayaran', '', 3, '/payment-method/', 'fa-credit-card', 5, NULL, NULL, NULL),
(25, 'Promo', '', 3, '/promo/', 'fa-tags', 6, NULL, NULL, NULL),
(26, 'Tipe Promo', '', 3, '/promo-type/', 'fa-tag', 7, NULL, NULL, NULL),
(27, 'Kupon', '', 3, '/coupon/', 'fa-percent', 8, NULL, NULL, NULL),
(28, 'Kendaraan', '', 3, '/vehicle/', 'fa-truck', 9, NULL, NULL, NULL),
(29, 'Tipe Kendaraan', '', 3, '/vehicle-type/', 'fa-truck', 10, NULL, NULL, NULL),
(30, 'Tipe Pelanggan', '', 3, '/customer-type/', 'fa-users', 11, NULL, NULL, NULL),
(31, 'Kategori Produk', '', 3, '/product-category/', 'fa-clipboard-list', 12, NULL, NULL, NULL),
(32, 'Jenis Penjualan', '', 3, '/selling-type/', 'fa-ticket-alt', 13, NULL, NULL, NULL),
(33, 'Meja', '', 3, '/table/', 'fa-chair', 14, NULL, NULL, NULL),
(34, 'Bank', '', 3, '/bank/', 'fa-credit-card', 15, NULL, NULL, NULL),
(35, 'Satuan Ukur', '', 3, '/unit-of-measurement/', 'fa-balance-scale', 16, NULL, NULL, NULL),
(36, 'Laporan Penjualan', '', 4, '/reporting/selling-report.php', 'fa-file-pdf', 1, NULL, NULL, NULL),
(37, 'Laporan Pengeluaran', '', 4, '/reporting/expense-report.php', 'fa-file-pdf', 2, NULL, NULL, NULL),
(38, 'Laporan Laba Rugi', '', 4, '/reporting/profit-defisit-report.php', 'fa-file-pdf', 3, NULL, NULL, NULL),
(39, 'Laporan Bahan Baku', '', 4, '/reporting/product-material-report.php', 'fa-file-pdf', 4, NULL, NULL, NULL),
(40, 'Laporan Rekapitulasi Absen', '', 4, '/reporting/absence-report.php', 'fa-file-pdf', 5, NULL, NULL, NULL),
(41, 'Info Outlet', '', 5, '/outlet/', 'fa-store', 1, NULL, NULL, NULL),
(42, 'Profile Akun', '', 5, '/profile-management/', 'fa-user-tie', 2, NULL, NULL, NULL),
(43, 'Metode Pembayaran', '', 5, '/payment-method/', 'fa-money-bill-wave', 3, NULL, NULL, NULL),
(44, 'Bank', '', 5, '/bank/', 'fa-credit-card', 4, NULL, NULL, NULL),
(45, 'Satuan Ukur', '', 5, '/unit-of-measurement/', 'fa-balance-scale', 5, NULL, NULL, NULL),
(46, 'Paket Langganan', '', 1, '/subscription-package/', 'fa-tags', 5, NULL, NULL, NULL),
(47, 'Berlangganan', '', 3, '/subscription-bill/', 'fa-handshake', 2, NULL, NULL, NULL),
(48, 'Pengeluaran', '', 2, '/expense/', 'fa-receipt', 11, NULL, NULL, NULL),
(49, 'Penggajian', '', 2, '/payroll/', 'fa-money-check-alt', 12, NULL, NULL, NULL),
(50, 'Billing', '', 3, '/billing/', 'fa-receipt', 3, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu_types`
--

CREATE TABLE `menu_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `menu_types`
--

INSERT INTO `menu_types` (`id`, `name`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Vendor', '', NULL, '2020-12-24 09:59:33', '2020-12-24 09:59:33'),
(2, 'Main', '', NULL, '2020-12-24 09:59:33', '2020-12-24 09:59:33'),
(3, 'Master', '', NULL, '2020-12-24 09:59:33', '2020-12-24 09:59:33'),
(4, 'Report', '', NULL, '2020-12-24 09:59:33', '2020-12-24 09:59:33'),
(5, 'Vendor Settings', '', NULL, '2020-12-24 09:59:33', '2020-12-24 09:59:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu_x_role`
--

CREATE TABLE `menu_x_role` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `menu_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `menu_x_role`
--

INSERT INTO `menu_x_role` (`id`, `menu_id`, `role_id`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 4, NULL, NULL, NULL),
(2, 2, 4, NULL, NULL, NULL),
(3, 3, 4, NULL, NULL, NULL),
(4, 4, 4, NULL, NULL, NULL),
(5, 5, 4, NULL, NULL, NULL),
(6, 45, 4, NULL, NULL, NULL),
(7, 6, 1, NULL, NULL, NULL),
(8, 7, 1, NULL, NULL, NULL),
(9, 8, 1, NULL, NULL, NULL),
(10, 9, 1, NULL, NULL, NULL),
(11, 10, 1, NULL, NULL, NULL),
(12, 11, 1, NULL, NULL, NULL),
(13, 12, 1, NULL, NULL, NULL),
(14, 13, 1, NULL, NULL, NULL),
(15, 14, 1, NULL, NULL, NULL),
(16, 15, 1, NULL, NULL, NULL),
(17, 16, 1, NULL, NULL, NULL),
(18, 17, 1, NULL, NULL, NULL),
(19, 18, 1, NULL, NULL, NULL),
(20, 19, 1, NULL, NULL, NULL),
(21, 20, 1, NULL, NULL, NULL),
(22, 21, 1, NULL, NULL, NULL),
(23, 22, 1, NULL, NULL, NULL),
(24, 23, 1, NULL, NULL, NULL),
(25, 24, 1, NULL, NULL, NULL),
(26, 25, 1, NULL, NULL, NULL),
(27, 26, 1, NULL, NULL, NULL),
(28, 27, 1, NULL, NULL, NULL),
(29, 28, 1, NULL, NULL, NULL),
(30, 29, 1, NULL, NULL, NULL),
(31, 30, 1, NULL, NULL, NULL),
(32, 31, 1, NULL, NULL, NULL),
(33, 32, 1, NULL, NULL, NULL),
(34, 33, 1, NULL, NULL, NULL),
(35, 34, 1, NULL, NULL, NULL),
(36, 35, 1, NULL, NULL, NULL),
(37, 36, 1, NULL, NULL, NULL),
(38, 37, 1, NULL, NULL, NULL),
(39, 38, 1, NULL, NULL, NULL),
(40, 39, 1, NULL, NULL, NULL),
(41, 46, 1, NULL, NULL, NULL),
(42, 7, 2, NULL, NULL, NULL),
(43, 8, 2, NULL, NULL, NULL),
(44, 9, 2, NULL, NULL, NULL),
(45, 10, 2, NULL, NULL, NULL),
(46, 11, 2, NULL, NULL, NULL),
(47, 12, 2, NULL, NULL, NULL),
(48, 13, 2, NULL, NULL, NULL),
(49, 14, 2, NULL, NULL, NULL),
(50, 15, 2, NULL, NULL, NULL),
(51, 16, 2, NULL, NULL, NULL),
(52, 17, 2, NULL, NULL, NULL),
(53, 18, 2, NULL, NULL, NULL),
(54, 19, 2, NULL, NULL, NULL),
(55, 20, 2, NULL, NULL, NULL),
(56, 21, 2, NULL, NULL, NULL),
(57, 22, 2, NULL, NULL, NULL),
(58, 23, 2, NULL, NULL, NULL),
(59, 24, 2, NULL, NULL, NULL),
(60, 25, 2, NULL, NULL, NULL),
(61, 26, 2, NULL, NULL, NULL),
(62, 27, 2, NULL, NULL, NULL),
(63, 28, 2, NULL, NULL, NULL),
(64, 29, 2, NULL, NULL, NULL),
(65, 30, 2, NULL, NULL, NULL),
(66, 31, 2, NULL, NULL, NULL),
(67, 32, 2, NULL, NULL, NULL),
(68, 33, 2, NULL, NULL, NULL),
(69, 34, 2, NULL, NULL, NULL),
(70, 35, 2, NULL, NULL, NULL),
(71, 36, 2, NULL, NULL, NULL),
(72, 37, 2, NULL, NULL, NULL),
(73, 38, 2, NULL, NULL, NULL),
(74, 14, 3, NULL, NULL, NULL),
(75, 16, 3, NULL, NULL, NULL),
(76, 27, 3, NULL, NULL, NULL),
(77, 28, 3, NULL, NULL, NULL),
(78, 40, 4, NULL, NULL, NULL),
(79, 41, 4, NULL, NULL, NULL),
(80, 42, 4, NULL, NULL, NULL),
(81, 43, 4, NULL, NULL, NULL),
(82, 44, 4, NULL, NULL, NULL),
(83, 47, 1, NULL, NULL, NULL),
(84, 48, 1, NULL, NULL, NULL),
(85, 49, 1, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id_from` int(11) NOT NULL,
  `outlet_id_to` int(11) NOT NULL,
  `from` int(11) DEFAULT NULL,
  `to` int(11) DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2016_06_01_000001_create_oauth_auth_codes_table', 1),
(2, '2016_06_01_000002_create_oauth_access_tokens_table', 1),
(3, '2016_06_01_000003_create_oauth_refresh_tokens_table', 1),
(4, '2016_06_01_000004_create_oauth_clients_table', 1),
(5, '2016_06_01_000005_create_oauth_personal_access_clients_table', 1),
(6, '2020_09_19_093615_create_companies_table', 1),
(7, '2020_09_19_101607_create_coupons_table', 1),
(8, '2020_09_19_101722_create_customers_table', 1),
(9, '2020_09_19_102238_create_customer_types_table', 1),
(10, '2020_09_19_102504_create_inventories_table', 1),
(11, '2020_09_19_102928_create_order_deliveries_table', 1),
(12, '2020_09_19_103357_create_order_details_table', 1),
(13, '2020_09_19_104237_create_orders_table', 1),
(14, '2020_09_19_105621_create_payment_methods_table', 1),
(15, '2020_09_19_105822_create_payments_table', 1),
(16, '2020_09_19_110115_create_selling_types_table', 1),
(17, '2020_09_19_110320_create_permissions_table', 1),
(18, '2020_09_19_110432_create_po_table', 1),
(19, '2020_09_21_053515_create_product_categories_table', 1),
(20, '2020_09_21_053712_create_products_table', 1),
(21, '2020_09_21_054031_create_promos_table', 1),
(22, '2020_09_21_054217_create_promo_types_table', 1),
(23, '2020_09_21_054310_create_roles_table', 1),
(24, '2020_09_21_054512_create_role_x_permission_table', 1),
(25, '2020_09_21_054623_create_users_table', 1),
(26, '2020_09_21_054747_create_user_x_role_table', 1),
(27, '2020_09_21_054912_create_vehicles_table', 1),
(28, '2020_09_21_055034_create_vehicle_types_table', 1),
(29, '2020_09_21_055121_create_workstates_table', 1),
(30, '2020_09_30_015523_create_outlets_table', 1),
(31, '2020_09_30_020224_create_cash_flows_table', 1),
(32, '2020_09_30_020642_create_menus_table', 1),
(33, '2020_10_07_082025_stock_trigger', 1),
(34, '2020_10_12_081713_create_absences_table', 1),
(35, '2020_10_16_133719_create_banks_table', 1),
(36, '2020_10_21_095642_create_messages_table', 1),
(37, '2020_10_21_121334_create_product_materials_table', 1),
(38, '2020_10_21_121604_create_product_x_product_material_table', 1),
(39, '2020_10_26_125459_create_uom_table', 1),
(40, '2020_11_07_041443_create_tables_table', 1),
(41, '2020_11_07_043047_create_table_list_table', 1),
(42, '2020_11_07_071109_create_order_types_table', 1),
(43, '2020_11_07_100701_create_workstate_types_table', 1),
(44, '2020_11_07_103319_create_order_services_table', 1),
(45, '2020_11_11_125137_create_order_reservations_table', 1),
(46, '2020_11_17_232721_create_order_tables_table', 1),
(47, '2020_11_28_090827_create_menu_types_table', 1),
(48, '2020_11_30_073450_create_menu_x_role_table', 1),
(49, '2020_12_03_124530_create_login_splash_screens_table', 1),
(50, '2020_12_04_134051_create_email_activation_codes_table', 1),
(51, '2020_12_07_114636_create_subscription_packages_table', 1),
(52, '2020_12_07_115643_create_billings_table', 1),
(53, '2020_12_10_045443_create_payrolls_table', 1),
(54, '2020_12_10_045722_create_expenses_table', 1),
(55, '2020_12_10_045911_create_expense_categories_table', 1),
(56, '2020_12_16_103435_create_employees_table', 1),
(57, '2020_12_23_113611_create_structs_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `oauth_access_tokens`
--

CREATE TABLE `oauth_access_tokens` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scopes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `oauth_access_tokens`
--

INSERT INTO `oauth_access_tokens` (`id`, `user_id`, `client_id`, `name`, `scopes`, `revoked`, `created_at`, `updated_at`, `expires_at`) VALUES
('688041cda75c9446cbae4a978eda7e2a44ab18fff59bf8eeb71cf05d480f8fe2ec0debeefdb0f9af', 3, 1, 'KasairToken', '[]', 0, '2020-12-24 10:11:00', '2020-12-24 10:11:00', '2021-12-24 10:11:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `oauth_auth_codes`
--

CREATE TABLE `oauth_auth_codes` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `scopes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `oauth_clients`
--

CREATE TABLE `oauth_clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `secret` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `redirect` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `personal_access_client` tinyint(1) NOT NULL,
  `password_client` tinyint(1) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `oauth_clients`
--

INSERT INTO `oauth_clients` (`id`, `user_id`, `name`, `secret`, `provider`, `redirect`, `personal_access_client`, `password_client`, `revoked`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Lumen Personal Access Client', 'WC0QtaPPgL2TS7ZJMRA5vQjRcWzHufWHeEoBlru6', NULL, 'http://localhost', 1, 0, 0, '2020-12-24 10:00:07', '2020-12-24 10:00:07'),
(2, NULL, 'Lumen Password Grant Client', 'bdH7NWvHW2CuI4DKgbBbIk9tQpTsL1MldpjsmCgG', 'users', 'http://localhost', 0, 1, 0, '2020-12-24 10:00:07', '2020-12-24 10:00:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `oauth_personal_access_clients`
--

CREATE TABLE `oauth_personal_access_clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `oauth_personal_access_clients`
--

INSERT INTO `oauth_personal_access_clients` (`id`, `client_id`, `created_at`, `updated_at`) VALUES
(1, 1, '2020-12-24 10:00:07', '2020-12-24 10:00:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `oauth_refresh_tokens`
--

CREATE TABLE `oauth_refresh_tokens` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `access_token_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `customer_type_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `coupon_id` int(11) NOT NULL,
  `workstate_id` int(11) NOT NULL,
  `order_type_id` int(11) NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_date` datetime NOT NULL,
  `customer_type_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `coupon_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `coupon_amount` decimal(8,2) NOT NULL,
  `workstate_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_type_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `order_type_description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `outlet_id`, `customer_type_id`, `customer_id`, `coupon_id`, `workstate_id`, `order_type_id`, `code`, `transaction_date`, `customer_type_name`, `customer_name`, `coupon_name`, `coupon_amount`, `workstate_name`, `order_type_name`, `order_type_description`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 2, 1, 2, 2, 'ABCD', '2020-12-24 10:00:02', 'Pelanggan', 'Andra', 'Tanpa Kupon', '0.00', 'Bayar', 'Bungkus', '', '', NULL, '2020-12-24 10:00:03', '2020-12-24 10:00:03'),
(2, 2, 1, 2, 2, 2, 2, 'ABCD', '2020-12-24 10:00:03', 'Pelanggan', 'Andra', 'Belanja Terus', '5000.00', 'Bayar', 'Bungkus', '', '', NULL, '2020-12-24 10:00:03', '2020-12-24 10:00:03'),
(3, 2, 1, 2, 1, 2, 2, 'ABCD', '2020-12-24 10:00:03', 'Pelanggan', 'Andra', 'Tanpa Kupon', '0.00', 'Bayar', 'Bungkus', '', '', NULL, '2020-12-24 10:00:03', '2020-12-24 10:00:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_deliveries`
--

CREATE TABLE `order_deliveries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `agent_id` int(11) NOT NULL,
  `vehicle_id` int(11) NOT NULL,
  `workstate_id` int(11) NOT NULL,
  `agent_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vehicle_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `workstate_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `delivery_date` datetime NOT NULL,
  `recipient_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `postal_fee` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_shipping` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_details`
--

CREATE TABLE `order_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int(11) NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `total_amount` decimal(8,2) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `order_details`
--

INSERT INTO `order_details` (`id`, `outlet_id`, `order_id`, `product_id`, `product_name`, `quantity`, `amount`, `total_amount`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 1, 'Air Galon', 3, '48500.00', '145500.00', NULL, '2020-12-24 10:00:04', '2020-12-24 10:00:04'),
(2, 2, 2, 1, 'Air Galon', 2, '48500.00', '97000.00', NULL, '2020-12-24 10:00:04', '2020-12-24 10:00:04'),
(3, 2, 3, 2, 'Martabak Telor Biasa', 2, '24000.00', '48000.00', NULL, '2020-12-24 10:00:04', '2020-12-24 10:00:04');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_reservations`
--

CREATE TABLE `order_reservations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `workstate_id` int(11) NOT NULL,
  `workstate_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reservation_date` datetime NOT NULL,
  `time_begin` time NOT NULL,
  `time_end` time NOT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_services`
--

CREATE TABLE `order_services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `workstate_id` int(11) NOT NULL,
  `taker_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `receive_time` datetime NOT NULL,
  `receiver_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `take_time` datetime NOT NULL,
  `finish_time` datetime NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_tables`
--

CREATE TABLE `order_tables` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` int(11) NOT NULL,
  `table_id` int(11) DEFAULT NULL,
  `people_number` int(11) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_types`
--

CREATE TABLE `order_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL DEFAULT 1,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_kasair` int(11) NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `order_types`
--

INSERT INTO `order_types` (`id`, `outlet_id`, `name`, `is_kasair`, `icon`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Table', 0, 'fas fa-chair', '', NULL, '2020-12-24 10:00:00', '2020-12-24 10:00:00'),
(2, 1, 'Bungkus', 0, 'fas fa-shopping-bag', '', NULL, '2020-12-24 10:00:01', '2020-12-24 10:00:01'),
(3, 1, 'Delivery', 1, 'fas fa-shipping-fast', '', NULL, '2020-12-24 10:00:01', '2020-12-24 10:00:01'),
(4, 1, 'Ojek Online', 0, 'fas fa-biking', '', NULL, '2020-12-24 10:00:01', '2020-12-24 10:00:01'),
(5, 1, 'Jasa', 1, 'fas fa-people-carry', '', NULL, '2020-12-24 10:00:01', '2020-12-24 10:00:01'),
(6, 1, 'Reservasi', 0, 'fas fa-book', '', NULL, '2020-12-24 10:00:01', '2020-12-24 10:00:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `outlets`
--

CREATE TABLE `outlets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` int(11) NOT NULL,
  `struct_id` int(11) DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tax_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `tax_amount` decimal(8,2) NOT NULL DEFAULT 0.00,
  `enable_tax` int(11) NOT NULL DEFAULT 0,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `longitude` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `latitude` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dummy-img.png',
  `splash_screen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `is_suspended` int(11) NOT NULL DEFAULT 0,
  `start_date` date NOT NULL DEFAULT '2020-12-24',
  `end_date` date NOT NULL DEFAULT '2021-01-07',
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `outlets`
--

INSERT INTO `outlets` (`id`, `company_id`, `struct_id`, `name`, `code`, `tax_name`, `tax_amount`, `enable_tax`, `address`, `longitude`, `latitude`, `image`, `splash_screen`, `is_suspended`, `start_date`, `end_date`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'Vendor Kasair', '00000', '', '0.00', 0, '', '', '', 'dummy-img.png', '', 0, '2020-12-24', '2021-01-07', 'Vendor Kasair', NULL, '2020-12-24 09:59:16', '2020-12-24 09:59:16'),
(2, 2, 1, 'Toko Ahong Cabang Tangerang', '00001', 'Pajak Belanja', '10.00', 1, 'Pasar Lama, Tangerang', '', '', 'dummy-img.png', '', 0, '2020-12-24', '2021-01-07', 'Outlet Ahong Cabang Pasar Lama, Tangerang', NULL, '2020-12-24 09:59:16', '2020-12-24 09:59:16'),
(3, 3, 1, 'Toko Afuk Tangerang', '00002', 'Pajak Belanja', '10.00', 1, 'Pasar Lama, Tangerang', '', '', 'dummy-img.png', '', 0, '2020-12-24', '2021-01-07', 'Outlet Afuk Cabang Pasar Baru, Tangerang', NULL, '2020-12-24 09:59:16', '2020-12-24 09:59:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `payment_method_id` int(11) NOT NULL DEFAULT 1,
  `customer_id` int(11) NOT NULL,
  `coupon_id` int(11) NOT NULL,
  `bank_id` int(11) DEFAULT NULL,
  `card_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `card_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `struct_edc` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_method_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_amount` decimal(8,2) NOT NULL,
  `coupon_amount` decimal(8,2) NOT NULL,
  `final_amount` decimal(8,2) NOT NULL,
  `payment_amount` decimal(8,2) NOT NULL,
  `change_amount` decimal(8,2) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `payments`
--

INSERT INTO `payments` (`id`, `outlet_id`, `order_id`, `payment_method_id`, `customer_id`, `coupon_id`, `bank_id`, `card_type`, `card_number`, `struct_edc`, `payment_code`, `payment_method_name`, `customer_name`, `total_amount`, `coupon_amount`, `final_amount`, `payment_amount`, `change_amount`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 1, 2, 1, NULL, NULL, NULL, NULL, 'OlrqqIjL', 'Cash', 'Andra', '145500.00', '0.00', '145500.00', '145500.00', '0.00', NULL, '2020-12-24 10:00:05', '2020-12-24 10:00:05'),
(2, 2, 2, 1, 2, 2, NULL, NULL, NULL, NULL, 'FcXmXWcg', 'Cash', 'Andra', '97000.00', '5000.00', '92000.00', '92000.00', '0.00', NULL, '2020-12-24 10:00:05', '2020-12-24 10:00:05'),
(3, 2, 3, 1, 2, 1, NULL, NULL, NULL, NULL, 'DH90B48L', 'Cash', 'Andra', '48000.00', '0.00', '48000.00', '48000.00', '0.00', NULL, '2020-12-24 10:00:05', '2020-12-24 10:00:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_e_wallet` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `payment_methods`
--

INSERT INTO `payment_methods` (`id`, `outlet_id`, `name`, `is_e_wallet`, `image`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Cash', '0', NULL, 'Bayar Tunai', NULL, '2020-12-24 09:59:31', '2020-12-24 09:59:31'),
(2, 1, 'EDC', '0', NULL, 'Bayar EDC', NULL, '2020-12-24 09:59:31', '2020-12-24 09:59:31'),
(3, 1, 'E-Wallet', '0', NULL, 'Bayar E-Wallet', NULL, '2020-12-24 09:59:31', '2020-12-24 09:59:31'),
(4, 1, 'Gopay', '1', 'gopay.png', 'Bayar dengan gopay', NULL, '2020-12-24 09:59:32', '2020-12-24 09:59:32'),
(5, 1, 'Ovo', '1', 'ovo.png', 'Bayar dengan Ovo', NULL, '2020-12-24 09:59:32', '2020-12-24 09:59:32'),
(6, 1, 'Dana', '1', 'dana.png', 'Bayar dengan Dana', NULL, '2020-12-24 09:59:32', '2020-12-24 09:59:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `payrolls`
--

CREATE TABLE `payrolls` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `expense_category_id` int(11) NOT NULL DEFAULT 3,
  `user_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `payroll_date` date NOT NULL,
  `period` date NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `payrolls`
--

INSERT INTO `payrolls` (`id`, `outlet_id`, `expense_category_id`, `user_id`, `amount`, `payroll_date`, `period`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 3, 4, 2000000, '2020-12-24', '2020-12-24', '', NULL, '2020-12-24 09:59:46', '2020-12-24 09:59:46'),
(2, 2, 3, 4, 2000000, '2020-12-24', '2020-12-24', '', NULL, '2020-12-24 09:59:47', '2020-12-24 09:59:47'),
(3, 2, 3, 5, 2000000, '2020-12-24', '2020-12-24', '', NULL, '2020-12-24 09:59:47', '2020-12-24 09:59:47'),
(4, 2, 3, 6, 2000000, '2020-12-24', '2020-12-24', '', NULL, '2020-12-24 09:59:47', '2020-12-24 09:59:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `permissions`
--

INSERT INTO `permissions` (`id`, `outlet_id`, `name`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'All Operation', 'All Operation', NULL, '2020-12-24 09:59:27', '2020-12-24 09:59:27'),
(2, 2, 'Read', 'Read', NULL, '2020-12-24 09:59:28', '2020-12-24 09:59:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `po`
--

CREATE TABLE `po` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `product_material_id` int(11) NOT NULL,
  `expense_category_id` int(11) NOT NULL DEFAULT 2,
  `po_date` datetime NOT NULL,
  `po_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(8,2) NOT NULL,
  `total_amount` decimal(8,2) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `po`
--

INSERT INTO `po` (`id`, `outlet_id`, `product_material_id`, `expense_category_id`, `po_date`, `po_number`, `quantity`, `unit_price`, `total_amount`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 2, '2020-12-24 10:00:01', 'kh9t4Hxf', 2, '15000.00', '30000.00', NULL, '2020-12-24 10:00:01', '2020-12-24 10:00:01');

--
-- Trigger `po`
--
DELIMITER $$
CREATE TRIGGER `add_stock_trigger` AFTER INSERT ON `po` FOR EACH ROW BEGIN
                    UPDATE `inventories` SET quantity = quantity + NEW.quantity WHERE product_material_id = NEW.product_material_id;
                END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `product_category_id` int(11) NOT NULL,
  `promo_id` int(11) NOT NULL,
  `selling_type_id` int(11) NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_sales` int(11) NOT NULL,
  `sales_price` decimal(8,2) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `outlet_id`, `product_category_id`, `promo_id`, `selling_type_id`, `code`, `image`, `name`, `is_sales`, `sales_price`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 1, 1, '7MN32S1d', 'galon.jpeg', 'Air Galon', 1, '48500.00', 'Air Galon', NULL, '2020-12-24 09:59:55', '2020-12-24 09:59:55'),
(2, 2, 1, 1, 1, 'kvfEzGU1', 'martabak telor biasa.jpeg', 'Martabak Telor Biasa', 1, '24000.00', 'Martabak Telor Biasa', NULL, '2020-12-24 09:59:55', '2020-12-24 09:59:55'),
(3, 2, 1, 2, 1, 'TUt2zZuZ', 'martabak telor spesial.png', 'Martabak Telor Spesial', 1, '38000.00', 'Martabak Telor Spesial', NULL, '2020-12-24 09:59:55', '2020-12-24 09:59:55'),
(4, 2, 2, 1, 2, 'FdAJBsRk', 'dummy-img.png', 'Gayung', 1, '25000.00', 'Gayung', NULL, '2020-12-24 09:59:55', '2020-12-24 09:59:55'),
(5, 2, 1, 1, 2, 'cPhhi8rP', 'dummy-img.png', 'Power Bank', 1, '95000.00', 'Power Bank', NULL, '2020-12-24 09:59:55', '2020-12-24 09:59:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `product_categories`
--

CREATE TABLE `product_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `product_categories`
--

INSERT INTO `product_categories` (`id`, `outlet_id`, `name`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'Makanan', 'Makanan', NULL, '2020-12-24 09:59:51', '2020-12-24 09:59:51'),
(2, 2, 'Parabot', 'Parabot', NULL, '2020-12-24 09:59:52', '2020-12-24 09:59:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `product_materials`
--

CREATE TABLE `product_materials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `uom_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `product_materials`
--

INSERT INTO `product_materials` (`id`, `outlet_id`, `uom_id`, `name`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 2, 'Air Mineral', '', NULL, '2020-12-24 09:59:52', '2020-12-24 09:59:52'),
(2, 2, 4, 'Label', '', NULL, '2020-12-24 09:59:52', '2020-12-24 09:59:52'),
(3, 2, 4, 'Tutup Botol', '', NULL, '2020-12-24 09:59:52', '2020-12-24 09:59:52'),
(4, 2, 4, 'Telur', '', NULL, '2020-12-24 09:59:53', '2020-12-24 09:59:53'),
(5, 2, 1, 'Tepung', '', NULL, '2020-12-24 09:59:53', '2020-12-24 09:59:53'),
(6, 2, 4, 'Gayung', '', NULL, '2020-12-24 09:59:53', '2020-12-24 09:59:53'),
(7, 2, 4, 'Power Bank', '', NULL, '2020-12-24 09:59:53', '2020-12-24 09:59:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `product_x_product_material`
--

CREATE TABLE `product_x_product_material` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_material_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_unit_price` decimal(8,2) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `product_x_product_material`
--

INSERT INTO `product_x_product_material` (`id`, `outlet_id`, `product_id`, `product_material_id`, `quantity`, `total_unit_price`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 1, 17, '34000.00', NULL, '2020-12-24 09:59:53', '2020-12-24 09:59:53'),
(2, 2, 1, 2, 1, '1000.00', NULL, '2020-12-24 09:59:53', '2020-12-24 09:59:53'),
(3, 2, 1, 3, 1, '1500.00', NULL, '2020-12-24 09:59:53', '2020-12-24 09:59:53'),
(4, 2, 2, 4, 2, '10000.00', NULL, '2020-12-24 09:59:53', '2020-12-24 09:59:53'),
(5, 2, 2, 5, 1, '4000.00', NULL, '2020-12-24 09:59:54', '2020-12-24 09:59:54'),
(6, 2, 3, 4, 4, '20000.00', NULL, '2020-12-24 09:59:54', '2020-12-24 09:59:54'),
(7, 2, 3, 5, 2, '8000.00', NULL, '2020-12-24 09:59:54', '2020-12-24 09:59:54'),
(8, 2, 4, 6, 1, '15000.00', NULL, '2020-12-24 09:59:54', '2020-12-24 09:59:54'),
(9, 2, 5, 7, 1, '95000.00', NULL, '2020-12-24 09:59:54', '2020-12-24 09:59:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `promos`
--

CREATE TABLE `promos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `promo_type_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `is_percent` int(11) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `promos`
--

INSERT INTO `promos` (`id`, `outlet_id`, `promo_type_id`, `name`, `amount`, `is_percent`, `description`, `start_date`, `end_date`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'Tidak Ada Promo', '0.00', 1, 'Tidak Ada Promo', '2020-12-24 09:59:51', '2020-12-25 00:00:00', NULL, '2020-12-24 09:59:51', '2020-12-24 09:59:51'),
(2, 2, 2, 'Opening', '0.10', 1, 'Promo awal buka', '2020-12-24 09:59:51', '2020-12-25 00:00:00', NULL, '2020-12-24 09:59:51', '2020-12-24 09:59:51'),
(3, 2, 1, 'End Year', '5000.00', 0, 'Promo akhir tahun', '2020-12-24 09:59:51', '2020-12-25 00:00:00', NULL, '2020-12-24 09:59:51', '2020-12-24 09:59:51');

-- --------------------------------------------------------

--
-- Struktur dari tabel `promo_types`
--

CREATE TABLE `promo_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `promo_types`
--

INSERT INTO `promo_types` (`id`, `outlet_id`, `name`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'Pengguna Baru', 'Pengguna Baru', NULL, '2020-12-24 09:59:50', '2020-12-24 09:59:50'),
(2, 2, 'Pelanggan Tetap', 'Pelanggan Tetap', NULL, '2020-12-24 09:59:50', '2020-12-24 09:59:50');

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `roles`
--

INSERT INTO `roles` (`id`, `outlet_id`, `name`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'Owner', 'Owner Outlet', NULL, '2020-12-24 09:59:26', '2020-12-24 09:59:26'),
(2, 2, 'Kasir', 'Cashier Outlet', NULL, '2020-12-24 09:59:26', '2020-12-24 09:59:26'),
(3, 2, 'Pengantar', 'Courier Outlet', NULL, '2020-12-24 09:59:26', '2020-12-24 09:59:26'),
(4, 1, 'Vendor', 'Vendor', NULL, '2020-12-24 09:59:27', '2020-12-24 09:59:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `role_x_permission`
--

CREATE TABLE `role_x_permission` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `role_x_permission`
--

INSERT INTO `role_x_permission` (`id`, `outlet_id`, `role_id`, `permission_id`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 1, NULL, '2020-12-24 09:59:25', '2020-12-24 09:59:25'),
(2, 2, 2, 1, NULL, '2020-12-24 09:59:25', '2020-12-24 09:59:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `selling_types`
--

CREATE TABLE `selling_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `selling_types`
--

INSERT INTO `selling_types` (`id`, `outlet_id`, `name`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'Produk Resmi Toko', 'Produk Resmi Toko', NULL, '2020-12-24 09:59:23', '2020-12-24 09:59:23'),
(2, 2, 'Produk Luar Toko', 'Produk Luar Toko', NULL, '2020-12-24 09:59:23', '2020-12-24 09:59:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `structs`
--

CREATE TABLE `structs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `structs`
--

INSERT INTO `structs` (`id`, `outlet_id`, `name`, `description`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 0, 'struct-1', 'Struct Pertama', '2020-12-24 09:59:14', '2020-12-24 09:59:14', NULL),
(2, 0, 'struct-2', 'Struct Kedua', '2020-12-24 09:59:14', '2020-12-24 09:59:14', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `subscription_packages`
--

CREATE TABLE `subscription_packages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uom_id` int(11) NOT NULL DEFAULT 6,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int(11) NOT NULL,
  `duration` int(11) NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `subscription_packages`
--

INSERT INTO `subscription_packages` (`id`, `uom_id`, `name`, `price`, `duration`, `description`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 6, 'Paket 1 Bulan', 75000, 30, 'Paket 1 Bulan', '2020-12-24 09:59:22', '2020-12-24 09:59:22', NULL),
(2, 6, 'Paket 3 Bulan', 210000, 90, 'Paket 2 Bulan', '2020-12-24 09:59:22', '2020-12-24 09:59:22', NULL),
(3, 6, 'Paket 6 Bulan', 400000, 180, 'Paket 6 Bulan', '2020-12-24 09:59:22', '2020-12-24 09:59:22', NULL),
(4, 6, 'Paket 1 Tahun', 750000, 365, 'Paket 1 Tahun', '2020-12-24 09:59:22', '2020-12-24 09:59:22', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tables`
--

CREATE TABLE `tables` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `floor` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `capacity` int(11) NOT NULL DEFAULT 4,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_available` int(11) NOT NULL DEFAULT 1,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tables`
--

INSERT INTO `tables` (`id`, `outlet_id`, `floor`, `capacity`, `name`, `is_available`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'lantai 1', 4, 'Meja 1', 1, NULL, '2020-12-24 09:59:49', '2020-12-24 09:59:49'),
(2, 2, 'lantai 1', 4, 'Meja 2', 1, NULL, '2020-12-24 09:59:49', '2020-12-24 09:59:49'),
(3, 2, 'lantai 1', 4, 'Meja 3', 1, NULL, '2020-12-24 09:59:49', '2020-12-24 09:59:49'),
(4, 2, 'lantai 1', 4, 'Meja 4', 1, NULL, '2020-12-24 09:59:49', '2020-12-24 09:59:49'),
(5, 2, 'lantai 1', 4, 'Meja 5', 1, NULL, '2020-12-24 09:59:49', '2020-12-24 09:59:49');

-- --------------------------------------------------------

--
-- Struktur dari tabel `table_list`
--

CREATE TABLE `table_list` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_table` int(11) NOT NULL,
  `table_guest` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `uom`
--

CREATE TABLE `uom` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `uom`
--

INSERT INTO `uom` (`id`, `name`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Kilogram', 'Kilogram', NULL, '2020-12-24 09:59:17', '2020-12-24 09:59:17'),
(2, 'Liter', 'Liter', NULL, '2020-12-24 09:59:17', '2020-12-24 09:59:17'),
(3, 'Galon', 'Galon', NULL, '2020-12-24 09:59:17', '2020-12-24 09:59:17'),
(4, 'Pcs', 'Pcs', NULL, '2020-12-24 09:59:17', '2020-12-24 09:59:17'),
(5, 'Lusin', 'Lusin', NULL, '2020-12-24 09:59:18', '2020-12-24 09:59:18'),
(6, 'Hari', 'Hari', NULL, '2020-12-24 09:59:18', '2020-12-24 09:59:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `profile_image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dummy-img.png',
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '000011119999',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '$2y$10$Rtj.A.Zgze0G.rzevPpuJu6vamqqGOIQvJf2TUWsFKuOCPBm/Qj7m',
  `absence_pin` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0000',
  `is_active` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `outlet_id`, `name`, `profile_image`, `email`, `phone`, `password`, `absence_pin`, `is_active`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Kasair Admin', 'dummy-img.png', 'admin@email.com', '000011119999', '$2y$10$Rtj.A.Zgze0G.rzevPpuJu6vamqqGOIQvJf2TUWsFKuOCPBm/Qj7m', '111111', '1', 'Akun Vendor Kasair', NULL, '2020-12-24 10:09:12', '2020-12-24 10:09:12'),
(2, 1, 'Kasair Support', 'dummy-img.png', 'support@email.com', '000011119999', '$2y$10$Rtj.A.Zgze0G.rzevPpuJu6vamqqGOIQvJf2TUWsFKuOCPBm/Qj7m', '111111', '1', 'Akun Vendor Kasair', NULL, '2020-12-24 10:09:12', '2020-12-24 10:09:12'),
(3, 2, 'Doni', 'dummy-img.png', 'test1@email.com', '000011119999', '$2y$10$Rtj.A.Zgze0G.rzevPpuJu6vamqqGOIQvJf2TUWsFKuOCPBm/Qj7m', '111111', '1', 'Akun Doni', NULL, '2020-12-24 10:09:12', '2020-12-24 10:09:12'),
(4, 2, 'Herman', 'dummy-img.png', 'test2@email.com', '000011119999', '$2y$10$Rtj.A.Zgze0G.rzevPpuJu6vamqqGOIQvJf2TUWsFKuOCPBm/Qj7m', '111111', '1', 'Akun Herman', NULL, '2020-12-24 10:09:12', '2020-12-24 10:09:12'),
(5, 3, 'Rahmad', 'dummy-img.png', 'test3@email.com', '000011119999', '$2y$10$Rtj.A.Zgze0G.rzevPpuJu6vamqqGOIQvJf2TUWsFKuOCPBm/Qj7m', '111111', '1', 'Akun Rahmad', NULL, '2020-12-24 10:09:13', '2020-12-24 10:09:13'),
(6, 2, 'Fatha', 'dummy-img.png', 'test4@email.com', '000011119999', '$2y$10$Rtj.A.Zgze0G.rzevPpuJu6vamqqGOIQvJf2TUWsFKuOCPBm/Qj7m', '111111', '1', 'Akun Fatha', NULL, '2020-12-24 10:09:13', '2020-12-24 10:09:13'),
(7, 2, 'Rangga', 'dummy-img.png', 'test5@email.com', '000011119999', '$2y$10$Rtj.A.Zgze0G.rzevPpuJu6vamqqGOIQvJf2TUWsFKuOCPBm/Qj7m', '111111', '1', 'Akun Rangga', NULL, '2020-12-24 10:09:13', '2020-12-24 10:09:13'),
(8, 2, 'Siti', 'dummy-img.png', 'test6@email.com', '000011119999', '$2y$10$Rtj.A.Zgze0G.rzevPpuJu6vamqqGOIQvJf2TUWsFKuOCPBm/Qj7m', '111111', '1', 'Akun siti', NULL, '2020-12-24 10:09:13', '2020-12-24 10:09:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_x_role`
--

CREATE TABLE `user_x_role` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `user_x_role`
--

INSERT INTO `user_x_role` (`id`, `outlet_id`, `user_id`, `role_id`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 4, NULL, '2020-12-24 09:59:48', '2020-12-24 09:59:48'),
(2, 1, 2, 5, NULL, '2020-12-24 09:59:48', '2020-12-24 09:59:48'),
(3, 2, 3, 1, NULL, '2020-12-24 09:59:48', '2020-12-24 09:59:48'),
(4, 2, 4, 2, NULL, '2020-12-24 09:59:48', '2020-12-24 09:59:48'),
(5, 3, 5, 2, NULL, '2020-12-24 09:59:48', '2020-12-24 09:59:48'),
(6, 2, 6, 3, NULL, '2020-12-24 09:59:48', '2020-12-24 09:59:48'),
(7, 3, 7, 3, NULL, '2020-12-24 09:59:48', '2020-12-24 09:59:48'),
(8, 3, 8, 3, NULL, '2020-12-24 09:59:48', '2020-12-24 09:59:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `vehicles`
--

CREATE TABLE `vehicles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `vehicle_type_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `vehicles`
--

INSERT INTO `vehicles` (`id`, `outlet_id`, `vehicle_type_id`, `name`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'Toyota Dyna', 'Mobil Truk', NULL, '2020-12-24 09:59:44', '2020-12-24 09:59:44'),
(2, 2, 2, 'Suzuki Carry', 'Mobil Minibus', NULL, '2020-12-24 09:59:44', '2020-12-24 09:59:44');

-- --------------------------------------------------------

--
-- Struktur dari tabel `vehicle_types`
--

CREATE TABLE `vehicle_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `vehicle_types`
--

INSERT INTO `vehicle_types` (`id`, `outlet_id`, `name`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'Truk', 'Mobil Truk', NULL, '2020-12-24 09:59:43', '2020-12-24 09:59:43'),
(2, 2, 'Minibus', 'Mobil Minibus', NULL, '2020-12-24 09:59:43', '2020-12-24 09:59:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `workstates`
--

CREATE TABLE `workstates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `workstate_type_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `workstates`
--

INSERT INTO `workstates` (`id`, `workstate_type_id`, `name`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Simpan', 'Simpan', NULL, '2020-12-24 09:59:19', '2020-12-24 09:59:19'),
(2, 1, 'Bayar', 'Bayar', NULL, '2020-12-24 09:59:20', '2020-12-24 09:59:20'),
(3, 2, 'Kirim', 'Kirim', NULL, '2020-12-24 09:59:20', '2020-12-24 09:59:20'),
(4, 2, 'Selesai', 'Selesai', NULL, '2020-12-24 09:59:20', '2020-12-24 09:59:20'),
(5, 3, 'Diterima', 'Diterima', NULL, '2020-12-24 09:59:20', '2020-12-24 09:59:20'),
(6, 3, 'Proses', 'Proses', NULL, '2020-12-24 09:59:20', '2020-12-24 09:59:20'),
(7, 3, 'Diambil', 'Diambil', NULL, '2020-12-24 09:59:20', '2020-12-24 09:59:20'),
(8, 3, 'Selesai', 'Selesai', NULL, '2020-12-24 09:59:20', '2020-12-24 09:59:20'),
(9, 4, 'Open', 'Open', NULL, '2020-12-24 09:59:20', '2020-12-24 09:59:20'),
(10, 4, 'Closed', 'Closed', NULL, '2020-12-24 09:59:20', '2020-12-24 09:59:20'),
(11, 4, 'Batal', 'Batal', NULL, '2020-12-24 09:59:20', '2020-12-24 09:59:20'),
(12, 5, 'Unpaid', 'Unpaid', NULL, '2020-12-24 09:59:20', '2020-12-24 09:59:20'),
(13, 5, 'Paid', 'Paid', NULL, '2020-12-24 09:59:21', '2020-12-24 09:59:21'),
(14, 5, 'Confirmed', 'Confirmed', NULL, '2020-12-24 09:59:21', '2020-12-24 09:59:21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `workstate_types`
--

CREATE TABLE `workstate_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `workstate_types`
--

INSERT INTO `workstate_types` (`id`, `outlet_id`, `name`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'Order', 'Transaksi', NULL, '2020-12-24 09:59:18', '2020-12-24 09:59:18'),
(2, 2, 'Delivery', 'Pengiriman', NULL, '2020-12-24 09:59:18', '2020-12-24 09:59:18'),
(3, 2, 'Services', 'Jasa', NULL, '2020-12-24 09:59:19', '2020-12-24 09:59:19'),
(4, 2, 'Reservasi', 'Reservasi', NULL, '2020-12-24 09:59:19', '2020-12-24 09:59:19'),
(5, 2, 'Billing', 'Billing', NULL, '2020-12-24 09:59:19', '2020-12-24 09:59:19');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `absences`
--
ALTER TABLE `absences`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `banks`
--
ALTER TABLE `banks`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `billings`
--
ALTER TABLE `billings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `cash_flows`
--
ALTER TABLE `cash_flows`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `customer_types`
--
ALTER TABLE `customer_types`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `email_activation_codes`
--
ALTER TABLE `email_activation_codes`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `inventories`
--
ALTER TABLE `inventories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `login_splash_screens`
--
ALTER TABLE `login_splash_screens`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `menu_types`
--
ALTER TABLE `menu_types`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `menu_x_role`
--
ALTER TABLE `menu_x_role`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `oauth_access_tokens`
--
ALTER TABLE `oauth_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_access_tokens_user_id_index` (`user_id`);

--
-- Indeks untuk tabel `oauth_auth_codes`
--
ALTER TABLE `oauth_auth_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_auth_codes_user_id_index` (`user_id`);

--
-- Indeks untuk tabel `oauth_clients`
--
ALTER TABLE `oauth_clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_clients_user_id_index` (`user_id`);

--
-- Indeks untuk tabel `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `oauth_refresh_tokens`
--
ALTER TABLE `oauth_refresh_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_refresh_tokens_access_token_id_index` (`access_token_id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `order_deliveries`
--
ALTER TABLE `order_deliveries`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `order_reservations`
--
ALTER TABLE `order_reservations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `order_services`
--
ALTER TABLE `order_services`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `order_tables`
--
ALTER TABLE `order_tables`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `order_types`
--
ALTER TABLE `order_types`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `outlets`
--
ALTER TABLE `outlets`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `payrolls`
--
ALTER TABLE `payrolls`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `po`
--
ALTER TABLE `po`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `product_materials`
--
ALTER TABLE `product_materials`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `product_x_product_material`
--
ALTER TABLE `product_x_product_material`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `promos`
--
ALTER TABLE `promos`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `promo_types`
--
ALTER TABLE `promo_types`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `role_x_permission`
--
ALTER TABLE `role_x_permission`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `selling_types`
--
ALTER TABLE `selling_types`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `structs`
--
ALTER TABLE `structs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `subscription_packages`
--
ALTER TABLE `subscription_packages`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tables`
--
ALTER TABLE `tables`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `table_list`
--
ALTER TABLE `table_list`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `uom`
--
ALTER TABLE `uom`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `user_x_role`
--
ALTER TABLE `user_x_role`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `vehicle_types`
--
ALTER TABLE `vehicle_types`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `workstates`
--
ALTER TABLE `workstates`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `workstate_types`
--
ALTER TABLE `workstate_types`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `absences`
--
ALTER TABLE `absences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `banks`
--
ALTER TABLE `banks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `billings`
--
ALTER TABLE `billings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `cash_flows`
--
ALTER TABLE `cash_flows`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `companies`
--
ALTER TABLE `companies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `customer_types`
--
ALTER TABLE `customer_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `email_activation_codes`
--
ALTER TABLE `email_activation_codes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `expense_categories`
--
ALTER TABLE `expense_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `inventories`
--
ALTER TABLE `inventories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `login_splash_screens`
--
ALTER TABLE `login_splash_screens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `menus`
--
ALTER TABLE `menus`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT untuk tabel `menu_types`
--
ALTER TABLE `menu_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `menu_x_role`
--
ALTER TABLE `menu_x_role`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT untuk tabel `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT untuk tabel `oauth_clients`
--
ALTER TABLE `oauth_clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `order_deliveries`
--
ALTER TABLE `order_deliveries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `order_reservations`
--
ALTER TABLE `order_reservations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `order_services`
--
ALTER TABLE `order_services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `order_tables`
--
ALTER TABLE `order_tables`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `order_types`
--
ALTER TABLE `order_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `outlets`
--
ALTER TABLE `outlets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `payrolls`
--
ALTER TABLE `payrolls`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `po`
--
ALTER TABLE `po`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `product_materials`
--
ALTER TABLE `product_materials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `product_x_product_material`
--
ALTER TABLE `product_x_product_material`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `promos`
--
ALTER TABLE `promos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `promo_types`
--
ALTER TABLE `promo_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `role_x_permission`
--
ALTER TABLE `role_x_permission`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `selling_types`
--
ALTER TABLE `selling_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `structs`
--
ALTER TABLE `structs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `subscription_packages`
--
ALTER TABLE `subscription_packages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tables`
--
ALTER TABLE `tables`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `table_list`
--
ALTER TABLE `table_list`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `uom`
--
ALTER TABLE `uom`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `user_x_role`
--
ALTER TABLE `user_x_role`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `vehicle_types`
--
ALTER TABLE `vehicle_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `workstates`
--
ALTER TABLE `workstates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `workstate_types`
--
ALTER TABLE `workstate_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
