<?php
require_once "./config/const.php";
require_once "./model/ModelShampoo.php";
require_once "./model/ModelCategory.php";

class AdminShampoo
{
    // Front-end đọc ảnh từ public/images/<img>, nên ảnh upload cũng lưu ở đây
    const UPLOAD_DIR = "./public/images/";
    const MAX_SIZE = 5242880; // 5 MB
    const ALLOWED_EXT = ["jpg", "jpeg", "png", "gif", "webp"];

    public function __construct()
    {
        requireAdmin();
    }

    public function index()
    {
        $model = new ModelShampoo();
        $result = $model->getShampoos();
        require_once "./view/admin/shampoo/index.php";
    }

    public function edit()
    {
        $model = new ModelShampoo();
        $categories = (new ModelCategory())->getCategories()->fetchAll(PDO::FETCH_ASSOC);
        $brandList = $model->getBrands();

        $id = $_GET["id"] ?? "";
        $isEdit = $id !== "";
        $item = [];
        if ($isEdit) {
            $item = $model->findShampoo($id);
            if (!$item) {
                flash("error", "Không tìm thấy sản phẩm");
                header("Location: ?controller=AdminShampoo&action=index");
                exit;
            }
        }
        $formErrors = [];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $shampooId = $isEdit ? $id : trim($_POST["shampoo_id"] ?? "");
            $name = trim($_POST["shampoo_name"] ?? "");
            $price = trim($_POST["price"] ?? "");
            $catId = trim($_POST["cat_id"] ?? "");
            $brId = trim($_POST["br_id"] ?? "");
            $description = trim($_POST["description"] ?? "");

            if (!$isEdit) {
                if (!preg_match('/^[A-Za-z0-9_-]{1,15}$/', $shampooId)) {
                    $formErrors[] = "Mã sản phẩm chỉ gồm chữ không dấu, số, _ hoặc -, tối đa 15 ký tự.";
                } elseif ($model->findShampoo($shampooId)) {
                    $formErrors[] = "Mã sản phẩm đã tồn tại.";
                }
            }
            if ($name === "" || mb_strlen($name) > 250) {
                $formErrors[] = "Tên sản phẩm không được để trống (tối đa 250 ký tự).";
            }
            if (!preg_match('/^[0-9]{1,9}$/', $price) || (int)$price <= 0) {
                $formErrors[] = "Giá phải là số nguyên dương.";
            }
            if (!$this->inList($catId, $categories, "cat_id")) {
                $formErrors[] = "Vui lòng chọn danh mục hợp lệ.";
            }
            if (!$this->inList($brId, $brandList, "br_id")) {
                $formErrors[] = "Vui lòng chọn thương hiệu hợp lệ.";
            }

            // Ảnh: bắt buộc khi thêm mới, không bắt buộc khi sửa (giữ ảnh cũ)
            $newImage = null;
            if (isset($_FILES["image"]) && $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE) {
                $newImage = $this->saveImage($_FILES["image"], $formErrors);
            }
            if (!$isEdit && $newImage === null && empty($formErrors)) {
                $formErrors[] = "Vui lòng chọn ảnh sản phẩm.";
            }

            if (empty($formErrors)) {
                $data = [
                    "shampoo_id" => $shampooId,
                    "shampoo_name" => $name,
                    "description" => $description,
                    "price" => (int)$price,
                    "img" => $newImage ?? ($item["img"] ?? ""),
                    "br_id" => $brId,
                    "cat_id" => $catId,
                ];
                try {
                    $ok = $isEdit
                        ? $model->updateShampoo($id, $data)
                        : $model->insertShampoo($data);
                    if ($ok) {
                        flash("success", $isEdit ? "Cập nhật sản phẩm thành công" : "Thêm sản phẩm thành công");
                        header("Location: ?controller=AdminShampoo&action=index");
                        exit;
                    }
                    $formErrors[] = "Lưu sản phẩm không thành công.";
                } catch (PDOException $e) {
                    error_log($e->getMessage());
                    $formErrors[] = "Lỗi cơ sở dữ liệu khi lưu sản phẩm, vui lòng thử lại.";
                }
            }

            // Có lỗi: hiển thị lại form với dữ liệu vừa nhập
            $item = array_merge($item, [
                "shampoo_id" => $shampooId,
                "shampoo_name" => $name,
                "price" => $price,
                "cat_id" => $catId,
                "br_id" => $brId,
                "description" => $description,
            ]);
        }

        require_once "./view/admin/shampoo/edit.php";
    }

    public function delete()
    {
        $id = $_GET["id"] ?? "";
        $model = new ModelShampoo();

        try {
            if ($id !== "" && $model->deleteShampoo($id)) {
                flash("success", "Xóa sản phẩm thành công");
            } else {
                flash("error", "Xóa sản phẩm không thành công");
            }
        } catch (PDOException $e) {
            // SQLSTATE 23000: vi phạm khóa ngoại, sản phẩm đã nằm trong đơn hàng
            if ($e->getCode() === "23000") {
                flash("error", "Không thể xóa: sản phẩm này đã có trong đơn hàng");
            } else {
                error_log($e->getMessage());
                flash("error", "Xóa sản phẩm không thành công");
            }
        }

        header("Location: ?controller=AdminShampoo&action=index");
        exit;
    }

    private function inList($value, array $rows, $key)
    {
        foreach ($rows as $row) {
            if ((string)$row[$key] === (string)$value && $value !== "") {
                return true;
            }
        }
        return false;
    }

    // Trả về tên file đã lưu, hoặc null và thêm lỗi vào $errors
    private function saveImage(array $file, array &$errors)
    {
        if ($file["error"] !== UPLOAD_ERR_OK) {
            $errors[] = "Tải ảnh lên không thành công.";
            return null;
        }
        if ($file["size"] > self::MAX_SIZE) {
            $errors[] = "Ảnh tối đa 5 MB.";
            return null;
        }
        $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        if (!in_array($ext, self::ALLOWED_EXT, true)) {
            $errors[] = "Chỉ chấp nhận ảnh jpg, png, gif, webp.";
            return null;
        }
        if (@getimagesize($file["tmp_name"]) === false) {
            $errors[] = "File tải lên không phải là ảnh hợp lệ.";
            return null;
        }
        if (!is_dir(self::UPLOAD_DIR)) {
            mkdir(self::UPLOAD_DIR, 0775, true);
        }
        $safeName = time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
        if (!move_uploaded_file($file["tmp_name"], self::UPLOAD_DIR . $safeName)) {
            $errors[] = "Không lưu được ảnh, kiểm tra quyền ghi của thư mục public/images.";
            return null;
        }
        return $safeName;
    }
}
