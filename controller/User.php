<?php
require_once 'model/ModelUser.php';

class User
{
    public function index()
    {
        $this->login();
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($email === '' || $password === '') {
                flash('error', 'Vui lòng nhập đầy đủ email và mật khẩu.');
            } else {
                $model = new ModelUser();
                $user = $model->verifyCustomer($email, $password);
                if ($user) {
                    session_regenerate_id(true);
                    $_SESSION['check'] = $user['name'] !== '' ? $user['name'] : $user['email'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['permission'] = 'user';
                    header('Location: index.php');
                    exit;
                }
                flash('error', 'Email hoặc mật khẩu không đúng.');
            }
        }
        require_once 'view/user/login.php';
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $fullname = trim($_POST['fullname'] ?? '');
            $address  = trim($_POST['address'] ?? '');
            $phone    = trim($_POST['phone'] ?? '');

            $model = new ModelUser();
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '' || $fullname === '' || $address === '' || !preg_match('/^0[0-9]{9,10}$/', $phone)) {
                flash('error', 'Vui lòng nhập hợp lệ email, mật khẩu, họ tên, địa chỉ và số điện thoại (10-11 số).');
            } elseif ($model->findUserByEmail($email)) {
                flash('error', 'Email này đã được đăng ký.');
            } elseif ($model->addUser($email, $password, $fullname, $address, $phone)) {
                flash('success', 'Đăng ký thành công. Bạn có thể đăng nhập ngay.');
                header('Location: ?controller=User&action=login');
                exit;
            } else {
                flash('error', 'Đăng ký thất bại!');
            }
        }
        require_once 'view/user/register.php';
    }

    public function logout()
    {
        session_unset();
        session_destroy();
        header('Location: index.php');
        exit;
    }
}
