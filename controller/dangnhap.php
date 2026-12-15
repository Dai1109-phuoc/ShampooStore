<?php
require_once 'model/dangnhap.php';

class dangnhap
{
    public function register()
    {
        require_once 'view/dangnhap/register.php';
    }

    public function login()
    {
        require_once 'view/dangnhap/login.php';
    }

    public function sendRegister()
    {
        $username = $_POST['username'] ?? '';
        $password = isset($_POST['password']) ? md5($_POST['password']) : '';

        if ($username === '' || ($_POST['password'] ?? '') === '') {
            echo 'Bạn chưa nhập thông tin đầy đủ';
            return;
        }

        $model = new ModelDangNhap();
        $result = $model->addUser($username, $password);
        if ($result) {
            echo 'Đăng ký thành công';
        } else {
            echo 'Đăng ký thất bại';
        }
    }

    public function sLogin()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $username = $_POST['username'] ?? '';
        $rawPassword = $_POST['password'] ?? '';

        if ($username === '' || $rawPassword === '') {
            echo 'Bạn chưa nhập thông tin đầy đủ';
            return;
        }

        $password = md5($rawPassword);
        $user = new ModelDangNhap();

        if ($user->check($username, $password)) {
            $info = $user->userid($username, $password);
            $_SESSION['check'] = $username;
            $_SESSION['permission'] = $info['permission'] ?? 'Thành viên';
            echo 'Đăng nhập thành công';
        } else {
            echo 'Đăng nhập thất bại';
        }
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_unset();
        session_destroy();
        echo"<script>window.location.href='index.php';</script>";
        exit();
    }

    public function index() {
        $this->login();
    }
}
?>