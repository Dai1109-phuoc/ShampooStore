<<<<<<< HEAD
-- Chạy file này trong phpMyAdmin (tab Import) khi đã chọn database shampoostore.
-- Chạy lại nhiều lần vẫn an toàn. Cần MariaDB (XAMPP) vì dùng ADD COLUMN IF NOT EXISTS.
=======
>>>>>>> a04a25f02218fabcd21d3e433d445da676e0bc4e
USE `shampoostore`;

CREATE TABLE IF NOT EXISTS `hoaDon` (
  `Id_HoaDon` int(6) NOT NULL AUTO_INCREMENT,
  `fullName` varchar(50) NOT NULL,
<<<<<<< HEAD
  `Address` varchar(255) NOT NULL,
=======
  `Address` varchar(100) NOT NULL,
>>>>>>> a04a25f02218fabcd21d3e433d445da676e0bc4e
  `Phone` varchar(12) NOT NULL,
  `Total` int(10) NOT NULL,
  `Create_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`Id_HoaDon`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `chiTietHD` (
  `Id_ChiTiet` int(6) NOT NULL AUTO_INCREMENT,
  `Id_HoaDon` int(6) NOT NULL,
  `Id_Product` varchar(15) NOT NULL,
  `Title` varchar(250) NOT NULL,
  `Price` int(10) NOT NULL,
  `Quantity` int(3) NOT NULL,
  `Create_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`Id_ChiTiet`),
  FOREIGN KEY (`Id_HoaDon`) REFERENCES `hoaDon` (`Id_HoaDon`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

<<<<<<< HEAD
-- Cột mới cho trang thanh toán kiểu Shopee
ALTER TABLE `hoaDon`
  MODIFY `Address` varchar(255) NOT NULL,
  ADD COLUMN IF NOT EXISTS `Order_Code` varchar(30) NULL AFTER `Id_HoaDon`,
  ADD COLUMN IF NOT EXISTS `Province` varchar(40) NOT NULL DEFAULT '' AFTER `Phone`,
  ADD COLUMN IF NOT EXISTS `Payment_Method` varchar(20) NOT NULL DEFAULT 'cod' AFTER `Address`,
  ADD COLUMN IF NOT EXISTS `Shipping_Code` varchar(10) NOT NULL DEFAULT '' AFTER `Payment_Method`,
  ADD COLUMN IF NOT EXISTS `Shipping_Fee` int(10) NOT NULL DEFAULT 0 AFTER `Shipping_Code`,
  ADD COLUMN IF NOT EXISTS `Voucher_Code` varchar(20) NOT NULL DEFAULT '' AFTER `Shipping_Fee`,
  ADD COLUMN IF NOT EXISTS `Discount` int(10) NOT NULL DEFAULT 0 AFTER `Voucher_Code`,
  ADD COLUMN IF NOT EXISTS `Subtotal` int(10) NOT NULL DEFAULT 0 AFTER `Discount`,
  ADD COLUMN IF NOT EXISTS `Status` varchar(30) NOT NULL DEFAULT 'Chờ xác nhận' AFTER `Total`,
  ADD UNIQUE KEY IF NOT EXISTS `uq_order_code` (`Order_Code`);
=======
-- Chỉ dùng khi bảng shampoo của bạn đang trống: bỏ dấu "--" ở 3 dòng dưới
-- INSERT IGNORE INTO `shampoo` (shampoo_id, shampoo_name, description, price, img, br_id, cat_id) VALUES
-- ('sp01', 'Dau goi Dove phuc hoi', 'Phuc hoi toc hu ton', 145000, 'img-01.jpg', 'D', 'dg'),
-- ('sp02', 'Sua tam Romano', 'Huong go', 139000, 'img-02.jpg', 'R', 'st');
>>>>>>> a04a25f02218fabcd21d3e433d445da676e0bc4e
