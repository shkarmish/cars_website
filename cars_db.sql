-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 16, 2026 at 06:58 PM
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
-- Database: `cars_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `brand` varchar(50) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf16 COLLATE=utf16_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`id`, `title`, `brand`, `year`, `price`, `description`, `image`) VALUES
(1, 'BMW M5', 'BMW', 2022, 120000, 'Luxury sports sedan with powerful engine.', 'images/bmw.png'),
(2, 'Audi A6', 'Audi', 2021, 75000, 'Premium sedan with modern interior.', 'images/audi.png'),
(3, 'Mercedes C300', 'Mercedes', 2020, 68000, 'Comfortable luxury sedan.', 'images/mercedes.png'),
(4, 'Toyota Corolla', 'Toyota', 2019, 25000, 'Reliable and fuel efficient car.', 'images/corolla.png'),
(5, 'Honda Civic', 'Honda', 2022, 32000, 'Popular sporty sedan.', 'images/civic.png'),
(6, 'Ford Mustang', 'Ford', 2021, 90000, 'Iconic American muscle car.', 'images/mustang.png'),
(7, 'Chevrolet Camaro', 'Chevrolet', 2021, 85000, 'Powerful performance car.', 'images/camaro.png'),
(8, 'Nissan Altima', 'Nissan', 2020, 27000, 'Comfortable family sedan.', 'images/altima.png'),
(9, 'Hyundai Sonata', 'Hyundai', 2021, 29000, 'Modern design with good features.', 'images/sonata.png'),
(10, 'Kia Sportage', 'Kia', 2022, 35000, 'Compact SUV with advanced safety.', 'images/sportage.png'),
(11, 'Toyota Land Cruiser', 'Toyota', 2023, 110000, 'Luxury off-road SUV.', 'images/landcruiser.png'),
(12, 'Honda CRV', 'Honda', 2022, 34000, 'Practical family SUV.', 'images/crv.png'),
(13, 'Tesla Model S', 'Tesla', 2023, 130000, 'Electric luxury sedan.', 'images/tesla.png'),
(14, 'Tesla Model 3', 'Tesla', 2022, 60000, 'Affordable electric car.', 'images/model3.png'),
(15, 'BMW X5', 'BMW', 2022, 95000, 'Luxury SUV with strong performance.', 'images/x5.png'),
(16, 'Audi Q7', 'Audi', 2021, 88000, 'Large luxury SUV.', 'images/q7.png'),
(17, 'Mercedes GLE', 'Mercedes', 2022, 92000, 'Premium luxury SUV.', 'images/gle.png'),
(18, 'Toyota Camry', 'Toyota', 2020, 0, 'Comfortable and reliable sedan.', 'images/camry.png'),
(19, 'Honda Accord', 'Honda', 2021, 31000, 'Spacious midsize sedan.', 'images/accord.png'),
(20, 'Ford Explorer', 'Ford', 2022, 45000, 'Family SUV with large space.', 'images/explorer.png');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf16 COLLATE=utf16_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(17, 'Test', 'test@gmail.com', 'test', '2026-03-16 01:01:46');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
