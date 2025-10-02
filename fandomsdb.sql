-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: May 06, 2025 at 07:21 PM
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
-- Database: `fandomsdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `developer` varchar(255) NOT NULL,
  `release_date` date NOT NULL,
  `genre` varchar(100) NOT NULL,
  `platforms` varchar(255) NOT NULL,
  `highlights` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`id`, `title`, `developer`, `release_date`, `genre`, `platforms`, `highlights`) VALUES
(1, 'Fortnite', 'Epic Games', '2017-07-25', 'Battle Royale', 'PC, PS5, Xbox, Mobile', 'New jamming feature and Star Wars event'),
(2, 'Minecraft', 'Mojang Studios', '2011-11-18', 'Sandbox', 'PC, PS4, PS5, Xbox, Mobile', 'New biomes and combat updates in 2025'),
(3, 'Resident Evil 4 Remake', 'Capcom', '2023-03-24', 'Survival Horror', 'PC, PS5, Xbox Series X|S', 'Enhanced graphics, expanded story, improved AI'),
(4, 'Mario Kart 8 Deluxe', 'Nintendo', '2017-04-28', 'Racing', 'Nintendo Switch', 'Final wave of DLC brings 96 total tracks; Patch 3.0.3 improves performance'),
(5, 'Marvel Rivals', 'NetEase Games', '2024-12-06', 'Hero Shooter', 'PC, Xbox Series X|S, PS5', '6v6 battles with Marvel heroes; Upcoming swimsuit event and new characters like Blade & Daredevil');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`) VALUES
(1, 'gamer123', 'gamer123@example.com', '123456', '2025-05-05 20:35:13'),
(2, 'lucy_dev', 'lucy@example.com', '123456', '2025-05-05 20:35:13'),
(3, 'admin01', 'admin@example.com', '123456', '2025-05-05 20:35:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
