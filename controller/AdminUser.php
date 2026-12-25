<?php
require_once "./config/const.php";
require_once "./model/ModelUser.php";

class AdminUser
{
    public function login()
    {
        // Đã đăng nhập admin thì vào thẳng trang quản trị
        if (isAdminSession()) {
            header("Location: ?controller=Admin&action=index");
            exit;
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $username = trim($_POST["username"] ?? "");
            $password = $_POST["password"] ?? "";

            $model = new ModelUser();
            $user = ($username !== "" && $password !== "")
                ? $model->checkLogin($username, $password)
                : false;

            if ($user && $user["permission"] === "admin") {
                session_regenerate_id(true);
                $_SESSION["check"] = $user["username"];
                $_SESSION["permission"] = $user["permission"];
                flash("success", "Đăng nhập thành công");
                header("Location: ?controller=Admin&action=index");
                exit;
            }
            flash("error", "Sai tài khoản hoặc mật khẩu, hoặc tài khoản không có quyền admin");
        }

        require_once "./view/admin/User/login.php";
    }
}
