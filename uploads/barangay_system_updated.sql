-- Enhanced Database Schema for Dalipuga Waste Management System
-- Updated: November 2025

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Database: `barangay_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE IF NOT EXISTS `admin` (
  `Admin_Id` int(11) NOT NULL AUTO_INCREMENT,
  `Username` varchar(50) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Contact_Number` varchar(20) DEFAULT NULL,
  `Password` varchar(255) DEFAULT NULL,
  `Created_At` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`Admin_Id`),
  UNIQUE KEY `Email` (`Email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`Admin_Id`, `Username`, `Email`, `Contact_Number`, `Password`, `Created_At`) VALUES
(1, 'admin1', 'admin1@example.com', '09170001111', NULL, NOW()),
(2, 'admin2', 'admin2@example.com', '09170002222', NULL, NOW());

-- --------------------------------------------------------

--
-- Table structure for table `resident`
--

CREATE TABLE IF NOT EXISTS `resident` (
  `Resident_Id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `location` varchar(150) NOT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `household_size` int(11) DEFAULT 1,
  `registered_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','inactive') DEFAULT 'active',
  PRIMARY KEY (`Resident_Id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resident`
--

INSERT INTO `resident` (`Resident_Id`, `first_name`, `last_name`, `location`, `contact_number`, `email`, `household_size`, `registered_date`, `status`) VALUES
(1, 'Juan', 'Dela Cruz', '123 Mabini St', '09171234567', 'juan.delacruz@email.com', 4, NOW(), 'active'),
(2, 'Maria', 'Santos', '456 Rizal Ave', '09987654321', 'maria.santos@email.com', 3, NOW(), 'active'),
(3, 'Pedro', 'Bautista', '789 Bonifacio St', '09221234567', 'pedro.bautista@email.com', 5, NOW(), 'active');

-- --------------------------------------------------------

--
-- Table structure for table `waste_collection`
--

CREATE TABLE IF NOT EXISTS `waste_collection` (
  `Collection_Id` int(11) NOT NULL AUTO_INCREMENT,
  `Resident_Id` int(11) NOT NULL,
  `Collection_Date` date NOT NULL,
  `Collection_Time` time DEFAULT NULL,
  `Waste_Type` enum('biodegradable','non-biodegradable','recyclable','hazardous','mixed') NOT NULL,
  `Weight_Kg` decimal(10,2) DEFAULT NULL,
  `Volume_Liters` decimal(10,2) DEFAULT NULL,
  `Collector_Name` varchar(100) DEFAULT NULL,
  `Notes` text DEFAULT NULL,
  `Status` enum('pending','collected','missed') DEFAULT 'collected',
  `Created_At` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`Collection_Id`),
  KEY `Resident_Id` (`Resident_Id`),
  KEY `Collection_Date` (`Collection_Date`),
  CONSTRAINT `fk_resident_collection` FOREIGN KEY (`Resident_Id`) REFERENCES `resident` (`Resident_Id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping sample data for table `waste_collection`
--

INSERT INTO `waste_collection` (`Collection_Id`, `Resident_Id`, `Collection_Date`, `Collection_Time`, `Waste_Type`, `Weight_Kg`, `Volume_Liters`, `Collector_Name`, `Notes`, `Status`, `Created_At`) VALUES
(1, 1, '2025-11-01', '08:30:00', 'biodegradable', 5.50, 20.00, 'Collector Team A', 'Regular collection', 'collected', NOW()),
(2, 1, '2025-11-05', '08:45:00', 'recyclable', 3.20, 15.00, 'Collector Team A', 'Plastic bottles and paper', 'collected', NOW()),
(3, 2, '2025-11-02', '09:00:00', 'non-biodegradable', 4.80, 18.00, 'Collector Team B', 'Regular collection', 'collected', NOW()),
(4, 3, '2025-11-03', '09:30:00', 'biodegradable', 6.20, 25.00, 'Collector Team A', 'Food waste', 'collected', NOW()),
(5, 2, '2025-11-08', '08:30:00', 'recyclable', 2.50, 12.00, 'Collector Team B', 'Cardboard boxes', 'collected', NOW());

-- --------------------------------------------------------

--
-- Table structure for table `collection_schedule`
--

CREATE TABLE IF NOT EXISTS `collection_schedule` (
  `Schedule_Id` int(11) NOT NULL AUTO_INCREMENT,
  `Area` varchar(100) NOT NULL,
  `Day_Of_Week` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
  `Collection_Time` time NOT NULL,
  `Waste_Type` enum('biodegradable','non-biodegradable','recyclable','hazardous','mixed') NOT NULL,
  `Collector_Team` varchar(100) DEFAULT NULL,
  `Active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`Schedule_Id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `collection_schedule`
--

INSERT INTO `collection_schedule` (`Schedule_Id`, `Area`, `Day_Of_Week`, `Collection_Time`, `Waste_Type`, `Collector_Team`, `Active`) VALUES
(1, 'Mabini St Area', 'Monday', '08:00:00', 'biodegradable', 'Team A', 1),
(2, 'Mabini St Area', 'Thursday', '08:00:00', 'recyclable', 'Team A', 1),
(3, 'Rizal Ave Area', 'Tuesday', '09:00:00', 'biodegradable', 'Team B', 1),
(4, 'Rizal Ave Area', 'Friday', '09:00:00', 'non-biodegradable', 'Team B', 1),
(5, 'Bonifacio St Area', 'Wednesday', '08:30:00', 'biodegradable', 'Team A', 1),
(6, 'Bonifacio St Area', 'Saturday', '08:30:00', 'recyclable', 'Team A', 1);

COMMIT;
