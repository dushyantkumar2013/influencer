-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 05, 2026 at 09:56 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `xyzinfluencer`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(70) NOT NULL,
  `email` varchar(50) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `status` enum('active','Inactive') NOT NULL DEFAULT 'active',
  `password` varchar(255) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `phone`, `status`, `password`, `deleted_at`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@example.com', NULL, 'active', '$2y$12$1pLRq8pMlB6RNp4ZUJQj0.X7N3A/KMXH0/nm41f9SMLMmHFSd7VbW', NULL, NULL, 'gHPtaXPEPQjT7vPGlP3AIFY7LlBaeY4mOVGpNKbQ3rolUsKFE49l0GRfTVrQ', '2025-10-11 15:11:02', '2025-10-11 15:11:02');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `author_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `views` int(11) NOT NULL DEFAULT 0,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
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
  `slug` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `alt_tag` varchar(255) DEFAULT NULL,
  `status` enum('active','Inactive') NOT NULL DEFAULT 'active',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `alt_tag`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'CategoryImageupdate', 'categoryimage', 'WATCH GLASS · CRUCIBLE TONGS · GLASS STIR BAR · MAGNETIC STIR BAR · DISPOSABLE PIPET · WASH BOTTLE · PIPET BULB update', 'dummy-man-570x570_1760216116.png', 'Category_Image', 'active', NULL, '2025-10-11 15:25:16', '2025-10-11 15:32:55'),
(2, 'Indo verturn Category', 'indo-verturn-category', 'Something', 'about-1_1760221950.jpg', NULL, 'active', NULL, '2025-10-11 17:02:30', '2025-10-11 17:02:30');

-- --------------------------------------------------------

--
-- Table structure for table `districts`
--

CREATE TABLE `districts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `states_id` varchar(255) NOT NULL,
  `name` text NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `districts`
--

INSERT INTO `districts` (`id`, `states_id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, '1', 'ANANTNAG', 'active', NULL, NULL),
(2, '1', 'Budgam', 'active', NULL, NULL),
(3, '1', 'BARAMULLA', 'active', NULL, NULL),
(4, '1', 'DODA', 'active', NULL, NULL),
(5, '1', 'JAMMU', 'active', NULL, NULL),
(6, '37', 'KARGIL', 'active', NULL, NULL),
(7, '1', 'KATHUA', 'active', NULL, NULL),
(8, '1', 'KUPWARA', 'active', NULL, NULL),
(9, '37', 'LEH LADAKH', 'active', NULL, NULL),
(10, '1', 'POONCH', 'active', NULL, NULL),
(11, '1', 'PULWAMA', 'active', NULL, NULL),
(12, '1', 'RAJOURI', 'active', NULL, NULL),
(13, '1', 'SRINAGAR', 'active', NULL, NULL),
(14, '1', 'UDHAMPUR', 'active', NULL, NULL),
(15, '2', 'BILASPUR', 'active', NULL, NULL),
(16, '2', 'CHAMBA', 'active', NULL, NULL),
(17, '2', 'HAMIRPUR', 'active', NULL, NULL),
(18, '2', 'KANGRA', 'active', NULL, NULL),
(19, '2', 'KINNAUR', 'active', NULL, NULL),
(20, '2', 'KULLU', 'active', NULL, NULL),
(21, '2', 'LAHUL AND SPITI', 'active', NULL, NULL),
(22, '2', 'MANDI', 'active', NULL, NULL),
(23, '2', 'SHIMLA', 'active', NULL, NULL),
(24, '2', 'SIRMAUR', 'active', NULL, NULL),
(25, '2', 'SOLAN', 'active', NULL, NULL),
(26, '2', 'UNA', 'active', NULL, NULL),
(27, '3', 'AMRITSAR', 'active', NULL, NULL),
(28, '3', 'BATHINDA', 'active', NULL, NULL),
(29, '3', 'FARIDKOT', 'active', NULL, NULL),
(30, '3', 'FATEHGARH SAHIB', 'active', NULL, NULL),
(31, '3', 'FEROZEPUR', 'active', NULL, NULL),
(32, '3', 'GURDASPUR', 'active', NULL, NULL),
(33, '3', 'HOSHIARPUR', 'active', NULL, NULL),
(34, '3', 'JALANDHAR', 'active', NULL, NULL),
(35, '3', 'KAPURTHALA', 'active', NULL, NULL),
(36, '3', 'LUDHIANA', 'active', NULL, NULL),
(37, '3', 'MANSA', 'active', NULL, NULL),
(38, '3', 'MOGA', 'active', NULL, NULL),
(39, '3', 'SRI MUKTSAR SAHIB', 'active', NULL, NULL),
(40, '3', 'Shahid Bhagat Singh Nagar', 'active', NULL, NULL),
(41, '3', 'PATIALA', 'active', NULL, NULL),
(42, '3', 'RUPNAGAR', 'active', NULL, NULL),
(43, '3', 'SANGRUR', 'active', NULL, NULL),
(44, '4', 'CHANDIGARH', 'active', NULL, NULL),
(45, '5', 'ALMORA', 'active', NULL, NULL),
(46, '5', 'BAGESHWAR', 'active', NULL, NULL),
(47, '5', 'CHAMOLI', 'active', NULL, NULL),
(48, '5', 'CHAMPAWAT', 'active', NULL, NULL),
(49, '5', 'DEHRADUN', 'active', NULL, NULL),
(50, '5', 'HARIDWAR', 'active', NULL, NULL),
(51, '5', 'NAINITAL', 'active', NULL, NULL),
(52, '5', 'PAURI GARHWAL', 'active', NULL, NULL),
(53, '5', 'PITHORAGARH', 'active', NULL, NULL),
(54, '5', 'RUDRA PRAYAG', 'active', NULL, NULL),
(55, '5', 'TEHRI GARHWAL', 'active', NULL, NULL),
(56, '5', 'UDAM SINGH NAGAR', 'active', NULL, NULL),
(57, '5', 'UTTAR KASHI', 'active', NULL, NULL),
(58, '6', 'AMBALA', 'active', NULL, NULL),
(59, '6', 'BHIWANI', 'active', NULL, NULL),
(60, '6', 'FARIDABAD', 'active', NULL, NULL),
(61, '6', 'FATEHABAD', 'active', NULL, NULL),
(62, '6', 'GURUGRAM', 'active', NULL, NULL),
(63, '6', 'HISAR', 'active', NULL, NULL),
(64, '6', 'JHAJJAR', 'active', NULL, NULL),
(65, '6', 'JIND', 'active', NULL, NULL),
(66, '6', 'KAITHAL', 'active', NULL, NULL),
(67, '6', 'KARNAL', 'active', NULL, NULL),
(68, '6', 'KURUKSHETRA', 'active', NULL, NULL),
(69, '6', 'MAHENDRAGARH', 'active', NULL, NULL),
(70, '6', 'PANCHKULA', 'active', NULL, NULL),
(71, '6', 'PANIPAT', 'active', NULL, NULL),
(72, '6', 'REWARI', 'active', NULL, NULL),
(73, '6', 'ROHTAK', 'active', NULL, NULL),
(74, '6', 'SIRSA', 'active', NULL, NULL),
(75, '6', 'SONIPAT', 'active', NULL, NULL),
(76, '6', 'YAMUNANAGAR', 'active', NULL, NULL),
(77, '7', 'CENTRAL', 'active', NULL, NULL),
(78, '7', 'EAST', 'active', NULL, NULL),
(79, '7', 'NEW DELHI', 'active', NULL, NULL),
(80, '7', 'NORTH', 'active', NULL, NULL),
(81, '7', 'NORTH EAST', 'active', NULL, NULL),
(82, '7', 'NORTH WEST', 'active', NULL, NULL),
(83, '7', 'SOUTH', 'active', NULL, NULL),
(84, '7', 'SOUTH WEST', 'active', NULL, NULL),
(85, '7', 'WEST', 'active', NULL, NULL),
(86, '8', 'AJMER', 'active', NULL, NULL),
(87, '8', 'ALWAR', 'active', NULL, NULL),
(88, '8', 'BANSWARA', 'active', NULL, NULL),
(89, '8', 'BARAN', 'active', NULL, NULL),
(90, '8', 'BARMER', 'active', NULL, NULL),
(91, '8', 'BHARATPUR', 'active', NULL, NULL),
(92, '8', 'BHILWARA', 'active', NULL, NULL),
(93, '8', 'BIKANER', 'active', NULL, NULL),
(94, '8', 'BUNDI', 'active', NULL, NULL),
(95, '8', 'CHITTORGARH', 'active', NULL, NULL),
(96, '8', 'CHURU', 'active', NULL, NULL),
(97, '8', 'DAUSA', 'active', NULL, NULL),
(98, '8', 'DHOLPUR', 'active', NULL, NULL),
(99, '8', 'DUNGARPUR', 'active', NULL, NULL),
(100, '8', 'GANGANAGAR', 'active', NULL, NULL),
(101, '8', 'HANUMANGARH', 'active', NULL, NULL),
(102, '8', 'JAIPUR', 'active', NULL, NULL),
(103, '8', 'JAISALMER', 'active', NULL, NULL),
(104, '8', 'JALORE', 'active', NULL, NULL),
(105, '8', 'JHALAWAR', 'active', NULL, NULL),
(106, '8', 'JHUNJHUNU', 'active', NULL, NULL),
(107, '8', 'JODHPUR', 'active', NULL, NULL),
(108, '8', 'KARAULI', 'active', NULL, NULL),
(109, '8', 'KOTA', 'active', NULL, NULL),
(110, '8', 'NAGAUR', 'active', NULL, NULL),
(111, '8', 'PALI', 'active', NULL, NULL),
(112, '8', 'RAJSAMAND', 'active', NULL, NULL),
(113, '8', 'SAWAI MADHOPUR', 'active', NULL, NULL),
(114, '8', 'SIKAR', 'active', NULL, NULL),
(115, '8', 'SIROHI', 'active', NULL, NULL),
(116, '8', 'TONK', 'active', NULL, NULL),
(117, '8', 'UDAIPUR', 'active', NULL, NULL),
(118, '9', 'AGRA', 'active', NULL, NULL),
(119, '9', 'ALIGARH', 'active', NULL, NULL),
(120, '9', 'PRAYAGRAJ', 'active', NULL, NULL),
(121, '9', 'AMBEDKAR NAGAR', 'active', NULL, NULL),
(122, '9', 'AURAIYA', 'active', NULL, NULL),
(123, '9', 'AZAMGARH', 'active', NULL, NULL),
(124, '9', 'BAGHPAT', 'active', NULL, NULL),
(125, '9', 'BAHRAICH', 'active', NULL, NULL),
(126, '9', 'BALLIA', 'active', NULL, NULL),
(127, '9', 'BALRAMPUR', 'active', NULL, NULL),
(128, '9', 'BANDA', 'active', NULL, NULL),
(129, '9', 'BARABANKI', 'active', NULL, NULL),
(130, '9', 'BAREILLY', 'active', NULL, NULL),
(131, '9', 'BASTI', 'active', NULL, NULL),
(132, '9', 'BIJNOR', 'active', NULL, NULL),
(133, '9', 'BUDAUN', 'active', NULL, NULL),
(134, '9', 'BULANDSHAHR', 'active', NULL, NULL),
(135, '9', 'CHANDAULI', 'active', NULL, NULL),
(136, '9', 'CHITRAKOOT', 'active', NULL, NULL),
(137, '9', 'DEORIA', 'active', NULL, NULL),
(138, '9', 'ETAH', 'active', NULL, NULL),
(139, '9', 'ETAWAH', 'active', NULL, NULL),
(140, '9', 'AYODHYA', 'active', NULL, NULL),
(141, '9', 'FARRUKHABAD', 'active', NULL, NULL),
(142, '9', 'FATEHPUR', 'active', NULL, NULL),
(143, '9', 'FIROZABAD', 'active', NULL, NULL),
(144, '9', 'GAUTAM BUDDHA NAGAR', 'active', NULL, NULL),
(145, '9', 'GHAZIABAD', 'active', NULL, NULL),
(146, '9', 'GHAZIPUR', 'active', NULL, NULL),
(147, '9', 'GONDA', 'active', NULL, NULL),
(148, '9', 'GORAKHPUR', 'active', NULL, NULL),
(149, '9', 'HAMIRPUR', 'active', NULL, NULL),
(150, '9', 'HARDOI', 'active', NULL, NULL),
(151, '9', 'JALAUN', 'active', NULL, NULL),
(152, '9', 'JAUNPUR', 'active', NULL, NULL),
(153, '9', 'JHANSI', 'active', NULL, NULL),
(154, '9', 'AMROHA', 'active', NULL, NULL),
(155, '9', 'KANNAUJ', 'active', NULL, NULL),
(156, '9', 'KANPUR DEHAT', 'active', NULL, NULL),
(157, '9', 'KANPUR NAGAR', 'active', NULL, NULL),
(158, '9', 'KAUSHAMBI', 'active', NULL, NULL),
(159, '9', 'KHERI', 'active', NULL, NULL),
(160, '9', 'KUSHI NAGAR', 'active', NULL, NULL),
(161, '9', 'LALITPUR', 'active', NULL, NULL),
(162, '9', 'LUCKNOW', 'active', NULL, NULL),
(163, '9', 'HATHRAS', 'active', NULL, NULL),
(164, '9', 'MAHARAJGANJ', 'active', NULL, NULL),
(165, '9', 'MAHOBA', 'active', NULL, NULL),
(166, '9', 'MAINPURI', 'active', NULL, NULL),
(167, '9', 'MATHURA', 'active', NULL, NULL),
(168, '9', 'MAU', 'active', NULL, NULL),
(169, '9', 'MEERUT', 'active', NULL, NULL),
(170, '9', 'MIRZAPUR', 'active', NULL, NULL),
(171, '9', 'MORADABAD', 'active', NULL, NULL),
(172, '9', 'MUZAFFARNAGAR', 'active', NULL, NULL),
(173, '9', 'PILIBHIT', 'active', NULL, NULL),
(174, '9', 'PRATAPGARH', 'active', NULL, NULL),
(175, '9', 'RAE BARELI', 'active', NULL, NULL),
(176, '9', 'RAMPUR', 'active', NULL, NULL),
(177, '9', 'SAHARANPUR', 'active', NULL, NULL),
(178, '9', 'SANT KABEER NAGAR', 'active', NULL, NULL),
(179, '9', 'BHADOHI', 'active', NULL, NULL),
(180, '9', 'SHAHJAHANPUR', 'active', NULL, NULL),
(181, '9', 'SHRAVASTI', 'active', NULL, NULL),
(182, '9', 'SIDDHARTH NAGAR', 'active', NULL, NULL),
(183, '9', 'SITAPUR', 'active', NULL, NULL),
(184, '9', 'SONBHADRA', 'active', NULL, NULL),
(185, '9', 'SULTANPUR', 'active', NULL, NULL),
(186, '9', 'UNNAO', 'active', NULL, NULL),
(187, '9', 'VARANASI', 'active', NULL, NULL),
(188, '10', 'ARARIA', 'active', NULL, NULL),
(189, '10', 'AURANGABAD', 'active', NULL, NULL),
(190, '10', 'BANKA', 'active', NULL, NULL),
(191, '10', 'BEGUSARAI', 'active', NULL, NULL),
(192, '10', 'BHAGALPUR', 'active', NULL, NULL),
(193, '10', 'BHOJPUR', 'active', NULL, NULL),
(194, '10', 'BUXAR', 'active', NULL, NULL),
(195, '10', 'DARBHANGA', 'active', NULL, NULL),
(196, '10', 'GAYA', 'active', NULL, NULL),
(197, '10', 'GOPALGANJ', 'active', NULL, NULL),
(198, '10', 'JAMUI', 'active', NULL, NULL),
(199, '10', 'JEHANABAD', 'active', NULL, NULL),
(200, '10', 'KAIMUR (BHABUA)', 'active', NULL, NULL),
(201, '10', 'KATIHAR', 'active', NULL, NULL),
(202, '10', 'KHAGARIA', 'active', NULL, NULL),
(203, '10', 'KISHANGANJ', 'active', NULL, NULL),
(204, '10', 'LAKHISARAI', 'active', NULL, NULL),
(205, '10', 'MADHEPURA', 'active', NULL, NULL),
(206, '10', 'MADHUBANI', 'active', NULL, NULL),
(207, '10', 'MUNGER', 'active', NULL, NULL),
(208, '10', 'MUZAFFARPUR', 'active', NULL, NULL),
(209, '10', 'NALANDA', 'active', NULL, NULL),
(210, '10', 'NAWADA', 'active', NULL, NULL),
(211, '10', 'PASHCHIM CHAMPARAN', 'active', NULL, NULL),
(212, '10', 'PATNA', 'active', NULL, NULL),
(213, '10', 'PURBI CHAMPARAN', 'active', NULL, NULL),
(214, '10', 'PURNIA', 'active', NULL, NULL),
(215, '10', 'ROHTAS', 'active', NULL, NULL),
(216, '10', 'SAHARSA', 'active', NULL, NULL),
(217, '10', 'SAMASTIPUR', 'active', NULL, NULL),
(218, '10', 'SARAN', 'active', NULL, NULL),
(219, '10', 'SHEIKHPURA', 'active', NULL, NULL),
(220, '10', 'SHEOHAR', 'active', NULL, NULL),
(221, '10', 'SITAMARHI', 'active', NULL, NULL),
(222, '10', 'SIWAN', 'active', NULL, NULL),
(223, '10', 'SUPAUL', 'active', NULL, NULL),
(224, '10', 'VAISHALI', 'active', NULL, NULL),
(225, '11', 'Gangtok', 'active', NULL, NULL),
(226, '11', 'Mangan', 'active', NULL, NULL),
(227, '11', 'Namchi', 'active', NULL, NULL),
(228, '11', 'Gyalshing', 'active', NULL, NULL),
(229, '12', 'CHANGLANG', 'active', NULL, NULL),
(230, '12', 'DIBANG VALLEY', 'active', NULL, NULL),
(231, '12', 'EAST KAMENG', 'active', NULL, NULL),
(232, '12', 'EAST SIANG', 'active', NULL, NULL),
(233, '12', 'KURUNG KUMEY', 'active', NULL, NULL),
(234, '12', 'LOHIT', 'active', NULL, NULL),
(235, '12', 'LOWER DIBANG VALLEY', 'active', NULL, NULL),
(236, '12', 'LOWER SUBANSIRI', 'active', NULL, NULL),
(237, '12', 'PAPUM PARE', 'active', NULL, NULL),
(238, '12', 'TAWANG', 'active', NULL, NULL),
(239, '12', 'TIRAP', 'active', NULL, NULL),
(240, '12', 'UPPER SIANG', 'active', NULL, NULL),
(241, '12', 'UPPER SUBANSIRI', 'active', NULL, NULL),
(242, '12', 'WEST KAMENG', 'active', NULL, NULL),
(243, '12', 'WEST SIANG', 'active', NULL, NULL),
(244, '13', 'DIMAPUR', 'active', NULL, NULL),
(245, '13', 'KOHIMA', 'active', NULL, NULL),
(246, '13', 'MOKOKCHUNG', 'active', NULL, NULL),
(247, '13', 'MON', 'active', NULL, NULL),
(248, '13', 'PHEK', 'active', NULL, NULL),
(249, '13', 'TUENSANG', 'active', NULL, NULL),
(250, '13', 'WOKHA', 'active', NULL, NULL),
(251, '13', 'ZUNHEBOTO', 'active', NULL, NULL),
(252, '14', 'BISHNUPUR', 'active', NULL, NULL),
(253, '14', 'CHANDEL', 'active', NULL, NULL),
(254, '14', 'CHURACHANDPUR', 'active', NULL, NULL),
(255, '14', 'IMPHAL EAST', 'active', NULL, NULL),
(256, '14', 'IMPHAL WEST', 'active', NULL, NULL),
(257, '14', 'SENAPATI', 'active', NULL, NULL),
(258, '14', 'TAMENGLONG', 'active', NULL, NULL),
(259, '14', 'THOUBAL', 'active', NULL, NULL),
(260, '14', 'UKHRUL', 'active', NULL, NULL),
(261, '15', 'AIZAWL', 'active', NULL, NULL),
(262, '15', 'CHAMPHAI', 'active', NULL, NULL),
(263, '15', 'KOLASIB', 'active', NULL, NULL),
(264, '15', 'LAWNGTLAI', 'active', NULL, NULL),
(265, '15', 'LUNGLEI', 'active', NULL, NULL),
(266, '15', 'MAMIT', 'active', NULL, NULL),
(267, '15', 'SAIHA', 'active', NULL, NULL),
(268, '15', 'SERCHHIP', 'active', NULL, NULL),
(269, '16', 'Dhalai', 'active', NULL, NULL),
(270, '16', 'North Tripura', 'active', NULL, NULL),
(271, '16', 'South Tripura', 'active', NULL, NULL),
(272, '16', 'West Tripura', 'active', NULL, NULL),
(273, '17', 'EAST GARO HILLS', 'active', NULL, NULL),
(274, '17', 'EAST KHASI HILLS', 'active', NULL, NULL),
(275, '17', 'WEST JAINTIA HILLS', 'active', NULL, NULL),
(276, '17', 'RI BHOI', 'active', NULL, NULL),
(277, '17', 'SOUTH GARO HILLS', 'active', NULL, NULL),
(278, '17', 'WEST GARO HILLS', 'active', NULL, NULL),
(279, '17', 'WEST KHASI HILLS', 'active', NULL, NULL),
(280, '18', 'BARPETA', 'active', NULL, NULL),
(281, '18', 'BONGAIGAON', 'active', NULL, NULL),
(282, '18', 'CACHAR', 'active', NULL, NULL),
(283, '18', 'DARRANG', 'active', NULL, NULL),
(284, '18', 'DHEMAJI', 'active', NULL, NULL),
(285, '18', 'DHUBRI', 'active', NULL, NULL),
(286, '18', 'DIBRUGARH', 'active', NULL, NULL),
(287, '18', 'GOALPARA', 'active', NULL, NULL),
(288, '18', 'GOLAGHAT', 'active', NULL, NULL),
(289, '18', 'HAILAKANDI', 'active', NULL, NULL),
(290, '18', 'JORHAT', 'active', NULL, NULL),
(291, '18', 'KAMRUP', 'active', NULL, NULL),
(292, '18', 'KARBI ANGLONG', 'active', NULL, NULL),
(293, '18', 'KARIMGANJ', 'active', NULL, NULL),
(294, '18', 'KOKRAJHAR', 'active', NULL, NULL),
(295, '18', 'LAKHIMPUR', 'active', NULL, NULL),
(296, '18', 'MARIGAON', 'active', NULL, NULL),
(297, '18', 'NAGAON', 'active', NULL, NULL),
(298, '18', 'NALBARI', 'active', NULL, NULL),
(299, '18', 'DIMA HASAO', 'active', NULL, NULL),
(300, '18', 'SIVASAGAR', 'active', NULL, NULL),
(301, '18', 'SONITPUR', 'active', NULL, NULL),
(302, '18', 'TINSUKIA', 'active', NULL, NULL),
(303, '19', '24 PARAGANAS NORTH', 'active', NULL, NULL),
(304, '19', '24 PARAGANAS SOUTH', 'active', NULL, NULL),
(305, '19', 'BANKURA', 'active', NULL, NULL),
(306, '19', 'PURBA BARDHAMAN', 'active', NULL, NULL),
(307, '19', 'BIRBHUM', 'active', NULL, NULL),
(308, '19', 'COOCHBEHAR', 'active', NULL, NULL),
(309, '19', 'DARJEELING', 'active', NULL, NULL),
(310, '19', 'DINAJPUR DAKSHIN', 'active', NULL, NULL),
(311, '19', 'DINAJPUR UTTAR', 'active', NULL, NULL),
(312, '19', 'HOOGHLY', 'active', NULL, NULL),
(313, '19', 'HOWRAH', 'active', NULL, NULL),
(314, '19', 'JALPAIGURI', 'active', NULL, NULL),
(315, '19', 'KOLKATA', 'active', NULL, NULL),
(316, '19', 'MALDAH', 'active', NULL, NULL),
(317, '19', 'MEDINIPUR EAST', 'active', NULL, NULL),
(318, '19', 'MEDINIPUR WEST', 'active', NULL, NULL),
(319, '19', 'MURSHIDABAD', 'active', NULL, NULL),
(320, '19', 'NADIA', 'active', NULL, NULL),
(321, '19', 'PURULIA', 'active', NULL, NULL),
(322, '20', 'BOKARO', 'active', NULL, NULL),
(323, '20', 'CHATRA', 'active', NULL, NULL),
(324, '20', 'DEOGHAR', 'active', NULL, NULL),
(325, '20', 'DHANBAD', 'active', NULL, NULL),
(326, '20', 'DUMKA', 'active', NULL, NULL),
(327, '20', 'EAST SINGHBUM', 'active', NULL, NULL),
(328, '20', 'GARHWA', 'active', NULL, NULL),
(329, '20', 'GIRIDIH', 'active', NULL, NULL),
(330, '20', 'GODDA', 'active', NULL, NULL),
(331, '20', 'GUMLA', 'active', NULL, NULL),
(332, '20', 'HAZARIBAGH', 'active', NULL, NULL),
(333, '20', 'JAMTARA', 'active', NULL, NULL),
(334, '20', 'KODERMA', 'active', NULL, NULL),
(335, '20', 'LATEHAR', 'active', NULL, NULL),
(336, '20', 'LOHARDAGA', 'active', NULL, NULL),
(337, '20', 'PAKUR', 'active', NULL, NULL),
(338, '20', 'PALAMU', 'active', NULL, NULL),
(339, '20', 'RANCHI', 'active', NULL, NULL),
(340, '20', 'SAHEBGANJ', 'active', NULL, NULL),
(341, '20', 'SARAIKELA KHARSAWAN', 'active', NULL, NULL),
(342, '20', 'SIMDEGA', 'active', NULL, NULL),
(343, '20', 'WEST SINGHBHUM', 'active', NULL, NULL),
(344, '21', 'ANUGUL', 'active', NULL, NULL),
(345, '21', 'BALANGIR', 'active', NULL, NULL),
(346, '21', 'BALESHWAR', 'active', NULL, NULL),
(347, '21', 'BARGARH', 'active', NULL, NULL),
(348, '21', 'BHADRAK', 'active', NULL, NULL),
(349, '21', 'BOUDH', 'active', NULL, NULL),
(350, '21', 'CUTTACK', 'active', NULL, NULL),
(351, '21', 'DEOGARH', 'active', NULL, NULL),
(352, '21', 'DHENKANAL', 'active', NULL, NULL),
(353, '21', 'GAJAPATI', 'active', NULL, NULL),
(354, '21', 'GANJAM', 'active', NULL, NULL),
(355, '21', 'JAGATSINGHAPUR', 'active', NULL, NULL),
(356, '21', 'JAJAPUR', 'active', NULL, NULL),
(357, '21', 'JHARSUGUDA', 'active', NULL, NULL),
(358, '21', 'KALAHANDI', 'active', NULL, NULL),
(359, '21', 'KANDHAMAL', 'active', NULL, NULL),
(360, '21', 'KENDRAPARA', 'active', NULL, NULL),
(361, '21', 'KENDUJHAR', 'active', NULL, NULL),
(362, '21', 'KHORDHA', 'active', NULL, NULL),
(363, '21', 'KORAPUT', 'active', NULL, NULL),
(364, '21', 'MALKANGIRI', 'active', NULL, NULL),
(365, '21', 'MAYURBHANJ', 'active', NULL, NULL),
(366, '21', 'NABARANGPUR', 'active', NULL, NULL),
(367, '21', 'NAYAGARH', 'active', NULL, NULL),
(368, '21', 'NUAPADA', 'active', NULL, NULL),
(369, '21', 'PURI', 'active', NULL, NULL),
(370, '21', 'RAYAGADA', 'active', NULL, NULL),
(371, '21', 'SAMBALPUR', 'active', NULL, NULL),
(372, '21', 'SONEPUR', 'active', NULL, NULL),
(373, '21', 'SUNDARGARH', 'active', NULL, NULL),
(374, '22', 'BASTAR', 'active', NULL, NULL),
(375, '22', 'BILASPUR', 'active', NULL, NULL),
(376, '22', 'DANTEWADA', 'active', NULL, NULL),
(377, '22', 'DHAMTARI', 'active', NULL, NULL),
(378, '22', 'DURG', 'active', NULL, NULL),
(379, '22', 'JANJGIR-CHAMPA', 'active', NULL, NULL),
(380, '22', 'JASHPUR', 'active', NULL, NULL),
(381, '22', 'KANKER', 'active', NULL, NULL),
(382, '22', 'KABIRDHAM', 'active', NULL, NULL),
(383, '22', 'KORBA', 'active', NULL, NULL),
(384, '22', 'KOREA', 'active', NULL, NULL),
(385, '22', 'MAHASAMUND', 'active', NULL, NULL),
(386, '22', 'RAIGARH', 'active', NULL, NULL),
(387, '22', 'RAIPUR', 'active', NULL, NULL),
(388, '22', 'RAJNANDGAON', 'active', NULL, NULL),
(389, '22', 'SURGUJA', 'active', NULL, NULL),
(390, '23', 'ANUPPUR', 'active', NULL, NULL),
(391, '23', 'ASHOKNAGAR', 'active', NULL, NULL),
(392, '23', 'BALAGHAT', 'active', NULL, NULL),
(393, '23', 'BARWANI', 'active', NULL, NULL),
(394, '23', 'BETUL', 'active', NULL, NULL),
(395, '23', 'BHIND', 'active', NULL, NULL),
(396, '23', 'BHOPAL', 'active', NULL, NULL),
(397, '23', 'BURHANPUR', 'active', NULL, NULL),
(398, '23', 'CHHATARPUR', 'active', NULL, NULL),
(399, '23', 'CHHINDWARA', 'active', NULL, NULL),
(400, '23', 'DAMOH', 'active', NULL, NULL),
(401, '23', 'DATIA', 'active', NULL, NULL),
(402, '23', 'DEWAS', 'active', NULL, NULL),
(403, '23', 'DHAR', 'active', NULL, NULL),
(404, '23', 'DINDORI', 'active', NULL, NULL),
(405, '23', 'EAST NIMAR', 'active', NULL, NULL),
(406, '23', 'GUNA', 'active', NULL, NULL),
(407, '23', 'GWALIOR', 'active', NULL, NULL),
(408, '23', 'HARDA', 'active', NULL, NULL),
(409, '23', 'NARMADAPURAM', 'active', NULL, NULL),
(410, '23', 'INDORE', 'active', NULL, NULL),
(411, '23', 'JABALPUR', 'active', NULL, NULL),
(412, '23', 'JHABUA', 'active', NULL, NULL),
(413, '23', 'KATNI', 'active', NULL, NULL),
(414, '23', 'KHARGONE', 'active', NULL, NULL),
(415, '23', 'MANDLA', 'active', NULL, NULL),
(416, '23', 'MANDSAUR', 'active', NULL, NULL),
(417, '23', 'MORENA', 'active', NULL, NULL),
(418, '23', 'NARSINGHPUR', 'active', NULL, NULL),
(419, '23', 'NEEMUCH', 'active', NULL, NULL),
(420, '23', 'PANNA', 'active', NULL, NULL),
(421, '23', 'RAISEN', 'active', NULL, NULL),
(422, '23', 'RAJGARH', 'active', NULL, NULL),
(423, '23', 'RATLAM', 'active', NULL, NULL),
(424, '23', 'REWA', 'active', NULL, NULL),
(425, '23', 'SAGAR', 'active', NULL, NULL),
(426, '23', 'SATNA', 'active', NULL, NULL),
(427, '23', 'SEHORE', 'active', NULL, NULL),
(428, '23', 'SEONI', 'active', NULL, NULL),
(429, '23', 'SHAHDOL', 'active', NULL, NULL),
(430, '23', 'SHAJAPUR', 'active', NULL, NULL),
(431, '23', 'SHEOPUR', 'active', NULL, NULL),
(432, '23', 'SHIVPURI', 'active', NULL, NULL),
(433, '23', 'SIDHI', 'active', NULL, NULL),
(434, '23', 'TIKAMGARH', 'active', NULL, NULL),
(435, '23', 'UJJAIN', 'active', NULL, NULL),
(436, '23', 'UMARIA', 'active', NULL, NULL),
(437, '23', 'VIDISHA', 'active', NULL, NULL),
(438, '24', 'AHMADABAD', 'active', NULL, NULL),
(439, '24', 'AMRELI', 'active', NULL, NULL),
(440, '24', 'ANAND', 'active', NULL, NULL),
(441, '24', 'BANAS KANTHA', 'active', NULL, NULL),
(442, '24', 'BHARUCH', 'active', NULL, NULL),
(443, '24', 'BHAVNAGAR', 'active', NULL, NULL),
(444, '24', 'DANG', 'active', NULL, NULL),
(445, '24', 'DOHAD', 'active', NULL, NULL),
(446, '24', 'GANDHINAGAR', 'active', NULL, NULL),
(447, '24', 'JAMNAGAR', 'active', NULL, NULL),
(448, '24', 'JUNAGADH', 'active', NULL, NULL),
(449, '24', 'KACHCHH', 'active', NULL, NULL),
(450, '24', 'KHEDA', 'active', NULL, NULL),
(451, '24', 'MAHESANA', 'active', NULL, NULL),
(452, '24', 'NARMADA', 'active', NULL, NULL),
(453, '24', 'NAVSARI', 'active', NULL, NULL),
(454, '24', 'PANCH MAHALS', 'active', NULL, NULL),
(455, '24', 'PATAN', 'active', NULL, NULL),
(456, '24', 'PORBANDAR', 'active', NULL, NULL),
(457, '24', 'RAJKOT', 'active', NULL, NULL),
(458, '24', 'SABAR KANTHA', 'active', NULL, NULL),
(459, '24', 'SURAT', 'active', NULL, NULL),
(460, '24', 'SURENDRANAGAR', 'active', NULL, NULL),
(461, '24', 'VADODARA', 'active', NULL, NULL),
(462, '24', 'VALSAD', 'active', NULL, NULL),
(463, '38', 'DAMAN', 'active', NULL, NULL),
(464, '38', 'DIU', 'active', NULL, NULL),
(465, '38', 'DADRA AND NAGAR HAVELI', 'active', NULL, NULL),
(466, '27', 'AHMEDNAGAR', 'active', NULL, NULL),
(467, '27', 'AKOLA', 'active', NULL, NULL),
(468, '27', 'AMRAVATI', 'active', NULL, NULL),
(469, '27', 'AURANGABAD', 'active', NULL, NULL),
(470, '27', 'BEED', 'active', NULL, NULL),
(471, '27', 'BHANDARA', 'active', NULL, NULL),
(472, '27', 'BULDHANA', 'active', NULL, NULL),
(473, '27', 'CHANDRAPUR', 'active', NULL, NULL),
(474, '27', 'DHULE', 'active', NULL, NULL),
(475, '27', 'GADCHIROLI', 'active', NULL, NULL),
(476, '27', 'GONDIA', 'active', NULL, NULL),
(477, '27', 'HINGOLI', 'active', NULL, NULL),
(478, '27', 'JALGAON', 'active', NULL, NULL),
(479, '27', 'JALNA', 'active', NULL, NULL),
(480, '27', 'KOLHAPUR', 'active', NULL, NULL),
(481, '27', 'LATUR', 'active', NULL, NULL),
(482, '27', 'MUMBAI', 'active', NULL, NULL),
(483, '27', 'MUMBAI SUBURBAN', 'active', NULL, NULL),
(484, '27', 'NAGPUR', 'active', NULL, NULL),
(485, '27', 'NANDED', 'active', NULL, NULL),
(486, '27', 'NANDURBAR', 'active', NULL, NULL),
(487, '27', 'NASHIK', 'active', NULL, NULL),
(488, '27', 'OSMANABAD', 'active', NULL, NULL),
(489, '27', 'PARBHANI', 'active', NULL, NULL),
(490, '27', 'PUNE', 'active', NULL, NULL),
(491, '27', 'RAIGAD', 'active', NULL, NULL),
(492, '27', 'RATNAGIRI', 'active', NULL, NULL),
(493, '27', 'SANGLI', 'active', NULL, NULL),
(494, '27', 'SATARA', 'active', NULL, NULL),
(495, '27', 'SINDHUDURG', 'active', NULL, NULL),
(496, '27', 'SOLAPUR', 'active', NULL, NULL),
(497, '27', 'THANE', 'active', NULL, NULL),
(498, '27', 'WARDHA', 'active', NULL, NULL),
(499, '27', 'WASHIM', 'active', NULL, NULL),
(500, '27', 'YAVATMAL', 'active', NULL, NULL),
(501, '36', 'ADILABAD', 'active', NULL, NULL),
(502, '28', 'ANANTAPUR', 'active', NULL, NULL),
(503, '28', 'CHITTOOR', 'active', NULL, NULL),
(504, '28', 'Y.S.R.', 'active', NULL, NULL),
(505, '28', 'EAST GODAVARI', 'active', NULL, NULL),
(506, '28', 'GUNTUR', 'active', NULL, NULL),
(507, '36', 'HYDERABAD', 'active', NULL, NULL),
(508, '36', 'KARIMNAGAR', 'active', NULL, NULL),
(509, '36', 'KHAMMAM', 'active', NULL, NULL),
(510, '28', 'KRISHNA', 'active', NULL, NULL),
(511, '28', 'KURNOOL', 'active', NULL, NULL),
(512, '36', 'MAHABUBNAGAR', 'active', NULL, NULL),
(513, '36', 'MEDAK', 'active', NULL, NULL),
(514, '36', 'NALGONDA', 'active', NULL, NULL),
(515, '28', 'SPSR NELLORE', 'active', NULL, NULL),
(516, '36', 'NIZAMABAD', 'active', NULL, NULL),
(517, '28', 'PRAKASAM', 'active', NULL, NULL),
(518, '36', 'RANGA REDDY', 'active', NULL, NULL),
(519, '28', 'SRIKAKULAM', 'active', NULL, NULL),
(520, '28', 'VISAKHAPATANAM', 'active', NULL, NULL),
(521, '28', 'VIZIANAGARAM', 'active', NULL, NULL),
(522, '36', 'WARANGAL', 'active', NULL, NULL),
(523, '28', 'WEST GODAVARI', 'active', NULL, NULL),
(524, '29', 'BAGALKOTE', 'active', NULL, NULL),
(525, '29', 'BENGALURU URBAN', 'active', NULL, NULL),
(526, '29', 'BENGALURU RURAL', 'active', NULL, NULL),
(527, '29', 'BELAGAVI', 'active', NULL, NULL),
(528, '29', 'BALLARI', 'active', NULL, NULL),
(529, '29', 'BIDAR', 'active', NULL, NULL),
(530, '29', 'VIJAYAPURA', 'active', NULL, NULL),
(531, '29', 'CHAMARAJANAGARA', 'active', NULL, NULL),
(532, '29', 'CHIKKAMAGALURU', 'active', NULL, NULL),
(533, '29', 'CHITRADURGA', 'active', NULL, NULL),
(534, '29', 'DAKSHINA KANNADA', 'active', NULL, NULL),
(535, '29', 'DAVANGERE', 'active', NULL, NULL),
(536, '29', 'DHARWAD', 'active', NULL, NULL),
(537, '29', 'GADAG', 'active', NULL, NULL),
(538, '29', 'KALABURAGI', 'active', NULL, NULL),
(539, '29', 'HASSAN', 'active', NULL, NULL),
(540, '29', 'HAVERI', 'active', NULL, NULL),
(541, '29', 'KODAGU', 'active', NULL, NULL),
(542, '29', 'KOLAR', 'active', NULL, NULL),
(543, '29', 'KOPPAL', 'active', NULL, NULL),
(544, '29', 'MANDYA', 'active', NULL, NULL),
(545, '29', 'MYSURU', 'active', NULL, NULL),
(546, '29', 'RAICHUR', 'active', NULL, NULL),
(547, '29', 'SHIVAMOGGA', 'active', NULL, NULL),
(548, '29', 'TUMAKURU', 'active', NULL, NULL),
(549, '29', 'UDUPI', 'active', NULL, NULL),
(550, '29', 'UTTARA KANNADA', 'active', NULL, NULL),
(551, '30', 'NORTH GOA', 'active', NULL, NULL),
(552, '30', 'SOUTH GOA', 'active', NULL, NULL),
(553, '31', 'LAKSHADWEEP DISTRICT', 'active', NULL, NULL),
(554, '32', 'ALAPPUZHA', 'active', NULL, NULL),
(555, '32', 'ERNAKULAM', 'active', NULL, NULL),
(556, '32', 'IDUKKI', 'active', NULL, NULL),
(557, '32', 'KANNUR', 'active', NULL, NULL),
(558, '32', 'KASARAGOD', 'active', NULL, NULL),
(559, '32', 'KOLLAM', 'active', NULL, NULL),
(560, '32', 'KOTTAYAM', 'active', NULL, NULL),
(561, '32', 'KOZHIKODE', 'active', NULL, NULL),
(562, '32', 'MALAPPURAM', 'active', NULL, NULL),
(563, '32', 'PALAKKAD', 'active', NULL, NULL),
(564, '32', 'PATHANAMTHITTA', 'active', NULL, NULL),
(565, '32', 'THIRUVANANTHAPURAM', 'active', NULL, NULL),
(566, '32', 'THRISSUR', 'active', NULL, NULL),
(567, '32', 'WAYANAD', 'active', NULL, NULL),
(568, '33', 'CHENNAI', 'active', NULL, NULL),
(569, '33', 'COIMBATORE', 'active', NULL, NULL),
(570, '33', 'CUDDALORE', 'active', NULL, NULL),
(571, '33', 'DHARMAPURI', 'active', NULL, NULL),
(572, '33', 'DINDIGUL', 'active', NULL, NULL),
(573, '33', 'ERODE', 'active', NULL, NULL),
(574, '33', 'KANCHIPURAM', 'active', NULL, NULL),
(575, '33', 'KANNIYAKUMARI', 'active', NULL, NULL),
(576, '33', 'KARUR', 'active', NULL, NULL),
(577, '33', 'KRISHNAGIRI', 'active', NULL, NULL),
(578, '33', 'MADURAI', 'active', NULL, NULL),
(579, '33', 'NAGAPATTINAM', 'active', NULL, NULL),
(580, '33', 'NAMAKKAL', 'active', NULL, NULL),
(581, '33', 'PERAMBALUR', 'active', NULL, NULL),
(582, '33', 'PUDUKKOTTAI', 'active', NULL, NULL),
(583, '33', 'RAMANATHAPURAM', 'active', NULL, NULL),
(584, '33', 'SALEM', 'active', NULL, NULL),
(585, '33', 'SIVAGANGA', 'active', NULL, NULL),
(586, '33', 'THANJAVUR', 'active', NULL, NULL),
(587, '33', 'THE NILGIRIS', 'active', NULL, NULL),
(588, '33', 'THENI', 'active', NULL, NULL),
(589, '33', 'THIRUVALLUR', 'active', NULL, NULL),
(590, '33', 'THIRUVARUR', 'active', NULL, NULL),
(591, '33', 'TIRUCHIRAPPALLI', 'active', NULL, NULL),
(592, '33', 'TIRUNELVELI', 'active', NULL, NULL),
(593, '33', 'TIRUVANNAMALAI', 'active', NULL, NULL),
(594, '33', 'TUTICORIN', 'active', NULL, NULL),
(595, '33', 'VELLORE', 'active', NULL, NULL),
(596, '33', 'VILLUPURAM', 'active', NULL, NULL),
(597, '33', 'VIRUDHUNAGAR', 'active', NULL, NULL),
(598, '34', 'KARAIKAL', 'active', NULL, NULL),
(599, '34', 'MAHE', 'active', NULL, NULL),
(600, '34', 'PONDICHERRY', 'active', NULL, NULL),
(601, '34', 'YANAM', 'active', NULL, NULL),
(602, '35', 'SOUTH ANDAMANS', 'active', NULL, NULL),
(603, '35', 'NICOBARS', 'active', NULL, NULL),
(604, '6', 'NUH', 'active', NULL, NULL),
(605, '3', 'BARNALA', 'active', NULL, NULL),
(606, '20', 'KHUNTI', 'active', NULL, NULL),
(607, '20', 'RAMGARH', 'active', NULL, NULL),
(608, '3', 'S.A.S Nagar', 'active', NULL, NULL),
(609, '3', 'Tarn Taran', 'active', NULL, NULL),
(610, '33', 'Ariyalur', 'active', NULL, NULL),
(611, '10', 'ARWAL', 'active', NULL, NULL),
(612, '18', 'CHIRANG', 'active', NULL, NULL),
(613, '13', 'PEREN', 'active', NULL, NULL),
(614, '13', 'KIPHIRE', 'active', NULL, NULL),
(615, '13', 'LONGLENG', 'active', NULL, NULL),
(616, '18', 'BAKSA', 'active', NULL, NULL),
(617, '18', 'UDALGURI', 'active', NULL, NULL),
(618, '18', 'KAMRUP METRO', 'active', NULL, NULL),
(619, '6', 'PALWAL', 'active', NULL, NULL),
(620, '1', 'KISHTWAR', 'active', NULL, NULL),
(621, '1', 'RAMBAN', 'active', NULL, NULL),
(622, '1', 'KULGAM', 'active', NULL, NULL),
(623, '1', 'BANDIPORA', 'active', NULL, NULL),
(624, '1', 'SAMBA', 'active', NULL, NULL),
(625, '1', 'SHOPIAN', 'active', NULL, NULL),
(626, '1', 'GANDERBAL', 'active', NULL, NULL),
(627, '1', 'REASI', 'active', NULL, NULL),
(628, '12', 'ANJAW', 'active', NULL, NULL),
(629, '8', 'PRATAPGARH', 'active', NULL, NULL),
(630, '29', 'CHIKKABALLAPURA', 'active', NULL, NULL),
(631, '29', 'RAMANAGARA', 'active', NULL, NULL),
(632, '35', 'NORTH AND MIDDLE ANDAMAN', 'active', NULL, NULL),
(633, '9', 'Kasganj', 'active', NULL, NULL),
(634, '33', 'TIRUPPUR', 'active', NULL, NULL),
(635, '29', 'YADGIR', 'active', NULL, NULL),
(636, '22', 'BIJAPUR', 'active', NULL, NULL),
(637, '22', 'NARAYANPUR', 'active', NULL, NULL),
(638, '23', 'SINGRAULI', 'active', NULL, NULL),
(639, '23', 'ALIRAJPUR', 'active', NULL, NULL),
(640, '9', 'Amethi', 'active', NULL, NULL),
(641, '24', 'TAPI', 'active', NULL, NULL),
(642, '22', 'SUKMA', 'active', NULL, NULL),
(643, '22', 'KONDAGAON', 'active', NULL, NULL),
(644, '22', 'BALODA BAZAR', 'active', NULL, NULL),
(645, '22', 'GARIYABAND', 'active', NULL, NULL),
(646, '22', 'BALOD', 'active', NULL, NULL),
(647, '22', 'MUNGELI', 'active', NULL, NULL),
(648, '22', 'SURAJPUR', 'active', NULL, NULL),
(649, '22', 'BALRAMPUR', 'active', NULL, NULL),
(650, '22', 'BEMETARA', 'active', NULL, NULL),
(651, '3', 'FAZILKA', 'active', NULL, NULL),
(652, '16', 'Khowai', 'active', NULL, NULL),
(653, '16', 'Sepahijala', 'active', NULL, NULL),
(654, '16', 'Gomati', 'active', NULL, NULL),
(655, '16', 'Unakoti', 'active', NULL, NULL),
(656, '17', 'NORTH GARO HILLS', 'active', NULL, NULL),
(657, '17', 'EAST JAINTIA HILLS', 'active', NULL, NULL),
(658, '17', 'SOUTH WEST KHASI HILLS', 'active', NULL, NULL),
(659, '9', 'SAMBHAL', 'active', NULL, NULL),
(660, '9', 'SHAMLI', 'active', NULL, NULL),
(661, '9', 'HAPUR', 'active', NULL, NULL),
(662, '3', 'PATHANKOT', 'active', NULL, NULL),
(663, '17', 'SOUTH WEST GARO HILLS', 'active', NULL, NULL),
(664, '19', 'Alipurduar', 'active', NULL, NULL),
(665, '27', 'PALGHAR', 'active', NULL, NULL),
(666, '12', 'LONGDING', 'active', NULL, NULL),
(667, '23', 'AGAR MALWA', 'active', NULL, NULL),
(668, '24', 'CHHOTAUDEPUR', 'active', NULL, NULL),
(669, '24', 'Mahisagar', 'active', NULL, NULL),
(670, '7', 'South East', 'active', NULL, NULL),
(671, '7', 'SHAHDARA', 'active', NULL, NULL),
(672, '24', 'ARVALLI', 'active', NULL, NULL),
(673, '24', 'MORBI', 'active', NULL, NULL),
(674, '24', 'DEVBHUMI DWARKA', 'active', NULL, NULL),
(675, '24', 'GIR SOMNATH', 'active', NULL, NULL),
(676, '24', 'BOTAD', 'active', NULL, NULL),
(677, '12', 'KRA DAADI', 'active', NULL, NULL),
(678, '12', 'NAMSAI', 'active', NULL, NULL),
(679, '12', 'SIANG', 'active', NULL, NULL),
(680, '36', 'Nirmal', 'active', NULL, NULL),
(681, '36', 'Jagitial', 'active', NULL, NULL),
(682, '36', 'PEDDAPALLI', 'active', NULL, NULL),
(683, '36', 'RAJANNA SIRCILLA', 'active', NULL, NULL),
(684, '36', 'MANCHERIAL', 'active', NULL, NULL),
(685, '36', 'KAMAREDDY', 'active', NULL, NULL),
(686, '36', 'HANUMAKONDA', 'active', NULL, NULL),
(687, '36', 'JAYASHANKAR BHUPALAPALLY', 'active', NULL, NULL),
(688, '36', 'MAHABUBABAD', 'active', NULL, NULL),
(689, '36', 'JANGOAN', 'active', NULL, NULL),
(690, '36', 'BHADRADRI KOTHAGUDEM', 'active', NULL, NULL),
(691, '36', 'SANGAREDDY', 'active', NULL, NULL),
(692, '36', 'SIDDIPET', 'active', NULL, NULL),
(693, '36', 'WANAPARTHY', 'active', NULL, NULL),
(694, '36', 'NAGARKURNOOL', 'active', NULL, NULL),
(695, '36', 'JOGULAMBA GADWAL', 'active', NULL, NULL),
(696, '36', 'SURYAPET', 'active', NULL, NULL),
(697, '36', 'YADADRI BHUVANAGIRI', 'active', NULL, NULL),
(698, '36', 'VIKARABAD', 'active', NULL, NULL),
(699, '36', 'KUMURAM BHEEM ASIFABAD', 'active', NULL, NULL),
(700, '36', 'MEDCHAL MALKAJGIRI', 'active', NULL, NULL),
(701, '6', 'CHARKI DADRI', 'active', NULL, NULL),
(702, '19', 'KALIMPONG', 'active', NULL, NULL),
(703, '19', 'Jhargram', 'active', NULL, NULL),
(704, '19', 'PASCHIM BARDHAMAN', 'active', NULL, NULL),
(705, '18', 'Biswanath', 'active', NULL, NULL),
(706, '18', 'MAJULI', 'active', NULL, NULL),
(707, '18', 'SOUTH SALMARA MANCACHAR', 'active', NULL, NULL),
(708, '18', 'CHARAIDEO', 'active', NULL, NULL),
(709, '18', 'HOJAI', 'active', NULL, NULL),
(710, '18', 'WEST KARBI ANGLONG', 'active', NULL, NULL),
(711, '14', 'KAKCHING', 'active', NULL, NULL),
(712, '14', 'KANGPOKPI', 'active', NULL, NULL),
(713, '14', 'JIRIBAM', 'active', NULL, NULL),
(714, '14', 'NONEY', 'active', NULL, NULL),
(715, '14', 'PHERZAWL', 'active', NULL, NULL),
(716, '14', 'TENGNOUPAL', 'active', NULL, NULL),
(717, '14', 'KAMJONG', 'active', NULL, NULL),
(718, '12', 'KAMLE', 'active', NULL, NULL),
(719, '12', 'LOWER SIANG', 'active', NULL, NULL),
(720, '36', 'Mulugu', 'active', NULL, NULL),
(721, '36', 'Narayanpet', 'active', NULL, NULL),
(722, '23', 'Niwari', 'active', NULL, NULL),
(723, '12', 'PAKKE KESSANG', 'active', NULL, NULL),
(724, '12', 'LEPARADA', 'active', NULL, NULL),
(725, '12', 'SHI YOMI', 'active', NULL, NULL),
(726, '15', 'Hnahthial', 'active', NULL, NULL),
(727, '15', 'SAITUAL', 'active', NULL, NULL),
(728, '15', 'KHAWZAWL', 'active', NULL, NULL),
(729, '33', 'KALLAKURICHI', 'active', NULL, NULL),
(730, '33', 'CHENGALPATTU', 'active', NULL, NULL),
(731, '33', 'Ranipet', 'active', NULL, NULL),
(732, '33', 'Tirupathur', 'active', NULL, NULL),
(733, '33', 'TENKASI', 'active', NULL, NULL),
(734, '22', 'Gaurella Pendra Marwahi', 'active', NULL, NULL),
(735, '33', 'Mayiladuthurai', 'active', NULL, NULL),
(736, '13', 'Noklak', 'active', NULL, NULL),
(737, '3', 'MALERKOTLA', 'active', NULL, NULL),
(738, '29', 'VIJAYANAGAR', 'active', NULL, NULL),
(739, '18', 'BAJALI', 'active', NULL, NULL),
(740, '17', 'EASTERN WEST KHASI HILLS', 'active', NULL, NULL),
(741, '11', 'Pakyong', 'active', NULL, NULL),
(742, '11', 'Soreng', 'active', NULL, NULL),
(743, '28', 'Parvathipuram Manyam', 'active', NULL, NULL),
(744, '28', 'Anakapalli', 'active', NULL, NULL),
(745, '28', 'Alluri Sitharama Raju', 'active', NULL, NULL),
(746, '28', 'Kakinada', 'active', NULL, NULL),
(747, '28', 'Konaseema', 'active', NULL, NULL),
(748, '28', 'Eluru', 'active', NULL, NULL),
(749, '28', 'NTR', 'active', NULL, NULL),
(750, '28', 'Bapatla', 'active', NULL, NULL),
(751, '28', 'Palnadu', 'active', NULL, NULL),
(752, '28', 'Tirupati', 'active', NULL, NULL),
(753, '28', 'Annamayya', 'active', NULL, NULL),
(754, '28', 'Sri Sathya Sai', 'active', NULL, NULL),
(755, '28', 'Nandyal', 'active', NULL, NULL),
(756, '18', 'TAMULPUR', 'active', NULL, NULL),
(757, '13', 'Tseminyu', 'active', NULL, NULL),
(758, '13', 'Chumoukedima', 'active', NULL, NULL),
(759, '22', 'KHAIRGARH CHHUIKHADAN GANDAI', 'active', NULL, NULL),
(760, '22', 'MANENDRAGARH CHIRIMIRI BHARATPUR', 'active', NULL, NULL),
(761, '22', 'MOHLA MANPUR AMBAGARH CHOUKI', 'active', NULL, NULL),
(762, '22', 'SAKTI', 'active', NULL, NULL),
(763, '22', 'SARANGARH BILAIGARH', 'active', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `facebooks`
--

CREATE TABLE `facebooks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `posts` int(11) NOT NULL DEFAULT 0,
  `followers` bigint(20) NOT NULL DEFAULT 0,
  `engagement` bigint(20) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `ladding_pages`
--

CREATE TABLE `ladding_pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Inactive',
  `robots` enum('index','noindex') NOT NULL DEFAULT 'noindex',
  `image` varchar(255) DEFAULT NULL,
  `tags` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ladding_pages`
--

INSERT INTO `ladding_pages` (`id`, `title`, `slug`, `meta_description`, `meta_keywords`, `description`, `status`, `robots`, `image`, `tags`, `created_at`, `updated_at`) VALUES
(4, 'The City Through My Len', 's-s-s', 'The City Through My Len', 'The City Through My Len', '<h2>The City Through My Lens</h2>\r\n\r\n<p>For over 6 years, I&#39;ve been documenting the most authentic and exciting experiences across Delhi&#39;s vibrant neighborhoods.</p>\r\n\r\n<p>My journey began as a photography student at Delhi University, capturing street scenes in Chandni Chowk. What started as a personal passion quickly grew into a full-time career as I discovered my unique ability to spot emerging trends before they hit the mainstream.</p>\r\n\r\n<p>Today, I partner with both established brands and hidden local gems to create content that resonates with an audience craving&nbsp;<strong>authenticity</strong>&nbsp;and&nbsp;<strong>exclusivity</strong>. My followers trust my recommendations because I only share places and experiences I genuinely love.</p>\r\n\r\n<p>From heritage walks in Old Delhi to modern cafes in Hauz Khas, I&#39;m committed to showcasing the diverse tapestry of experiences that make Delhi the most dynamic city in India.</p>', 'Inactive', 'noindex', 'the-city-through-my-len-1768858750.avif', 'YouTube', '2026-01-19 07:49:03', '2026-01-19 16:09:10');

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
(1, '2025_10_11_110207_create_categories_table', 1),
(2, '0001_01_01_000000_create_users_table', 2),
(3, '0001_01_01_000001_create_cache_table', 2),
(4, '0001_01_01_000002_create_jobs_table', 2),
(5, '2025_10_11_072219_create_admins_table', 2),
(6, '2025_10_11_072248_create_vendors_table', 2),
(7, '2025_10_11_110339_create_products_table', 2),
(8, '2025_10_11_110434_create_carts_table', 2),
(9, '2025_10_11_194712_create_user_details_table', 2),
(10, '2025_10_11_194742_create_vendor_details_table', 2),
(11, '2025_10_11_224141_create_addresses_table', 3),
(12, '2025_10_11_225340_create_payments_table', 3),
(13, '2025_10_11_225545_create_orders_table', 3),
(15, '2026_01_19_111135_create_ladding_pages_table', 4),
(20, '2026_01_21_164853_create_facebooks_table', 5),
(21, '2026_01_29_092802_create_payments_table', 5),
(22, '2026_02_05_231012_create_states_table', 6),
(23, '2026_02_06_000623_create_districts_table', 7);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('dushyantkumar02013@gmail.com', '$2y$12$kVncc8NoqyhqdZhpqauHtusQbyXsKeECVGjrv.2TmD8kLx90PlS0a', '2026-01-25 16:46:25');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `payment_id` varchar(255) NOT NULL,
  `amount` int(11) NOT NULL,
  `currency` varchar(255) NOT NULL,
  `transaction_id` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `user_id`, `payment_id`, `amount`, `currency`, `transaction_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 8, 'pay_S9eOW7XpYUIzUk', 10, 'INR', 'pay_S9eOW7XpYUIzUk', 'authorized', '2026-01-29 04:20:37', '2026-01-29 04:20:37'),
(2, 8, 'pay_S9efTACgqteH4a', 10, 'INR', 'XYZTR20260129KDKVCU', 'authorized', '2026-01-29 04:35:22', '2026-01-29 04:35:22'),
(3, 8, 'pay_S9elBtWSeaAawc', 10, 'INR', 'XYZTR202601291010480ZJOT5', 'authorized', '2026-01-29 04:40:48', '2026-01-29 04:40:48'),
(4, 8, 'pay_S9fYL57WsrKxAi', 10, 'INR', 'XYZTR20260129105719EHYV5D', 'authorized', '2026-01-29 05:27:19', '2026-01-29 05:27:19'),
(5, 8, 'pay_S9fhT5CRJnhev5', 10, 'INR', 'XYZTR20260129110557VJVCGL', 'authorized', '2026-01-29 05:35:57', '2026-01-29 05:35:57'),
(6, 8, 'pay_S9fj3WKGyoG1MJ', 10, 'INR', 'XYZTR20260129110730I19RPQ', 'authorized', '2026-01-29 05:37:30', '2026-01-29 05:37:30');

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
('lOK5AklHIiaTH7uO8MqK0t8mhjoEp3TgLQkUiIs6', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoidDFTUnB6NFFNakhiV1JrbHZVancyZU9yUUJkbEV2RElxZTdjenJFYiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9icmFuZC9maW5kLWluZmx1ZW5jZXIiO3M6NToicm91dGUiO3M6MjI6InZlbmRvci5maW5kLWluZmx1ZW5jZXIiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjU6InN0YXRlIjtzOjQwOiJPd1daVmFmTWRTQXB0R2xCVFhYbDVnajJzUThneVNQWnBINjZIWHZLIjtzOjUzOiJsb2dpbl92ZW5kb3JfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo3O30=', 1770328559);

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

CREATE TABLE `states` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `states`
--

INSERT INTO `states` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'JAMMU AND KASHMIR', 'active', NULL, NULL),
(2, 'HIMACHAL PRADESH', 'active', NULL, NULL),
(3, 'PUNJAB', 'active', NULL, NULL),
(4, 'CHANDIGARH', 'active', NULL, NULL),
(5, 'UTTARAKHAND', 'active', NULL, NULL),
(6, 'HARYANA', 'active', NULL, NULL),
(7, 'DELHI', 'active', NULL, NULL),
(8, 'RAJASTHAN', 'active', NULL, NULL),
(9, 'UTTAR PRADESH', 'active', NULL, NULL),
(10, 'BIHAR', 'active', NULL, NULL),
(11, 'SIKKIM', 'active', NULL, NULL),
(12, 'ARUNACHAL PRADESH', 'active', NULL, NULL),
(13, 'NAGALAND', 'active', NULL, NULL),
(14, 'MANIPUR', 'active', NULL, NULL),
(15, 'MIZORAM', 'active', NULL, NULL),
(16, 'TRIPURA', 'active', NULL, NULL),
(17, 'MEGHALAYA', 'active', NULL, NULL),
(18, 'ASSAM', 'active', NULL, NULL),
(19, 'WEST BENGAL', 'active', NULL, NULL),
(20, 'JHARKHAND', 'active', NULL, NULL),
(21, 'ODISHA', 'active', NULL, NULL),
(22, 'CHHATTISGARH', 'active', NULL, NULL),
(23, 'MADHYA PRADESH', 'active', NULL, NULL),
(24, 'GUJARAT', 'active', NULL, NULL),
(27, 'MAHARASHTRA', 'active', NULL, NULL),
(28, 'ANDHRA PRADESH', 'active', NULL, NULL),
(29, 'KARNATAKA', 'active', NULL, NULL),
(30, 'GOA', 'active', NULL, NULL),
(31, 'LAKSHADWEEP', 'active', NULL, NULL),
(32, 'KERALA', 'active', NULL, NULL),
(33, 'TAMIL NADU', 'active', NULL, NULL),
(34, 'PUDUCHERRY', 'active', NULL, NULL),
(35, 'ANDAMAN AND NICOBAR ISLANDS', 'active', NULL, NULL),
(36, 'TELANGANA', 'active', NULL, NULL),
(37, 'LADAKH', 'active', NULL, NULL),
(38, 'THE DADRA AND NAGAR HAVELI AND DAMAN AND DIU', 'active', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(70) NOT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `email` varchar(50) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `status` enum('active','Inactive') NOT NULL DEFAULT 'active',
  `password` varchar(255) NOT NULL,
  `payment_status` enum('pending','completed') NOT NULL DEFAULT 'pending',
  `payment_at` datetime DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `category` text DEFAULT NULL,
  `last_interaction_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `otp_expires_at` timestamp NULL DEFAULT NULL,
  `youtube_videos` int(11) DEFAULT 0,
  `youtube_subscribers` int(11) DEFAULT 0,
  `youtube_views` int(11) DEFAULT 0,
  `x_tweets` int(11) DEFAULT 0,
  `x_followers` int(11) DEFAULT 0,
  `x_engagement` int(11) DEFAULT 0,
  `insta_posts` int(11) DEFAULT 0,
  `insta_followers` int(11) DEFAULT 0,
  `insta_engagement` int(11) DEFAULT 0,
  `facebook_posts` int(11) DEFAULT 0,
  `facebook_followers` int(11) DEFAULT 0,
  `facebook_engagement` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `profile_photo`, `email`, `phone`, `status`, `password`, `payment_status`, `payment_at`, `bio`, `category`, `last_interaction_at`, `deleted_at`, `email_verified_at`, `remember_token`, `otp`, `google_id`, `otp_expires_at`, `youtube_videos`, `youtube_subscribers`, `youtube_views`, `x_tweets`, `x_followers`, `x_engagement`, `insta_posts`, `insta_followers`, `insta_engagement`, `facebook_posts`, `facebook_followers`, `facebook_engagement`, `created_at`, `updated_at`) VALUES
(1, 'Amit', NULL, 'amit@gmail.com', '097654321', 'active', '$2y$12$1pLRq8pMlB6RNp4ZUJQj0.X7N3A/KMXH0/nm41f9SMLMmHFSd7VbW', 'pending', NULL, 'lkjgfdsa', 'News', '2026-01-15 13:10:42', '2026-01-15 13:10:45', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL),
(6, 'Makul Kumar', NULL, 'makulvaidaan@gmail.com', '9987654321', 'active', '$2y$12$IbBOtMRVSBjG91bFjx3DGeswMrxA4p2lHAh6WcpWUBMxZ.AQFEWTy', 'pending', NULL, NULL, 'News , Tech', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-12-15 15:52:23', '2025-12-15 15:52:23'),
(12, 'Ramesh', NULL, 'ramesh@gmail.com', NULL, 'active', '$2y$12$KR3/YFJfC1Q2CJClS1Qj0.BRLxld0XfAIPcq9WmCZA/4u8/Em6aq2', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2026-01-21 11:37:32', '2026-01-21 11:37:32'),
(15, 'Dushyant Kumar Developer', NULL, 'rehaiali1649@gmail.com', NULL, 'active', '$2y$12$QuBiw9vxx6UqGQZmXm0yKOfp9XjMJSj.K1qnn22Fq2ZcGGfWvuLmO', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '108431824321691113758', NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2026-02-05 17:21:30', '2026-02-05 17:21:30'),
(16, 'Dushyant Kumar', NULL, 'dushyantkumar02013@gmail.com', NULL, 'active', '$2y$12$Qvf3Narjq0eplyQMVgGOo.CWKgWKxKbm4tVpE0BNyXj4f61ypMm6m', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '106297794651872811863', NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2026-02-05 17:22:19', '2026-02-05 17:22:19'),
(17, 'developer dushyant', NULL, 'developerdushyant2013@gmail.com', NULL, 'active', '$2y$12$iB/D05pYUBZgbEHGcJtKaOlGpQCV1/dG5YK.ipC.Jq/EWNFCw8PB.', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '114351338443366955756', NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2026-02-05 09:28:00', '2026-02-05 09:28:00');

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

CREATE TABLE `vendors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(70) NOT NULL,
  `email` varchar(50) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `status` enum('active','Inactive') NOT NULL DEFAULT 'Inactive',
  `password` varchar(255) NOT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendors`
--

INSERT INTO `vendors` (`id`, `name`, `email`, `phone`, `status`, `password`, `company_name`, `google_id`, `deleted_at`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Vendor User', 'vendor@example.com', '+1234567890', 'active', '$2y$12$a9aer17hGJD6Hex38jEcbufl7.EPFtOL6RgjWpoqjPTiEzztfpJJa', 'Vendor Company', NULL, NULL, NULL, NULL, '2025-10-11 15:11:03', '2025-10-11 15:11:03'),
(2, 'dushyant', 'dushyantkumar02013@gmail.com', '06387153302', 'active', '$2y$12$zXQmcL3tH3BBnZCyKycIf.m9gutXKufNdR2m0uQJD5HvTShqq4SCi', 'brand', NULL, NULL, NULL, NULL, '2025-12-07 15:46:29', '2025-12-07 15:46:29'),
(6, 'Dushyant Kumar Developer', 'rehaiali1649@gmail.com', NULL, 'Inactive', '$2y$12$efVfeQH68ciM7F8eqH64tO7hxBFPU8djmeUxsYTqXy.NfrNYpCYSe', NULL, '108431824321691113758', NULL, NULL, '3XqXJGZ2Iq6f0s2n9VOXWdpn24c548uJWez25orqqwKLvxx1j3VgQLN9XHlw', '2026-02-05 11:22:20', '2026-02-05 11:22:20'),
(7, 'developer dushyant', 'developerdushyant2013@gmail.com', NULL, 'Inactive', '$2y$12$ic8wfQYLNVtUoa4w1MkTee3RJfoqC6JYxknjG1phN.wlLOQiAu8se', NULL, '114351338443366955756', NULL, NULL, 'nCpy1WRSeSQpzBwM39gIYfa5aRA5RiQPll5m0z1DHb1UyC1A21ILKXVTj3PF', '2026-02-05 13:58:32', '2026-02-05 13:58:32');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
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
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `districts`
--
ALTER TABLE `districts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `facebooks`
--
ALTER TABLE `facebooks`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `ladding_pages`
--
ALTER TABLE `ladding_pages`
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
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_transaction_id_unique` (`transaction_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `states`
--
ALTER TABLE `states`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vendors_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `districts`
--
ALTER TABLE `districts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=764;

--
-- AUTO_INCREMENT for table `facebooks`
--
ALTER TABLE `facebooks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
-- AUTO_INCREMENT for table `ladding_pages`
--
ALTER TABLE `ladding_pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `states`
--
ALTER TABLE `states`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
