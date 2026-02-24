-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 24, 2026 at 01:34 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `usaha_erp`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `action` varchar(255) NOT NULL,
  `module` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `user_agent`, `old_values`, `new_values`, `created_at`, `updated_at`) VALUES
(1, 1, 'update', 'sales', 'Added payment of Rp 28000 to sale #2', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '{\"paid_amount\":\"0.00\",\"payment_status\":\"pending\"}', '{\"paid_amount\":\"28000.00\",\"payment_status\":\"paid\"}', '2026-02-24 03:00:41', '2026-02-24 03:00:41'),
(2, 1, 'create', 'payroll', 'Processed payroll for employee Employee Staff', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"employee_id\":4,\"salary\":\"5000000.00\",\"processed_date\":\"2026-02-24\"}', '2026-02-24 03:19:40', '2026-02-24 03:19:40'),
(3, 1, 'create', 'payroll', 'Processed payroll for employee Finance Manager', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"employee_id\":3,\"salary\":\"10000000.00\",\"processed_date\":\"2026-02-24\"}', '2026-02-24 03:19:46', '2026-02-24 03:19:46'),
(4, 1, 'create', 'payroll', 'Processed payroll for employee Manager Operation', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"employee_id\":2,\"salary\":\"12000000.00\",\"processed_date\":\"2026-02-24\"}', '2026-02-24 03:19:52', '2026-02-24 03:19:52'),
(5, 1, 'create', 'payroll', 'Processed payroll for employee Finance Manager', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"employee_id\":3,\"salary\":\"10000000.00\",\"processed_date\":\"2026-02-24\"}', '2026-02-24 03:19:52', '2026-02-24 03:19:52'),
(6, 1, 'create', 'payroll', 'Processed payroll for employee Employee Staff', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"employee_id\":4,\"salary\":\"5000000.00\",\"processed_date\":\"2026-02-24\"}', '2026-02-24 03:19:52', '2026-02-24 03:19:52'),
(7, 1, 'create', 'payroll', 'Processed payroll for employee Supplier Partner', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"employee_id\":5,\"salary\":\"10000.00\",\"processed_date\":\"2026-02-24\"}', '2026-02-24 03:19:52', '2026-02-24 03:19:52'),
(8, 1, 'update', 'categories', 'Updated category: hmm', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '{\"name\":\"hm\",\"code\":\"aaaa\",\"description\":\"aa\"}', '{\"name\":\"hmm\",\"code\":\"aaaa\",\"description\":\"aa\"}', '2026-02-24 03:34:16', '2026-02-24 03:34:16'),
(9, 1, 'create', 'categories', 'Created new category: A', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"name\":\"A\",\"code\":\"a\",\"description\":\"a\"}', '2026-02-24 03:44:37', '2026-02-24 03:44:37'),
(10, 1, 'update', 'categories', 'Updated category: Aa', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '{\"name\":\"A\",\"code\":\"a\",\"description\":\"a\"}', '{\"name\":\"Aa\",\"code\":\"a\",\"description\":\"a\"}', '2026-02-24 03:44:40', '2026-02-24 03:44:40'),
(11, 1, 'delete', 'categories', 'Deleted category: Aa', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '{\"name\":\"Aa\",\"code\":\"a\",\"is_active\":true}', '{\"name\":\"Aa\",\"code\":\"a\",\"is_active\":false}', '2026-02-24 03:44:44', '2026-02-24 03:44:44'),
(12, 1, 'create', 'products', 'Created new product: nasgorr', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"name\":\"nasgorr\",\"sku\":\"n12\",\"category_id\":\"3\",\"purchase_price\":\"23000.00\",\"selling_price\":\"12000.00\",\"stock_quantity\":\"34\"}', '2026-02-24 03:53:36', '2026-02-24 03:53:36'),
(13, 1, 'update', 'products', 'Updated product: nasgor', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '{\"name\":\"nasgorr\",\"sku\":\"n12\",\"category_id\":3,\"selling_price\":\"12000.00\",\"stock_quantity\":34}', '{\"name\":\"nasgor\",\"sku\":\"n12\",\"category_id\":\"3\",\"selling_price\":\"12000.00\",\"stock_quantity\":\"34\"}', '2026-02-24 03:53:46', '2026-02-24 03:53:46'),
(14, 1, 'create', 'suppliers', 'Created new supplier: chi', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"name\":\"chi\",\"email\":\"chi@gmail.com\",\"phone\":\"1231\",\"contact_person\":\"aa\"}', '2026-02-24 03:54:05', '2026-02-24 03:54:05'),
(15, 1, 'update', 'suppliers', 'Updated supplier: chii', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '{\"name\":\"chi\",\"email\":\"chi@gmail.com\",\"phone\":\"1231\",\"contact_person\":\"aa\"}', '{\"name\":\"chii\",\"email\":\"chi@gmail.com\",\"phone\":\"1231\",\"contact_person\":\"aa\"}', '2026-02-24 03:54:10', '2026-02-24 03:54:10'),
(16, 1, 'create', 'customers', 'Created new customer: mon', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"name\":\"mon\",\"email\":\"mon@gmail.com\",\"phone\":\"123\",\"credit_limit\":\"23000.00\"}', '2026-02-24 03:54:29', '2026-02-24 03:54:29'),
(17, 1, 'create', 'purchases', 'Created new purchase: PO-20260224105510', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"invoice_number\":\"PO-20260224105510\",\"supplier_id\":\"3\",\"grand_total\":\"92000.00\",\"status\":\"pending\"}', '2026-02-24 03:55:10', '2026-02-24 03:55:10'),
(18, 1, 'update', 'purchases', 'Received purchase: PO-20260224105510', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '{\"status\":\"pending\"}', '{\"status\":\"received\"}', '2026-02-24 03:55:14', '2026-02-24 03:55:14'),
(19, 1, 'create', 'sales', 'Created new sale: SO-20260224105610', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"invoice_number\":\"SO-20260224105610\",\"customer_id\":\"3\",\"grand_total\":\"24000.00\",\"payment_status\":\"pending\",\"status\":\"completed\"}', '2026-02-24 03:56:10', '2026-02-24 03:56:10'),
(20, 1, 'update', 'sales', 'Added payment of Rp 24000 to sale #4', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '{\"paid_amount\":\"24000.00\",\"payment_status\":\"paid\"}', '{\"paid_amount\":\"24000.00\",\"payment_status\":\"paid\"}', '2026-02-24 03:56:33', '2026-02-24 03:56:33'),
(21, 1, 'create', 'payroll', 'Processed payroll for employee Manager Operation', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"employee_id\":2,\"salary\":\"12000000.00\",\"processed_date\":\"2026-02-24\"}', '2026-02-24 03:56:51', '2026-02-24 03:56:51'),
(22, 1, 'create', 'payroll', 'Processed payroll for employee Finance Manager', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"employee_id\":3,\"salary\":\"10000000.00\",\"processed_date\":\"2026-02-24\"}', '2026-02-24 03:56:51', '2026-02-24 03:56:51'),
(23, 1, 'create', 'payroll', 'Processed payroll for employee Employee Staff', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"employee_id\":4,\"salary\":\"5000000.00\",\"processed_date\":\"2026-02-24\"}', '2026-02-24 03:56:51', '2026-02-24 03:56:51'),
(24, 1, 'create', 'payroll', 'Processed payroll for employee Supplier Partner', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"employee_id\":5,\"salary\":\"10000.00\",\"processed_date\":\"2026-02-24\"}', '2026-02-24 03:56:51', '2026-02-24 03:56:51'),
(25, 1, 'update', 'users', 'Updated user: Supplier1', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '{\"name\":\"Supplier Partner\",\"email\":\"supplier@usaha.com\",\"role\":\"supplier\",\"is_active\":true}', '{\"name\":\"Supplier1\",\"email\":\"supplier@usaha.com\",\"role\":\"supplier\",\"is_active\":true}', '2026-02-24 03:57:13', '2026-02-24 03:57:13'),
(26, 1, 'create', 'users', 'Created new user: chelsica', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"name\":\"chelsica\",\"email\":\"chelsica@usaha.com\",\"employee_id\":\"1211\",\"role\":\"superadmin\",\"is_active\":true}', '2026-02-24 03:57:56', '2026-02-24 03:57:56'),
(27, 1, 'update', 'users', 'Toggled user status: chelsica', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '{\"is_active\":true}', '{\"is_active\":false}', '2026-02-24 03:57:59', '2026-02-24 03:57:59'),
(28, 1, 'update', 'users', 'Toggled user status: chelsica', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '{\"is_active\":false}', '{\"is_active\":true}', '2026-02-24 03:58:03', '2026-02-24 03:58:03'),
(29, 1, 'update', 'permissions', 'Updated menu permissions for role: manager', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"role\":\"manager\",\"permissions\":[\"products\",\"categories\",\"suppliers\",\"inventory-movements\",\"financial-reports\",\"payroll\",\"activity-logs\"],\"users_updated\":1}', '2026-02-24 04:49:41', '2026-02-24 04:49:41'),
(30, 1, 'update', 'permissions', 'Updated menu permissions for role: manager', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"role\":\"manager\",\"permissions\":[\"suppliers\",\"inventory-movements\",\"financial-reports\",\"payroll\",\"activity-logs\"],\"users_updated\":1}', '2026-02-24 04:50:01', '2026-02-24 04:50:01'),
(31, 1, 'update', 'permissions', 'Updated menu permissions for role: employee', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"role\":\"employee\",\"permissions\":[\"activity-logs\"],\"users_updated\":1}', '2026-02-24 04:50:12', '2026-02-24 04:50:12'),
(32, 1, 'update', 'permissions', 'Updated menu permissions for role: supplier', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"role\":\"supplier\",\"permissions\":[\"products\",\"inventory-movements\",\"activity-logs\"],\"users_updated\":1}', '2026-02-24 04:50:50', '2026-02-24 04:50:50'),
(33, 1, 'update', 'permissions', 'Updated menu permissions for role: finance', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"role\":\"finance\",\"permissions\":[\"purchases\",\"sales\",\"financial-reports\",\"activity-logs\"],\"users_updated\":1}', '2026-02-24 04:51:11', '2026-02-24 04:51:11'),
(34, 1, 'update', 'permissions', 'Updated menu permissions for role: employee', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"role\":\"employee\",\"permissions\":[\"customers\",\"inventory-movements\",\"sales\",\"activity-logs\"],\"users_updated\":1}', '2026-02-24 04:51:44', '2026-02-24 04:51:44'),
(35, 1, 'update', 'permissions', 'Updated menu permissions for role: manager', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"role\":\"manager\",\"permissions\":[\"suppliers\",\"inventory-movements\",\"financial-reports\",\"payroll\"],\"users_updated\":1}', '2026-02-24 04:52:49', '2026-02-24 04:52:49'),
(36, 1, 'update', 'permissions', 'Updated menu permissions for role: manager', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"role\":\"manager\",\"permissions\":[\"suppliers\",\"inventory-movements\",\"financial-reports\",\"payroll\",\"activity-logs\"],\"users_updated\":1}', '2026-02-24 04:53:26', '2026-02-24 04:53:26'),
(37, 1, 'create', 'categories', 'Created new category: maknana', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"name\":\"maknana\",\"code\":\"a2\",\"description\":\"a\"}', '2026-02-24 05:21:08', '2026-02-24 05:21:08'),
(38, 1, 'update', 'categories', 'Updated category: maknanaa', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '{\"name\":\"maknana\",\"code\":\"a2\",\"description\":\"a\"}', '{\"name\":\"maknanaa\",\"code\":\"a2\",\"description\":\"a\"}', '2026-02-24 05:21:14', '2026-02-24 05:21:14'),
(39, 1, 'delete', 'categories', 'Deleted category: maknanaa', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '{\"name\":\"maknanaa\",\"code\":\"a2\",\"is_active\":true}', '{\"name\":\"maknanaa\",\"code\":\"a2\",\"is_active\":false}', '2026-02-24 05:21:17', '2026-02-24 05:21:17'),
(40, 1, 'create', 'products', 'Created new product: pudding', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"name\":\"pudding\",\"sku\":\"K9\",\"category_id\":\"3\",\"purchase_price\":\"23000.00\",\"selling_price\":\"17000.00\",\"stock_quantity\":\"34\"}', '2026-02-24 05:21:45', '2026-02-24 05:21:45'),
(41, 1, 'update', 'products', 'Updated product: puddingg', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '{\"name\":\"pudding\",\"sku\":\"K9\",\"category_id\":3,\"selling_price\":\"17000.00\",\"stock_quantity\":34}', '{\"name\":\"puddingg\",\"sku\":\"K9\",\"category_id\":\"3\",\"selling_price\":\"17000.00\",\"stock_quantity\":\"34\"}', '2026-02-24 05:21:51', '2026-02-24 05:21:51'),
(42, 1, 'create', 'categories', 'Created new category: test', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"name\":\"test\",\"code\":\"a3\",\"description\":\"a\"}', '2026-02-24 05:23:21', '2026-02-24 05:23:21'),
(43, 1, 'update', 'categories', 'Updated category: test123', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '{\"name\":\"test\",\"code\":\"a3\",\"description\":\"a\"}', '{\"name\":\"test123\",\"code\":\"a3\",\"description\":\"a\"}', '2026-02-24 05:23:29', '2026-02-24 05:23:29'),
(44, 1, 'delete', 'categories', 'Deleted category: test123', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '{\"name\":\"test123\",\"code\":\"a3\",\"is_active\":true}', '{\"name\":\"test123\",\"code\":\"a3\",\"is_active\":false}', '2026-02-24 05:23:33', '2026-02-24 05:23:33'),
(45, 1, 'create', 'products', 'Created new product: nasigoreng', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"name\":\"nasigoreng\",\"sku\":\"a290\",\"category_id\":\"3\",\"purchase_price\":\"12000.00\",\"selling_price\":\"13000.00\",\"stock_quantity\":\"89\"}', '2026-02-24 05:24:06', '2026-02-24 05:24:06'),
(46, 1, 'update', 'products', 'Updated product: cinnamon', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '{\"name\":\"nasigoreng\",\"sku\":\"a290\",\"category_id\":3,\"selling_price\":\"13000.00\",\"stock_quantity\":89}', '{\"name\":\"cinnamon\",\"sku\":\"a290\",\"category_id\":\"3\",\"selling_price\":\"13000.00\",\"stock_quantity\":\"89\"}', '2026-02-24 05:24:17', '2026-02-24 05:24:17'),
(47, 1, 'create', 'customers', 'Created new customer: viv', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"name\":\"viv\",\"email\":\"viv@gmail.com\",\"phone\":\"1211111\",\"credit_limit\":\"90000.00\"}', '2026-02-24 05:24:44', '2026-02-24 05:24:44'),
(48, 1, 'update', 'customers', 'Updated customer: veronica', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '{\"name\":\"viv\",\"email\":\"viv@gmail.com\",\"phone\":\"1211111\",\"credit_limit\":\"90000.00\"}', '{\"name\":\"veronica\",\"email\":\"viv@gmail.com\",\"phone\":\"1211111\",\"credit_limit\":\"90000.00\"}', '2026-02-24 05:24:56', '2026-02-24 05:24:56'),
(49, 1, 'create', 'suppliers', 'Created new supplier: x', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"name\":\"x\",\"email\":\"x@gmail.com\",\"phone\":\"1\",\"contact_person\":\"aa\"}', '2026-02-24 05:25:24', '2026-02-24 05:25:24'),
(50, 1, 'update', 'suppliers', 'Updated supplier: supp', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '{\"name\":\"x\",\"email\":\"x@gmail.com\",\"phone\":\"1\",\"contact_person\":\"aa\"}', '{\"name\":\"supp\",\"email\":\"x@gmail.com\",\"phone\":\"1\",\"contact_person\":\"aa\"}', '2026-02-24 05:25:32', '2026-02-24 05:25:32'),
(51, 1, 'create', 'sales', 'Created new sale: SO-20260224122607', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"invoice_number\":\"SO-20260224122607\",\"customer_id\":\"4\",\"grand_total\":\"51000.00\",\"payment_status\":\"paid\",\"status\":\"completed\"}', '2026-02-24 05:26:07', '2026-02-24 05:26:07'),
(52, 1, 'create', 'purchases', 'Created new purchase: PO-20260224122635', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"invoice_number\":\"PO-20260224122635\",\"supplier_id\":\"4\",\"grand_total\":\"144000.00\",\"status\":\"pending\"}', '2026-02-24 05:26:35', '2026-02-24 05:26:35'),
(53, 1, 'update', 'purchases', 'Received purchase: PO-20260224122635', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '{\"status\":\"pending\"}', '{\"status\":\"received\"}', '2026-02-24 05:26:40', '2026-02-24 05:26:40'),
(54, 1, 'create', 'payroll', 'Processed payroll for employee Manager Operation', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"employee_id\":2,\"salary\":\"12000000.00\",\"processed_date\":\"2026-02-24\"}', '2026-02-24 05:28:53', '2026-02-24 05:28:53'),
(55, 1, 'create', 'payroll', 'Processed payroll for employee Finance Manager', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"employee_id\":3,\"salary\":\"10000000.00\",\"processed_date\":\"2026-02-24\"}', '2026-02-24 05:28:53', '2026-02-24 05:28:53'),
(56, 1, 'create', 'payroll', 'Processed payroll for employee Employee Staff', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"employee_id\":4,\"salary\":\"5000000.00\",\"processed_date\":\"2026-02-24\"}', '2026-02-24 05:28:53', '2026-02-24 05:28:53'),
(57, 1, 'create', 'payroll', 'Processed payroll for employee Supplier1', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '[]', '{\"employee_id\":5,\"salary\":\"10000.00\",\"processed_date\":\"2026-02-24\"}', '2026-02-24 05:28:53', '2026-02-24 05:28:53');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `code` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `code`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Electronics', 'Electronic devices and accessories', 'ELEC', 1, '2026-02-23 08:20:26', '2026-02-23 08:20:26'),
(2, 'Clothing', 'Apparel and fashion items', 'CLOT', 1, '2026-02-23 08:20:26', '2026-02-23 08:20:26'),
(3, 'Food & Beverages', 'Food items and drinks', 'FOOD', 1, '2026-02-23 08:20:26', '2026-02-23 08:20:26'),
(4, 'Office Supplies', 'Stationery and office equipment', 'OFFC', 1, '2026-02-23 08:20:26', '2026-02-23 08:20:26'),
(5, 'Hardware', 'Tools and hardware items', 'HARD', 1, '2026-02-23 08:20:26', '2026-02-23 08:20:26'),
(6, 'hmm', 'aa', 'aaaa', 1, '2026-02-23 08:25:35', '2026-02-24 03:34:16'),
(7, 'sk', 'sk', '289', 0, '2026-02-23 19:18:31', '2026-02-23 19:18:46'),
(8, 'Aa', 'a', 'a', 0, '2026-02-24 03:44:37', '2026-02-24 03:44:44'),
(9, 'maknanaa', 'a', 'a2', 0, '2026-02-24 05:21:08', '2026-02-24 05:21:17'),
(10, 'test123', 'a', 'a3', 0, '2026-02-24 05:23:21', '2026-02-24 05:23:33');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `tax_id` varchar(255) DEFAULT NULL,
  `credit_limit` decimal(15,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `address`, `tax_id`, `credit_limit`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'lum', 'lumi@gmail.com', '019011', 'jakarta', '08192', 50000.00, 1, '2026-02-23 08:26:35', '2026-02-23 08:26:35'),
(2, 'lllaasa', 'lkjiu@gmail.com', '0988', 'a', 'aa', 34000.00, 0, '2026-02-23 19:20:27', '2026-02-23 19:20:37'),
(3, 'mon', 'mon@gmail.com', '123', '2', '12', 23000.00, 1, '2026-02-24 03:54:29', '2026-02-24 03:54:29'),
(4, 'veronica', 'viv@gmail.com', '1211111', 'a', '1111', 90000.00, 1, '2026-02-24 05:24:44', '2026-02-24 05:24:56');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_number` varchar(255) NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `sale_id` bigint(20) UNSIGNED DEFAULT NULL,
  `total_amount` decimal(15,2) NOT NULL,
  `paid_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `remaining_amount` decimal(15,2) NOT NULL,
  `due_date` date NOT NULL,
  `status` enum('draft','sent','paid','overdue','cancelled') NOT NULL DEFAULT 'draft',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `invoice_number`, `customer_id`, `sale_id`, `total_amount`, `paid_amount`, `remaining_amount`, `due_date`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'INV-2026-0001', 1, 2, 78000.00, 0.00, 78000.00, '2026-02-25', 'draft', 'k', '2026-02-23 19:25:01', '2026-02-23 19:25:01'),
(2, 'INV-2026-0002', 1, 2, 28000.00, 0.00, 28000.00, '2026-03-06', 'draft', NULL, '2026-02-23 22:27:03', '2026-02-23 22:27:03');

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2024_01_01_000003_create_categories_table', 1),
(5, '2024_01_01_000004_create_suppliers_table', 1),
(6, '2024_01_01_000005_create_customers_table', 1),
(7, '2024_01_01_000006_create_products_table', 1),
(8, '2024_01_01_000007_create_purchases_table', 1),
(9, '2024_01_01_000008_create_purchase_details_table', 1),
(10, '2024_01_01_000009_create_sales_table', 1),
(11, '2024_01_01_000010_create_sale_details_table', 1),
(12, '2024_01_01_000011_create_stock_movements_table', 1),
(13, '2024_01_01_000012_add_role_and_is_active_to_users_table', 1),
(14, '2024_01_02_000002_update_users_table_enhanced', 1),
(15, '2024_01_02_000001_create_warehouse_table', 2),
(16, '2024_01_02_000009_create_invoices_table', 3),
(17, '2024_01_02_000010_create_invoice_payments_table', 3),
(18, '2024_01_02_000011_create_activity_logs_table', 4),
(19, '2026_02_24_051305_add_remaining_amount_to_sales_table', 5),
(21, '2026_02_24_053816_drop_invoice_payments_table', 6),
(22, '2026_02_24_111322_create_permissions_and_role_permissions_table', 7);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `display_name` varchar(255) NOT NULL,
  `module` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `display_name`, `module`, `description`, `created_at`, `updated_at`) VALUES
(1, 'products.view', 'View Products', 'products', 'Can view product list', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(2, 'products.create', 'Create Products', 'products', 'Can create new products', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(3, 'products.edit', 'Edit Products', 'products', 'Can edit existing products', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(4, 'products.delete', 'Delete Products', 'products', 'Can delete products', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(5, 'categories.view', 'View Categories', 'categories', 'Can view category list', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(6, 'categories.create', 'Create Categories', 'categories', 'Can create new categories', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(7, 'categories.edit', 'Edit Categories', 'categories', 'Can edit existing categories', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(8, 'categories.delete', 'Delete Categories', 'categories', 'Can delete categories', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(9, 'customers.view', 'View Customers', 'customers', 'Can view customer list', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(10, 'customers.create', 'Create Customers', 'customers', 'Can create new customers', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(11, 'customers.edit', 'Edit Customers', 'customers', 'Can edit existing customers', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(12, 'customers.delete', 'Delete Customers', 'customers', 'Can delete customers', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(13, 'suppliers.view', 'View Suppliers', 'suppliers', 'Can view supplier list', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(14, 'suppliers.create', 'Create Suppliers', 'suppliers', 'Can create new suppliers', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(15, 'suppliers.edit', 'Edit Suppliers', 'suppliers', 'Can edit existing suppliers', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(16, 'suppliers.delete', 'Delete Suppliers', 'suppliers', 'Can delete suppliers', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(17, 'purchases.view', 'View Purchases', 'purchases', 'Can view purchase list', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(18, 'purchases.create', 'Create Purchases', 'purchases', 'Can create new purchases', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(19, 'purchases.edit', 'Edit Purchases', 'purchases', 'Can edit existing purchases', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(20, 'purchases.delete', 'Delete Purchases', 'purchases', 'Can delete purchases', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(21, 'purchases.receive', 'Receive Purchases', 'purchases', 'Can receive purchase orders', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(22, 'sales.view', 'View Sales', 'sales', 'Can view sales list', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(23, 'sales.create', 'Create Sales', 'sales', 'Can create new sales', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(24, 'sales.edit', 'Edit Sales', 'sales', 'Can edit existing sales', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(25, 'sales.delete', 'Delete Sales', 'sales', 'Can delete sales', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(26, 'financial-reports.view', 'View Financial Reports', 'financial-reports', 'Can view financial reports', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(27, 'financial-reports.export', 'Export Financial Reports', 'financial-reports', 'Can export financial reports', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(28, 'payroll.view', 'View Payroll', 'payroll', 'Can view payroll', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(29, 'payroll.process', 'Process Payroll', 'payroll', 'Can process payroll', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(30, 'users.view', 'View Users', 'users', 'Can view user list', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(31, 'users.create', 'Create Users', 'users', 'Can create new users', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(32, 'users.edit', 'Edit Users', 'users', 'Can edit existing users', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(33, 'users.delete', 'Delete Users', 'users', 'Can delete users', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(34, 'activity-logs.view', 'View Activity Logs', 'activity-logs', 'Can view activity logs', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(35, 'permissions.view', 'View Permissions', 'permissions', 'Can view permissions', '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(36, 'permissions.manage', 'Manage Permissions', 'permissions', 'Can manage role permissions', '2026-02-24 04:14:17', '2026-02-24 04:14:17');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `sku` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `specifications` text DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `purchase_price` decimal(15,2) NOT NULL,
  `selling_price` decimal(15,2) NOT NULL,
  `weight` decimal(10,2) DEFAULT NULL,
  `dimensions` decimal(10,2) DEFAULT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `min_stock` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `sku`, `description`, `specifications`, `category_id`, `purchase_price`, `selling_price`, `weight`, `dimensions`, `stock_quantity`, `min_stock`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'pancake', 'P12', 'aa', NULL, 3, 12000.00, 14000.00, NULL, NULL, 37, 1, 1, '2026-02-23 08:24:10', '2026-02-24 05:26:40'),
(2, 'aaaaa', 'a1', 'a', NULL, 3, 12000.00, 23000.00, NULL, NULL, 23, 1, 0, '2026-02-23 08:25:10', '2026-02-23 08:25:14'),
(3, ',.ll', 'kkkk', '9', NULL, 6, 8900.00, 9880.00, NULL, NULL, 45, 7, 0, '2026-02-23 19:19:14', '2026-02-23 19:19:37'),
(4, 'nasgor', 'n12', 's', NULL, 3, 23000.00, 12000.00, NULL, NULL, 38, 1, 1, '2026-02-24 03:53:36', '2026-02-24 03:55:14'),
(5, 'puddingg', 'K9', 'a', NULL, 3, 23000.00, 17000.00, NULL, NULL, 34, 2, 1, '2026-02-24 05:21:45', '2026-02-24 05:21:51'),
(6, 'cinnamon', 'a290', 'a', NULL, 3, 12000.00, 13000.00, NULL, NULL, 89, 2, 1, '2026-02-24 05:24:06', '2026-02-24 05:24:17');

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_number` varchar(255) NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `purchase_date` date NOT NULL,
  `total_amount` decimal(15,2) NOT NULL,
  `discount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tax` decimal(15,2) NOT NULL DEFAULT 0.00,
  `grand_total` decimal(15,2) NOT NULL,
  `status` enum('pending','received','cancelled') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`id`, `invoice_number`, `supplier_id`, `purchase_date`, `total_amount`, `discount`, `tax`, `grand_total`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'PO-20260223154635', 1, '2026-02-23', 12000.00, 2.00, 10000.00, 21998.00, 'received', 'aa', '2026-02-23 08:46:35', '2026-02-23 08:46:46'),
(2, 'PO-20260223155837', 1, '2026-02-23', 36000.00, 1000.00, 9000.00, 44000.00, 'received', 'a', '2026-02-23 08:58:37', '2026-02-23 08:58:44'),
(3, 'PO-20260224022118', 1, '2026-02-24', 72000.00, 0.00, 0.00, 72000.00, 'received', NULL, '2026-02-23 19:21:18', '2026-02-23 19:21:26'),
(4, 'PO-20260224105510', 3, '2026-02-24', 92000.00, 0.00, 0.00, 92000.00, 'received', NULL, '2026-02-24 03:55:10', '2026-02-24 03:55:14'),
(5, 'PO-20260224122635', 4, '2026-02-24', 144000.00, 0.00, 0.00, 144000.00, 'received', 'a', '2026-02-24 05:26:35', '2026-02-24 05:26:40');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_details`
--

CREATE TABLE `purchase_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `purchase_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(15,2) NOT NULL,
  `total_price` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_details`
--

INSERT INTO `purchase_details` (`id`, `purchase_id`, `product_id`, `quantity`, `unit_price`, `total_price`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 12000.00, 12000.00, '2026-02-23 08:46:35', '2026-02-23 08:46:35'),
(2, 2, 1, 3, 12000.00, 36000.00, '2026-02-23 08:58:37', '2026-02-23 08:58:37'),
(3, 3, 1, 3, 12000.00, 36000.00, '2026-02-23 19:21:18', '2026-02-23 19:21:18'),
(4, 3, 1, 3, 12000.00, 36000.00, '2026-02-23 19:21:18', '2026-02-23 19:21:18'),
(5, 4, 4, 4, 23000.00, 92000.00, '2026-02-24 03:55:10', '2026-02-24 03:55:10'),
(6, 5, 1, 12, 12000.00, 144000.00, '2026-02-24 05:26:35', '2026-02-24 05:26:35');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` varchar(255) NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`, `updated_at`) VALUES
(1, 'manager', 34, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(2, 'manager', 6, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(3, 'manager', 8, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(4, 'manager', 7, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(5, 'manager', 5, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(6, 'manager', 10, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(7, 'manager', 12, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(8, 'manager', 11, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(9, 'manager', 9, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(10, 'manager', 27, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(11, 'manager', 26, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(12, 'manager', 29, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(13, 'manager', 28, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(14, 'manager', 2, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(15, 'manager', 4, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(16, 'manager', 3, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(17, 'manager', 1, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(18, 'manager', 18, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(19, 'manager', 20, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(20, 'manager', 19, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(21, 'manager', 21, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(22, 'manager', 17, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(23, 'manager', 23, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(24, 'manager', 25, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(25, 'manager', 24, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(26, 'manager', 22, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(27, 'manager', 14, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(28, 'manager', 16, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(29, 'manager', 15, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(30, 'manager', 13, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(31, 'manager', 31, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(32, 'manager', 32, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(33, 'manager', 30, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(34, 'employee', 34, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(35, 'employee', 5, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(36, 'employee', 9, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(37, 'employee', 1, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(38, 'employee', 17, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(39, 'employee', 23, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(40, 'employee', 22, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(41, 'employee', 13, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(42, 'finance', 34, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(43, 'finance', 5, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(44, 'finance', 10, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(45, 'finance', 11, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(46, 'finance', 9, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(47, 'finance', 27, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(48, 'finance', 26, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(49, 'finance', 29, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(50, 'finance', 28, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(51, 'finance', 1, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(52, 'finance', 21, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(53, 'finance', 17, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(54, 'finance', 23, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(55, 'finance', 22, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(56, 'finance', 13, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(57, 'supplier', 34, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(58, 'supplier', 5, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(59, 'supplier', 9, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(60, 'supplier', 1, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(61, 'supplier', 18, '2026-02-24 04:14:17', '2026-02-24 04:14:17'),
(62, 'supplier', 17, '2026-02-24 04:14:17', '2026-02-24 04:14:17');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_number` varchar(255) NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `sale_date` date NOT NULL,
  `total_amount` decimal(15,2) NOT NULL,
  `discount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tax` decimal(15,2) NOT NULL DEFAULT 0.00,
  `grand_total` decimal(15,2) NOT NULL,
  `paid_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `remaining_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_status` enum('pending','partial','paid') NOT NULL DEFAULT 'pending',
  `status` enum('pending','completed','cancelled') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `invoice_number`, `customer_id`, `sale_date`, `total_amount`, `discount`, `tax`, `grand_total`, `paid_amount`, `remaining_amount`, `payment_status`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'SO-20260223155007', 1, '2026-02-23', 126000.00, 1.00, 10000.00, 135999.00, 135999.00, 0.00, 'paid', 'completed', 'k', '2026-02-23 08:50:07', '2026-02-23 08:50:07'),
(2, 'SO-20260224022208', 1, '2026-02-24', 28000.00, 0.00, 0.00, 28000.00, 28000.00, 0.00, 'paid', 'completed', NULL, '2026-02-23 19:22:08', '2026-02-24 03:00:41'),
(3, 'SO-20260224053030', 1, '2026-02-19', 42000.00, 0.00, 0.00, 42000.00, 42000.00, 0.00, 'paid', 'completed', NULL, '2026-02-23 22:30:30', '2026-02-23 22:30:30'),
(4, 'SO-20260224105610', 3, '2026-02-24', 24000.00, 0.00, 0.00, 24000.00, 24000.00, 0.00, 'paid', 'completed', 'a', '2026-02-24 03:56:10', '2026-02-24 03:56:33'),
(5, 'SO-20260224122607', 4, '2026-02-24', 51000.00, 0.00, 0.00, 51000.00, 51000.00, 0.00, 'paid', 'completed', 'a', '2026-02-24 05:26:07', '2026-02-24 05:26:07');

-- --------------------------------------------------------

--
-- Table structure for table `sale_details`
--

CREATE TABLE `sale_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sale_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(15,2) NOT NULL,
  `total_price` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sale_details`
--

INSERT INTO `sale_details` (`id`, `sale_id`, `product_id`, `quantity`, `unit_price`, `total_price`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 9, 14000.00, 126000.00, '2026-02-23 08:50:07', '2026-02-23 08:50:07'),
(2, 2, 1, 2, 14000.00, 28000.00, '2026-02-23 19:22:08', '2026-02-23 19:22:08'),
(3, 3, 1, 3, 14000.00, 42000.00, '2026-02-23 22:30:30', '2026-02-23 22:30:30'),
(4, 4, 4, 2, 12000.00, 24000.00, '2026-02-24 03:56:10', '2026-02-24 03:56:10'),
(5, 5, 5, 3, 17000.00, 51000.00, '2026-02-24 05:26:07', '2026-02-24 05:26:07');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('GsVMlslE1jDtUkyBMcZD2AoVkTR6qWVVjZT5NaRy', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid0JqVjB1VFJZNEZMT2ZVcXdWa1FVWWVpczFpRFpuVjdKUm16QWJSYSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1771936281),
('UDzqmcrOuauqWD1pyGwBJ1pMKjf8abgUV3AzrwXS', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRUxkdE5aR2pzdmhyN2tvRjJwTDlpemdaRFYyMG9DeHo5aE1VZENndSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo5OiJkYXNoYm9hcmQiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTozO30=', 1771931039);

-- --------------------------------------------------------

--
-- Table structure for table `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('in','out') NOT NULL,
  `quantity` int(11) NOT NULL,
  `reference_type` varchar(255) NOT NULL,
  `reference_id` bigint(20) UNSIGNED NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stock_movements`
--

INSERT INTO `stock_movements` (`id`, `product_id`, `type`, `quantity`, `reference_type`, `reference_id`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 'in', 3, 'purchase', 2, 'Purchase #2', '2026-02-23 08:58:44', '2026-02-23 08:58:44'),
(2, 1, 'in', 3, 'purchase', 3, 'Purchase #3', '2026-02-23 19:21:26', '2026-02-23 19:21:26'),
(3, 1, 'in', 3, 'purchase', 3, 'Purchase #3', '2026-02-23 19:21:26', '2026-02-23 19:21:26'),
(4, 4, 'in', 4, 'purchase', 4, 'Purchase #4', '2026-02-24 03:55:14', '2026-02-24 03:55:14'),
(5, 1, 'in', 12, 'purchase', 5, 'Purchase #5', '2026-02-24 05:26:40', '2026-02-24 05:26:40');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `tax_id` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `email`, `phone`, `address`, `contact_person`, `tax_id`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'run', 'run@gmail.com', '01111', 'a', '0292011', '122', 1, '2026-02-23 08:45:22', '2026-02-23 08:45:22'),
(2, 'lll', 'kkk@Jka', '09', '80', 'k', 'ii9mm', 0, '2026-02-23 19:19:53', '2026-02-23 19:20:07'),
(3, 'chii', 'chi@gmail.com', '1231', '1', 'aa', '21', 1, '2026-02-24 03:54:05', '2026-02-24 03:54:10'),
(4, 'supp', 'x@gmail.com', '1', 'a', 'aa', '121111111', 1, '2026-02-24 05:25:24', '2026-02-24 05:25:32');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `salary` decimal(15,2) NOT NULL DEFAULT 0.00,
  `join_date` date DEFAULT NULL,
  `role` enum('superadmin','manager','employee','finance','supplier') NOT NULL DEFAULT 'employee',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `permissions` text DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `employee_id`, `name`, `email`, `phone`, `address`, `birth_date`, `salary`, `join_date`, `role`, `is_active`, `permissions`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'EMP001', 'Super Admin', 'superadmin@usaha.com', '081234567890', 'Jakarta, Indonesia', '1990-01-01', 15000000.00, '2020-01-01', 'superadmin', 1, '[\"*\"]', NULL, '$2y$12$y7SjM2jCBlimvaGddNoPReTobh4U.2oKosKP2kq/XoEgN.w9rFpoG', NULL, '2026-02-23 08:20:25', '2026-02-23 08:20:45'),
(2, 'EMP002', 'Manager Operation', 'manager@usaha.com', '081234567891', 'Jakarta, Indonesia', '1985-05-15', 12000000.00, '2020-02-01', 'manager', 1, '[\"suppliers\",\"inventory-movements\",\"financial-reports\",\"payroll\",\"activity-logs\"]', NULL, '$2y$12$1Sb6KBt5koRKJlnXifFwTexY92s3IAicW6EI6.wSSvi2Sl5hG5iAu', NULL, '2026-02-23 08:20:25', '2026-02-24 04:53:26'),
(3, 'EMP003', 'Finance Manager', 'finance@usaha.com', '081234567892', 'Jakarta, Indonesia', '1988-08-20', 10000000.00, '2020-03-01', 'finance', 1, '[\"purchases\",\"sales\",\"financial-reports\",\"activity-logs\"]', NULL, '$2y$12$gE3cY7deqPmiHm8mZF73nuJvis/XqL8mIQiQHC9zJLJ94NBXDcXcC', NULL, '2026-02-23 08:20:25', '2026-02-24 04:51:11'),
(4, 'EMP004', 'Employee Staff', 'employee@usaha.com', '081234567893', 'Jakarta, Indonesia', '1992-12-10', 5000000.00, '2021-01-15', 'employee', 1, '[\"customers\",\"inventory-movements\",\"sales\",\"activity-logs\"]', NULL, '$2y$12$U/XYzZ1Aia8iHF8mr1ngguV8FOroN7pqfb/wSx0YTc3hoTpDdFyI.', NULL, '2026-02-23 08:20:25', '2026-02-24 04:51:44'),
(5, 'SUP001', 'Supplier1', 'supplier@usaha.com', '081234567894', 'Surabaya, Indonesia', '2026-02-25', 10000.00, '2026-02-24', 'supplier', 1, '[\"products\",\"inventory-movements\",\"activity-logs\"]', NULL, '$2y$12$9mj2qTouEVo91YgYVJ99ruzvcZoxnvf0eVrnDVkNxe8FhLvrlRG4S', NULL, '2026-02-23 08:20:26', '2026-02-24 04:50:50'),
(7, '1211', 'chelsica', 'chelsica@usaha.com', '12121', 'a', '2026-02-14', 9000000.00, '2026-02-11', 'superadmin', 1, '[]', NULL, '$2y$12$/lTWg22KKX.0XcyTYw9z7OiwYdiiSSDd2EXROBCL2V5emxtDB2Pwm', NULL, '2026-02-24 03:57:56', '2026-02-24 03:58:03');

-- --------------------------------------------------------

--
-- Table structure for table `warehouse`
--

CREATE TABLE `warehouse` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL DEFAULT 'Gudang Utama',
  `address` text DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `warehouse`
--

INSERT INTO `warehouse` (`id`, `name`, `address`, `phone`, `created_at`, `updated_at`) VALUES
(1, 'Gudang Utama', 'Jl. Gudang No. 123, Jakarta', '021-12345678', '2026-02-23 08:21:17', '2026-02-23 08:21:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_user_id_created_at_index` (`user_id`,`created_at`),
  ADD KEY `activity_logs_module_created_at_index` (`module`,`created_at`),
  ADD KEY `activity_logs_action_created_at_index` (`action`,`created_at`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_code_unique` (`code`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_email_unique` (`email`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoices_invoice_number_unique` (`invoice_number`),
  ADD KEY `invoices_sale_id_foreign` (`sale_id`),
  ADD KEY `invoices_customer_id_status_index` (`customer_id`,`status`),
  ADD KEY `invoices_due_date_status_index` (`due_date`,`status`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_unique` (`name`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_sku_unique` (`sku`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `purchases_invoice_number_unique` (`invoice_number`),
  ADD KEY `purchases_supplier_id_foreign` (`supplier_id`);

--
-- Indexes for table `purchase_details`
--
ALTER TABLE `purchase_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `purchase_details_purchase_id_foreign` (`purchase_id`),
  ADD KEY `purchase_details_product_id_foreign` (`product_id`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_permissions_role_id_permission_id_unique` (`role_id`,`permission_id`),
  ADD KEY `role_permissions_permission_id_foreign` (`permission_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sales_invoice_number_unique` (`invoice_number`),
  ADD KEY `sales_customer_id_foreign` (`customer_id`);

--
-- Indexes for table `sale_details`
--
ALTER TABLE `sale_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sale_details_sale_id_foreign` (`sale_id`),
  ADD KEY `sale_details_product_id_foreign` (`product_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_movements_product_id_foreign` (`product_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `suppliers_email_unique` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_employee_id_unique` (`employee_id`);

--
-- Indexes for table `warehouse`
--
ALTER TABLE `warehouse`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `purchase_details`
--
ALTER TABLE `purchase_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `role_permissions`
--
ALTER TABLE `role_permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sale_details`
--
ALTER TABLE `sale_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `warehouse`
--
ALTER TABLE `warehouse`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoices_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchases`
--
ALTER TABLE `purchases`
  ADD CONSTRAINT `purchases_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchase_details`
--
ALTER TABLE `purchase_details`
  ADD CONSTRAINT `purchase_details_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `purchase_details_purchase_id_foreign` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sale_details`
--
ALTER TABLE `sale_details`
  ADD CONSTRAINT `sale_details_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sale_details_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `stock_movements_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
