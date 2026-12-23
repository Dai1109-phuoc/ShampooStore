<?php
require_once 'model/MasterModel.php';

class ModelHoaDon extends MasterModel
{
    // Lưu hoaDon trước, lấy lastInsertId rồi lưu từng dòng vào chiTietHD
    public function taoHoaDon($fullName, $address, $phone, $cart)
    {
        $db = $this->connect->db;
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['sl'];
        }

        $db->beginTransaction(); // lỗi giữa chừng thì không lưu gì cả
        try {
            $stmt = $db->prepare("INSERT INTO hoaDon (fullName, Address, Phone, Total) VALUES (?, ?, ?, ?)");
            $stmt->execute([$fullName, $address, $phone, $total]);
            $idHoaDon = $db->lastInsertId();

            $stmt = $db->prepare("INSERT INTO chiTietHD (Id_HoaDon, Id_Product, Title, Price, Quantity) VALUES (?, ?, ?, ?, ?)");
            foreach ($cart as $item) {
                $stmt->execute([$idHoaDon, $item['id'], $item['title'], $item['price'], $item['sl']]);
            }

            $db->commit();
            return $idHoaDon;
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }
}
?>
