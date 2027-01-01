-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 01, 2027 at 01:43 AM
-- Server version: 10.11.20-MariaDB
-- PHP Version: 8.6.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cabinet_dentaire`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `wanted_at` datetime NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'pending',
  `birth_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `name`, `phone`, `wanted_at`, `status`, `birth_date`) VALUES
(1, 'kassab skandar mehdi', '0778594512', '2026-12-31 08:00:00', 'confirmed', NULL),
(2, 'aouchar mustapha', '0556699635', '2026-12-31 14:51:00', 'confirmed', NULL),
(3, 'aouchar naim', '0656325984', '2026-12-31 03:52:00', 'declined', NULL),
(4, 'belkinaa yacine', '0556699635', '2027-01-14 15:38:00', 'declined', NULL),
(5, 'aouchar naim', '0666600399', '2027-01-21 18:22:00', 'declined', NULL),
(6, 'aouchar adem', '0556699635', '2027-01-13 16:19:00', 'confirmed', '2024-02-10'),
(7, 'aouchar billel', '0766600397', '2027-01-15 16:21:00', 'confirmed', '1996-01-06'),
(8, 'brahim rabah abdelmalek', '0500000003', '2027-01-16 17:40:00', 'confirmed', '2012-08-21'),
(9, 'tahri abdelhadi', '0545544554', '2027-01-10 12:30:00', 'confirmed', '2005-11-11'),
(10, 'benderkouch hamza', '0666600391', '2026-12-31 23:40:00', 'confirmed', '2006-02-14'),
(11, 'zohir', '0666600333', '2027-01-05 16:30:00', 'declined', '2007-07-18'),
(12, 'samir', '0666666663', '2027-01-02 09:00:00', 'declined', '2018-07-24');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `item` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `supplier_id`, `item`, `quantity`, `status`) VALUES
(1, 2, 'hadik el 3afsa te3 snan', 5, 'delivered'),
(2, 2, 'filling paste', 1, 'pending'),
(3, 6, 'papiers', 40, 'delivered'),
(4, 6, 'gants', 50, 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `last_checkup` date DEFAULT NULL,
  `next_visit` date DEFAULT NULL,
  `treatment_done` tinyint(1) NOT NULL DEFAULT 0,
  `birth_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `name`, `phone`, `last_checkup`, `next_visit`, `treatment_done`, `birth_date`) VALUES
(18, 'aouchar abdelhakim', '0500000001', '2026-12-09', '2027-01-07', 0, '2001-06-09'),
(19, 'kassab mehdi skander', '0500000002', '2026-12-12', NULL, 0, '2005-12-05'),
(20, 'brahim rabah abdelmalek', '0500000003', NULL, NULL, 0, '2012-08-21'),
(21, 'aouchar mustapha', '0500000004', '2026-02-18', NULL, 0, '1993-08-19'),
(22, 'aouchar ahmed', '0500000004', '2026-12-05', NULL, 0, '1957-01-29'),
(23, 'aouchar ihab abdelaziz', '0666600397', '2026-06-24', NULL, 0, '2005-12-20'),
(24, 'zaidi s', '0780272196', '2026-01-14', NULL, 0, '2006-03-09'),
(25, 'tahri abdelhadi', '0545544554', NULL, NULL, 0, '2005-11-11'),
(26, 'benderkouch hamza', '0666600391', NULL, NULL, 0, '2006-02-14'),
(27, 'samir', '0500000004', '2026-12-15', '2027-01-19', 0, '2020-08-14');

-- --------------------------------------------------------

--
-- Table structure for table `teeth`
--

CREATE TABLE `teeth` (
  `patient_id` int(11) NOT NULL,
  `tooth` tinyint(4) NOT NULL,
  `status` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teeth`
--

INSERT INTO `teeth` (`patient_id`, `tooth`, `status`) VALUES
(18, 11, 'missing'),
(18, 13, 'cavity'),
(18, 17, 'extracted'),
(18, 21, 'cavity'),
(18, 22, 'cavity'),
(18, 24, 'missing'),
(18, 41, 'filled'),
(18, 45, 'extracted'),
(18, 48, 'missing'),
(19, 52, 'healthy'),
(19, 62, 'healthy'),
(19, 65, 'healthy'),
(19, 73, 'healthy'),
(19, 74, 'healthy'),
(19, 75, 'healthy'),
(19, 81, 'healthy'),
(22, 14, 'cavity'),
(22, 15, 'healthy'),
(22, 18, 'missing'),
(22, 22, 'filled');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(10) NOT NULL DEFAULT 'staff'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `role`) VALUES
(1, 'staff', '$2y$12$Nc1CPgjDDLTF6N9ml2HMsu8F2Q7wsOQwr2Hbvp1sDEoiCl5VO6vRm', 'staff'),
(2, 'supplier', '$2y$12$jj/A8pC.iCEG9ZvjOrd90eTxy.9g2sbUkbb4F5RYSsvDVw5dB2spC', 'supplier'),
(3, 'bilidiano9', '$2y$12$7henjkcXoH8yKK12n.x0OeRjgU4b3DEEXXTdn1XPQVT2ma1Kf/hRK', 'staff'),
(6, 'yacine02', '$2y$12$0XN/k/C95bA.AXCxwCaM2.SeK3ilCQ3NuKdqIhLe8EeUSgFsfBp0i', 'supplier'),
(7, 'abdelmamek01', '$2y$12$1UMlp3abko.9awc3rTB5HOg3pFAoU0ejVqb7ylOadxpqsK80Gezxe', 'supplier');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teeth`
--
ALTER TABLE `teeth`
  ADD PRIMARY KEY (`patient_id`,`tooth`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `teeth`
--
ALTER TABLE `teeth`
  ADD CONSTRAINT `teeth_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
