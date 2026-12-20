-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 20, 2026 at 05:46 AM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cy4a250011`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(1, 'Documentation'),
(2, 'Guide'),
(3, 'Practice'),
(4, 'Video Tutorial');

-- --------------------------------------------------------

--
-- Table structure for table `Customer`
--

CREATE TABLE `Customer` (
  `CustomerID` varchar(10) NOT NULL,
  `FirstName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `CustomerCity` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Customer`
--

INSERT INTO `Customer` (`CustomerID`, `FirstName`, `LastName`, `CustomerCity`) VALUES
('C1', 'Sunita', 'Rai', 'Kathmandu'),
('C2', 'Rajan', 'Thapa', 'Pokhara'),
('C3', 'Anisha', 'Gurung', 'Gorkha');

-- --------------------------------------------------------

--
-- Stand-in structure for view `customerorder`
-- (See below for the actual view)
--
CREATE TABLE `customerorder` (
`CustomerID` varchar(10)
,`FirstName` varchar(50)
,`LastName` varchar(50)
,`OrderID` int(11)
);

-- --------------------------------------------------------

--
-- Table structure for table `CustomerPhone`
--

CREATE TABLE `CustomerPhone` (
  `Phone` varchar(15) NOT NULL,
  `CustomerID` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CustomerPhone`
--

INSERT INTO `CustomerPhone` (`Phone`, `CustomerID`) VALUES
('9841000001', 'C1'),
('9841000009', 'C1'),
('9862000002', 'C2');

-- --------------------------------------------------------

--
-- Table structure for table `levels`
--

CREATE TABLE `levels` (
  `level_id` int(11) NOT NULL,
  `level_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `levels`
--

INSERT INTO `levels` (`level_id`, `level_name`) VALUES
(1, 'Beginner'),
(3, 'Expert'),
(2, 'Intermediate');

-- --------------------------------------------------------

--
-- Table structure for table `Orders`
--

CREATE TABLE `Orders` (
  `OrderID` int(11) NOT NULL,
  `CustomerID` varchar(10) NOT NULL,
  `ProductID` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Orders`
--

INSERT INTO `Orders` (`OrderID`, `CustomerID`, `ProductID`) VALUES
(101, 'C1', '1'),
(102, 'C1', '2'),
(103, 'C2', '1');

-- --------------------------------------------------------

--
-- Table structure for table `Product`
--

CREATE TABLE `Product` (
  `ProductID` varchar(10) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Product`
--

INSERT INTO `Product` (`ProductID`, `ProductName`, `Price`) VALUES
('1', 'Wireless Mouse', 850.00),
('2', 'USB-C Cable', 350.00);

-- --------------------------------------------------------

--
-- Table structure for table `Products`
--

CREATE TABLE `Products` (
  `ProductID` int(11) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `ProductImage` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Products`
--

INSERT INTO `Products` (`ProductID`, `ProductName`, `Price`, `ProductImage`) VALUES
(1, 'Wireless Mouse', 850.00, NULL),
(2, 'USB-C Cable', 350.00, NULL),
(3, 'Notebook', 120.00, NULL),
(4, 'Water Bottle', 450.00, NULL),
(5, 'Desk Lamp', 1200.00, NULL),
(6, 'Mechanical Keyboard', 4500.00, NULL),
(7, 'Laptop Stand', 1800.00, NULL),
(8, 'Ballpoint Pens (Pack of 10)', 150.00, NULL),
(9, 'Sticky Notes', 90.00, NULL),
(10, 'A4 Printer Paper', 650.00, NULL),
(11, 'Backpack', 2500.00, NULL),
(12, 'Coffee Mug', 300.00, NULL),
(13, 'Wireless Earbuds', 3200.00, NULL),
(14, 'Highlighter Set', 220.00, NULL),
(15, 'Phone Stand', 400.00, NULL),
(16, 'Mouse', 150.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `resources`
--

CREATE TABLE `resources` (
  `resource_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `alt_text` varchar(150) NOT NULL,
  `length_weeks` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `level_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `resources`
--

INSERT INTO `resources` (`resource_id`, `title`, `description`, `image`, `alt_text`, `length_weeks`, `category_id`, `level_id`) VALUES
(1, 'Frontend Web Dev', 'Master modern web layout engines using semantic HTML5, Flexbox, and CSS Grid.', 'web dev.jpg', 'web dev img', 2, 1, 3),
(2, 'Data Structures', 'Deep dive into arrays, linked lists, and algorithms with step-by-step examples.', 'datastructure.jpg', 'data structure img', 7, 2, 2),
(3, 'Database Systems', 'Understand relational data modeling, normalization, and essential SQL queries.', 'd2995e1cf79ec2976c90c03f6bfa6400.jpg', 'data base system img', 5, 3, 3),
(4, 'Full Stack Development', 'Full stack development is building both the frontend and backend of an application.', 'fullstack.jpeg', 'full stack img', 3, 1, 1),
(5, 'Cyber Security', 'Cybersecurity is the practice of protecting computer systems and data from unauthorized access.', 'cybersecurity.jpeg', 'cyber security img', 8, 2, 2),
(6, 'Networking Fundamentals', 'Computer networking is the practice of connecting computers so they can communicate and exchange data.', 'networking.jpeg', 'networking img', 9, 3, 1);

-- --------------------------------------------------------

--
-- Stand-in structure for view `resource_details`
-- (See below for the actual view)
--
CREATE TABLE `resource_details` (
`resource_id` int(11)
,`title` varchar(100)
,`category_name` varchar(50)
,`level_name` varchar(30)
,`length_weeks` int(11)
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `Customer`
--
ALTER TABLE `Customer`
  ADD PRIMARY KEY (`CustomerID`);

--
-- Indexes for table `CustomerPhone`
--
ALTER TABLE `CustomerPhone`
  ADD PRIMARY KEY (`Phone`),
  ADD KEY `CustomerID` (`CustomerID`);

--
-- Indexes for table `levels`
--
ALTER TABLE `levels`
  ADD PRIMARY KEY (`level_id`),
  ADD UNIQUE KEY `level_name` (`level_name`);

--
-- Indexes for table `Orders`
--
ALTER TABLE `Orders`
  ADD PRIMARY KEY (`OrderID`),
  ADD KEY `CustomerID` (`CustomerID`),
  ADD KEY `ProductID` (`ProductID`);

--
-- Indexes for table `Product`
--
ALTER TABLE `Product`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `resources`
--
ALTER TABLE `resources`
  ADD PRIMARY KEY (`resource_id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `level_id` (`level_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `levels`
--
ALTER TABLE `levels`
  MODIFY `level_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Products`
--
ALTER TABLE `Products`
  MODIFY `ProductID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `resources`
--
ALTER TABLE `resources`
  MODIFY `resource_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

-- --------------------------------------------------------

--
-- Structure for view `customerorder`
--
DROP TABLE IF EXISTS `customerorder`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cy4a250011`@`localhost` SQL SECURITY DEFINER VIEW `customerorder`  AS   (select `Customer`.`CustomerID` AS `CustomerID`,`Customer`.`FirstName` AS `FirstName`,`Customer`.`LastName` AS `LastName`,`Orders`.`OrderID` AS `OrderID` from ((`Customer` join `Orders` on(`Customer`.`CustomerID` = `Orders`.`CustomerID`)) join `Product` on(`Orders`.`ProductID` = `Product`.`ProductID`)) where `Customer`.`CustomerCity` = 'Kathmandu')  ;

-- --------------------------------------------------------

--
-- Structure for view `resource_details`
--
DROP TABLE IF EXISTS `resource_details`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cy4a250011`@`localhost` SQL SECURITY DEFINER VIEW `resource_details`  AS SELECT `r`.`resource_id` AS `resource_id`, `r`.`title` AS `title`, `c`.`category_name` AS `category_name`, `l`.`level_name` AS `level_name`, `r`.`length_weeks` AS `length_weeks` FROM ((`resources` `r` join `categories` `c` on(`r`.`category_id` = `c`.`category_id`)) join `levels` `l` on(`r`.`level_id` = `l`.`level_id`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `CustomerPhone`
--
ALTER TABLE `CustomerPhone`
  ADD CONSTRAINT `CustomerPhone_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customer` (`CustomerID`);

--
-- Constraints for table `Orders`
--
ALTER TABLE `Orders`
  ADD CONSTRAINT `Orders_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customer` (`CustomerID`),
  ADD CONSTRAINT `Orders_ibfk_2` FOREIGN KEY (`ProductID`) REFERENCES `Product` (`ProductID`);

--
-- Constraints for table `resources`
--
ALTER TABLE `resources`
  ADD CONSTRAINT `resources_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`),
  ADD CONSTRAINT `resources_ibfk_2` FOREIGN KEY (`level_id`) REFERENCES `levels` (`level_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
