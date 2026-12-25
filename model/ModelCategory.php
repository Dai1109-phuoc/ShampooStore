<?php
class ModelCategory extends MasterModel
{
    // Trả về statement, chỉ lấy danh mục chưa bị xóa mềm
    public function getCategories()
    {
        $stmt = $this->connect->db->prepare("SELECT * FROM category WHERE deleted = 0 ORDER BY cat_id");
        $stmt->execute();
        return $stmt;
    }

    // Lấy cả danh mục đã xóa mềm (controller kiểm tra cột deleted)
    public function getCategoryById($id)
    {
        $stmt = $this->connect->db->prepare("SELECT * FROM category WHERE cat_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insertCategory($id, $name)
    {
        $stmt = $this->connect->db->prepare("INSERT INTO category (cat_id, cat_name, deleted) VALUES (?, ?, 0)");
        return $stmt->execute([$id, $name]);
    }

    // Khóa chính (cat_id) không đổi khi sửa, chỉ cập nhật tên
    public function updateCategory($id, $name)
    {
        $stmt = $this->connect->db->prepare("UPDATE category SET cat_name = ? WHERE cat_id = ?");
        return $stmt->execute([$name, $id]);
    }

    // Khôi phục danh mục đã xóa mềm với tên mới
    public function restoreCategory($id, $name)
    {
        $stmt = $this->connect->db->prepare("UPDATE category SET cat_name = ?, deleted = 0 WHERE cat_id = ?");
        return $stmt->execute([$name, $id]);
    }

    public function deleteCategory($id)
    {
        $stmt = $this->connect->db->prepare("UPDATE category SET deleted = 1 WHERE cat_id = ?");
        return $stmt->execute([$id]);
    }
}
