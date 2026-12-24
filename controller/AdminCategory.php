<?php
require_once "./config/const.php";
require_once "./model/ModelCategory.php";

class AdminCategory
{
    public function index()
    {
        $model = new ModelCategory();
        $result = $model->getCategories();
        require_once "./view/admin/category/index.php";
    }

    public function edit()
    {
        $model = new ModelCategory();

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $cat_id = trim($_POST["cat_id"] ?? "");
            $cat_name = trim($_POST["cat_name"] ?? "");

            if ($cat_id === "" || $cat_name === "") {
                flash("error", "Vui long nhap day du ma va ten danh muc");
                header("Location: ?controller=AdminCategory&action=edit" . (isset($_GET["id"]) ? "&id=" . urlencode($_GET["id"]) : ""));
                exit;
            }

            if (isset($_GET["id"])) {
                $id = $_GET["id"];
                if ($model->updateCategory($id, $cat_id, $cat_name)) {
                    flash("success", "Cap nhat danh muc thanh cong");
                } else {
                    flash("error", "Cap nhat danh muc khong thanh cong");
                }
            } else {
                if (!$model->getCategoryById($cat_id)) {
                    if ($model->insertCategory($cat_id, $cat_name)) {
                        flash("success", "Them danh muc thanh cong");
                    } else {
                        flash("error", "Them danh muc khong thanh cong");
                    }
                } else {
                    flash("error", "Ma danh muc da ton tai");
                }
            }

            header("Location: ?controller=AdminCategory&action=index");
            exit;
        }

        if (isset($_GET["id"])) {
            $id = $_GET["id"];
            $result = $model->getCategoryById($id);
        }

        require_once "./view/admin/category/edit.php";
    }

    public function delete()
    {
        $id = $_GET["id"] ?? "";
        $model = new ModelCategory();

        if ($id !== "" && $model->deleteCategory($id)) {
            flash("success", "Xoa danh muc thanh cong");
        } else {
            flash("error", "Xoa danh muc khong thanh cong");
        }

        header("Location: ?controller=AdminCategory&action=index");
        exit;
    }
}