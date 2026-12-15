<?php
class Admin
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $isAdmin = isset($_SESSION['check']) &&
            (($_SESSION['permission'] ?? '') === 'admin' || $_SESSION['check'] === 'admin');

        if (!$isAdmin) {
            echo 'Bạn không phải Admin';
            // hoặc chuyển hướng: header('Location: index.php?controller=dangnhap&action=login');
            exit;
        }
    }

    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['check']) && $_SESSION['check'] === 'admin') {
            require_once 'view/admin/home/index.php';
        } else {
            echo 'Bạn không phải Admin';
        }
    }
}
?>