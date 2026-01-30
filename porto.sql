-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 30, 2026 at 08:06 AM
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
-- Database: `porto`
--

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `activity_type` enum('school','hobby','achievement','project') NOT NULL,
  `icon` varchar(50) DEFAULT 'fas fa-star',
  `date` date NOT NULL,
  `location` varchar(100) DEFAULT NULL,
  `details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`details`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activities`
--

INSERT INTO `activities` (`id`, `title`, `description`, `activity_type`, `icon`, `date`, `location`, `details`, `created_at`) VALUES
(3, 'Praktikum VirtualBox', 'Melakukan instalasi dan konfigurasi virtual machine untuk mata pelajaran Sistem Operasi.', 'school', 'fas fa-desktop', '2024-01-10', 'Lab Komputer', '{\"subject\": \"Sistem Operasi\", \"tools\": \"VirtualBox, Ubuntu ISO\", \"duration\": \"4 jam\"}', '2026-01-28 03:58:48'),
(5, 'Proyek Web Studio', 'Menyelesaikan proyek web studio sebagai tugas akhir mata pelajaran Pemrograman Web.', 'project', 'fas fa-laptop-code', '2024-01-20', 'Sekolah', '{\"grade\": \"A\", \"technologies\": \"HTML, CSS, JavaScript, PHP\", \"duration\": \"2 minggu\"}', '2026-01-28 03:58:48');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `portfolio_projects`
--

CREATE TABLE `portfolio_projects` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `category` enum('web','app','design','school','activity') NOT NULL,
  `description` text NOT NULL,
  `media_type` enum('image','youtube','video') DEFAULT 'image',
  `media_url` varchar(500) DEFAULT NULL,
  `youtube_id` varchar(50) DEFAULT NULL,
  `tags` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`tags`)),
  `project_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `portfolio_projects`
--

INSERT INTO `portfolio_projects` (`id`, `title`, `category`, `description`, `media_type`, `media_url`, `youtube_id`, `tags`, `project_date`, `created_at`, `updated_at`, `is_active`) VALUES
(1, 'Web Studio', 'web', 'Prototype web tentang studio perwibuan dan bawu bawang. Website dengan desain modern dan responsive.', 'youtube', '', 'nWTaLom1jcQ', '[\"Web Design\", \"UI/UX\", \"Prototype\", \"HTML/CSS\"]', '2024-01-15', '2026-01-28 03:58:48', '2026-01-28 04:41:25', 1),
(2, 'Web Administrasi Sekolah', 'web', 'Sistem administrasi sekolah dengan fitur lengkap: data siswa, guru, nilai, dan keuangan.', 'youtube', NULL, 'PeTyp4Rp5MI', '[\"PHP\", \"MySQL\", \"Bootstrap\", \"School System\"]', '2024-02-20', '2026-01-28 03:58:48', '2026-01-28 04:48:28', 1),
(3, 'System Polling App', 'app', 'Aplikasi mobile untuk polling dan voting dengan hasil real-time. Dibuat dengan Java Android.', 'youtube', NULL, 'CaKIZNagDuw', '[\"Phython\", \"Logic\", \"App\"]', '2024-03-10', '2026-01-28 03:58:48', '2026-01-28 06:22:41', 1),
(4, 'Virtual Box Tutorial', 'school', 'Video tutorial instalasi dan konfigurasi VirtualBox untuk praktikum sistem operasi.', 'video', 'assets/videos/virtualbox.mp4', '', '[\"Tutorial\", \"Virtualization\", \"Windows\"]', '2024-01-05', '2026-01-28 03:58:48', '2026-01-28 06:21:30', 1),
(5, 'Futsal Competition', 'activity', 'Video highlight kompetisi futsal antar grup.', 'youtube', NULL, 'FyhEAp3qeRc', '[\"Sports\", \"Futsal\", \"Competition\", \"School Activity\"]', '2024-02-28', '2026-01-28 03:58:48', '2026-01-28 05:11:42', 1),
(6, 'Swimming Vlog', 'activity', 'Vlog dokumentasi kegiatan renang bulanan.', 'youtube', NULL, 'oIQ0PlEV-Xw', '[\"Sports\", \"Swimming\", \"Vlog\", \"Editing\"]', '2024-03-15', '2026-01-28 03:58:48', '2026-01-28 05:54:32', 1),
(19, 'User dan Admin System', 'web', 'Membuat sistem pembagian hak akses admin dan user menggunakan PHP dan MySQL.', 'youtube', NULL, 'T5i4PaU9gcg', '[\"Tutorial\", \"PHP\", \"MySQL\"]', NULL, '2026-01-28 06:00:21', '2026-01-28 06:23:34', 1);

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` int(11) NOT NULL,
  `skill_name` varchar(100) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `proficiency` int(11) DEFAULT 50,
  `icon` varchar(50) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `skill_name`, `category`, `proficiency`, `icon`, `display_order`, `is_active`) VALUES
(1, 'HTML/CSS', 'Web Development', 90, 'fab fa-html5', 0, 1),
(2, 'JavaScript', 'Web Development', 75, 'fab fa-js-square', 0, 1),
(3, 'PHP', 'Web Development', 85, 'fab fa-php', 0, 1),
(4, 'MySQL', 'Database', 83, 'fas fa-database', 0, 1),
(5, 'UI/UX Design', 'Design', 70, 'fas fa-palette', 0, 1),
(6, 'Video Editing', 'Multimedia', 82, 'fas fa-video', 0, 1),
(7, 'Basketball', 'Sports', 67, 'fas fa-basketball-ball', 0, 1),
(8, 'Leadership', 'Soft Skills', 80, 'fas fa-users', 0, 1),
(25, 'Futsal', 'Soft Skills', 63, 'fas fa-soccer-ball', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `social_links`
--

CREATE TABLE `social_links` (
  `id` int(11) NOT NULL,
  `platform` varchar(50) NOT NULL,
  `icon` varchar(50) NOT NULL,
  `url` varchar(300) NOT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `social_links`
--

INSERT INTO `social_links` (`id`, `platform`, `icon`, `url`, `display_order`, `is_active`) VALUES
(1, 'YouTube', 'fab fa-youtube', 'https://youtube.com/@el.jundyy', 0, 1),
(2, 'Instagram', 'fab fa-instagram', 'https://instagram.com/el.jundyy_', 0, 1),
(3, 'TikTok', 'fab fa-tiktok', 'https://tiktok.com/', 0, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_type` (`activity_type`),
  ADD KEY `idx_date` (`date`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_read` (`is_read`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `portfolio_projects`
--
ALTER TABLE `portfolio_projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_category` (`category`),
  ADD KEY `idx_active` (`is_active`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `social_links`
--
ALTER TABLE `social_links`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `portfolio_projects`
--
ALTER TABLE `portfolio_projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `social_links`
--
ALTER TABLE `social_links`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
