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
        $shop = require './config/shop.php';
        $canEdit = in_array($order['Status'], ModelHoaDon::$editable, true);
        $_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(16));
        $statuses = ModelHoaDon::$statuses;
        require_once "./view/admin/order/detail.php";
    }

    public function updateInfo()
    {
        $id = (int)($_POST['id'] ?? 0);
        $model = new ModelHoaDon();
        $order = $model->getOrderById($id);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$order) {
            header("Location: ?controller=AdminOrder&action=index");
            exit;
        }
        $shop = require './config/shop.php';
        $o = [];
        foreach (['fullName', 'phone', 'province', 'address', 'payment'] as $k) {
            $o[$k] = is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : '';
        }

        $error = '';
        if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? '')) || empty($_SESSION['csrf'])) {
            $error = 'Phiên làm việc đã hết hạn, vui lòng thử lại.';
        } elseif (!in_array($order['Status'], ModelHoaDon::$editable, true)) {
            $error = 'Đơn ở trạng thái "' . $order['Status'] . '" không sửa được thông tin.';
        } elseif (!preg_match('/^[\p{L}\s.\'-]{2,50}$/u', $o['fullName'])) {
            $error = 'Họ tên chỉ gồm chữ cái (2 đến 50 ký tự).';
        } elseif (!preg_match('/^0[0-9]{9,10}$/', $o['phone'])) {
            $error = 'Số điện thoại bắt đầu bằng 0, dài 10 đến 11 số.';
        } elseif (!in_array($o['province'], $shop['provinces'], true)) {
            $error = 'Vui lòng chọn tỉnh / thành phố.';
        } elseif ($o['address'] === '' || mb_strlen($o['address']) > 200) {
            $error = 'Địa chỉ cụ thể không được trống, tối đa 200 ký tự.';
        } elseif (!isset($shop['payment'][$o['payment']])) {
            $error = 'Phương thức thanh toán không hợp lệ.';
        }

        if ($error === '' && $model->updateInfo($id, $o)) {
            flash("success", "Đã cập nhật thông tin hóa đơn");
        } else {
            flash("error", $error ?: "Cập nhật thất bại");
        }
        header("Location: ?controller=AdminOrder&action=detail&id=" . $id);
        exit;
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