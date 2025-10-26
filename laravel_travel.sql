-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 24, 2025 at 06:33 AM
-- Server version: 10.11.14-MariaDB-cll-lve
-- PHP Version: 8.4.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `atlr8515_laravel_travel`
--

-- --------------------------------------------------------

--
-- Table structure for table `abouts`
--

CREATE TABLE `abouts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `abouts`
--

INSERT INTO `abouts` (`id`, `title`, `description`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Ini adalah halaman about edit', 'hallo saya adalah halaman about us', 'about_images/QDtYNoD7oJstl7Zs3YbuvFNbMyHQITexJMzPUReC.jpg', '2024-11-29 18:19:29', '2024-11-29 18:20:59'),
(1, 'Ini adalah halaman about edit', 'hallo saya adalah halaman about us', 'about_images/QDtYNoD7oJstl7Zs3YbuvFNbMyHQITexJMzPUReC.jpg', '2024-11-29 18:19:29', '2024-11-29 18:20:59');

-- --------------------------------------------------------

--
-- Table structure for table `about_sections`
--

CREATE TABLE `about_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `main_title` varchar(255) NOT NULL,
  `main_description` text NOT NULL,
  `main_image` varchar(255) DEFAULT NULL,
  `sections` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`sections`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `about_sections`
--

INSERT INTO `about_sections` (`id`, `main_title`, `main_description`, `main_image`, `sections`, `created_at`, `updated_at`) VALUES
(1, 'Judul about Section', 'Hallo saya deskripsi', 'about_images/JOXMfXnxYc9fbfD9XuZX24tfft3wADaLyhBndlBE.jpg', '\"[{\\\"title\\\":\\\"test Section 1\\\",\\\"description\\\":\\\"test Section 1\\\"},{\\\"title\\\":\\\"test Section 2\\\",\\\"description\\\":\\\"test Section 2\\\"},{\\\"title\\\":\\\"test Section 3\\\",\\\"description\\\":\\\"test Section 3\\\"},{\\\"title\\\":\\\"test Section 4\\\",\\\"description\\\":\\\"test Section 4\\\"}]\"', '2024-11-29 19:16:05', '2024-11-29 19:16:05'),
(1, 'Judul about Section', 'Hallo saya deskripsi', 'about_images/JOXMfXnxYc9fbfD9XuZX24tfft3wADaLyhBndlBE.jpg', '\"[{\\\"title\\\":\\\"test Section 1\\\",\\\"description\\\":\\\"test Section 1\\\"},{\\\"title\\\":\\\"test Section 2\\\",\\\"description\\\":\\\"test Section 2\\\"},{\\\"title\\\":\\\"test Section 3\\\",\\\"description\\\":\\\"test Section 3\\\"},{\\\"title\\\":\\\"test Section 4\\\",\\\"description\\\":\\\"test Section 4\\\"}]\"', '2024-11-29 19:16:05', '2024-11-29 19:16:05');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `image_cover` varchar(255) DEFAULT NULL,
  `content` text NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `author` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `image_cover`, `content`, `slug`, `category_id`, `author`, `created_at`, `updated_at`) VALUES
(1, 'Ini adalah blog saya', 'images/blogs/R5zjNEwdqWPuuai3E6Jl6khGbio9oHNHfGz7VOUK.png', '<p>Ini adalah content teks dan image blogs</p>\r\n<p><img src=\"http://127.0.0.1:8000/storage/images/blogs/1732930863.png\" alt=\"\" width=\"688\" height=\"408\"></p>', 'ini-adalah-blog-saya', 1, 'Admin User', '2024-11-29 18:40:25', '2024-12-11 23:28:21'),
(1, 'Ini adalah blog saya', 'images/blogs/R5zjNEwdqWPuuai3E6Jl6khGbio9oHNHfGz7VOUK.png', '<p>Ini adalah content teks dan image blogs</p>\r\n<p><img src=\"http://127.0.0.1:8000/storage/images/blogs/1732930863.png\" alt=\"\" width=\"688\" height=\"408\"></p>', 'ini-adalah-blog-saya', 1, 'Admin User', '2024-11-29 18:40:25', '2024-12-11 23:28:21');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `car_id` bigint(20) UNSIGNED NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(15) NOT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `pickup_location` text NOT NULL,
  `destination_location` text NOT NULL,
  `pickup_date` date NOT NULL,
  `pickup_time` time NOT NULL,
  `duration_hours` int(11) NOT NULL,
  `notes` text DEFAULT NULL,
  `payment_method` enum('cash','transfer','qris','ewallet') NOT NULL DEFAULT 'cash',
  `total_price` int(11) NOT NULL DEFAULT 0,
  `status` enum('pending','confirmed','in_progress','completed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:2:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:14:\"view dashboard\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:14:\"view all menus\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}}s:5:\"roles\";a:2:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:5:\"admin\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:4:\"user\";s:1:\"c\";s:3:\"web\";}}}', 1757296591);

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
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `brand` varchar(255) NOT NULL,
  `model` varchar(255) NOT NULL,
  `type` enum('sedan','suv','mpv','luxury') NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Tersedia',
  `rating` decimal(2,1) NOT NULL DEFAULT 5.0,
  `seats` int(11) NOT NULL,
  `price_per_hour` int(11) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `fuel_type` enum('petrol','diesel','hybrid','electric') NOT NULL DEFAULT 'petrol',
  `transmission` enum('manual','automatic','cvt') NOT NULL DEFAULT 'automatic',
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `whatsapp_number` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`id`, `brand`, `model`, `type`, `status`, `rating`, `seats`, `price_per_hour`, `slug`, `image`, `description`, `year`, `fuel_type`, `transmission`, `features`, `is_available`, `whatsapp_number`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Toyota', 'Camry', 'sedan', 'Tersedia', 4.8, 5, 150000, 'toyota-camry', NULL, 'Toyota Camry merupakan sedan premium dengan kenyamanan tinggi dan performa yang handal. Cocok untuk perjalanan bisnis dan keluarga.', 2022, 'petrol', 'automatic', '[\"AC\",\"Power Steering\",\"Electric Windows\",\"Central Lock\",\"Audio System\",\"Airbags\",\"ABS\"]', 1, '6281234567890', '2025-09-08 16:08:51', '2025-09-08 16:08:51', NULL),
(2, 'Honda', 'CR-V', 'suv', 'Tersedia', 4.7, 7, 200000, 'honda-crv', 'public/front/assets/media/cars/tesla2.png', 'Honda CR-V adalah SUV keluarga yang nyaman dengan ruang kabin luas dan fitur keselamatan terdepan.', 2023, 'petrol', 'cvt', '[\"AC\",\"Power Steering\",\"Electric Windows\",\"Central Lock\",\"Audio System\",\"Reverse Camera\",\"Airbags\",\"ABS\",\"Cruise Control\"]', 1, '6281234567890', '2025-09-08 16:08:51', '2025-09-08 16:08:51', NULL),
(3, 'Toyota', 'Alphard', 'mpv', 'Tersedia', 4.9, 8, 350000, 'toyota-alphard', NULL, 'Toyota Alphard adalah MPV premium dengan interior mewah dan kenyamanan kelas atas. Ideal untuk perjalanan VIP.', 2023, 'petrol', 'automatic', '[\"AC\",\"Power Steering\",\"Electric Windows\",\"Central Lock\",\"Premium Audio System\",\"Leather Seats\",\"Sunroof\",\"Reverse Camera\",\"Airbags\",\"ABS\",\"GPS Navigation\"]', 1, '6281234567890', '2025-09-08 16:08:51', '2025-09-08 16:08:51', NULL),
(4, 'Mercedes', 'E-Class', 'luxury', 'Tersedia', 4.9, 5, 500000, 'mercedes-e-class', NULL, 'Mercedes E-Class menawarkan kemewahan dan performa premium dengan teknologi terdepan dan kenyamanan maksimal.', 2023, 'petrol', 'automatic', '[\"AC\",\"Power Steering\",\"Electric Windows\",\"Central Lock\",\"Premium Audio System\",\"Leather Seats\",\"Heated Seats\",\"Sunroof\",\"Reverse Camera\",\"Airbags\",\"ABS\",\"GPS Navigation\",\"Cruise Control\",\"Keyless Entry\"]', 1, '6281234567890', '2025-09-08 16:08:51', '2025-09-08 16:08:51', NULL),
(5, 'BMW', 'X5', 'luxury', 'Tersedia', 4.8, 7, 450000, 'bmw-x5', NULL, 'BMW X5 adalah SUV luxury dengan performa tinggi dan teknologi canggih. Memberikan pengalaman berkendara yang luar biasa.', 2022, 'petrol', 'automatic', '[\"AC\",\"Power Steering\",\"Electric Windows\",\"Central Lock\",\"Premium Audio System\",\"Leather Seats\",\"Heated Seats\",\"Sunroof\",\"Reverse Camera\",\"Airbags\",\"ABS\",\"GPS Navigation\",\"Cruise Control\",\"Parking Sensors\"]', 1, '6281234567890', '2025-09-08 16:08:51', '2025-09-08 16:08:51', NULL),
(6, 'Mitsubishi', 'Xpander', 'mpv', 'Tersedia', 4.6, 7, 120000, 'mitsubishi-xpander', NULL, 'Mitsubishi Xpander adalah MPV kompak yang cocok untuk keluarga dengan desain modern dan efisiensi bahan bakar yang baik.', 2022, 'petrol', 'manual', '[\"AC\",\"Power Steering\",\"Electric Windows\",\"Central Lock\",\"Audio System\",\"USB Port\",\"Airbags\",\"ABS\"]', 1, '6281234567890', '2025-09-08 16:08:51', '2025-09-08 16:08:51', NULL),
(7, 'Toyota', 'Camry', 'sedan', 'Tersedia', 4.8, 4, 130000, 'toyota-camry-1', NULL, 'Laborum dolores neque ut occaecati amet eaque ad. Asperiores rerum eaque laborum beatae.', 2023, 'diesel', 'automatic', '[\"USB Port\",\"Audio System\",\"Power Steering\",\"Electric Windows\",\"Cruise Control\",\"GPS Navigation\",\"Reverse Camera\"]', 1, '6281234567890', '2025-09-08 16:08:54', '2025-09-08 16:08:54', NULL),
(8, 'Daihatsu', 'Sigra', 'mpv', 'Tersedia', 4.7, 6, 197000, 'daihatsu-sigra', NULL, 'Aut amet veritatis ad aut modi qui. Accusantium ullam dolores est at autem quos.', 2024, 'diesel', 'cvt', '[\"Electric Windows\",\"Leather Seats\",\"Audio System\",\"Keyless Entry\"]', 1, '6281234567890', '2025-09-08 16:08:54', '2025-09-08 16:08:54', NULL),
(9, 'Nissan', 'Sentra', 'sedan', 'Tersedia', 4.4, 4, 194000, 'nissan-sentra', NULL, 'Voluptatem quia ea debitis amet quasi maiores. Repellat et voluptates explicabo ut.', 2020, 'diesel', 'automatic', '[\"GPS Navigation\",\"ABS\",\"Parking Sensors\",\"Electric Windows\"]', 1, '6281234567890', '2025-09-08 16:08:54', '2025-09-08 16:08:54', NULL),
(10, 'Toyota', 'Vios', 'mpv', 'Tersedia', 4.5, 8, 192000, 'toyota-vios', NULL, 'Non quo est nihil voluptatum nisi optio dolor. Odit rerum quo amet eos minus. Maxime iure autem enim.', 2019, 'hybrid', 'manual', '[\"Audio System\",\"Sunroof\",\"Reverse Camera\",\"Heated Seats\"]', 1, '6281234567890', '2025-09-08 16:08:54', '2025-09-08 16:08:54', NULL),
(11, 'Honda', 'City', 'mpv', 'Tersedia', 4.4, 8, 147000, 'honda-city', NULL, 'Sed veritatis quis alias dolorem quo qui maiores. Non et autem molestias ipsa et est. Et ipsa architecto neque dolorem esse ullam aut.', 2024, 'diesel', 'manual', '[\"Electric Windows\",\"Keyless Entry\",\"ABS\",\"GPS Navigation\"]', 1, '6281234567890', '2025-09-08 16:08:54', '2025-09-08 16:08:54', NULL),
(12, 'Mazda', 'Mazda3', 'sedan', 'Tersedia', 4.4, 4, 184000, 'mazda-mazda3', NULL, 'Maxime nihil dolorum et error sit. Illum at in et rerum qui.', 2022, 'hybrid', 'automatic', '[\"Power Steering\",\"Leather Seats\",\"Keyless Entry\",\"Cruise Control\",\"USB Port\",\"Sunroof\",\"GPS Navigation\",\"Airbags\"]', 1, '6281234567890', '2025-09-08 16:08:54', '2025-09-08 16:08:54', NULL),
(13, 'Honda', 'HR-V', 'suv', 'Tersedia', 4.1, 5, 270000, 'honda-hr-v', NULL, 'Sunt similique ut eius et et. Soluta aut odio est ipsa voluptates voluptas.', 2022, 'diesel', 'cvt', '[\"Reverse Camera\",\"Sunroof\",\"Bluetooth\",\"Audio System\",\"Keyless Entry\",\"Electric Windows\",\"Leather Seats\",\"Heated Seats\"]', 1, '6281234567890', '2025-09-08 16:08:54', '2025-09-08 16:08:54', NULL),
(14, 'Honda', 'CR-V', 'suv', 'Tersedia', 4.5, 5, 288000, 'honda-cr-v', NULL, 'Odit aut fugit sit facilis repellendus exercitationem. Provident explicabo corporis dolore nulla deserunt quaerat.', 2024, 'hybrid', 'cvt', '[\"Reverse Camera\",\"Electric Windows\",\"AC\",\"ABS\",\"Cruise Control\",\"Central Lock\",\"Push Start Button\"]', 1, '6281234567890', '2025-09-08 16:08:54', '2025-09-08 16:08:54', NULL),
(15, 'Mitsubishi', 'Outlander', 'mpv', 'Tersedia', 4.4, 7, 180000, 'mitsubishi-outlander', NULL, 'Labore architecto illo tempora id unde qui aspernatur. Quaerat sed nostrum distinctio ducimus sequi qui. Consequatur eveniet cumque eius.', 2021, 'petrol', 'manual', '[\"Power Steering\",\"AC\",\"Keyless Entry\",\"Airbags\",\"Reverse Camera\",\"Push Start Button\",\"GPS Navigation\",\"Bluetooth\"]', 1, '6281234567890', '2025-09-08 16:08:54', '2025-09-08 16:08:54', NULL),
(16, 'Toyota', 'Innova', 'suv', 'Tersedia', 4.4, 7, 236000, 'toyota-innova', NULL, 'Aut mollitia reprehenderit id. Placeat culpa qui doloremque porro vel ipsum veniam.', 2023, 'petrol', 'manual', '[\"Central Lock\",\"Push Start Button\",\"Audio System\",\"Sunroof\",\"ABS\"]', 1, '6281234567890', '2025-09-08 16:08:54', '2025-09-08 16:08:54', NULL),
(17, 'Mitsubishi', 'Xpander', 'luxury', 'Tersedia', 4.5, 7, 530000, 'mitsubishi-xpander-1', NULL, 'Nihil quibusdam suscipit molestiae et cumque laudantium. Nulla delectus quisquam consectetur.', 2019, 'petrol', 'automatic', '[\"GPS Navigation\",\"Leather Seats\",\"USB Port\",\"Reverse Camera\",\"Electric Windows\"]', 1, '6281234567890', '2025-09-08 16:08:54', '2025-09-08 16:08:54', NULL),
(18, 'Suzuki', 'Baleno', 'luxury', 'Tersedia', 4.1, 8, 451000, 'suzuki-baleno', NULL, 'Ducimus repellendus atque sequi ipsam commodi. Quo consequuntur et quos ipsum numquam quaerat.', 2018, 'diesel', 'cvt', '[\"Leather Seats\",\"AC\",\"Heated Seats\",\"Cruise Control\",\"Parking Sensors\"]', 1, '6281234567890', '2025-09-08 16:08:54', '2025-09-08 16:08:54', NULL),
(19, 'BMW', '7 Series', 'luxury', 'Tersedia', 4.4, 5, 374000, 'bmw-7-series', NULL, 'In necessitatibus blanditiis non distinctio incidunt iste dolor voluptatem. Eaque blanditiis voluptas eum. Iste in eum suscipit rerum iure cupiditate.', 2019, 'diesel', 'cvt', '[\"Reverse Camera\",\"USB Port\",\"Leather Seats\",\"Power Steering\",\"Sunroof\",\"Airbags\"]', 1, '6281234567890', '2025-09-08 16:08:54', '2025-09-08 16:08:54', NULL),
(20, 'Honda', 'Freed', 'suv', 'Tidak Tersedia', 4.3, 7, 231000, 'honda-freed', NULL, 'Et quia quidem cupiditate sed. Tempore aperiam dolor consequatur sequi aut.', 2021, 'diesel', 'automatic', '[\"Electric Windows\",\"Keyless Entry\",\"GPS Navigation\",\"Airbags\",\"Heated Seats\",\"USB Port\"]', 0, '6281234567890', '2025-09-08 16:08:54', '2025-09-08 16:08:54', NULL),
(21, 'Suzuki', 'Vitara', 'mpv', 'Tidak Tersedia', 4.8, 7, 227000, 'suzuki-vitara', NULL, 'Et aut sit accusantium eveniet tenetur. Architecto ipsum velit voluptas qui.', 2019, 'diesel', 'automatic', '[\"Airbags\",\"Audio System\",\"USB Port\",\"Reverse Camera\"]', 0, '6281234567890', '2025-09-08 16:08:54', '2025-09-08 16:08:54', NULL),
(22, 'Audi', 'Q7', 'luxury', 'Tidak Tersedia', 4.7, 5, 560000, 'audi-q7', NULL, 'Dolor dolores dolores est commodi explicabo tempore accusamus. Beatae qui sunt recusandae reiciendis aut quis vero non.', 2020, 'diesel', 'manual', '[\"Airbags\",\"Sunroof\",\"Keyless Entry\",\"GPS Navigation\"]', 0, '6281234567890', '2025-09-08 16:08:54', '2025-09-08 16:08:54', NULL),
(23, 'Daihatsu', 'Xenia', 'mpv', 'Tidak Tersedia', 4.8, 7, 194000, 'daihatsu-xenia', NULL, 'Cum dolorem asperiores tempore fugit omnis. Molestiae nostrum quia quia eligendi ipsam dolor.', 2022, 'diesel', 'manual', '[\"Power Steering\",\"Heated Seats\",\"Parking Sensors\",\"Bluetooth\",\"GPS Navigation\",\"Cruise Control\",\"Leather Seats\",\"Reverse Camera\"]', 0, '6281234567890', '2025-09-08 16:08:54', '2025-09-08 16:08:54', NULL),
(24, 'Honda', 'HR-V', 'suv', 'Tidak Tersedia', 4.3, 7, 228000, 'honda-hr-v-1', NULL, 'Consectetur unde dolorem quibusdam ducimus harum molestias. Vel eum magnam nulla in animi dicta incidunt.', 2019, 'hybrid', 'manual', '[\"Audio System\",\"Heated Seats\",\"GPS Navigation\",\"Keyless Entry\",\"Power Steering\"]', 0, '6281234567890', '2025-09-08 16:08:54', '2025-09-08 16:08:54', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `car_requests`
--

CREATE TABLE `car_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `car_id` bigint(20) UNSIGNED NOT NULL,
  `car_price` varchar(255) DEFAULT NULL,
  `province` varchar(255) NOT NULL,
  `regency` varchar(255) NOT NULL,
  `district` varchar(255) NOT NULL,
  `village` varchar(255) NOT NULL,
  `pickup_location` varchar(255) NOT NULL,
  `pickup_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `car_requests`
--

INSERT INTO `car_requests` (`id`, `name`, `phone`, `email`, `car_id`, `car_price`, `province`, `regency`, `district`, `village`, `pickup_location`, `pickup_date`, `created_at`, `updated_at`) VALUES
(3, 'kurnia andi', '081515815176', 'kurniaandi18@gmail.com', 1, '500000', 'DI YOGYAKARTA', 'KABUPATEN KULON PROGO', 'KALIBAWANG', 'BANJARARUM', 'demak', '2024-12-01', '2024-12-14 06:06:27', '2024-12-14 06:06:27'),
(3, 'kurnia andi', '081515815176', 'kurniaandi18@gmail.com', 1, '500000', 'DI YOGYAKARTA', 'KABUPATEN KULON PROGO', 'KALIBAWANG', 'BANJARARUM', 'demak', '2024-12-01', '2024-12-14 06:06:27', '2024-12-14 06:06:27');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image_logo` varchar(255) DEFAULT NULL,
  `image_cover` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `image_logo`, `image_cover`, `created_at`, `updated_at`) VALUES
(1, 'Toyota', 'toyota', 'images/categories/MgbRfz2xtsWW51bw5RvFSe17KMBz0mI7xNLvdfNU.png', 'images/categories/PBmImHQ9GKgX9vvrWvn5dhCXXUCgtcf6C0RJL2VQ.png', '2024-11-28 23:44:05', '2024-11-28 23:44:05'),
(2, 'Marcedez', 'marcedez', 'images/categories/QbnHZFKgun0aLeGpEBZY9SnpLr145H8Afy7kTZc8.png', 'images/categories/1BpKwEe6dkaXg8MPg0MHyosArdublWg6IcJBRMYg.png', '2024-11-28 23:44:33', '2024-11-28 23:44:33'),
(1, 'Toyota', 'toyota', 'images/categories/MgbRfz2xtsWW51bw5RvFSe17KMBz0mI7xNLvdfNU.png', 'images/categories/PBmImHQ9GKgX9vvrWvn5dhCXXUCgtcf6C0RJL2VQ.png', '2024-11-28 23:44:05', '2024-11-28 23:44:05'),
(2, 'Marcedez', 'marcedez', 'images/categories/QbnHZFKgun0aLeGpEBZY9SnpLr145H8Afy7kTZc8.png', 'images/categories/1BpKwEe6dkaXg8MPg0MHyosArdublWg6IcJBRMYg.png', '2024-11-28 23:44:33', '2024-11-28 23:44:33');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `topic` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `username`, `topic`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'Need something else', 'Hallo saya test contact support', '2024-12-11 23:38:12', '2024-12-11 23:38:12'),
(1, 'Admin User', 'Need something else', 'Hallo saya test contact support', '2024-12-11 23:38:12', '2024-12-11 23:38:12');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question` text NOT NULL,
  `answer` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `created_at`, `updated_at`) VALUES
(1, 'Apa saja jenis mobil yang tersedia untuk disewa?', 'Terdapata banyak mobil dari berbagai brand ternama', '2024-11-29 19:52:55', '2024-11-29 19:52:55'),
(1, 'Apa saja jenis mobil yang tersedia untuk disewa?', 'Terdapata banyak mobil dari berbagai brand ternama', '2024-11-29 19:52:55', '2024-11-29 19:52:55');

-- --------------------------------------------------------

--
-- Table structure for table `features`
--

CREATE TABLE `features` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `features`
--

INSERT INTO `features` (`id`, `title`, `description`, `created_at`, `updated_at`) VALUES
(1, 'New Feature', 'Ini adalah deskripsi fitur', '2024-11-29 20:15:21', '2024-11-29 20:15:21'),
(2, 'New Feature 2', 'New Feature 2', '2024-11-30 20:33:26', '2024-11-30 20:33:26'),
(3, 'New Feature 3', 'New Feature 3', '2024-11-30 20:33:35', '2024-11-30 20:33:35'),
(1, 'New Feature', 'Ini adalah deskripsi fitur', '2024-11-29 20:15:21', '2024-11-29 20:15:21'),
(2, 'New Feature 2', 'New Feature 2', '2024-11-30 20:33:26', '2024-11-30 20:33:26'),
(3, 'New Feature 3', 'New Feature 3', '2024-11-30 20:33:35', '2024-11-30 20:33:35');

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `car_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `galleries`
--

INSERT INTO `galleries` (`id`, `image`, `car_id`, `created_at`, `updated_at`) VALUES
(1, 'uploads/gallery/oVrZNeOCLnSwGrKrUnEkKnc5nfrMXOlOqfGgurHY.png', 1, '2024-11-28 23:56:45', '2024-11-28 23:56:45'),
(2, 'uploads/gallery/auqfaY3PNXd9ztbsnS1E5dZrkOPgQKIbqxB2WJy9.png', 1, '2024-11-28 23:56:47', '2024-11-28 23:56:47'),
(3, 'uploads/gallery/HkC6akSdZVHhLJb9n8fZoHnb3O7zDHvBzSQW5HOi.png', 1, '2024-11-28 23:56:50', '2024-11-28 23:56:50'),
(4, 'uploads/gallery/F7si0RXOesjiHsfU17v8jYJkCu2k7OnHNYftra9U.png', 1, '2024-11-28 23:56:54', '2024-11-28 23:56:54'),
(1, 'uploads/gallery/oVrZNeOCLnSwGrKrUnEkKnc5nfrMXOlOqfGgurHY.png', 1, '2024-11-28 23:56:45', '2024-11-28 23:56:45'),
(2, 'uploads/gallery/auqfaY3PNXd9ztbsnS1E5dZrkOPgQKIbqxB2WJy9.png', 1, '2024-11-28 23:56:47', '2024-11-28 23:56:47'),
(3, 'uploads/gallery/HkC6akSdZVHhLJb9n8fZoHnb3O7zDHvBzSQW5HOi.png', 1, '2024-11-28 23:56:50', '2024-11-28 23:56:50'),
(4, 'uploads/gallery/F7si0RXOesjiHsfU17v8jYJkCu2k7OnHNYftra9U.png', 1, '2024-11-28 23:56:54', '2024-11-28 23:56:54');

-- --------------------------------------------------------

--
-- Table structure for table `heroes`
--

CREATE TABLE `heroes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `background_image` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(4, '2024_10_24_114725_create_permission_tables', 1),
(5, '2024_12_11_141739_create_settings_table', 2),
(6, '2024_12_01_023038_create_payments_table', 3),
(7, '2025_09_08_095309_add_status_to_cars_table', 4),
(9, '2025_09_08_224433_create_cars_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(2, 'App\\Models\\User', 3),
(2, 'App\\Models\\User', 4);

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
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `booking_id` bigint(20) UNSIGNED NOT NULL,
  `snap_token` varchar(255) DEFAULT NULL,
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'view dashboard', 'web', '2025-09-01 00:41:20', '2025-09-01 00:41:20'),
(2, 'view all menus', 'web', '2025-09-01 00:41:20', '2025-09-01 00:41:20');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 4, 'Akun Uji', '6a9a23453813e0e880b1622752752a3b1c1f3ff6d95ddaa044a4986d22452797', '[\"*\"]', '2024-12-12 05:06:28', NULL, '2024-12-12 04:59:23', '2024-12-12 05:06:28'),
(2, 'App\\Models\\User', 4, 'Akun Uji', '61ae2151195e85dff3c84340c3fb308accade460cb64bee8a6cf05e3837c092e', '[\"*\"]', '2024-12-12 08:47:08', NULL, '2024-12-12 05:18:06', '2024-12-12 08:47:08'),
(1, 'App\\Models\\User', 4, 'Akun Uji', '6a9a23453813e0e880b1622752752a3b1c1f3ff6d95ddaa044a4986d22452797', '[\"*\"]', '2024-12-12 05:06:28', NULL, '2024-12-12 04:59:23', '2024-12-12 05:06:28'),
(2, 'App\\Models\\User', 4, 'Akun Uji', '61ae2151195e85dff3c84340c3fb308accade460cb64bee8a6cf05e3837c092e', '[\"*\"]', '2024-12-12 08:47:08', NULL, '2024-12-12 05:18:06', '2024-12-12 08:47:08');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `car_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `rating` decimal(2,1) NOT NULL,
  `review_date` date NOT NULL,
  `review_text` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'web', '2025-09-01 00:41:20', '2025-09-01 00:41:20'),
(2, 'user', 'web', '2025-09-01 00:41:20', '2025-09-01 00:41:20');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(1, 2),
(2, 1);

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
('17FYw5lASrMJbGSpPSoiJMqMSWGClkGJb0NhKJHA', NULL, '104.164.126.250', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNFIzcllPaG00NHBpZXgySUdaMzNySGhaOEdYN0VkUTZxdHBDVmZaQyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758663538),
('1XsvXKiu5ZOVZwoS4vTdvQA4JESXo1Agfddb0Di8', NULL, '34.23.12.247', 'Mozilla/5.0 (compatible; CMS-Checker/1.0; +https://example.com)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibmxYcEpDYkRLQ29DMUU0cFlvTE9mRkxCbjVoSDBYUGJDN0tUSVNsNSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758632902),
('2rMzuFe6TB4gtf2P8p9ODQr17nJ7qrLtr99DHUUE', NULL, '2001:4451:521:3100:b4e1:8a37:63a2:c6d6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/109.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYm12S0poQUVuMEg3ZDRtcTNGNHFLM3Brcm1CemhJTE9qM1lyYXRoQiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758637675),
('4WFUhEliM5t62WOkgPxkPWgcNGuQuIpKGpnvQVWq', NULL, '35.204.30.120', 'Mozilla/5.0 (compatible; CMS-Checker/1.0; +https://example.com)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSndDN0dreEI4RjRYVzB3MFNHcUVKOTZXY3ZOd090WjhSVUtTV2FPdCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzY6Imh0dHA6Ly9tYWlsLmF0bGFzdHJhbnNwb3J0bG9tYm9rLmNvbSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1758631873),
('8hZBn59nd6uOaX5GzKEbYy7SNl7vMIVmJRQpzaKR', NULL, '54.80.203.118', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/138.0.7204.23 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicHFvaUJLazBBNlFVdnhCVllLcGtUcVl0eUVuM1ZhVmhLUHhqRlE3MSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758656320),
('A2TGJzymGzeM3apIGwNDfX1ckSGCiQX9SVMYt9ga', NULL, '195.211.77.140', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/108.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiMFFrd0xkZTRKTWJmRFdFUnpFd2tFcHRVeUc5UXduUndJdXRuYnNIdyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758655555),
('A5j36Td8qqPqzvggtcDn9dkD62Ut6JtaRxrEgclV', NULL, '104.252.191.70', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTk5ncEhsUDZHWVdpdVZqZmFCcWhVYlhpUVhFZHl3eFZWUkxMWUNzbiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758659579),
('AcMdM5PCe7fhojo31mI9eEnOc23LaTHNZJKEvj70', NULL, '34.141.254.56', 'Scrapy/2.12.0 (+https://scrapy.org)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOXY2aUVqaFZnaFRVQ2ZEUjJPSjBUdWYzcUVrbXlmeXJ5UjhtQ21UbyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758637195),
('aNl3jWm6Y9TutHQ7Li1qNLP8BiYZLMbpBdjVJHH5', NULL, '34.219.70.246', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/70.0.3538.102 Safari/537.36 Edge/18.19582', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZXYyN2o1ckxpR1JWV3Nua2c5emMzZlFxWXdUN2FlOEZadjNONlllbSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzY6Imh0dHBzOi8vd3d3LmF0bGFzdHJhbnNwb3J0bG9tYm9rLmNvbSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1758632544),
('b3mi6GFltg6GP7BjIXTJcUK0xsvOXyiOyBuXn5DV', NULL, '103.4.251.173', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQmZXcWFZOHMwS3FyV0xsaXZOdkgzMGZLcGt4Z0dVanpZaUU3MXdyViI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vbWFpbC5hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758659453),
('BJalpfIZxXkv9RM0vD0uuEXWUUv1Mm4RTdsH4IoY', NULL, '23.27.145.6', 'Mozilla/5.0 (X11; Linux i686; rv:109.0) Gecko/20100101 Firefox/120.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZ25pREJjUHB3d0JHcENENnRoSDBaU2RDQ1ZkUHVlUGVWVXdmak5EVyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758636047),
('Bov0a2lAAStGmQZzfeXn5WU63Bh1O21EkBlWfFpO', NULL, '35.87.154.16', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/113.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQmF6RlBWNkhmZ0hpdEtTTVptQWVLU01LNjlVZng0dk9BY0pEQW41bCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758631415),
('CEWt45ygAgemeAuknT3x1c4HEBqkg5bSxX6SfdPO', NULL, '103.115.186.24', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieU1vU29LVW9mZkdQRHBFNU53Y1JZaExtMXV6a2kxUTBxRnhxNXVneCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758625411),
('CoYbf0UbSWs1cS9l0EL2ZreolPN8vCuY4GqsKgfc', NULL, '103.4.250.31', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ25jSXdoalZVR2g3TWNVNzI1TkQ1MEpjdlVMeFJZcW5IbnM3UjJqTSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vbWFpbC5hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758663496),
('CqXMMHuNzY0BQhNuM0PZt28qrgqOiGFgaBtmbF9U', NULL, '2001:4451:521:3100:b4e1:8a37:63a2:c6d6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/109.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZlBQOGh1YnZFb0VTT0xNVWt3VEw2aE5FT2hyVEQ3UnJ0V002eW41eiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758654195),
('dUgvY4k9Bkke4aDwS5uLrfZMcNH6LIu1GSBOx4o9', NULL, '36.69.251.250', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidHdEeUFicDhWVWlXeW95ZEtIRUtUWlhYd3lqSE1ZVkFmcDdZZFh4ZSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758669701),
('DylEjWjgrRJ8C4oAx1WifvuTmbRoRbmSqlpQwfpZ', NULL, '195.211.77.142', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/108.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaW5qb1ZMeUVtV2NORWRHb0lOSjBFdkF0QjJjY3pxQVo5bENMMjNZUyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758655566),
('Ed9TK9ARGfJDhBzcAfXkrFR2RnmCI0vi1BeGmTJ0', NULL, '34.90.72.216', 'Scrapy/2.12.0 (+https://scrapy.org)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiS0Y1VkFLV3hyUTc1blNXRFIzbVBnMEdZekhKa0szbXFub0RYUzRwSSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzY6Imh0dHBzOi8vd3d3LmF0bGFzdHJhbnNwb3J0bG9tYm9rLmNvbSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1758637196),
('EDSqh3BlqksSxxVtFLeNVXf0I6g3FD5zL699YHek', NULL, '18.208.110.235', 'okhttp/4.9.2', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidUcyR3BEbng2UWVhWHA1Sm4yeHZzMnFPaEN4YUpZWFN1eVVSdHlyZyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758641893),
('EvlA358h2x9NWP96Olm15Sdx2CvINRCc9jsTZT6s', NULL, '54.247.57.72', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUlhPaktrYzFaaTkyeVN4czM4TWIxOFBCcnRSQVE2SkV2M202d2tZMyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758628313),
('ewUnns0HWDd2Moqg5m5Z5McGRQfSbnnR8WniYACp', NULL, '36.69.251.250', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaE93RFNYOTNZSWdnMnZ4ZWlDTTBjdzdTT1MxSGNIOXdXemZ4UHpWUCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzY6Imh0dHBzOi8vd3d3LmF0bGFzdHJhbnNwb3J0bG9tYm9rLmNvbSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1758638962),
('f3EQ45AIgo6bMECEhWbfh74GRa6JR6JQdRDgyCmY', NULL, '35.162.17.251', 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_4 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/15.4 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMXdGdlRqME1ZMDgxakZ3SDJ4S0UyYTFkcVRJWlJxR3FURUdGaThuTCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758632510),
('FH4jSy0lkJQkQ2JKdWRWWNa4gGCO7kQ41MAMQ2us', NULL, '34.219.70.246', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/70.0.3538.102 Safari/537.36 Edge/18.19582', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMDZRQWw5NklpVlNBNmo2blVjU2RRM0pQeHdiUEZ2OHBrbTZPdEI5VCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly93d3cuYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758632544),
('fJ4R2yqtp2H9pLXbBPitaV3zbxA95zwF2qy5WwYG', NULL, '54.80.203.118', 'okhttp/4.9.2', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWFRMblYwczJHNjBnUzJuNGRJMUVXZlpkZmFJTXhQUTZVU2xOeDZObCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758656265),
('gdVqLrpsa3E8BV5QOvQ3LgJVtgSRZssB1oAhrP1F', NULL, '104.196.112.130', 'Mozilla/5.0 (compatible; CMS-Checker/1.0; +https://example.com)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSFVIOVZCSWYwd1lRUnNWZERRMElYRlJUbmNQM2IxTDMxMThyZWV1TCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly93d3cuYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758633350),
('GJ76gA9Qvk9y4RIQm7IfUQrxb7oQl8XxHhh98SGn', NULL, '103.115.186.176', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZmFyVGJDSlBQeU9GcEhwYUV3ZVllbTUyZFNQWllxZGhtZVBYTjIyTSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758626665),
('gkTsx9WH5LHNX6YCTs9K795KDaSGtaRBJw2oC3fJ', NULL, '107.172.195.199', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZ2RWNTRiOWFydERyWDRvSk9GQkxPclJCb05YUHN1dmYwN2lCWmVreiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758663559),
('hWJyb16iWk0nu8Xt9nAqFqHsgPXznF9TTNOQ6ZoO', NULL, '3.237.20.248', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/138.0.7204.23 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiT0xid2VzcUFpdnVBbjFlTXBaMXhyMmxKbEE5QTUxZjRaMTZiWDhYTCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758655374),
('Icr0MGxHnd7h4DwCgNOHkU85sXsw6fgDNNAfP15z', NULL, '154.28.229.238', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiejRnRXVBcnhRcmZIVllxNXZUVVRBMERKVVBWTWJHbEpFNDdiVDBOOCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758659579),
('iTl5jvhtvjOEYJKO1e4TRubEp2VJfRrvXn1xypM5', NULL, '51.81.46.212', '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTmNGTGRCMmFEdDJNdDd3OGhOOTE5M3ZIWG44aFFxS2toMFh6ZFJHMiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzY6Imh0dHBzOi8vd3d3LmF0bGFzdHJhbnNwb3J0bG9tYm9rLmNvbSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1758662282),
('jIdEAA5qjLremppNAD9J0uVa3gNSquL49kdapinh', NULL, '54.247.57.72', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_9_2) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/33.0.1750.152 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQkJsNGtKSnpXU2gyVHcyTTg2T2dKeWV2Q0RaM1J1YUJTUWJiMGJLOCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vbWFpbC5hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758628363),
('K9PE2GycqMGcMUnUWnFL0oZyGzEwp3VfbUb3JLmS', NULL, '149.57.180.193', 'Mozilla/5.0 (X11; Linux i686; rv:109.0) Gecko/20100101 Firefox/120.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRVNabFlseDJ5WlBVenBFeGNaYklaU3dRMlNVREZaaFgySUZXRmJWQiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758634374),
('KjtRqs5zNT1BUOOZs8kJSjAlK605YI7EWOekGDQU', NULL, '104.252.191.70', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidHRpWlk3ZWFEVVRTTENIRGdzdWVoaGNTRjBYRHVud01ZMUxXUWZzSiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758659591),
('KtGxJNpaqMbxiTu2SWwNtoVnBV25tCMXVBowwctn', NULL, '18.232.77.111', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/138.0.7204.23 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibHFlcEhXZXRFbWRqTjlWODlpVUw4cGdkVktNZnRXSWZTTlBvN0xIQSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758626965),
('KWakJIE4IOO5bPg10ig5YxNhgFHkJ7bxBCRGhsAc', NULL, '35.162.17.251', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/70.0.3538.102 Safari/537.36 Edge/18.19582', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ2JQSUFEU0FQV1FoWFFxVFNJb2d5QXJTNEFOTVRvamFsaUd6cjRDbyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758632499),
('lI4nkrOuW2GRBWkvYEN0wTOTWRtzqdGQEmJq7NKW', NULL, '135.148.100.196', '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQmg0REZuRWNrb3ZhTmR4b2d5VkJMbmJ2TGw4c0FFVWtzdjVtZVZJNiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vbWFpbC5hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758662353),
('Lko548XF75DbG5eMyBY4KzwJjrO2FPfj7ywKhFQZ', NULL, '54.247.57.72', 'Mozilla/5.0 (X11; Linux x86_64; rv:83.0) Gecko/20100101 Firefox/83.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNDhXRkpMMUh2SjFSaFo0eFBhRWM3VVR4WURNem9vVkFJYmhYYWtaWiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vbWFpbC5hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758628352),
('lni8BSiV13fSrzUafTCeqEQXfAX4Lcc5a28p6E1p', NULL, '18.232.77.111', 'okhttp/4.9.2', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibmF1R1pLWEJKSFo3eFNBZGR5RGxDVEp4RE1SaVl6TXNOaTNLOGRBOSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758626894),
('luLhBWodX8Nioy2DqnLdXBMhRtt3P3KM2BvTorwD', NULL, '2001:4451:521:3100:981c:3537:e094:e6ac', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVE9KUnJyS3RTVkFFUWhQMlR6Q0psS3hSYkl4Q2RIa3ljbk1iYkJLdiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758650724),
('LViw0Kv8n0usW3YYzYbpo89mxoTDk66FFby50zRN', NULL, '154.210.110.191', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ1hFd0VOOU9NbklGblEzUE5adThvT2dTQnUzR2xPM3VmMDBraGk3SSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758626714),
('mcIaJRqY5V9Rc6TJQHEhXJ1kppjMalCPgZphRUQ3', NULL, '54.205.170.148', 'okhttp/4.9.2', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRVZTb25FVTBzcGtyMTdyQk1LZ3ZPQmN3R1g0b2RJQkRuTjVXRE5FdSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758641191),
('mFhVLXqFwFLjF6EXYG2zqRy1FaZNc0Te75B2qfSO', NULL, '149.57.180.43', 'Mozilla/5.0 (X11; Linux i686; rv:109.0) Gecko/20100101 Firefox/120.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiR1RRMkpNMVlIMWdFOFV5d29zZ3A0UFN0M0h3SFo1d0hXRzFNYnpuSSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758646247),
('MFJsjyBCRyMnnz0RQLOJgdz3Oz62PkdQ8qKtW30C', NULL, '54.247.57.72', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_9_2) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/33.0.1750.152 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOVpDajQ5YzU3SU5rU1NzTkR0Vm40eFZLOGpoT0ZwamxpdmxaS2IwVCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758628318),
('mt9YvLedp8HqXwfqEk7BusaXHgSgKYoVWyC2xysg', NULL, '154.28.229.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid01aYmhnWjJhNzFnOWhrWEJyaURLVHRDQXNOc3V3T0NnUGlTbHBQUiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vbWFpbC5hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758659453),
('n7f1QNwrpyXkyjUhbK2ABKIpCujC0dsrO1X4K4Qf', NULL, '2602:80d:1002::11', 'Mozilla/5.0 (compatible; CensysInspect/1.1; +https://about.censys.io/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVnVDSXdkcGRaU29IenJlRmdJdUdFNWlkTGZBdkdacGFKSGRxY2RFViI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly9bMjAwMTpkZjA6MjdiOjM6OjgxOTldIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758631066),
('nPE6rqRQotgQfiKYTW8l2jSPEemR2KBlQg11zS7P', NULL, '154.28.229.31', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiczJZM3JGZms4UVB1cUg0bXdMZDJkcWNUTW1pYTBpR1dVVGZwMk85YSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vbWFpbC5hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758663496),
('oCz6jyZr08G72DkbbbYeJDJG2HOJfDWchwuynaRn', NULL, '35.87.154.16', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G965U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/63.0.3239.111 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZ3FkeHpXcnkzT3dLdVU3YzVpZ1VTNVNqS3VhR0ZpaTB1TU5GOUR4VSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly93d3cuYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758631416),
('ok5WfuP4jxQO97TSiDWbyLjjOENu4FJn59x0caXe', NULL, '23.27.145.146', 'Mozilla/5.0 (X11; Linux i686; rv:109.0) Gecko/20100101 Firefox/120.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUkJEenhVRldTNERZWk1NaVFyUm40YmVxeWZYZkpFRmVEWk02eGUzeSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758636172),
('OLXJxLi1JTeTEcbAajHnOqeyw6SkHGXJO8FK3CZx', NULL, '2001:470:1:fb5::1a0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/119.0.6045.160 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQjNpbEpaeFFtZEk5QlR6UmhYZDNCNUw3d2J0T01LYWxrTDJvaUJDWSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHBzOi8vWzIwMDE6ZGYwOjI3YjozOjo4MTk5XSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1758629277),
('onq5MgrUd2s0RCBpL1cydAFbqGyPEIjCIslOGrDl', NULL, '23.27.145.132', 'Mozilla/5.0 (X11; Linux i686; rv:109.0) Gecko/20100101 Firefox/120.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTk8zM3doVmYxNkZPSE5BNENncXdYS2dNTEVrWUVFZDZrbnNweWFGTCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758632393),
('P3sKH0UJEDryMWcrbyqV6QETnRq4VFoAXiYk0BCx', NULL, '54.247.57.72', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaGhBakc1aFdmdlVUT2FjcnVLbUIwUm9keEpKM1YwUEszZUpvVklHNiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzY6Imh0dHBzOi8vd3d3LmF0bGFzdHJhbnNwb3J0bG9tYm9rLmNvbSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1758628290),
('p930nAPIBoiyQk950HVMML16T4kLqoJZbYIjEqrg', NULL, '199.45.155.78', 'Mozilla/5.0 (compatible; CensysInspect/1.1; +https://about.censys.io/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWndUMElsSmNrdFdlNW1uV0hsc3MwTjVIaExZbUdHb2FFSE5BcGdyTSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly93d3cuYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758631273),
('PqESOGiJRwpgOd6mrZYNJvoNF4xVGmoHLKGciUSc', NULL, '23.27.145.91', 'Mozilla/5.0 (X11; Linux i686; rv:109.0) Gecko/20100101 Firefox/120.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiU0hMMEZnaEU5S0lVYTZRaURIWEU1ZGo1b3hTMVdsbHlHT2dzdU1kMiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758638020),
('pTaNy3ONnZFlwXeGrHqfhHigSc6dKGWGvhZhXizX', NULL, '36.69.251.250', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUE1kakQwNWpUejBxdTh5V0tSZDNUMHZhaklhd2tUYmJ3VFl5WmhndiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758629075),
('pxO1vDZ3ZnOc3Tgj4453XsMqVapAYC6Yc03vSlG9', NULL, '2001:41d0:33a:a00::40d', 'Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:134.0) Gecko/20100101 Firefox/134.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiV2NDYWlrOTZpY0RiSWZuUnROTDAzYXNOb2xUWkd2cEJBUEd4cnVHNiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly9bMjAwMTpkZjA6MjdiOjM6OjgxOTldIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758638755),
('Q1R4R1GSP1Lo3VWrjRMJRfLlYc0sokuHQNrbUqDr', NULL, '54.247.57.72', 'Mozilla/5.0 (X11; Linux x86_64; rv:83.0) Gecko/20100101 Firefox/83.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTFVoM3g3WTU4cXNKZ21vVVY0STFmMUkzV0RjMHBMVkxhTHk5TldLRiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzY6Imh0dHBzOi8vd3d3LmF0bGFzdHJhbnNwb3J0bG9tYm9rLmNvbSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1758628289),
('QabDvR25JKsJl0VB9DzbLodppuUR0LOMEj7dLiPH', NULL, '34.91.115.13', 'Scrapy/2.12.0 (+https://scrapy.org)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMjl4aHhuWktWbGhWajlvRHdSR1V1aWNIa2pHeWZDQXl4TTh1ekZUcSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vbWFpbC5hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758637195),
('QhRJwRhfsfwFE59wctINyBheeHwlxH0n7xjWzmwX', NULL, '104.164.158.88', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieFFySXZta3JqM0VNU2ZpNVAwVXBUM21iRUtpMDhmaU4wdlNSOFFLZyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758626378),
('qxv6fjokkcWqwdvqBKsf1xBo8BoPYR9uDpqsTBbe', NULL, '35.87.154.16', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/113.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiV3JLc05seld4bUVJd0JqaERTQjMyY3U0ZGg3TzEyUlZvSkJzZ243ViI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly93d3cuYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758631414),
('rNWTWhDpLo6TR2qx4bNtPCp8yJOpVvpD31FzQdjZ', NULL, '2a06:4883:9000::b0', 'Mozilla/5.0 (compatible; InternetMeasurement/1.0; +https://internet-measurement.com/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYVJtbnlxRnBmV1VwMTczRWNjdlhIaXNUTDkyZDdTeDhkSTNmVXFVaSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHBzOi8vWzIwMDE6ZGYwOjI3YjozOjo4MTk5XSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1758631288),
('SMJkW9yVa2p8eYAMB2TVH7NCzv17UctzbzpHvJLH', NULL, '103.247.9.9', '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSDBGVzZJYjNVckI3TnNHMVh1YVozUVNOOUVvQzY3NzViUlJMTzNHSSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758660230),
('STdTEw1hXFCvcBT1FCPkZyhyokXB2mgBkuttO0B4', NULL, '103.115.187.240', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTFFHVVhRY2pMVFJaSHFINDltdTZrdkNqTVFxN1BjaGlDMTRGU3BBVSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758626452),
('UITChe6sJpZYMC8Z4gUqhrPML95Zb0qbVEBORoWK', NULL, '18.208.110.235', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/138.0.7204.23 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUFl6WEROUUViQm1IMGo4SkNKMXBIcWJYNHJjWXFJaURvTmlNWEZ5ZCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758641904),
('UL7P7U9cPWlEXvzEGGg6WQvor7fSvV5rUi4ymdkN', NULL, '107.172.195.199', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZkZkWTBSWDRxVVIwV3ZjMVBocDJVcE1DOUhMSVdyMlhVb3ZCV09yTCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758663548),
('usHyRP1crBufmU74iSSl7vgOj7CDWx0YecVXhDEZ', NULL, '154.28.229.149', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTkNNeElaWDdLUHNVWHpDelZiRHVLNzREMHFWSVpiQTYySGp6QklqTSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vbWFpbC5hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758659465),
('VZU5K0051lJqZRJzQrb3GKKQDR95V2wQvsJWs759', NULL, '40.77.167.67', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibUZ4dFJ5TlZPb1hLSnVLTkM5Y3dIcEVrZXVuYWNncGV0b3ppTjA0YiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzY6Imh0dHBzOi8vd3d3LmF0bGFzdHJhbnNwb3J0bG9tYm9rLmNvbSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1758659821),
('w4rbHggeb8jdAQRl27iwfSqa5Bh0Jw270Gk6ixUh', NULL, '34.219.70.246', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G965U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/63.0.3239.111 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMmVub3dHaElsSXRwV3lDb3BhcjNvam53UVJTS3o4MVcyYkFRQVRYNSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzY6Imh0dHBzOi8vd3d3LmF0bGFzdHJhbnNwb3J0bG9tYm9rLmNvbSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1758632557),
('WnAo9NIdaCl9v3EZpaSa1hGUqH9fbLiRCqDOZgcD', NULL, '54.247.57.72', 'Mozilla/5.0 (X11; Linux x86_64; rv:83.0) Gecko/20100101 Firefox/83.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQU9vcFlFR1FNMHl6aDV6THN0MW55WGpLR29FWEFONVdZc2NnbnFDeSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758628312),
('Y3gQY8AqywczS3ZjXSWfYcASvz5EC2xZSstw2OZA', NULL, '54.247.57.72', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYlljbHAzcGV0bDAyNUxydjFqcjhwRFlYQ1ZvUzFGWEU5SEprTVFScSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vbWFpbC5hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758628353),
('Yhzgg9OXrmSAfhga5AkRLZIbMMYHsbLy4bTof2JN', NULL, '54.247.57.72', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_9_2) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/33.0.1750.152 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibEo4MXpJWWV3c3F4WGlWanBLSFRDblFQaTVhUk02dXNFeXBsbkFkWiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzY6Imh0dHBzOi8vd3d3LmF0bGFzdHJhbnNwb3J0bG9tYm9rLmNvbSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1758628297),
('yNloFRzyscUDHhUGaWmUiJ9x8VupM0ZpoA4o60ZG', NULL, '204.101.161.15', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUW5VeVpmR3hCbDRQNTE4UFB3bWQ5azc0eW56UDY2am9nNmtJdm5UWiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758634646),
('yuHxSW6656Y2TUjpEEkSE8aivvv4fAjq0KCpRLhQ', NULL, '2602:80d:1004::1e', 'Mozilla/5.0 (compatible; CensysInspect/1.1; +https://about.censys.io/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYXZwRjFNZEVzRFlPRWU3cjNOSWd4U3dEUWFTRnhMY3Q2Y2dwU2lWTSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHBzOi8vWzIwMDE6ZGYwOjI3YjozOjo4MTk5XSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1758631236),
('Z4JfSh05cS2SCfUQMhOAH7nNVcCpjwqDEpBMUWdn', NULL, '206.168.34.121', 'Mozilla/5.0 (compatible; CensysInspect/1.1; +https://about.censys.io/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiME8xZ0tNZnAxN3VrdWVybWRZazN1akNxajg1ZUdlZ0U4NW9IcW1pSCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vYXRsYXN0cmFuc3BvcnRsb21ib2suY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758630549),
('zLr4aZKbzVKulZ9TubuKz5fkTEF4f5SSqU9foSHx', NULL, '103.4.250.31', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidTVFSGp2TmhYNGF0Vk02emtYTTVqM1Zid1Nlb0JWZUoybGhOOE5UZSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vbWFpbC5hdGxhc3RyYW5zcG9ydGxvbWJvay5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758663511);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `header_logo` varchar(255) DEFAULT NULL,
  `footer_logo` varchar(255) DEFAULT NULL,
  `copyright_text` text DEFAULT NULL,
  `footer_description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Firman Maulana', 'firmanmaulanastmik@gmail.com', NULL, '$2y$12$jJikD3l0WtBfShpS4YYQ/OnLq5H76QE531Z0rE7qsQbQ57NKdRm3m', NULL, '2025-09-01 00:41:20', '2025-09-01 00:41:20'),
(2, 'User Atur', 'user@example.com', NULL, '$2y$12$anGXurr22LoN5pZpN3V5UOQtDgtE2Jh01fkm24SeT1K5FhkHyA8sS', NULL, '2025-09-01 00:41:21', '2025-09-02 10:58:43'),
(3, 'Marcelo', 'firmanfir2011@gmail.com', NULL, '$2y$12$VJcN3KvQbJ8E1vJNktlI9udXW046mKd9wrhHaEJKTey73zRMh9.Cq', NULL, '2025-09-02 10:22:49', '2025-09-06 06:33:54'),
(4, 'gagak', 'gagak@gmail.com', NULL, '$2y$12$XgxLIdnyjrY1eBnKyt9zhe8pSATfLTJS/rx16cULPzXXkmcKr7oz.', NULL, '2025-09-06 17:41:54', '2025-09-06 17:41:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cars_slug_unique` (`slug`),
  ADD KEY `cars_type_is_available_index` (`type`,`is_available`),
  ADD KEY `cars_brand_model_index` (`brand`,`model`),
  ADD KEY `cars_slug_index` (`slug`),
  ADD KEY `cars_status_index` (`status`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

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
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_booking_id_foreign` (`booking_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
