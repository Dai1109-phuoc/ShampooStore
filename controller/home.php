<?php
require_once 'model/ModelShampoo.php';
require_once 'model/hoadon.php';

class Home
{
    public function index()
    {
        $model = new ModelShampoo();
        $result = $model->getShampoos();
        require_once 'view/home/index.php';
    }

    public function detail()
    {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $model = new ModelShampoo();
            $trending  =$model->getShampoos();
            $detail = $model->getShampooById($id);
            require_once 'view/home/product-detail.php';
        }
    }

    // Thêm vào giỏ: chỉ nhận id và số lượng, tên/giá/ảnh lấy từ database
    public function addCart()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? '';
            $sl = max(1, (int)($_POST['num-product'] ?? 1));

            $model = new ModelShampoo();
            $rows = $model->getShampooById($id);
            $p = $rows[0] ?? null;

            if ($p) {
                if (isset($_SESSION['cart'][$id])) {
                    $sl += (int)$_SESSION['cart'][$id]['sl'];
                }
                $_SESSION['cart'][$id] = [
                    'id'    => $p['shampoo_id'],
                    'title' => $p['shampoo_name'],
                    'price' => (int)$p['price'],
                    'img'   => $p['img'],
                    'sl'    => min($sl, 99),
                ];
            }
        }
        header('Location: ?controller=Home&action=cartDetail');
        exit;
    }

    public function cartDetail()
    {
        require_once 'view/home/cart_detail.php';
    }

    // Số lượng 0 = xóa sản phẩm đó (trang giỏ hàng gọi hàm này bằng fetch)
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

    public function deleteCart()
    {
        unset($_SESSION['cart']);
        header('Location: ?controller=Home&action=cartDetail');
        exit;
    }

    public function hoaDon()
    {
        if (empty($_SESSION['cart'])) {
            header('Location: ?controller=Home&action=cartDetail');
            exit;
        }
        require_once 'view/home/hoadon.php';
    }

    public function thanhToan()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['cart'])) {
            header('Location: ?controller=Home&action=cartDetail');
            exit;
        }

        $fullName = trim($_POST['fullName'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        if ($fullName === '' || $address === '' || !preg_match('/^0[0-9]{9,10}$/', $phone)) {
            flash('error', 'Vui lòng nhập đủ họ tên, địa chỉ và số điện thoại hợp lệ (10-11 số, bắt đầu bằng 0).');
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
?>
