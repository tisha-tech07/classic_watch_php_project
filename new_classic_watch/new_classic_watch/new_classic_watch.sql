-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 19, 2024 at 07:25 AM
-- Server version: 8.0.31
-- PHP Version: 8.0.26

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
--

DROP TABLE IF EXISTS `admin_login_table`;
CREATE TABLE IF NOT EXISTS `admin_login_table` (
  `Admin_Login_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Admin_password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  PRIMARY KEY (`Admin_Login_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin_login_table`
--

INSERT INTO `admin_login_table` (`Admin_Login_id`, `Admin_password`) VALUES
('admin@gmail.com', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `cart1`
--

DROP TABLE IF EXISTS `cart1`;
CREATE TABLE IF NOT EXISTS `cart1` (
  `cid` int NOT NULL AUTO_INCREMENT,
  `uid` int NOT NULL,
  `p_img` varchar(255) NOT NULL,
  `p_name` varchar(255) NOT NULL,
  `qty` int NOT NULL,
  `price` int NOT NULL,
  `total` int NOT NULL,
  PRIMARY KEY (`cid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories_types`
--

DROP TABLE IF EXISTS `categories_types`;
CREATE TABLE IF NOT EXISTS `categories_types` (
  `Category_id` int NOT NULL AUTO_INCREMENT,
  `Category_Name` varchar(20) NOT NULL,
  `image` varchar(255) NOT NULL,
  PRIMARY KEY (`Category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories_types`
--

INSERT INTO `categories_types` (`Category_id`, `Category_Name`, `image`) VALUES
(1, 'SmartWatch', '38.png'),
(2, 'Steel-Belt', '25.png'),
(3, 'Premium', 'rolex.png'),
(4, 'Leather', 'rado-leather.png'),
(30, 'Girls', '4.png'),
(31, 'Digital', 'Digi4.png');

-- --------------------------------------------------------

--
-- Table structure for table `contact_table`
--

DROP TABLE IF EXISTS `contact_table`;
CREATE TABLE IF NOT EXISTS `contact_table` (
  `contact_id` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(30) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Subject` varchar(15) NOT NULL,
  `Message` varchar(500) NOT NULL,
  PRIMARY KEY (`contact_id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contact_table`
--

INSERT INTO `contact_table` (`contact_id`, `Name`, `Email`, `Subject`, `Message`) VALUES
(13, 'Vinay Sakariya', 'vinay12@gmail.com', 'Order Place', 'My order is pending not confirmed.'),
(14, 'Rohan Chauhan', 'rohan11@gmail.com', 'Defected Watch', 'My watch glass is defected.');

-- --------------------------------------------------------

--
-- Table structure for table `creditcard`
--

DROP TABLE IF EXISTS `creditcard`;
CREATE TABLE IF NOT EXISTS `creditcard` (
  `creditcardid` int NOT NULL AUTO_INCREMENT,
  `cardnumber` varchar(19) NOT NULL,
  `cvv` varchar(3) NOT NULL,
  `expdate` varchar(11) NOT NULL,
  `cname` varchar(20) NOT NULL,
  PRIMARY KEY (`creditcardid`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `debitcard`
--

DROP TABLE IF EXISTS `debitcard`;
CREATE TABLE IF NOT EXISTS `debitcard` (
  `debitcardid` int NOT NULL AUTO_INCREMENT,
  `cardnumber` varchar(19) NOT NULL,
  `cvv` int NOT NULL,
  `expdate` varchar(11) NOT NULL,
  `cname` varchar(20) NOT NULL,
  PRIMARY KEY (`debitcardid`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `debitcard`
--

INSERT INTO `debitcard` (`debitcardid`, `cardnumber`, `cvv`, `expdate`, `cname`) VALUES
(11, '4549822316554312', 555, '2024-08', 'ICICI BANK'),
(12, '5454545454545454', 123, '2024-08', 'ICICI BANK'),
(13, '2133131346546464', 123, '2024-08', 'ICICI BANK');

-- --------------------------------------------------------

--
-- Table structure for table `faq`
--

DROP TABLE IF EXISTS `faq`;
CREATE TABLE IF NOT EXISTS `faq` (
  `id` int NOT NULL AUTO_INCREMENT,
  `question` varchar(555) NOT NULL,
  `answer` varchar(555) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `faq`
--

INSERT INTO `faq` (`id`, `question`, `answer`) VALUES
(4, 'What are the main types of watches ?', 'Now, you can find several kinds of watches in the market. But the main types are still mechanical, automatic, quartz and solar based on movement. If you go by functionality, the main types of watches are chronograph, analogue, digital, and hybrid.'),
(5, 'Is sapphire crystal glass better than mineral glass ?', 'Sapphire crystal sustains scratches better than mineral glass and can get damaged only by a few rare, hard materials. Mineral glass scratches easily but it can withstand impact better than sapphire crystal.'),
(6, 'Why is it called a watch ?', ' Although mechanical watches still sell in the watch market, the vast majority of watches as of 2020 have quartz movements. One account of the origin of the word \"watch\" suggests that it came from the Old English word woecce which meant \"watchman\", because town watchmen used watches to keep track of their shifts.');

-- --------------------------------------------------------

--
-- Table structure for table `ordersummary`
--

DROP TABLE IF EXISTS `ordersummary`;
CREATE TABLE IF NOT EXISTS `ordersummary` (
  `Order_id` int NOT NULL AUTO_INCREMENT,
  `u_id` int NOT NULL,
  `Name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `City` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Pincode` int NOT NULL,
  `PhoneNumber` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Total` int NOT NULL,
  `Payment_method` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `qty` int NOT NULL,
  `product` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(255) NOT NULL,
  PRIMARY KEY (`Order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=82 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ordersummary`
--

INSERT INTO `ordersummary` (`Order_id`, `u_id`, `Name`, `City`, `Address`, `Pincode`, `PhoneNumber`, `Email`, `Total`, `Payment_method`, `qty`, `product`, `image`, `order_date`, `status`) VALUES
(80, 177, 'rohan', 'Surat', '102,Sanjayraj aprt. Santoshinagar Society L.H Road,Surat', 395006, '9904364562', 'vinay12@gmail.com', 2499, 'Cash on Delivery', 1, 'Fossil Smart watch gen 5', 'fossil_smartwatch.png', '2024-03-13 10:02:36', 'Pending'),
(81, 177, 'rohan', 'Rajkot', '102,Sanjayraj aprt. Santoshinagar Society L.H Road,Surat', 395004, '7826514630', 'jay12@gmail.com', 2499, 'Cash on Delivery', 1, 'Fossil Smart watch gen 5', 'fossil_smartwatch.png', '2024-03-13 10:09:42', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `product_table`
--

DROP TABLE IF EXISTS `product_table`;
CREATE TABLE IF NOT EXISTS `product_table` (
  `Product_id` int NOT NULL AUTO_INCREMENT,
  `Product_name` varchar(50) NOT NULL,
  `Category_id` int NOT NULL,
  `c_name` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `Price` int NOT NULL,
  `Quantity` int NOT NULL,
  `Description` varchar(500) NOT NULL,
  `Company_name` varchar(15) NOT NULL,
  PRIMARY KEY (`Product_id`),
  KEY `Category_id` (`Category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=91 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `product_table`
--

INSERT INTO `product_table` (`Product_id`, `Product_name`, `Category_id`, `c_name`, `image`, `Price`, `Quantity`, `Description`, `Company_name`) VALUES
(28, 'Boult SmartWatch', 1, 'SmartWatch', 'bip_smartwatch.jpg', 1999, 50, 'Boult Squre Model,Show notafication,Call function,100+ sports model', 'Boult'),
(41, 'Fire-Boltt Hurricane', 1, 'SmartWatch', 'fire-boult.png', 1099, 50, 'Curved Glass Display with 360 Health Training, 100+ Sports Modes', 'Fire-Bolt'),
(43, 'Fossil Smart watch gen 5', 1, 'SmartWatch', 'fossil_smartwatch.png', 2499, 100, 'Fossil Brand New calling function smart watch with inbuilt GPS , smart tracker , Heart Rate moniter ', 'Fossil'),
(44, 'Fastrack Silver Steel Belt Watch', 2, 'Steel-Belt', 's1.jpg', 1799, 100, 'fastrack silver belt belt steel watch with Round dial', 'Fast track'),
(45, 'Fossil Gold Edition Watch', 2, 'Steel-Belt', 's2.jpg', 1499, 50, 'Fossil Gold Edition Watch with Round dial ', 'Fossil'),
(48, 'Rolex Diamond Watch', 3, 'Premium', 'product-6.jpg', 19999, 20, 'Brand New Rado Diamond Watch , gold steel belt watch with white diamonds ', 'Rolex'),
(49, 'Rado Black Leather Watch', 4, 'Leather', 'l1.jpg', 3999, 20, 'Rado Black Leather Watch with Premium Quality ', 'Rado'),
(50, 'Fossil Premium Leather Watch', 4, 'Leather', 'fossal.png', 2999, 20, 'Fossil Premium Leather Watch ', 'Fossil'),
(59, 'Noice SmartWatch', 0, 'SmartWatch', 'noise-1.png', 1699, 50, 'Noice Bluetooth Calling,100+ Sports model', 'Noise'),
(60, 'Titan Round Golden Model', 0, 'Premium', 'titan.png', 9999, 25, 'Golden Titan Premium Watch', 'Titan'),
(61, 'Omega Diver 300M', 0, 'Premium', 'omega.png', 14999, 25, 'Omega movemment autometic', 'OMEGA'),
(62, 'Rolex Submariner Date', 0, 'Premium', 'rolex1.png', 17999, 25, 'Rolex Submariner Date  Black Dial Oyster Perpetual 41Mm Stainless Steel And 18K Yellow Gold Men’S Watch', 'Rolex'),
(63, 'Timex Analog Watch', 0, 'Steel-Belt', 'timexsteel-removebg-preview.png', 549, 25, 'Timex Steel-Belt Analog Watch - For Men', 'Timex'),
(64, 'CITIZEN Analog Watch', 0, 'Steel-Belt', '23.png', 2999, 25, 'Round - 40 mm diameter Analog Watch - For Men', 'CITIZEN'),
(66, 'Titan Eco Analog Watch', 0, 'Leather', '28.png', 2149, 25, 'Titan Eco Analog Date function Watch - For Men', 'Titan'),
(67, 'Timewear Black Leather', 0, 'Leather', 'timewear-leather-removebg-preview.png', 1199, 25, 'TIMEWEAR New Track Number Dial, Day & Date, Black Leather Strap Analog Watch - For Men', 'TIMEWEAR'),
(83, 'Fossil Carlie  Leather', 0, 'Girls Watch', '6.png', 1799, 20, 'Carlie Mini  Gray Leather Watch', 'FOSSIL'),
(86, 'Highend Analog For Women/Girls', 0, 'Girls Watch', 'girls-2.png', 499, 20, 'Highend  Analog Watch-For Women/Girls Stylish Designer Black Green Dial Date Function', 'Highend'),
(87, 'Marabel', 0, 'Girls', 'ted.jpg', 2499, 25, 'Phylipa Romance Floral Dial Leather Strap Watch', 'TED BAKER'),
(88, 'AUREX Analogue Watch', 0, 'Girls', 'girls.png', 1099, 25, 'AUREX Analogue Girls Watch', 'AUREX'),
(89, 'Fossile Carlie Leather', 0, 'Girls', '6.png', 1799, 25, 'Carlie Mini Gray Leather Watch', 'FOSSIL'),
(90, 'Highend Analog For Woman/Girls', 0, 'Girls', 'girls-2.png', 999, 25, 'Highend Analog Watch-For Women/Girls Stylish Designer Black Green Dial Date Function', 'Highend ');

-- --------------------------------------------------------

--
-- Table structure for table `user_master`
--

DROP TABLE IF EXISTS `user_master`;
CREATE TABLE IF NOT EXISTS `user_master` (
  `User_Id` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(20) NOT NULL,
  `Address` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `City` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Pincode` varchar(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Birthdate` date NOT NULL,
  `Mobile_Number` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Email_Id` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Password` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `scode` varchar(255) NOT NULL,
  PRIMARY KEY (`User_Id`),
  UNIQUE KEY `Email_Id` (`City`,`Name`)
) ENGINE=InnoDB AUTO_INCREMENT=184 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_master`
--

INSERT INTO `user_master` (`User_Id`, `Name`, `Address`, `City`, `Pincode`, `Birthdate`, `Mobile_Number`, `Email_Id`, `Password`, `scode`) VALUES
(177, 'Vinay Sakariya', 'varachha', 'Surat', '395006', '2003-10-15', '9904362053', 'vinay12@gmail.com', '123456', '1291'),
(183, 'Rohan Chauhan', 'katargam', 'Surat', '395007', '2003-11-23', '9104417338', 'rohan11@gmail.com', 'rohan123', '2311');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

DROP TABLE IF EXISTS `wishlist`;
CREATE TABLE IF NOT EXISTS `wishlist` (
  `w_id` int NOT NULL AUTO_INCREMENT,
  `u_id` int NOT NULL,
  `p_name` varchar(255) NOT NULL,
  `price` int NOT NULL,
  `qty` int NOT NULL,
  `total` int NOT NULL,
  `img` varchar(255) NOT NULL,
  PRIMARY KEY (`w_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`w_id`, `u_id`, `p_name`, `price`, `qty`, `total`, `img`) VALUES
(2, 0, 'Fire-Boltt Hurricane', 1099, 1, 1099, 'fire-boult.png'),
(4, 174, 'Fire-Boltt Hurricane', 1099, 1, 1099, 'fire-boult.png');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
