<?php
require_once "./config/const.php";
require_once "./model/ModelCategory.php";

class AdminCategory
{
    public function __construct()
    {
        requireAdmin();
    }

    public function index()
    {
        $model = new ModelCategory();
        $result = $model->getCategories();
        require_once "./view/admin/category/index.php";
    }

    public function edit()
    {
        $model = new ModelCategory();
        $id = $_GET["id"] ?? "";
        $isEdit = $id !== "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $name = trim($_POST["cat_name"] ?? "");
            $redirect = "?controller=AdminCategory&action=edit" . ($isEdit ? "&id=" . urlencode($id) : "");

            if ($name === "" || mb_strlen($name) > 30) {
                flash("error", "Tên danh mục không được trống (tối đa 30 ký tự).");
                header("Location: " . $redirect);
                exit;
            }

            try {
                if ($isEdit) {
                    // Sửa: chỉ đổi tên, mã danh mục giữ nguyên
                    if ($model->updateCategory($id, $name)) {
                        flash("success", "Cập nhật danh mục thành công");
                    } else {
                        flash("error", "Cập nhật danh mục không thành công");
                    }
                } else {
                    $catId = trim($_POST["cat_id"] ?? "");
                    if (!preg_match('/^[A-Za-z0-9_-]{1,5}$/', $catId)) {
                        flash("error", "Mã danh mục chỉ gồm chữ không dấu, số, _ hoặc -, tối đa 5 ký tự.");
                        header("Location: " . $redirect);
                        exit;
                    }
                    $existing = $model->getCategoryById($catId);
                    if ($existing && (int)$existing["deleted"] === 0) {
                        flash("error", "Mã danh mục đã tồn tại");
                    } elseif ($existing) {
                        // Mã từng bị xóa mềm: khôi phục với tên mới
                        $model->restoreCategory($catId, $name);
                        flash("success", "Đã thêm lại danh mục (mã này đã bị xóa trước đó)");
                    } elseif ($model->insertCategory($catId, $name)) {
                        flash("success", "Thêm danh mục thành công");
                    } else {
                        flash("error", "Thêm danh mục không thành công");
                    }
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
                // cat_name có ràng buộc UNIQUE nên có thể trùng tên
                flash("error", "Tên danh mục đã tồn tại");
            }

            header("Location: ?controller=AdminCategory&action=index");
            exit;
        }

        $result = null;
        if ($isEdit) {
            $result = $model->getCategoryById($id);
            if (!$result) {
                flash("error", "Không tìm thấy danh mục");
                header("Location: ?controller=AdminCategory&action=index");
                exit;
            }
        }
        require_once "./view/admin/category/edit.php";
    }

    public function delete()
    {
        $id = $_GET["id"] ?? "";
        $model = new ModelCategory();
        if ($id !== "" && $model->deleteCategory($id)) {
            flash("success", "Xóa danh mục thành công");
        } else {
            flash("error", "Xóa danh mục không thành công");
        }
        header("Location: ?controller=AdminCategory&action=index");
        exit;
    }
}
