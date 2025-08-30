-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2024 at 01:35 PM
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
-- Database: `goc_ecom`
--

-- --------------------------------------------------------

--
-- Table structure for table `goc_resource`
--

CREATE TABLE `goc_resource` (
  `res_id` int(11) NOT NULL,
  `res_title` varchar(255) DEFAULT NULL,
  `res_slug` varchar(255) DEFAULT NULL,
  `res_description` longtext DEFAULT NULL,
  `res_thumbnail` varchar(100) DEFAULT NULL,
  `image_type` varchar(30) DEFAULT NULL,
  `res_alt_name` varchar(50) DEFAULT NULL,
  `res_img_source` varchar(100) DEFAULT NULL,
  `res_category_id` int(11) NOT NULL DEFAULT 0,
  `res_file_name` varchar(100) DEFAULT NULL,
  `res_meta_title` varchar(255) DEFAULT NULL,
  `res_meta_keywords` text DEFAULT NULL,
  `res_meta_description` longtext DEFAULT NULL,
  `res_status` varchar(30) DEFAULT NULL,
  `res_publish_dt` varchar(50) DEFAULT NULL,
  `date` varchar(50) DEFAULT NULL,
  `time` varchar(50) DEFAULT NULL,
  `res_update_date` varchar(50) DEFAULT NULL,
  `res_update_time` varchar(50) DEFAULT NULL,
  `ip` varchar(50) DEFAULT NULL,
  `browser` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `goc_resource`
--
ALTER TABLE `goc_resource`
  ADD PRIMARY KEY (`res_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `goc_resource`
--
ALTER TABLE `goc_resource`
  MODIFY `res_id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
