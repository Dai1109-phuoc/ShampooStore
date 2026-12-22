<?php
require_once 'model/master.php';

class ModelShampoo extends MasterModel
{
    // Lấy toàn bộ sản phẩm kèm tên danh mục và thương hiệu cho trang chủ
    public function getAllShampoos()
    {
        $db = new connect();
        $sql = "SELECT s.*, c.cat_name, b.br_name 
                FROM shampoo s 
                LEFT JOIN category c ON s.cat_id = c.cat_id 
                LEFT JOIN brand b ON s.br_id = b.br_id";
        return $db->getList($sql);
    }

    // Lấy 1 sản phẩm để bỏ vào giỏ hàng
    public function findShampoo($id)
    {
        $stmt = $this->connect->db->prepare("SELECT * FROM shampoo WHERE shampoo_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Lấy chi tiết 1 sản phẩm theo shampoo_id cho trang chi tiết ($_GET['id'])
    public function getShampooById($id)
{
    $db = new connect();
    $sql = "SELECT s.*, c.cat_name, b.br_name 
            FROM shampoo s 
            LEFT JOIN category c ON s.cat_id = c.cat_id 
            LEFT JOIN brand b ON s.br_id = b.br_id 
            WHERE s.shampoo_id = '$id'";
    $stmt = $db->getList($sql);
    return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
}
}
?>