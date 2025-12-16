-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 10, 2025 at 08:08 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `Recycle`
--

-- --------------------------------------------------------

--
-- Stand-in structure for view `complete_recycling_view`
-- (See below for the actual view)
--
CREATE TABLE `complete_recycling_view` (
`person_id` int(11)
,`person_name` varchar(50)
,`material` varchar(50)
,`recycled_date` datetime
,`total_recycled` int(11)
);

-- --------------------------------------------------------

--
-- Table structure for table `Materials`
--

CREATE TABLE `Materials` (
  `material_id` int(11) NOT NULL,
  `material_name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Materials`
--

INSERT INTO `Materials` (`material_id`, `material_name`, `description`) VALUES
(101, 'Plastic', NULL),
(102, 'Paper', NULL),
(103, 'Glass', NULL),
(104, 'Metal', NULL),
(105, 'Cardboard', NULL),
(106, 'Electronics', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `Person`
--

CREATE TABLE `Person` (
  `person_id` int(11) NOT NULL COMMENT 'This is for the persons unique ID.',
  `name` varchar(50) DEFAULT NULL COMMENT 'This is the the name name of each person.'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Person`
--

INSERT INTO `Person` (`person_id`, `name`) VALUES
(1, 'Jon Doe'),
(4, 'Christie Wilson'),
(5, 'Esra Can'),
(6, 'David Jelen'),
(15, 'Jamar Brown'),
(47, 'Nakeba');

-- --------------------------------------------------------

--
-- Table structure for table `Recycling_Record`
--

CREATE TABLE `Recycling_Record` (
  `record_id` int(4) NOT NULL COMMENT 'Primary key for the table.\r\n',
  `person_id` int(11) NOT NULL,
  `material_id` int(11) NOT NULL,
  `total_recycled` int(11) NOT NULL,
  `recycled_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Recycling_Record`
--

INSERT INTO `Recycling_Record` (`record_id`, `person_id`, `material_id`, `total_recycled`, `recycled_date`) VALUES
(9, 1, 104, 30, '2025-11-15 15:18:52'),
(15, 4, 104, 5, '2025-11-15 16:36:40'),
(16, 5, 105, 30, '2025-11-15 16:36:40'),
(17, 6, 102, 44, '2025-11-15 16:36:40'),
(33, 47, 104, 42, '2025-12-10 12:08:12');

-- --------------------------------------------------------

--
-- Structure for view `complete_recycling_view`
--
DROP TABLE IF EXISTS `complete_recycling_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `recycle`.`complete_recycling_view`  AS SELECT `p`.`person_id` AS `person_id`, `p`.`name` AS `person_name`, `m`.`material_name` AS `material`, `r`.`recycled_date` AS `recycled_date`, `r`.`total_recycled` AS `total_recycled` FROM ((`recycle`.`person` `p` join `recycle`.`recycling_record` `r` on(`p`.`person_id` = `r`.`person_id`)) join `recycle`.`materials` `m` on(`r`.`material_id` = `m`.`material_id`)) ORDER BY `p`.`person_id` ASC ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Materials`
--
ALTER TABLE `Materials`
  ADD PRIMARY KEY (`material_id`);

--
-- Indexes for table `Person`
--
ALTER TABLE `Person`
  ADD PRIMARY KEY (`person_id`);

--
-- Indexes for table `Recycling_Record`
--
ALTER TABLE `Recycling_Record`
  ADD PRIMARY KEY (`record_id`),
  ADD KEY `fk_person` (`person_id`),
  ADD KEY `fk_amount` (`total_recycled`),
  ADD KEY `fk_material` (`material_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Recycling_Record`
--
ALTER TABLE `Recycling_Record`
  MODIFY `record_id` int(4) NOT NULL AUTO_INCREMENT COMMENT 'Primary key for the table.\r\n', AUTO_INCREMENT=34;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Recycling_Record`
--
ALTER TABLE `Recycling_Record`
  ADD CONSTRAINT `fk_material` FOREIGN KEY (`material_id`) REFERENCES `Materials` (`material_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_person` FOREIGN KEY (`person_id`) REFERENCES `Person` (`person_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
