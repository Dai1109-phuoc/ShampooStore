USE `shampoostore`;

CREATE TABLE IF NOT EXISTS `hoaDon` (
  `Id_HoaDon` int(6) NOT NULL AUTO_INCREMENT,
  `fullName` varchar(50) NOT NULL,
  `Address` varchar(100) NOT NULL,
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

-- Chỉ dùng khi bảng shampoo của bạn đang trống: bỏ dấu "--" ở 3 dòng dưới
-- INSERT IGNORE INTO `shampoo` (shampoo_id, shampoo_name, description, price, img, br_id, cat_id) VALUES
-- ('sp01', 'Dau goi Dove phuc hoi', 'Phuc hoi toc hu ton', 145000, 'img-01.jpg', 'D', 'dg'),
-- ('sp02', 'Sua tam Romano', 'Huong go', 139000, 'img-02.jpg', 'R', 'st');
