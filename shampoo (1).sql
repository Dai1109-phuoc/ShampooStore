-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 26, 2026 at 08:14 AM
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
-- Database: `shampoo`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `username` varchar(30) NOT NULL,
  `password` varchar(32) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(60) NOT NULL,
  `phone` varchar(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`username`, `password`, `name`, `email`, `phone`) VALUES
('admin', '21232f297a57a5a743894a0e4a801fc3', 'Administrator', '', ''),
('lvb', 'e10adc3949ba59abbe56e057f20f883e', 'Lê Văn B', '', ''),
('nvc', '81dc9bdb52d04dc20036dbd8313ed055', 'Nguyễn Văn C', '', ''),
('tva', '21232f297a57a5a743894a0e4a801fc3', 'Trần Văn A', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `brand`
--

CREATE TABLE `brand` (
  `br_id` varchar(5) NOT NULL,
  `br_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `brand`
--

INSERT INTO `brand` (`br_id`, `br_name`) VALUES
('Ch', 'Chanel'),
('Di', 'Dior'),
('D', 'Dove'),
('Gu', 'Gucci'),
('HS', 'Head & Shoulder'),
('MV', 'Mỹ Vân'),
('P', 'Pantene'),
('R', 'Romano'),
('S', 'Sunsilk'),
('X-M', 'X-Men');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `cat_id` varchar(5) NOT NULL,
  `cat_name` varchar(30) NOT NULL,
  `deleted` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`cat_id`, `cat_name`, `deleted`) VALUES
('combo', 'Combo chăm sóc', 0),
('ddvs', 'Dung dịch vệ sinh', 0),
('dg', 'Dầu gội', 0),
('dgtd', 'Dầu gội thảo dược', 0),
('lkm', 'Lăn khử mùi', 0),
('st', 'Sữa tắm', 0),
('sthh', 'Sữa tắm hương hoa', 0),
('stn', 'Sữa tắm nam', 0),
('tdnh', 'Tinh dầu nước hoa', 0),
('ttbc', 'Tẩy tế bào chết', 0);

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `img` varchar(50) NOT NULL,
  `short_content` varchar(250) NOT NULL,
  `content` text NOT NULL,
  `hot` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `img`, `short_content`, `content`, `hot`) VALUES
(1, 'qqq', 'q', 'q', 'q', 0),
(2, 'ww', 'w', 'w', 'w', 1),
(3, 'ee', 'e', 'e', 'e', 1);

-- --------------------------------------------------------

--
-- Table structure for table `order`
--

CREATE TABLE `order` (
  `Id_HoaDon` int(6) NOT NULL,
  `Order_Code` varchar(30) DEFAULT NULL,
  `fullName` varchar(50) NOT NULL,
  `Phone` varchar(12) NOT NULL,
  `Province` varchar(40) NOT NULL DEFAULT '',
  `Address` varchar(255) NOT NULL,
  `Payment_Method` varchar(20) NOT NULL DEFAULT 'cod',
  `Shipping_Code` varchar(10) NOT NULL DEFAULT '',
  `Shipping_Fee` int(10) NOT NULL DEFAULT 0,
  `Voucher_Code` varchar(20) NOT NULL DEFAULT '',
  `Discount` int(10) NOT NULL DEFAULT 0,
  `Subtotal` int(10) NOT NULL DEFAULT 0,
  `Total` int(10) NOT NULL,
  `Status` varchar(30) NOT NULL DEFAULT 'Chờ xác nhận',
  `Create_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_detail`
--

CREATE TABLE `order_detail` (
  `Id_ChiTiet` int(6) NOT NULL,
  `Id_HoaDon` int(6) NOT NULL,
  `Id_Product` varchar(15) NOT NULL,
  `Title` varchar(250) NOT NULL,
  `Price` int(10) NOT NULL,
  `Quantity` int(3) NOT NULL,
  `Create_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shampoo`
--

CREATE TABLE `shampoo` (
  `shampoo_id` varchar(15) NOT NULL,
  `shampoo_name` varchar(250) NOT NULL,
  `description` text NOT NULL,
  `price` int(11) NOT NULL,
  `img` varchar(50) NOT NULL,
  `br_id` varchar(5) NOT NULL,
  `cat_id` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `shampoo`
--

INSERT INTO `shampoo` (`shampoo_id`, `shampoo_name`, `description`, `price`, `img`, `br_id`, `cat_id`) VALUES
('SP06', 'Tinh dầu nước hoa My Van Perfume Oil - Coconut Passion', '', 100000, 'nuoc-hoa-dang-lan-hop_1.jpg', 'MV', 'tdnh'),
('SP07', 'Tinh dầu nước hoa My Van Perfume Oil - Chanel Coco', '', 120000, 'nuoc-hoa-dang-lan-hop_1.jpg', 'MV', 'tdnh'),
('SP08', 'Dung dịch vệ sinh Tía tô Nano bạc NMN Collagen', '', 100000, 've-sinh-tia-to-nano-bac-150ml.jpg', 'MV', 'ddvs'),
('SP09', 'Sữa tắm hương nước hoa nam Mỹ Vân', '', 210000, 'sua-tam-nam-350ml_1.jpg', 'MV', 'stn'),
('SP10', 'Sữa tắm hương nước hoa chiết xuất cánh hoa thật', '', 180000, 'sua-tam-hoa-hong-350ml_1.jpg', 'MV', 'sthh'),
('SP11', 'Dầu gội tinh chất cao bồ kết thảo dược', '', 170000, 'dau-goi-bo-ket-300ml.jpg', 'MV', 'dgtd'),
('SP12', 'Dung dịch vệ sinh phụ nữ chiết xuất lá trầu không', '', 250000, 'dung-dich-ve-sinh-trau-khong-150ml_1.jpg', 'MV', 'ddvs'),
('SP13', 'Dầu gội Dove phục hồi hư tổn', '', 150000, 'blog/img-01.jpg', 'D', 'dg'),
('SP14', 'Sữa tắm Romano Classic', '', 160000, 'blog/img-02.jpg', 'R', 'stn'),
('SP15', 'Dầu gội bưởi Sunsilk', '', 140000, 'blog/img-03.jpg', 'S', 'dgtd'),
('SP16', 'Tẩy Tế Bào Chết Dove Hoa Anh Đào', 'Dung tích: 280g', 165000, 'blog/img-04.jpg', 'D', 'ttbc'),
('SP17', 'Lăn Khử Mùi Romano Classic', 'Dung tích: 50ml', 80000, 'blog/img-06.jpg', 'R', 'lkm'),
('SP18', 'Dầu gội Sunsilk 631ml', 'Dung tích: 631ml', 279000, 'blog/img-05.jpg', 'S', 'dg'),
('SP19', 'Combo Dầu Gội & Sữa Tắm Chăm Sóc Toàn Diện', '', 259000, 'img-02.png', 'D', 'combo');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(6) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `permission` varchar(20) NOT NULL DEFAULT 'Thành viên',
  `created_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `permission`, `created_date`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'admin', '2026-12-22 06:33:40'),
(2, 'onion', 'f6cab2b0f71a4e6d912fd280a8ef6eef', 'Thành viên', '2026-12-15 07:05:37'),
(7, 'Daiii', 'e10adc3949ba59abbe56e057f20f883e', 'Thành viên', '2026-12-22 06:36:02'),
(8, 'hl', '49f68a5c8493ec2c0bf489821c21fc3b', 'Thành viên', '2026-12-22 08:48:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `brand`
--
ALTER TABLE `brand`
  ADD PRIMARY KEY (`br_id`),
  ADD UNIQUE KEY `br_name` (`br_name`);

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
  ADD PRIMARY KEY (`Id_HoaDon`),
  ADD UNIQUE KEY `uq_order_code` (`Order_Code`);

--
-- Indexes for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD PRIMARY KEY (`Id_ChiTiet`),
  ADD KEY `Id_HoaDon` (`Id_HoaDon`);

--
-- Indexes for table `shampoo`
--
ALTER TABLE `shampoo`
  ADD PRIMARY KEY (`shampoo_id`),
  ADD UNIQUE KEY `shampoo_name` (`shampoo_name`),
  ADD KEY `br_id` (`br_id`),
  ADD KEY `cat_id` (`cat_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order`
--
ALTER TABLE `order`
  MODIFY `Id_HoaDon` int(6) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_detail`
--
ALTER TABLE `order_detail`
  MODIFY `Id_ChiTiet` int(6) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD CONSTRAINT `order_detail_ibfk_1` FOREIGN KEY (`Id_HoaDon`) REFERENCES `order` (`Id_HoaDon`);

--
-- Constraints for table `shampoo`
--
ALTER TABLE `shampoo`
  ADD CONSTRAINT `shampoo_ibfk_1` FOREIGN KEY (`br_id`) REFERENCES `brand` (`br_id`),
  ADD CONSTRAINT `shampoo_ibfk_2` FOREIGN KEY (`cat_id`) REFERENCES `category` (`cat_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
