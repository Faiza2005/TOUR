-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 13, 2025 at 02:48 PM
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
-- Database: `hotel_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `hotel_form`
--

CREATE TABLE `hotel_form` (
  `Name` varchar(100) NOT NULL,
  `Phone` varchar(20) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Arrival` date NOT NULL,
  `Leaving` date NOT NULL,
  `Guests` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotel_form`
--

INSERT INTO `hotel_form` (`Name`, `Phone`, `Email`, `Arrival`, `Leaving`, `Guests`) VALUES
('Fahmida Faiza', '01857948215', 'ffahmida064@gmail.com', '2025-07-05', '2025-07-12', 2),
('Fahmida Faiza', '01857948215', 'ffahmida064@gmail.com', '2025-07-05', '2025-07-12', 2),
('Fahmida Faiza', '01857948215', 'ffahmida064@gmail.com', '2025-07-05', '2025-07-12', 2),
('Fahmida Faiza', '01857948215', 'ffahmida064@gmail.com', '2025-07-05', '2025-07-12', 2),
('Fahmida Faiza', '01857948215', 'fahmidafaiza1906@gmail.com', '2025-07-15', '2025-07-30', 4),
('Fahmida Faiza', '01857948215', 'fahmidafaiza1906@gmail.com', '2025-07-15', '2025-07-30', 4),
('Fahmida Faiza', '01857948215', 'fahmidafaiza1906@gmail.com', '2025-07-15', '2025-07-30', 4),
('Fahmida Faiza', '01857948215', 'fahmidafaiza1906@gmail.com', '2025-07-15', '2025-07-30', 4),
('Fahmida Faiza', '01857948215', 'fahmidafaiza1906@gmail.com', '2025-07-15', '2025-07-30', 4),
('Fahmida Faiza', '01857948215', 'fahmidafaiza1906@gmail.com', '2025-07-15', '2025-07-30', 4);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
