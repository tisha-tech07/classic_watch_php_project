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

 -- -----------------------------------------

--
-- Table structure for table `cart1`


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

 -- ------------------------------------------------------

--
-- Table structure for table `categories_types`


DROP TABLE IF EXISTS `categories_types`;

CREATE TABLE  `categories_types` (
  `Category_id` int NOT NULL AUTO_INCREMENT,
  `Category_Name` varchar(20) NOT NULL,
  `image` varchar(245) NOT NULL,
  PRIMARY KEY (`Category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `categories_types`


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


INSERT INTO `contact_table` (`contact_id`, `Name`, `Email`, `Subject`, `Message`) VALUES
(1, 'Shruti Vaghasiya', 'shruti19@gmail.com', 'Order Place', 'My order is pending not confirmed.'),
(2, 'hemu sorathiya', 'hemu1@gmail.com', 'Defected Watch', 'My watch glass is defected.');

-- --------------------------------------------------------

--
-- Table structure for table `creditcard`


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


INSERT INTO `debitcard` (`debitcardid`, `cardnumber`, `cvv`, `expdate`, `cname`) VALUES
(11, '4549822316554312', 555, '2024-08', 'ICICI BANK'),
(12, '5454545454545454', 123, '2024-10', 'ICICI BANK'),
(13, '2133131346546464', 123, '2024-07', 'ICICI BANK');

-- --------------------------------------------------------

--
-- Table structure for table `faq`


DROP TABLE IF EXISTS `faq`;
CREATE TABLE `faq` (
  `id` int NOT NULL AUTO_INCREMENT,
  `question` varchar(555) NOT NULL,
  `answer` varchar(555) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `faq`


INSERT INTO `faq` (`id`, `question`, `answer`) VALUES
(1, 'What are the main types of watches ?', 'Now, you can find several kinds of watches in the market. But the main types are still mechanical, automatic, quartz and solar based on movement. If you go by functionality, the main types of watches are chronograph, analogue, digital, and hybrid.'),
(2, 'Is sapphire crystal glass better than mineral glass ?', 'Sapphire crystal sustains scratches better than mineral glass and can get damaged only by a few rare, hard materials. Mineral glass scratches easily but it can withstand impact better than sapphire crystal.'),
(3, 'Why is it called a watch ?', ' Although mechanical watches still sell in the watch market, the vast majority of watches as of 2020 have quartz movements. One account of the origin of the word \"watch\" suggests that it came from the Old English word woecce which meant \"watchman\", because town watchmen used watches to keep track of their shifts.');

-- --------------------------------------------------------

--
-- Table structure for table `ordersummary`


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


INSERT INTO `ordersummary` (`Order_id`, `u_id`, `Name`, `City`, `Address`, `Pincode`, `PhoneNumber`, `Email`, `Total`, `Payment_method`, `qty`, `product`, `image`, `order_date`, `status`) VALUES
(80, 177, 'Shruti', 'Surat', 'A-220 pramukhchhaya society punagam,Surat', 395010, '9904364562', 'shruti19@gmail.com', 2499, 'Cash on Delivery', 1, 'Fossil Smart watch gen 5', 'fossil_smartwatch.png', '2024-12-19 10:02:36', 'Pending'),
(81, 177, 'Krinsi', 'Rajkot', '102,Sanjayraj aprt. Santoshinagar Society L.H Road,Rajkot', 395004, '7826514630', 'krinsi26@gmail.com', 2499, 'Cash on Delivery', 1, 'Fossil Smart watch gen 5', 'fossil_smartwatch.png', '2024-12-31 10:09:42', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `product_table`


DROP TABLE IF EXISTS `product_table`;
CREATE TABLE  `product_table` (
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
) ENGINE=InnoDB AUTO_INCREMENT=91 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `product_table`


INSERT INTO `product_table` (`Product_id`, `Product_name`, `Category_id`, `c_name`, `image`, `Price`, `Quantity`, `Description`, `Company_name`) VALUES
(1, 'Boult SmartWatch', 1, 'SmartWatch', 'bip_smartwatch.jpg', 1999, 50, 'Boult Squre Model,Show notafication,Call function,100+ sports model', 'Boult'),
(2, 'Fire-Boltt Hurricane', 1, 'SmartWatch', 'fire-boult.png', 1099, 50, 'Curved Glass Display with 360 Health Training, 100+ Sports Modes', 'Fire-Bolt'),
(3, 'Fossil Smart watch gen 5', 1, 'SmartWatch', 'fossil_smartwatch.png', 2499, 100, 'Fossil Brand New calling function smart watch with inbuilt GPS , smart tracker , Heart Rate moniter ', 'Fossil'),
(4, 'Fastrack Silver Steel Belt Watch', 2, 'Steel-Belt', 's1.jpg', 1799, 100, 'fastrack silver belt belt steel watch with Round dial', 'Fast track'),
(5, 'Fossil Gold Edition Watch', 2, 'Steel-Belt', 's2.jpg', 1499, 50, 'Fossil Gold Edition Watch with Round dial ', 'Fossil'),
(6, 'Rolex Diamond Watch', 3, 'Premium', 'product-6.jpg', 19999, 20, 'Brand New Rado Diamond Watch , gold steel belt watch with white diamonds ', 'Rolex'),
(7, 'Rado Black Leather Watch', 4, 'Leather', 'l1.jpg', 3999, 20, 'Rado Black Leather Watch with Premium Quality ', 'Rado'),
(8, 'Fossil Premium Leather Watch', 4, 'Leather', 'fossal.png', 2999, 20, 'Fossil Premium Leather Watch ', 'Fossil'),
(9, 'Noice SmartWatch', 0, 'SmartWatch', 'noise-1.png', 1699, 50, 'Noice Bluetooth Calling,100+ Sports model', 'Noise'),
(10, 'Titan Round Golden Model', 0, 'Premium', 'titan.png', 9999, 25, 'Golden Titan Premium Watch', 'Titan'),
(11, 'Omega Diver 300M', 0, 'Premium', 'omega.png', 14999, 25, 'Omega movemment autometic', 'OMEGA'),
(12, 'Rolex Submariner Date', 0, 'Premium', 'rolex1.png', 17999, 25, 'Rolex Submariner Date  Black Dial Oyster Perpetual 41Mm Stainless Steel And 18K Yellow Gold Men’S Watch', 'Rolex'),
(13, 'Timex Analog Watch', 0, 'Steel-Belt', 'timexsteel-removebg-preview.png', 549, 25, 'Timex Steel-Belt Analog Watch - For Men', 'Timex'),
(14, 'CITIZEN Analog Watch', 0, 'Steel-Belt', '23.png', 2999, 25, 'Round - 40 mm diameter Analog Watch - For Men', 'CITIZEN'),
(15, 'Titan Eco Analog Watch', 0, 'Leather', '28.png', 2149, 25, 'Titan Eco Analog Date function Watch - For Men', 'Titan'),
(16, 'Timewear Black Leather', 0, 'Leather', 'timewear-leather-removebg-preview.png', 1199, 25, 'TIMEWEAR New Track Number Dial, Day & Date, Black Leather Strap Analog Watch - For Men', 'TIMEWEAR'),
(17, 'Fossil Carlie  Leather', 0, 'Girls Watch', '6.png', 1799, 20, 'Carlie Mini  Gray Leather Watch', 'FOSSIL'),
(18, 'Highend Analog For Women/Girls', 0, 'Girls Watch', 'girls-2.png', 499, 20, 'Highend  Analog Watch-For Women/Girls Stylish Designer Black Green Dial Date Function', 'Highend'),
(19, 'Marabel', 0, 'Girls', 'ted.jpg', 2499, 25, 'Phylipa Romance Floral Dial Leather Strap Watch', 'TED BAKER'),
(20, 'AUREX Analogue Watch', 0, 'Girls', 'girls.png', 1099, 25, 'AUREX Analogue Girls Watch', 'AUREX');

-- --------------------------------------------------------

--
-- Table structure for table `user_master`


DROP TABLE IF EXISTS `user_master`;
CREATE TABLE `user_master` (
  `User_Id` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(20) NOT NULL,
  `Address` varchar(30) NOT NULL,
  `City` varchar(15) NOT NULL,
  `Pincode` varchar(6) NOT NULL,
  `Birthdate` date NOT NULL,
  `Mobile_Number` varchar(10) NOT NULL,
  `Email_Id` varchar(20) NOT NULL,
  `Password` varchar(20) NOT NULL,
  `scode` varchar(255) NOT NULL,
  PRIMARY KEY (`User_Id`),
  UNIQUE KEY `Email_Id` (`City`,`Name`)
) ENGINE=InnoDB AUTO_INCREMENT=184 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_master`


INSERT INTO `user_master` (`User_Id`, `Name`, `Address`, `City`, `Pincode`, `Birthdate`, `Mobile_Number`, `Email_Id`, `Password`, `scode`) VALUES
(10, 'Shruti Vaghasiya', 'varachha', 'Surat', '395006', '2004-11-19', '9904362053', 'shruti19@gmail.com', '141019', '1291'),
(20, 'Krinsi Patel', 'katargam', 'Surat', '395007', '2004-12-26', '9104417338', 'krinsi26@gmail.com', '261219', '2311');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`


DROP TABLE IF EXISTS `wishlist`;
CREATE TABLE `wishlist` (
  `w_id` int NOT NULL AUTO_INCREMENT,
  `u_id` int NOT NULL,
  `p_name` varchar(255) NOT NULL,
  `price` int NOT NULL,
  `qty` int NOT NULL,
  `total` int NOT NULL,
  `img` varchar(255) NOT NULL,
  PRIMARY KEY (`w_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `wishlist`


INSERT INTO `wishlist` (`w_id`, `u_id`, `p_name`, `price`, `qty`, `total`, `img`) VALUES
(2, 14, 'Fire-Boltt Hurricane', 1099, 1, 1099, 'fire-boult.png');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
