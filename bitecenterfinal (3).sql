-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 02, 2026 at 12:09 PM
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
-- Database: `bitecenterfinal`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(255) DEFAULT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `appointment_date` date DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_name`, `contact_number`, `patient_id`, `appointment_date`, `reason`, `status`) VALUES
(1, 'Ric Ilagan', '09568364084', NULL, '2026-01-29', 'Animal bite', 'Scheduled'),
(2, 'Ric Ilagan', '09568364084', NULL, '2026-01-30', 'dog bite\r\n', 'Scheduled'),
(3, 'Ric Ilagan', '09568364084', NULL, '2026-01-30', 'dog bite\r\n', 'Scheduled'),
(4, 'kathy Cacatian', '09568364084', NULL, '2026-02-01', 'booster', 'Visited'),
(5, 'kathy Cacatian', '09108299107', NULL, '2026-02-07', 'dog bite', 'Visited'),
(6, 'Pamae esta', '09123456789', NULL, '2026-02-04', 'dog bite', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `billing`
--

CREATE TABLE `billing` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `service_description` varchar(255) DEFAULT 'Full Vaccination PEP',
  `amount` decimal(10,2) DEFAULT 500.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `patient_name` varchar(100) DEFAULT NULL,
  `invoice_number` varchar(50) DEFAULT NULL,
  `bill_no` varchar(50) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT 0.00,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `balance_amount` decimal(10,2) DEFAULT 0.00,
  `due_date` date DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Unpaid',
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `billing`
--

INSERT INTO `billing` (`id`, `patient_id`, `service_description`, `amount`, `created_at`, `patient_name`, `invoice_number`, `bill_no`, `total_amount`, `amount_paid`, `balance_amount`, `due_date`, `status`, `date_created`) VALUES
(1, 1, NULL, NULL, '2026-01-23 14:13:27', 'Juan Dela Cruz', 'INV-001', 'BILL-001', 1500.00, 0.00, 0.00, NULL, 'Unpaid', '2026-01-23 13:20:27'),
(2, 1, 'Full Vaccination PEP', 500.00, '2026-01-23 14:13:27', NULL, NULL, NULL, 0.00, 0.00, 0.00, NULL, 'Unpaid', '2026-01-23 14:13:27');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `brand_name` varchar(100) NOT NULL,
  `batch_number` varchar(50) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `stock_count` int(11) DEFAULT 0,
  `price` decimal(10,2) DEFAULT 0.00,
  `unit` varchar(20) DEFAULT NULL,
  `min_stock_level` int(11) DEFAULT 5,
  `expiration_date` date DEFAULT NULL,
  `quantity` int(11) DEFAULT 0,
  `status` varchar(50) DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `brand_name`, `batch_number`, `category`, `stock_count`, `price`, `unit`, `min_stock_level`, `expiration_date`, `quantity`, `status`) VALUES
(1, 'Speeda', 'BN-2026-001', 'Vaccine', 61, 550.00, 'Vial', 5, '2026-12-31', 0, 'Available'),
(2, 'Verorab', 'BN-2026-002', 'Vaccine', 22, 1200.00, 'Vial', 5, '2026-11-15', 0, 'Available'),
(3, 'Terumo', 'SYR-99', 'Supplies', 100, 15.00, 'pcs', 20, '2027-01-01', 0, 'Available'),
(4, 'Verorab', 'SP-2025-09', NULL, 20, 250.00, NULL, 5, '2026-01-29', 0, 'Available'),
(5, 'Speeda', '', NULL, 5, 550.00, NULL, 5, '2026-02-07', 0, 'Low Stock'),
(6, 'Terumo', '', NULL, 54, 600.00, NULL, 5, '2026-01-29', 0, 'Stable'),
(9, 'Verorab', '', NULL, 100, 500.00, NULL, 5, '2026-01-30', 0, 'Stable'),
(10, 'Verorab', '', NULL, 200, 500.00, NULL, 5, '2026-01-28', 0, 'Stable');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `age` int(3) NOT NULL,
  `weight` decimal(5,2) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `gender` varchar(10) NOT NULL,
  `civil_status` varchar(20) DEFAULT NULL,
  `contact_number` varchar(20) NOT NULL,
  `philhealth_no` varchar(20) DEFAULT NULL,
  `address` text NOT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` int(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `patient_name`, `age`, `weight`, `birthdate`, `gender`, `civil_status`, `contact_number`, `philhealth_no`, `address`, `occupation`, `created_at`, `status`) VALUES
(1, 'Juan Dela Cruz', 25, 65.50, NULL, 'Male', NULL, '09123456789', NULL, 'Sto. Tomas, Batangas', NULL, '2026-01-23 13:11:55', 1),
(3, 'Ric Ilagan', 22, NULL, NULL, 'Male', NULL, '09568364084', NULL, 'trapiche', NULL, '2026-01-27 12:46:22', 0),
(4, 'Kristine Cacatian', 19, NULL, NULL, 'Male', NULL, '09568364084', NULL, 'San jose', NULL, '2026-01-27 12:50:18', 0),
(5, 'kathy Cacatian', 19, NULL, NULL, 'Female', NULL, '09108299107', NULL, 'San jose', NULL, '2026-01-27 12:51:43', 0);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `track_id` int(11) NOT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `status` varchar(20) DEFAULT 'Pending',
  `is_deleted` int(1) DEFAULT 0,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `track_id`, `amount_paid`, `status`, `is_deleted`, `payment_date`) VALUES
(1, 2, 550.00, 'Paid', 0, '2026-01-23 14:02:10'),
(2, 3, 550.00, 'Paid', 1, '2026-01-23 14:34:49'),
(3, 1, 0.00, 'Pending', 1, '2026-01-27 13:14:32');

-- --------------------------------------------------------

--
-- Table structure for table `tracking`
--

CREATE TABLE `tracking` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `weight` decimal(5,2) DEFAULT NULL,
  `vaccine_id` int(11) DEFAULT NULL,
  `patient_name` varchar(100) DEFAULT NULL,
  `vaccine_brand` varchar(100) DEFAULT NULL,
  `animal_type` varchar(50) DEFAULT NULL,
  `bite_site` varchar(100) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Ongoing',
  `day_0` date DEFAULT NULL,
  `day_3` date DEFAULT NULL,
  `day_7` date DEFAULT NULL,
  `day_14` date DEFAULT NULL,
  `day_28` date DEFAULT NULL,
  `next_dose_date` date DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `d3_status` enum('Pending','Done') DEFAULT 'Pending',
  `d7_status` enum('Pending','Done') DEFAULT 'Pending',
  `d28_status` enum('Pending','Done') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tracking`
--

INSERT INTO `tracking` (`id`, `patient_id`, `weight`, `vaccine_id`, `patient_name`, `vaccine_brand`, `animal_type`, `bite_site`, `category`, `status`, `day_0`, `day_3`, `day_7`, `day_14`, `day_28`, `next_dose_date`, `remarks`, `d3_status`, `d7_status`, `d28_status`) VALUES
(1, 1, NULL, NULL, 'Juan Dela Cruz', 'Speeda', 'Dog', 'Left Arm', NULL, 'Completed', '2026-01-23', '2026-01-26', NULL, NULL, NULL, '2026-01-26', NULL, 'Pending', 'Pending', 'Pending'),
(2, 2, 55.00, 1, NULL, NULL, 'Dog', 'left hand', 'Category II', 'Ongoing', '2026-01-29', '2026-02-01', '2026-02-05', NULL, '2026-02-26', NULL, NULL, 'Pending', 'Pending', 'Pending'),
(3, 1, 55.00, 1, NULL, NULL, 'Dog', 'left hand', 'Category II', 'Ongoing', '2026-01-28', '2026-01-31', '2026-02-04', NULL, '2026-02-25', NULL, NULL, 'Pending', 'Pending', 'Pending'),
(4, 5, 55.00, 6, NULL, NULL, 'Dog', 'left hand', 'Category II', 'Completed', '2026-02-05', '2026-02-08', '2026-02-12', NULL, '2026-03-05', NULL, NULL, 'Pending', 'Pending', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `username`, `password`, `role`) VALUES
(4, 'nurse_ric', 'recs', '$2y$10$cv0.LACtnx2bFO.ETn2bRek0QqayRBpQKB1Sdff2CWNmuMWNS6hQa', 'Staff'),
(12, 'System Administrator', 'admin', '$2y$10$/9VRP.8V04/4QuhCXO7gBuPJORRzaUK7gSVPI2crelTIJYFMrPyt6', 'Admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `billing`
--
ALTER TABLE `billing`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tracking`
--
ALTER TABLE `tracking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `billing`
--
ALTER TABLE `billing`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tracking`
--
ALTER TABLE `tracking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
