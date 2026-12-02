-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 29, 2026 at 08:53 AM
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
-- Database: `estatatemp`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `adminID` int(11) NOT NULL,
  `firstName` varchar(100) NOT NULL,
  `lastName` varchar(100) NOT NULL,
  `emailAdd` varchar(150) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `status` enum('active','disabled') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `agents`
--

CREATE TABLE `agents` (
  `agentID` int(11) NOT NULL,
  `firstName` varchar(100) NOT NULL,
  `lastName` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `licenseNo` varchar(50) NOT NULL,
  `licenseExpiry` date NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `status` enum('pending','active','disabled') NOT NULL DEFAULT 'pending',
  `requirementFile` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lead_buyers`
--

CREATE TABLE `lead_buyers` (
  `id` int(11) NOT NULL,
  `firstName` varchar(255) NOT NULL,
  `lastName` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `contact` varchar(50) NOT NULL,
  `budget` decimal(15,2) NOT NULL,
  `interest` varchar(100) NOT NULL,
  `neighborhood` varchar(100) NOT NULL,
  `priority` enum('Low','Medium','High') NOT NULL DEFAULT 'Low'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` int(11) NOT NULL,
  `propertyID` int(11) NOT NULL,
  `leadID` int(11) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `status` enum('Received','Negotiating','Accepted','Rejected','Withdrawn') NOT NULL DEFAULT 'Negotiating',
  `note` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `property_audit`
--

CREATE TABLE `property_audit` (
  `auditID` int(11) NOT NULL,
  `propertyID` int(11) NOT NULL,
  `action` enum('Created','Updated','Deleted','Restored') NOT NULL,
  `fieldChanged` varchar(50) DEFAULT NULL,
  `oldValue` text DEFAULT NULL,
  `newValue` text DEFAULT NULL,
  `changedBy` varchar(100) DEFAULT NULL,
  `changedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `property_listings`
--

CREATE TABLE `property_listings` (
  `id` int(11) NOT NULL,
  `agentID` int(11) NOT NULL,
  `address` varchar(255) NOT NULL,
  `location` varchar(100) NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `dimensions` varchar(100) NOT NULL,
  `specs` varchar(100) NOT NULL,
  `status` enum('Available','Under Renovation','Sold','Withdrawn') NOT NULL,
  `photos` text DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sched_viewings`
--

CREATE TABLE `sched_viewings` (
  `id` int(11) NOT NULL,
  `propertyID` int(11) NOT NULL,
  `leadID` int(11) NOT NULL,
  `agentID` int(11) NOT NULL,
  `datetime` datetime NOT NULL,
  `status` enum('Pending','Confirmed','Rescheduled','Cancelled','Completed') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`adminID`),
  ADD UNIQUE KEY `emailAdd` (`emailAdd`);

--
-- Indexes for table `agents`
--
ALTER TABLE `agents`
  ADD PRIMARY KEY (`agentID`),
  ADD UNIQUE KEY `emailAdd` (`email`);

--
-- Indexes for table `lead_buyers`
--
ALTER TABLE `lead_buyers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `offers_ibfk_1` (`propertyID`),
  ADD KEY `offers_ibfk_2` (`leadID`);

--
-- Indexes for table `property_audit`
--
ALTER TABLE `property_audit`
  ADD PRIMARY KEY (`auditID`),
  ADD KEY `fk_property_audit` (`propertyID`);

--
-- Indexes for table `property_listings`
--
ALTER TABLE `property_listings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `address` (`address`),
  ADD KEY `agentID` (`agentID`),
  ADD KEY `deleted_by` (`deleted_by`),
  ADD KEY `deleted_at` (`deleted_at`);

--
-- Indexes for table `sched_viewings`
--
ALTER TABLE `sched_viewings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sched_viewings_ibfk_1` (`propertyID`),
  ADD KEY `sched_viewings_ibfk_2` (`leadID`),
  ADD KEY `idx_viewings_agentID` (`agentID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `adminID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `agents`
--
ALTER TABLE `agents`
  MODIFY `agentID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lead_buyers`
--
ALTER TABLE `lead_buyers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `property_audit`
--
ALTER TABLE `property_audit`
  MODIFY `auditID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `property_listings`
--
ALTER TABLE `property_listings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sched_viewings`
--
ALTER TABLE `sched_viewings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `offers`
--
ALTER TABLE `offers`
  ADD CONSTRAINT `offers_ibfk_1` FOREIGN KEY (`propertyID`) REFERENCES `property_listings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `offers_ibfk_2` FOREIGN KEY (`leadID`) REFERENCES `lead_buyers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `property_audit`
--
ALTER TABLE `property_audit`
  ADD CONSTRAINT `fk_property_audit` FOREIGN KEY (`propertyID`) REFERENCES `property_listings` (`id`);

--
-- Constraints for table `property_listings`
--
ALTER TABLE `property_listings`
  ADD CONSTRAINT `property_listings_ibfk_1` FOREIGN KEY (`agentID`) REFERENCES `agents` (`agentID`);

--
-- Constraints for table `sched_viewings`
--
ALTER TABLE `sched_viewings`
  ADD CONSTRAINT `fk_viewings_agent` FOREIGN KEY (`agentID`) REFERENCES `agents` (`agentID`) ON DELETE NO ACTION,
  ADD CONSTRAINT `sched_viewings_ibfk_1` FOREIGN KEY (`propertyID`) REFERENCES `property_listings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sched_viewings_ibfk_2` FOREIGN KEY (`leadID`) REFERENCES `lead_buyers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
