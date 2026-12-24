<?php
require_once "model/ModelUser.php";

class User 
{
    public function login()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            $model = new modelUser();
            $user = $model->checkLogin($username, $password);

            if ($user) {
                $_SESSION['check'] = $user['username'];
                $_SESSION['permission'] = $user['permission'];
                header('Location: index.php');
                exit;
            }
            flash("error", "Sai username hoặc password!");
        }
        require_once "view/User/login.php";
    }

    public function register()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '' ;
            $model = new ModelUser();

            if ($username === '' || $password === '') {
                flash("error", "Vui lòng nhập đầy đủ thông tin");
            } else if ($model->usernameExists($username)) {
                flash ("error", "Username đã tồn tại!");
            } else if ($model->addUser($username, $password)) {
                flash ("success", "Đăng ký thành công, bạn có thể đăng nhập.");
            } else {
                flash ("error", "Đăng ký thất bại!");
            }
        }
        require_once "view/User/register.php";
    }

    public function logout() {
        unset($_SESSION['check'], $_SESSION['permission']);
         echo '<script>window.location.href = "index.php";</script>';
        exit;
    }
}
?>