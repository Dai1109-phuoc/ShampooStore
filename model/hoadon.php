<?php
require_once 'model/MasterModel.php';

class ModelHoaDon extends MasterModel
{
<<<<<<< HEAD
    public static $statuses = [
        'Chờ xác nhận'   => ['label' => 'Chờ xác nhận',   'color' => '#f5a623', 'badge' => 'warning'],
        'Đã xác nhận'    => ['label' => 'Đã xác nhận',    'color' => '#2d9cdb', 'badge' => 'info'],
        'Đang giao hàng' => ['label' => 'Đang giao hàng', 'color' => '#9b51e0', 'badge' => 'primary'],
        'Đã giao hàng'   => ['label' => 'Đã giao hàng',   'color' => '#27ae60', 'badge' => 'success'],
        'Đã hủy'         => ['label' => 'Đã hủy',         'color' => '#eb5757', 'badge' => 'danger'],
    ];

    public function taoDonHang(array $o, array $items)
=======
    // Lưu hoaDon trước, lấy lastInsertId rồi lưu từng dòng vào chiTietHD
    public function taoHoaDon($fullName, $address, $phone, $cart)
>>>>>>> a04a25f02218fabcd21d3e433d445da676e0bc4e
    {
        $db = $this->connect->db;
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

<<<<<<< HEAD
        for ($try = 0; $try < 5; $try++) {
            $code = $this->sinhMaDon();
            $db->beginTransaction();
            try {
                $stmt = $db->prepare(
                    "INSERT INTO hoaDon (Order_Code, fullName, Phone, Province, Address, Payment_Method,
                                         Shipping_Code, Shipping_Fee, Voucher_Code, Discount, Subtotal, Total, Status)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Chờ xác nhận')"
                );
                $stmt->execute([
                    $code, $o['full_name'], $o['phone'], $o['province'], $o['address_detail'],
                    $o['payment_code'], $o['shipping_code'], $o['shipping_fee'], $o['voucher_code'],
                    $o['shipping_discount'] + $o['order_discount'], $o['subtotal'], $o['grand_total'],
                ]);
                $idHoaDon = $db->lastInsertId();

                $stmt = $db->prepare("INSERT INTO chiTietHD (Id_HoaDon, Id_Product, Title, Price, Quantity) VALUES (?, ?, ?, ?, ?)");
                foreach ($items as $it) {
                    $stmt->execute([$idHoaDon, $it['id'], $it['title'], $it['price'], $it['sl']]);
                }
                $db->commit();
                return $code;
            } catch (PDOException $e) {
                $db->rollBack();
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
            }
        }
        throw new Exception('Không tạo được mã đơn hàng');
    }

    private function sinhMaDon()
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $rand = '';
        for ($i = 0; $i < 6; $i++) {
            $rand .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return 'SP' . date('ymd') . '-' . $rand;
    }

    public function getOrders($status = '', $keyword = '')
    {
        $sql = "SELECT * FROM hoaDon WHERE 1=1";
        $params = [];

        if ($status !== '' && isset(self::$statuses[$status])) {
            $sql .= " AND Status = ?";
            $params[] = $status;
        }

        if ($keyword !== '') {
            $sql .= " AND (Order_Code LIKE ? OR fullName LIKE ? OR Phone LIKE ?)";
            $kw = '%' . $keyword . '%';
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
        }

        $sql .= " ORDER BY Create_date DESC, Id_HoaDon DESC";

        $stmt = $this->connect->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOrderById($id)
    {
        $stmt = $this->connect->db->prepare("SELECT * FROM hoaDon WHERE Id_HoaDon = ?");
        $stmt->execute([(int)$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getOrderByCode($code)
    {
        $stmt = $this->connect->db->prepare("SELECT * FROM hoaDon WHERE Order_Code = ?");
        $stmt->execute([$code]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getOrderItems($idHoaDon)
    {
        $stmt = $this->connect->db->prepare(
            "SELECT * FROM chiTietHD WHERE Id_HoaDon = ? ORDER BY Id_ChiTiet ASC"
        );
        $stmt->execute([(int)$idHoaDon]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status)
    {
        if (!isset(self::$statuses[$status])) {
            return false;
        }
        $stmt = $this->connect->db->prepare("UPDATE hoaDon SET Status = ? WHERE Id_HoaDon = ?");
        return $stmt->execute([$status, (int)$id]);
    }

    public function countByStatus()
    {
        $sql = "SELECT Status, COUNT(*) AS total FROM hoaDon GROUP BY Status";
        $stmt = $this->connect->db->query($sql);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $counts = [];
        foreach (array_keys(self::$statuses) as $s) {
            $counts[$s] = 0;
        }
        $counts['all'] = 0;

        foreach ($rows as $row) {
            $st = $row['Status'];
            $n = (int)$row['total'];
            if (isset($counts[$st])) {
                $counts[$st] = $n;
            }
            $counts['all'] += $n;
        }
        return $counts;
    }
}
?>
=======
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
>>>>>>> a04a25f02218fabcd21d3e433d445da676e0bc4e
