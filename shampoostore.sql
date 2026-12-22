SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `shampoostore`
--
CREATE DATABASE IF NOT EXISTS `shampoostore` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `shampoostore`;

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE IF NOT EXISTS `admin` (
  `username` varchar(30) NOT NULL,
  `password` varchar(32) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(60) NOT NULL,
  `phone` varchar(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`username`, `password`, `name`, `email`, `phone`) VALUES
('lvb', 'e10adc3949ba59abbe56e057f20f883e', 'Lê Văn B', '', ''),
('nvc', '81dc9bdb52d04dc20036dbd8313ed055', 'Nguyễn Văn C', '', ''),
('tva', '21232f297a57a5a743894a0e4a801fc3', 'Trần Văn A', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE IF NOT EXISTS `category` (
  `cat_id` varchar(5) NOT NULL,
  `cat_name` varchar(30) NOT NULL,
  `deleted` tinyint(4) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`cat_id`, `cat_name`, `deleted`) VALUES
('dg', 'Dau goi', 0),
('st', 'Sua tam', 0),
('ddvs', 'Dung dich ve sinh', 0),
('tdnh', 'Tinh dau nuoc hoa', 0),
('dgtd', 'Dau goi thao duoc', 0),
('stn', 'Sua tam nam', 0),
('sthh', 'Sua tam huong hoa', 0);

-- --------------------------------------------------------

--
-- Table structure for table `brand`
--

CREATE TABLE IF NOT EXISTS `brand` (
  `br_id` varchar(5) NOT NULL,
  `br_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `brand`
--

INSERT INTO `brand` (`br_id`, `br_name`) VALUES
('D', 'Dove'),
('HS', 'Head & Shoulder'),
('P', 'Pantene'),
('S', 'Sunsilk'),
('T', 'Tresemme'),
('R', 'Romano'),
('X-M', 'X-Men'),
('Di', 'Dior'),
('Ch', 'Chanel'),
('Gu', 'Gucci');

-- --------------------------------------------------------

--
-- Table structure for table `shampoo`
--

CREATE TABLE IF NOT EXISTS `shampoo` (
  `shampoo_id` varchar(15) NOT NULL,
  `shampoo_name` varchar(250) NOT NULL,
  `description` text NOT NULL,
  `price` int(11) NOT NULL,
  `img` varchar(50) NOT NULL,
  `br_id` varchar(5) NOT NULL,
  `cat_id` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE IF NOT EXISTS `news` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `img` varchar(50) NOT NULL,
  `short_content` varchar(250) NOT NULL,
  `content` text NOT NULL,
  `hot` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `img`, `short_content`, `content`, `hot`) VALUES
(1, 'qqq', 'q', 'q', 'q', 0),
(2, 'ww', 'w', 'w', 'w', 1),
(3, 'ee', 'e', 'e', 'e', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `email` varchar(50) NOT NULL,
  `password` varchar(32) NOT NULL,
  `name` varchar(50) NOT NULL,
  `address` varchar(100) NOT NULL,
  `phone` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`email`, `password`, `name`, `address`, `phone`) VALUES
('dai@gmail.com', 'dai2007', 'Tran Thanh Phuoc', 'Tan Nhut', '0903819815'),
('bao@gmail.com', 'bao2007', 'Nguyen Hoang Gia Bao', 'Can Gio', '0931352718');

-- --------------------------------------------------------

--
-- Table structure for table `order`
--

CREATE TABLE IF NOT EXISTS `order` (
  `order_id` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `order_date` datetime NOT NULL,
  `consignee_name` varchar(50) NOT NULL,
  `consignee_add` varchar(80) NOT NULL,
  `consignee_phone` varchar(12) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `order_detail`
--

CREATE TABLE IF NOT EXISTS `order_detail` (
  `order_id` varchar(100) NOT NULL,
  `shampoo_id` varchar(15) NOT NULL,
  `quantity` tinyint(3) unsigned NOT NULL,
  `price` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `shampoo`
--
ALTER TABLE `shampoo`
  ADD PRIMARY KEY (`shampoo_id`),
  ADD UNIQUE KEY `shampoo_name` (`shampoo_name`),
  ADD KEY `br_id` (`br_id`),
  ADD KEY `cat_id` (`cat_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`cat_id`),
  ADD UNIQUE KEY `cat_name` (`cat_name`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `email` (`email`);

--
-- Indexes for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD PRIMARY KEY (`order_id`,`shampoo_id`),
  ADD KEY `shampoo_id` (`shampoo_id`);

--
-- Indexes for table `brand`
--
ALTER TABLE `brand`
  ADD PRIMARY KEY (`br_id`),
  ADD UNIQUE KEY `br_name` (`br_name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`email`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `shampoo`
--
ALTER TABLE `shampoo`
  ADD CONSTRAINT `shampoo_ibfk_1` FOREIGN KEY (`br_id`) REFERENCES `brand` (`br_id`),
  ADD CONSTRAINT `shampoo_ibfk_2` FOREIGN KEY (`cat_id`) REFERENCES `category` (`cat_id`);

--
-- Constraints for table `order`
--
ALTER TABLE `order`
  ADD CONSTRAINT `order_ibfk_1` FOREIGN KEY (`email`) REFERENCES `users` (`email`);

--
-- Constraints for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD CONSTRAINT `order_detail_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `order` (`order_id`),
  ADD CONSTRAINT `order_detail_ibfk_2` FOREIGN KEY (`shampoo_id`) REFERENCES `shampoo` (`shampoo_id`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;