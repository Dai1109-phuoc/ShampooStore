<?php
require_once 'model/shampoo.php';
require_once 'model/hoadon.php';

class Home
{
    public function index()
    {
        $model = new ModelShampoo();
        $result = $model->getAllShampoos();
        require_once 'view/home/index.php';
    }

    public function detail()
    {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $model = new ModelShampoo();
            $result = $model->getShampooById($id);
            require_once 'view/home/product-detail.php';
        }
    }

    // Thêm sản phẩm vào giỏ hàng
    public function addCart()
    {
        require 'view/home/add_cart.php';
        header('Location: ?controller=Home&action=cartDetail');
        exit;
    }

    // Trang giỏ hàng
    public function cartDetail()
    {
        require_once 'view/home/cart_detail.php';
    }

    // Cập nhật số lượng (số lượng 0 = xóa sản phẩm đó)
    public function updateCart()
    {
        $id = $_POST['id'] ?? '';
        $sl = (int)($_POST['num-product'] ?? 1);

        if (isset($_SESSION['cart'][$id])) {
            if ($sl <= 0) {
                unset($_SESSION['cart'][$id]);
            } else {
                $_SESSION['cart'][$id]['sl'] = min($sl, 99);
            }
        }
        header('Location: ?controller=Home&action=cartDetail');
        exit;
    }

    // Xóa toàn bộ giỏ hàng
    public function deleteCart()
    {
        unset($_SESSION['cart']);
        header('Location: ?controller=Home&action=cartDetail');
        exit;
    }

    // Trang nhập thông tin thanh toán
    public function hoaDon()
    {
        if (empty($_SESSION['cart'])) {
            header('Location: ?controller=Home&action=cartDetail');
            exit;
        }
        require_once 'view/home/hoadon.php';
    }

    // Lưu hóa đơn vào database
    public function thanhToan()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['cart'])) {
            header('Location: ?controller=Home&action=cartDetail');
            exit;
        }

        $fullName = trim($_POST['fullName'] ?? '');
        $addressDetail = trim($_POST['address_detail'] ?? '');
        $province = trim($_POST['province'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($addressDetail . ', ' . $province);

        if ($fullName === '' || $addressDetail === '' || $province === '' || !preg_match('/^0[0-9]{9,10}$/', $phone)) {
            flash('error', 'Vui lòng nhập đủ họ tên, địa chỉ nhà/phường, chọn tỉnh/thành phố và số điện thoại hợp lệ (10-11 số, bắt đầu bằng 0).');
        } else {
            try {
                $model = new ModelHoaDon();
                $id = $model->taoHoaDon($fullName, $address, $phone, $_SESSION['cart']);
                unset($_SESSION['cart']);
                flash('success', "Đặt hàng thành công. Mã hóa đơn: {$id}");
                header('Location: ?controller=Home&action=cartDetail');
                exit;
            } catch (Exception $e) {
                error_log($e->getMessage());
                flash('error', 'Không lưu được hóa đơn. Hãy kiểm tra đã chạy file cart.sql chưa.');
            }
        }
                header('Location: ?controller=Home&action=hoaDon');   
        exit;                                                  
    }                                                          
}                                                             

