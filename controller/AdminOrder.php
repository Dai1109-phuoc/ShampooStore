<?php
require_once "./config/const.php";
require_once "./model/hoadon.php";

class AdminOrder
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $isAdmin = isset($_SESSION['check']) &&
            (($_SESSION['permission'] ?? '') === 'admin' || $_SESSION['check'] === 'admin');

        if (!$isAdmin) {
            header("Location: ?controller=AdminUser&action=login");
            exit;
        }
    }

    public function index()
    {
        $model = new ModelHoaDon();
        $status  = trim($_GET['status'] ?? '');
        $keyword = trim($_GET['q'] ?? '');
        $orders  = $model->getOrders($status, $keyword);
        $counts  = $model->countByStatus();
        $statuses = ModelHoaDon::$statuses;
        require_once "./view/admin/order/index.php";
    }

    public function detail()
    {
        $id = (int)($_GET['id'] ?? 0);
        $model = new ModelHoaDon();
        $order = $model->getOrderById($id);
        if (!$order) {
            flash("error", "Không tìm thấy đơn hàng");
            header("Location: ?controller=AdminOrder&action=index");
            exit;
        }
        $items = $model->getOrderItems($id);
        $statuses = ModelHoaDon::$statuses;
        require_once "./view/admin/order/detail.php";
    }

    public function updateStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: ?controller=AdminOrder&action=index");
            exit;
        }
        $id     = (int)($_POST['id'] ?? 0);
        $status = trim($_POST['status'] ?? '');
        $model  = new ModelHoaDon();
        $order = $model->getOrderById($id);
        if (!$order) {
            flash("error", "Không tìm thấy đơn hàng");
            header("Location: ?controller=AdminOrder&action=index");
            exit;
        }
        if ($model->updateStatus($id, $status)) {
            flash("success", "Đã cập nhật trạng thái đơn #" . ($order['Order_Code'] ?? $id) . " thành: " . $status);
        } else {
            flash("error", "Cập nhật trạng thái thất bại");
        }
        $back = $_POST['back'] ?? 'detail';
        if ($back === 'list') {
            header("Location: ?controller=AdminOrder&action=index");
        } else {
            header("Location: ?controller=AdminOrder&action=detail&id=" . $id);
        }
        exit;
    }

    public function bulkConfirm()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: ?controller=AdminOrder&action=index");
            exit;
        }
        $ids = array_map('intval', (array)($_POST['ids'] ?? []));
        $model = new ModelHoaDon();
        $ok = 0;
        foreach ($ids as $id) {
            $order = $model->getOrderById($id);
            if ($order && $order['Status'] === 'Chờ xác nhận') {
                if ($model->updateStatus($id, 'Đã xác nhận')) {
                    $ok++;
                }
            }
        }
        if ($ok > 0) {
            flash("success", "Đã xác nhận {$ok} đơn hàng");
        } else {
            flash("error", "Không có đơn nào được xác nhận");
        }
        header("Location: ?controller=AdminOrder&action=index");
        exit;
    }
}