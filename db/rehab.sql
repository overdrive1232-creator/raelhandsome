-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 21, 2026 at 02:28 AM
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
-- Database: `rehab`
--

-- --------------------------------------------------------

--
-- Table structure for table `airplanes`
--

CREATE TABLE `airplanes` (
  `airplane_id` int(11) NOT NULL,
  `airplane_name` varchar(255) NOT NULL,
  `capacity` int(11) NOT NULL,
  `airplane_status` varchar(255) NOT NULL,
  `datetime_created` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `airplanes`
--

INSERT INTO `airplanes` (`airplane_id`, `airplane_name`, `capacity`, `airplane_status`, `datetime_created`) VALUES
(1, 'HK144', 120, 'Normal', '2026-01-31'),
(2, 'BK244', 120, 'Normal', '2026-01-31'),
(3, 'HZ354', 120, 'Damaged', '2026-01-31'),
(4, 'GB552', 130, 'Normal', '2026-01-31'),
(5, 'BB143', 116, 'Damaged', '2026-01-31'),
(6, 'HM354', 120, 'Normal', '2026-01-31'),
(7, 'BH043', 110, 'Normal', '2026-01-31'),
(8, 'NK244', 150, 'Normal', '2026-01-31');

-- --------------------------------------------------------

--
-- Table structure for table `flights`
--

CREATE TABLE `flights` (
  `flight_id` int(11) NOT NULL,
  `flight_name` varchar(255) NOT NULL,
  `airplane_id` int(11) NOT NULL,
  `departure` varchar(255) NOT NULL,
  `origin` varchar(255) NOT NULL,
  `destination` varchar(255) NOT NULL,
  `flight_date` date NOT NULL,
  `date_created` datetime DEFAULT current_timestamp(),
  `ticket_price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flights`
--

INSERT INTO `flights` (`flight_id`, `flight_name`, `airplane_id`, `departure`, `origin`, `destination`, `flight_date`, `date_created`, `ticket_price`) VALUES
(1, 'Rising Lion', 1, '6:00AM', 'Tokyo', 'Tel Aviv', '2025-06-06', '2026-01-31 12:40:32', 350);

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `ticket_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `flight_id` int(11) NOT NULL,
  `card_number` int(11) NOT NULL,
  `card_pin` int(11) NOT NULL,
  `ticket_quantity` int(11) NOT NULL,
  `transaction_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`ticket_id`, `user_id`, `flight_id`, `card_number`, `card_pin`, `ticket_quantity`, `transaction_date`) VALUES
(1, 2, 1, 148575844, 1234, 4, '2026-01-31 12:55:19');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `age` int(11) NOT NULL,
  `sex` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `contactno` int(11) NOT NULL,
  `user_type` varchar(255) NOT NULL,
  `date_of_birth` date NOT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `age`, `sex`, `address`, `contactno`, `user_type`, `date_of_birth`, `status`) VALUES
(1, 'Conrad Arthur A. Rael', 'conradarthurrael@email.com', '1234', 24, 'male', 'Unknown', 2147483647, 'manager', '2001-05-28', 'approved'),
(2, 'Harold N. Osbourne', 'haroldosbourne@email.com', '1234', 38, 'male', 'unknown', 1958675869, 'passenger', '1998-05-05', 'approved'),
(3, 'Maria B. Nebirios', 'marianevada@email.com', '1234', 26, 'female', 'Unknown', 1857685768, 'passenger', '1998-07-08', 'pending'),
(34, 'Hilda M. Johnson', 'hildajohnson@email.com', '1234', 32, 'female', 'Unknown', 1948575847, 'passenger', '1999-07-05', 'pending'),
(35, 'Maria S. Connell', 'mariaconnell@email.com', '1234', 34, 'Female', 'unknown', 1857869789, 'passenger', '1998-05-05', 'pending'),
(36, 'John L. Dawn', 'johndawn@email.com', '1234', 34, 'Male', 'unknown', 1857867789, 'passenger', '1998-05-05', 'pending');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `airplanes`
--
ALTER TABLE `airplanes`
  ADD PRIMARY KEY (`airplane_id`);

--
-- Indexes for table `flights`
--
ALTER TABLE `flights`
  ADD PRIMARY KEY (`flight_id`),
  ADD KEY `airplane_id` (`airplane_id`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`ticket_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `flight_id` (`flight_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `airplanes`
--
ALTER TABLE `airplanes`
  MODIFY `airplane_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `flights`
--
ALTER TABLE `flights`
  MODIFY `flight_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `ticket_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `flights`
--
ALTER TABLE `flights`
  ADD CONSTRAINT `flights_ibfk_1` FOREIGN KEY (`airplane_id`) REFERENCES `airplanes` (`airplane_id`);

--
-- Constraints for table `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `tickets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `tickets_ibfk_2` FOREIGN KEY (`flight_id`) REFERENCES `flights` (`flight_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
