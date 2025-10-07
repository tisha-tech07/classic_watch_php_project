-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 03, 2021 at 12:33 PM
-- Server version: 10.4.13-MariaDB
-- PHP Version: 7.4.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;


--
-- Database: `new_classic_watch`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_login_table`


DROP TABLE IF EXISTS `admin_login_table`;

CREATE TABLE `admin_login_table` (
  `Admin_Login_id` varchar(24)  NOT NULL,
  `Admin_password` varchar(26)  NOT NULL,
  PRIMARY KEY (`Admin_Login_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
--
-- Dumping data for table `admin_login_table`
--

INSERT INTO `admin_login_table` (`Admin_Login_id`, `Admin_password`) VALUES
('admin@gmail.com', 'admin');


----------------------------------------------------------

--
-- Table structure for table `cart1`
--

DROP TABLE IF EXISTS `cart1`;

CREATE TABLE  `cart1` (
  `cid` int NOT NULL AUTO_INCREMENT,
  `uid` int NOT NULL,
  `p_img` varchar(230)NOT NULL,
  `p_name` varchar(25) NOT NULL,
  `qty` int NOT NULL,
  `price` int NOT NULL,
  `total` int NOT NULL,
   PRIMARY KEY (`cid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

 --------------------------------------------------------

--
-- Table structure for table `categories_types`
--

DROP TABLE IF EXISTS `categories_types`;

CREATE TABLE  `categories_types` (
  `Category_id` int NOT NULL AUTO_INCREMENT,
  `Category_Name` varchar(20) NOT NULL,
  `image` varchar(245) NOT NULL,
  PRIMARY KEY (`Category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `categories_types`
--

INSERT INTO `categories_types` (`Category_id`, `Category_Name`, `image`) VALUES
(1, 'SmartWatch', '38.png'),
(2, 'Steel-Belt', '25.png'),
(3, 'Premium', 'rolex.png'),
(4, 'Leather', 'rado-leather.png'),
(5, 'Girls', '4.png'),
(6, 'Digital', 'Digi4.png');

-- --------------------------------------------------------

--
-- Table structure for table `contact_table`
--

DROP TABLE IF EXISTS `contact_table`;

CREATE TABLE  `contact_table` (
  `contact_id` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(30) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Subject` varchar(15) NOT NULL,
  `Message` varchar(500) NOT NULL,
  PRIMARY KEY (`contact_id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `contact_table`
--

INSERT INTO `contact_table` (`contact_id`, `Name`, `Email`, `Subject`, `Message`) VALUES
(1, 'Shruti Vaghasiya', 'shruti19@gmail.com', 'Order Place', 'My order is pending not confirmed.'),
(2, 'hemu sorathiya', 'hemu1@gmail.com', 'Defected Watch', 'My watch glass is defected.');

-- --------------------------------------------------------

--
-- Table structure for table `creditcard`
--

DROP TABLE IF EXISTS `creditcard`;
CREATE TABLE  `creditcard` (
  `creditcardid` int NOT NULL AUTO_INCREMENT,
  `cardnumber` varchar(19) NOT NULL,
  `cvv` varchar(3) NOT NULL,
  `expdate` varchar(11) NOT NULL,
  `cname` varchar(20) NOT NULL,
  PRIMARY KEY (`creditcardid`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `debitcard`
--

DROP TABLE IF EXISTS `debitcard`;
CREATE TABLE `debitcard` (
  `debitcardid` int NOT NULL AUTO_INCREMENT,
  `cardnumber` varchar(19) NOT NULL,
  `cvv` int NOT NULL,
  `expdate` varchar(11) NOT NULL,
  `cname` varchar(20) NOT NULL,
  PRIMARY KEY (`debitcardid`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `debitcard`
--

INSERT INTO `debitcard` (`debitcardid`, `cardnumber`, `cvv`, `expdate`, `cname`) VALUES
(11, '4549822316554312', 555, '2024-08', 'ICICI BANK'),
(12, '5454545454545454', 123, '2024-10', 'ICICI BANK'),
(13, '2133131346546464', 123, '2024-07', 'ICICI BANK');

-- --------------------------------------------------------

--
-- Table structure for table `faq`
--

DROP TABLE IF EXISTS `faq`;
CREATE TABLE `faq` (
  `id` int NOT NULL AUTO_INCREMENT,
  `question` varchar(555) NOT NULL,
  `answer` varchar(555) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `faq`
--

INSERT INTO `faq` (`id`, `question`, `answer`) VALUES
(1, 'What are the main types of watches ?', 'Now, you can find several kinds of watches in the market. But the main types are still mechanical, automatic, quartz and solar based on movement. If you go by functionality, the main types of watches are chronograph, analogue, digital, and hybrid.'),
(2, 'Is sapphire crystal glass better than mineral glass ?', 'Sapphire crystal sustains scratches better than mineral glass and can get damaged only by a few rare, hard materials. Mineral glass scratches easily but it can withstand impact better than sapphire crystal.'),
(3, 'Why is it called a watch ?', ' Although mechanical watches still sell in the watch market, the vast majority of watches as of 2020 have quartz movements. One account of the origin of the word \"watch\" suggests that it came from the Old English word woecce which meant \"watchman\", because town watchmen used watches to keep track of their shifts.');

-- --------------------------------------------------------

--
-- Table structure for table `ordersummary`
--

DROP TABLE IF EXISTS `ordersummary`;
CREATE TABLE  `ordersummary` (
  `Order_id` int NOT NULL AUTO_INCREMENT,
  `u_id` int NOT NULL,
  `Name` varchar(255) CHARACTER SET utf8mb4  NOT NULL,
  `City` varchar(255) CHARACTER SET utf8mb4  NOT NULL,
  `Address` varchar(255) CHARACTER SET utf8mb4  NOT NULL,
  `Pincode` int NOT NULL,
  `PhoneNumber` varchar(255) CHARACTER SET utf8mb4  NOT NULL,
  `Email` varchar(255) CHARACTER SET utf8mb4  NOT NULL,
  `Total` int NOT NULL,
  `Payment_method` varchar(255) CHARACTER SET utf8mb4  NOT NULL,
  `qty` int NOT NULL,
  `product` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(255) NOT NULL,
  PRIMARY KEY (`Order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=82 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ordersummary`
--

INSERT INTO `ordersummary` (`Order_id`, `u_id`, `Name`, `City`, `Address`, `Pincode`, `PhoneNumber`, `Email`, `Total`, `Payment_method`, `qty`, `product`, `image`, `order_date`, `status`) VALUES
(80, 177, 'Shruti', 'Surat', 'A-220 pramukhchhaya society punagam,Surat', 395010, '9904364562', 'shruti19@gmail.com', 2499, 'Cash on Delivery', 1, 'Fossil Smart watch gen 5', 'fossil_smartwatch.png', '2024-12-19 10:02:36', 'Pending'),
(81, 177, 'Krinsi', 'Rajkot', '102,Sanjayraj aprt. Santoshinagar Society L.H Road,Rajkot', 395004, '7826514630', 'krinsi26@gmail.com', 2499, 'Cash on Delivery', 1, 'Fossil Smart watch gen 5', 'fossil_smartwatch.png', '2024-12-31 10:09:42', 'Pending');
