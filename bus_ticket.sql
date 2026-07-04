-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Jul 04, 2026 at 06:55 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bus_ticket`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `route` varchar(100) DEFAULT NULL,
  `bus` varchar(100) DEFAULT NULL,
  `seat` varchar(50) DEFAULT NULL,
  `travel_date` varchar(50) DEFAULT NULL,
  `fare` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `fullname`, `phone`, `email`, `gender`, `route`, `bus`, `seat`, `travel_date`, `fare`, `status`) VALUES
(67, 'shreya panthi', '9745427883', 'shreyapanthi610@gmail.com', 'Female', 'Butwal-Mustang', 'Mustang Tourist Bus', '1', '2026-07-05', 1800, 'Pending'),
(68, 'shreya panthi', '9745427883', 'shreyapanthi610@gmail.com', 'Female', 'Butwal-Kathmandu', 'Shree Airlines Deluxe', '1', '2026-07-05', 1800, 'Pending'),
(69, 'shreya panthi', '9745427883', 'shreyapanthi610@gmail.com', 'Female', 'Butwal-Arghakhanchi', 'Arghakhanchi Express', '1', '2026-07-05', 1800, 'Pending'),
(70, 'shreya panthi', '9745427883', 'shreyapanthi610@gmail.com', 'Female', 'Butwal-Arghakhanchi', 'Arghakhanchi Express', '1', '2026-07-05', 1800, 'Pending'),
(71, 'shreya panthi', '9745427883', 'shreyapanthi610@gmail.com', 'Female', 'Butwal-Mustang', 'Mustang Tourist Bus', '1', '2026-07-05', 1800, 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
