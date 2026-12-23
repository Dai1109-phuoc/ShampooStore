<?php
require_once 'model/ModelUser.php';

class AdminUser
{
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            $model = new ModelUser();
            $admin = $model->verifyAdmin($username, $password);
            if ($admin) {
                session_regenerate_id(true);
                $_SESSION['check'] = $admin['username'];
                $_SESSION['admin_name'] = $admin['name'];
                $_SESSION['permission'] = 'admin';
                header('Location: ?controller=Admin&action=index');
                exit;
            }
            flash('error', 'Sai tài khoản hoặc mật khẩu quản trị.');
        }
        require_once 'view/admin/user/login.php';
    }

    public function logout()
    {
        session_unset();
        session_destroy();
        header('Location: ?controller=AdminUser&action=login');
        exit;
    }
}
