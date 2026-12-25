<?php
class ModelShampoo extends MasterModel
{
    // Giữ nguyên kiểu trả về để trang khách (controller/home.php, view/home/*) vẫn chạy.

    // Trả về statement (dùng foreach) - trang chủ, giỏ hàng, gợi ý
    public function getShampoos()
    {
        $sql = "SELECT s.*, c.cat_name, b.br_name
                FROM shampoo s
                LEFT JOIN category c ON s.cat_id = c.cat_id
                LEFT JOIN brand b ON s.br_id = b.br_id
                ORDER BY s.shampoo_id";
        $stmt = $this->connect->db->prepare($sql);
        $stmt->execute();
        return $stmt;
    }

    // Trả về MẢNG các dòng (trang khách đọc $rows[0] hoặc foreach)
    public function getShampooById($id)
    {
        $sql = "SELECT s.*, c.cat_name, b.br_name
                FROM shampoo s
                LEFT JOIN category c ON s.cat_id = c.cat_id
                LEFT JOIN brand b ON s.br_id = b.br_id
                WHERE s.shampoo_id = ?";
        $stmt = $this->connect->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Trả về MỘT dòng hoặc false (dùng cho trang admin)
    public function findShampoo($id)
    {
        $rows = $this->getShampooById($id);
        return $rows[0] ?? false;
    }

    public function getBrands()
    {
        $stmt = $this->connect->db->query("SELECT br_id, br_name FROM brand ORDER BY br_name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insertShampoo($d)
    {
        $sql = "INSERT INTO shampoo (shampoo_id, shampoo_name, description, price, img, br_id, cat_id)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->connect->db->prepare($sql);
        return $stmt->execute([
            $d["shampoo_id"], $d["shampoo_name"], $d["description"],
            $d["price"], $d["img"], $d["br_id"], $d["cat_id"],
        ]);
    }

    public function updateShampoo($id, $d)
    {
        $sql = "UPDATE shampoo
                SET shampoo_name = ?, description = ?, price = ?, img = ?, br_id = ?, cat_id = ?
                WHERE shampoo_id = ?";
        $stmt = $this->connect->db->prepare($sql);
        return $stmt->execute([
            $d["shampoo_name"], $d["description"], $d["price"],
            $d["img"], $d["br_id"], $d["cat_id"], $id,
        ]);
    }

    // Xóa cứng. Nếu sản phẩm đã có trong order_detail, MySQL ném lỗi khóa ngoại (SQLSTATE 23000)
    // để controller báo cho người dùng.
    public function deleteShampoo($id)
    {
        $stmt = $this->connect->db->prepare("DELETE FROM shampoo WHERE shampoo_id = ?");
        return $stmt->execute([$id]);
    }

    // Tìm theo tên, mô tả, danh mục, thương hiệu; có phân trang
    public function searchShampoos($keyword, $page = 1, $perPage = 8)
    {
        $like = '%' . addcslashes($keyword, '%_\\') . '%';
        $from = " FROM shampoo s
                  LEFT JOIN category c ON s.cat_id = c.cat_id
                  LEFT JOIN brand b ON s.br_id = b.br_id";
        $where = " WHERE s.shampoo_name LIKE :kw1
                      OR s.description LIKE :kw2
                      OR c.cat_name LIKE :kw3
                      OR b.br_name LIKE :kw4";

        $count = $this->connect->db->prepare("SELECT COUNT(*)" . $from . $where);
        foreach (['kw1', 'kw2', 'kw3', 'kw4'] as $p) {
            $count->bindValue(':' . $p, $like);
        }
        $count->execute();
        $total = (int)$count->fetchColumn();

        $sql = "SELECT s.*, c.cat_name, b.br_name" . $from . $where
             . " ORDER BY s.shampoo_name LIMIT :lim OFFSET :off";
        $stmt = $this->connect->db->prepare($sql);
        foreach (['kw1', 'kw2', 'kw3', 'kw4'] as $p) {
            $stmt->bindValue(':' . $p, $like);
        }
        $stmt->bindValue(':lim', (int)$perPage, PDO::PARAM_INT);
        $stmt->bindValue(':off', (int)(($page - 1) * $perPage), PDO::PARAM_INT);
        $stmt->execute();

        return ['items' => $stmt->fetchAll(PDO::FETCH_ASSOC), 'total' => $total];
    }

    // Sản phẩm thuộc một danh mục (có phân trang)
    public function getShampoosByCategory($catId, $page = 1, $perPage = 8)
    {
        $from = " FROM shampoo s
                  LEFT JOIN category c ON s.cat_id = c.cat_id
                  LEFT JOIN brand b ON s.br_id = b.br_id
                  WHERE s.cat_id = :cat";

        $count = $this->connect->db->prepare("SELECT COUNT(*)" . $from);
        $count->bindValue(':cat', $catId);
        $count->execute();
        $total = (int)$count->fetchColumn();

        $stmt = $this->connect->db->prepare(
            "SELECT s.*, c.cat_name, b.br_name" . $from . " ORDER BY s.shampoo_name LIMIT :lim OFFSET :off"
        );
        $stmt->bindValue(':cat', $catId);
        $stmt->bindValue(':lim', (int)$perPage, PDO::PARAM_INT);
        $stmt->bindValue(':off', (int)(($page - 1) * $perPage), PDO::PARAM_INT);
        $stmt->execute();

        return ['items' => $stmt->fetchAll(PDO::FETCH_ASSOC), 'total' => $total];
    }
}
