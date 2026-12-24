<?php
require_once "./model/ModelUser.php";

class AdminUser extends MasterModel
{
    public function login()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $email = $_POST["email"];
            $password = md5($_POST["password"]);
            $model = new ModelUser();
            $result = $model->sLogin($email, $password);
            if ($result) {
                flash("success", "Đăng nhập thành công");
                header("Location: ?controller=Admin&action=index");
            } else flash("error", "Đăng nhập thất bại");
        }
        require_once "./view/admin/user/login.php";
    }
}
