<?php
require_once "./config/const.php";
require_once "./model/ModelShampoo.php";
require_once "./model/ModelCategory.php";

class AdminShampoo
{
    public function index()
    {
        $model = new ModelShampoo();
        $result = $model->getShampoos();
        require_once "./view/admin/shampoo/index.php";
    }

    public function edit()
    {
        $model = new ModelShampoo();
        $catModel = new ModelCategory();
        $categories = $catModel->getCategories();

        $id = $_GET["id"] ?? null;
        $currentItem = $id ? $model->getShampooById($id) : null;

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $name = trim($_POST["name"] ?? "");
            $price = trim($_POST["price"] ?? "");
            $cat_id = trim($_POST["cat_id"] ?? "");
            $description = trim($_POST["description"] ?? "");

            if ($name === "" || $price === "" || $cat_id === "") {
                flash("error", "Vui long nhap day du thong tin san pham");
                header("Location: ?controller=AdminShampoo&action=edit" . ($id ? "&id=" . urlencode($id) : ""));
                exit;
            }

            $imageName = $currentItem["image"] ?? "";
            if (!empty($_FILES["image"]["name"]) && $_FILES["image"]["error"] === UPLOAD_ERR_OK) {
                $uploadDir = "./public/uploads/shampoo/";
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $safeName = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", basename($_FILES["image"]["name"]));
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $uploadDir . $safeName)) {
                    $imageName = $safeName;
                }
            }

            $data = [
                "name" => $name,
                "price" => $price,
                "cat_id" => $cat_id,
                "image" => $imageName,
                "description" => $description,
            ];

            if ($id) {
                if ($model->updateShampoo($id, $data)) {
                    flash("success", "Cap nhat san pham thanh cong");
                } else {
                    flash("error", "Cap nhat san pham khong thanh cong");
                }
            } else {
                if ($model->insertShampoo($data)) {
                    flash("success", "Them san pham thanh cong");
                } else {
                    flash("error", "Them san pham khong thanh cong");
                }
            }

            header("Location: ?controller=AdminShampoo&action=index");
            exit;
        }

        $result = $currentItem;
        require_once "./view/admin/shampoo/edit.php";
    }

    public function delete()
    {
        $id = $_GET["id"] ?? "";
        $model = new ModelShampoo();

        if ($id !== "" && $model->deleteShampoo($id)) {
            flash("success", "Xoa san pham thanh cong");
        } else {
            flash("error", "Xoa san pham khong thanh cong");
        }

        header("Location: ?controller=AdminShampoo&action=index");
        exit;
    }
}