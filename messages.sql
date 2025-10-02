-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 02, 2025 at 01:52 PM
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
-- Database: `coffee_app`
--

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(50) NOT NULL,
  `lang` varchar(10) NOT NULL DEFAULT 'vi',
  `content` varchar(255) NOT NULL,
  `type` enum('success','error','info','warning') NOT NULL DEFAULT 'info',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `code`, `lang`, `content`, `type`, `created_at`, `updated_at`) VALUES
(1, '0001', 'vi', 'Đăng nhập thành công!', 'info', NULL, NULL),
(2, '0002', 'vi', 'Đăng nhập thất bại!', 'info', NULL, NULL),
(3, '0003', 'vi', 'Đăng ký tài khoản thành công!', 'info', NULL, NULL),
(4, '0004', 'vi', 'Đăng ký tài khoản thất bại!', 'info', NULL, NULL),
(5, '0005', 'vi', 'Đăng xuất thành công!', 'info', NULL, NULL),
(6, '0403', 'vi', 'Token không hợp lệ hoặc đã hết hạn.', 'info', NULL, NULL),
(7, '0404', 'vi', 'Đã xảy ra lỗi hệ thống, vui lòng liên hệ Admin.', 'info', NULL, NULL),
(8, '0100', 'vi', 'Thành công!', 'info', NULL, NULL),
(9, '0101', 'vi', 'Thất bại.', 'info', NULL, NULL),
(10, '0405', 'vi', 'Không tìm thấy', 'info', NULL, NULL),
(11, '0102', 'vi', 'Cập nhật thành công', 'info', NULL, NULL),
(12, '0103', 'vi', 'Xóa thành công', 'info', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `messages_code_unique` (`code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
