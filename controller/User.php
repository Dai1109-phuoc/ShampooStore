<?php
require_once "model/ModelUser.php";

class User 
{
    public function login()
    {
        require_once "view/user/login.php";
    }

    public function register()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST")
            {
                $email = $_POST['email'];
                $password = $_POST['password'];
                $fullname = $_POST['fullname'];
                $address = $_POST['address'];
                $phone = $_POST['phone'];

                $model = new ModelUser();
                if ($model->addUser($email, $password, $fullname, $address, $phone)) {
                    flash("success", "Đăng ký thành công");
                } else {
                    flash("error", "Đăng ký thất bại!");
                }
            }

            require_once "./view/user/register.php";
    }
}
?>