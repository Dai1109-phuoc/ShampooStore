<?php
require_once 'model/ModelShampoo.php';
require_once 'model/ModelCategory.php';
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

    /* ---------------- Danh mục ---------------- */

    public function category()
    {
        $catId = is_string($_GET['id'] ?? null) ? trim($_GET['id']) : '';
        if (!preg_match('/^[A-Za-z0-9_-]{1,5}$/', $catId)) {
            $this->redirect('index.php');
        }
        $cat = (new ModelCategory())->getCategoryById($catId);
        if (!$cat || (int)$cat['deleted'] === 1) {
            $this->redirect('index.php');
        }

        $perPage = 8;
        $page = max(1, (int)($_GET['page'] ?? 1));
        $found = (new ModelShampoo())->getShampoosByCategory($catId, $page, $perPage);
        $items = $found['items'];
        $total = $found['total'];

        $totalPages = max(1, (int)ceil($total / $perPage));
        if ($page > $totalPages) {
            $this->redirect('?controller=Home&action=category&id=' . urlencode($catId) . '&page=' . $totalPages);
        }

        $categoryName = $cat['cat_name'];
        require_once 'view/home/category.php';
    }

    /* ---------------- Tìm kiếm ---------------- */

    public function search()
    {
        $keyword = is_string($_GET['keyword'] ?? null) ? trim($_GET['keyword']) : '';
        $keyword = mb_substr($keyword, 0, 100);
        $perPage = 8;
        $page = max(1, (int)($_GET['page'] ?? 1));

        $items = [];
        $total = 0;
        if ($keyword !== '') {
            $found = (new ModelShampoo())->searchShampoos($keyword, $page, $perPage);
            $items = $found['items'];
            $total = $found['total'];
        }

        $totalPages = max(1, (int)ceil($total / $perPage));
        // Trang vượt quá số trang hiện có thì chuyển về trang cuối
        if ($page > $totalPages) {
            $this->redirect('?controller=Home&action=search&keyword=' . urlencode($keyword) . '&page=' . $totalPages);
        }

        require_once 'view/home/search.php';
    }

    /* ---------------- Giỏ hàng ---------------- */

    // Chỉ chấp nhận mã sản phẩm hợp lệ (chặn SQL injection) rồi lấy từ database
    private function findProduct($id)
    {
        if (!preg_match('/^[A-Za-z0-9_-]{1,15}$/', (string)$id)) {
            return null;
        }
        $rows = (new ModelShampoo())->getShampooById($id);
        return $rows[0] ?? null;
    }

    private function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }

    // Thêm vào giỏ: chỉ nhận id và số lượng, tên/giá/ảnh lấy từ database
    public function addCart()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? '';
            $sl = max(1, (int)($_POST['num-product'] ?? 1));
            $p = $this->findProduct($id);

            if ($p) {
                if (isset($_SESSION['cart'][$p['shampoo_id']])) {
                    $sl += (int)$_SESSION['cart'][$p['shampoo_id']]['sl'];
                }
                $_SESSION['cart'][$p['shampoo_id']] = [
                    'id'    => $p['shampoo_id'],
                    'title' => $p['shampoo_name'],
                    'price' => (int)$p['price'],
                    'img'   => $p['img'],
                    'sl'    => min($sl, 99),
                ];
            }
        }
        $this->redirect('?controller=Home&action=cartDetail');
    }

    public function cartDetail()
    {
        $suggested = (new ModelShampoo())->getShampoos(); // mục "Có thể bạn cũng thích"
        require_once 'view/home/cart_detail.php';
    }

    // Số lượng <= 0 thì xóa sản phẩm (trang giỏ hàng gọi hàm này bằng fetch)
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
        $this->redirect('?controller=Home&action=cartDetail');
    }

    // Xóa các sản phẩm đã tích chọn (form gửi ids[])
    public function deleteSelected()
    {
        foreach ((array)($_POST['ids'] ?? []) as $id) {
            unset($_SESSION['cart'][$id]);
        }
        $this->redirect('?controller=Home&action=cartDetail');
    }

    public function deleteCart()
    {
        unset($_SESSION['cart']);
        $this->redirect('?controller=Home&action=cartDetail');
    }

    /* ---------------- Yêu thích ---------------- */

    // Bấm lần 1: thêm vào yêu thích, bấm lần 2: bỏ yêu thích
    public function toggleWishlist()
    {
        $id = $_GET['id'] ?? '';

        if (isset($_SESSION['wishlist'][$id])) {
            unset($_SESSION['wishlist'][$id]);
        } elseif ($p = $this->findProduct($id)) {
            $_SESSION['wishlist'][$p['shampoo_id']] = [
                'id'    => $p['shampoo_id'],
                'title' => $p['shampoo_name'],
                'price' => (int)$p['price'],
                'img'   => $p['img'],
            ];
        }

        // Quay lại trang đang xem, chỉ khi trang đó thuộc cùng website
        $back = $_SERVER['HTTP_REFERER'] ?? '';
        $host = parse_url($back, PHP_URL_HOST);
        $me = parse_url('//' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
        $this->redirect(($host && $host === $me) ? $back : 'index.php');
    }

    /* ---------------- Thanh toán ---------------- */

    // Các sản phẩm đã tích chọn ở giỏ hàng (lưu id trong session để F5 hay quay lại vẫn còn)
    private function itemsDangMua()
    {
        $items = [];
        foreach ((array)($_SESSION['checkout_ids'] ?? []) as $id) {
            if (isset($_SESSION['cart'][$id])) {
                $items[$id] = $_SESSION['cart'][$id];
            }
        }
        return $items;
    }

    public function hoaDon()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ids'])) {
            // Từ trang giỏ hàng: chỉ mua các sản phẩm đã tích chọn
            $_SESSION['checkout_ids'] = array_values(array_filter((array)$_POST['ids'], 'is_string'));
        } elseif (!isset($_GET['retry'])) {
            // Bấm "Thanh toán" ở menu: mua tất cả sản phẩm trong giỏ
            $_SESSION['checkout_ids'] = array_keys($_SESSION['cart'] ?? []);
        }

        $checkoutItems = $this->itemsDangMua();
        if (empty($checkoutItems)) {
            flash('error', 'Bạn chưa chọn sản phẩm nào để thanh toán.');
            $this->redirect('?controller=Home&action=cartDetail');
        }

        $shop = require 'config/shop.php';
        $shippingOptions = $shop['shipping'];
        $vouchers = $shop['vouchers'];
        $paymentMethods = $shop['payment'];
        $bankInfo = $shop['bank'];
        $todayIso = (new DateTimeImmutable('today', new DateTimeZone('Asia/Ho_Chi_Minh')))->format('Y-m-d');
        require_once 'view/home/hoadon.php';
    }

    public function thanhToan()
    {
        $items = $this->itemsDangMua();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($items)) {
            $this->redirect('?controller=Home&action=cartDetail');
        }
        $shop = require 'config/shop.php';
        $back = '?controller=Home&action=hoaDon&retry=1'; // retry: giữ nguyên các sản phẩm đã chọn

        $fullName = trim($_POST['fullName'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $province = trim($_POST['province'] ?? '');
        $detail = trim($_POST['address_detail'] ?? '');
        $shipCode = $_POST['shipping_code'] ?? '';
        $payCode = $_POST['payment_method'] ?? '';
        $voucherCode = strtoupper(trim($_POST['voucher_code'] ?? ''));

        // Kiểm tra dữ liệu ở phía server (phòng khi người dùng bỏ qua JavaScript)
        if (!preg_match('/^[\p{L}\s.\'-]{2,50}$/u', $fullName)) {
            flash('error', 'Họ tên chỉ gồm chữ cái (2 đến 50 ký tự).');
            $this->redirect($back);
        }
        if (!preg_match('/^0[0-9]{9,10}$/', $phone)) {
            flash('error', 'Số điện thoại chỉ gồm chữ số, bắt đầu bằng 0, dài 10 đến 11 số.');
            $this->redirect($back);
        }
        if (!in_array($province, $shop['provinces'], true)) {
            flash('error', 'Vui lòng chọn tỉnh / thành phố.');
            $this->redirect($back);
        }
        if ($detail === '' || mb_strlen($detail) > 200) {
            flash('error', 'Vui lòng nhập địa chỉ cụ thể (số nhà, đường, phường/xã), tối đa 200 ký tự.');
            $this->redirect($back);
        }
        if (!isset($shop['shipping'][$shipCode]) || !isset($shop['payment'][$payCode])) {
            flash('error', 'Vui lòng chọn đơn vị vận chuyển và phương thức thanh toán.');
            $this->redirect($back);
        }

        // Tính tiền ở server, không tin số tiền từ trình duyệt
        $subtotal = 0;
        foreach ($items as $it) {
            $subtotal += (int)$it['price'] * (int)$it['sl'];
        }
        $ship = $shop['shipping'][$shipCode];
        $shipFee = (int)$ship['fee'];
        $shipDiscount = 0;
        $orderDiscount = 0;

        if ($voucherCode !== '') {
            $v = $shop['vouchers'][$voucherCode] ?? null;
            if (!$v || $subtotal < $v['min_order']) {
                flash('error', "Mã giảm giá {$voucherCode} không hợp lệ hoặc đơn hàng chưa đủ điều kiện.");
                $this->redirect($back);
            }
            if ($v['type'] === 'freeship') {
                $shipDiscount = min($shipFee, $v['max_discount']);
            } elseif ($v['type'] === 'fixed') {
                $orderDiscount = min($subtotal, $v['value']);
            } elseif ($v['type'] === 'percent') {
                $orderDiscount = min($subtotal, $v['max_discount'], (int)floor($subtotal * $v['value'] / 100));
            }
        }
        $grandTotal = $subtotal + $shipFee - $shipDiscount - $orderDiscount;

        try {
            $code = (new ModelHoaDon())->taoDonHang([
                'full_name' => $fullName, 'phone' => $phone, 'province' => $province,
                'address_detail' => $detail, 'payment_code' => $payCode, 'shipping_code' => $shipCode,
                'shipping_fee' => $shipFee, 'voucher_code' => $voucherCode,
                'shipping_discount' => $shipDiscount, 'order_discount' => $orderDiscount,
                'subtotal' => $subtotal, 'grand_total' => $grandTotal,
            ], array_values($items));
        } catch (Exception $e) {
            error_log($e->getMessage());
            flash('error', 'Không lưu được đơn hàng. Hãy kiểm tra đã import file cart.sql chưa.');
            $this->redirect($back);
        }

        // Ngày giao dự kiến: nội thành nhanh hơn
        $local = ($province === $shop['local_province']);
        $today = new DateTimeImmutable('today', new DateTimeZone('Asia/Ho_Chi_Minh'));
        $start = $today->modify('+' . ($local ? $ship['min_local'] : $ship['min_other']) . ' days');
        $end = $today->modify('+' . ($local ? $ship['max_local'] : $ship['max_other']) . ' days');
        $eta = $start->format('d/m') . ($start->format('Y') !== $end->format('Y') ? '/' . $start->format('Y') : '')
             . ' - ' . $end->format('d/m/Y');

        $_SESSION['last_order'] = [
            'order_id'          => $code,
            'created_at'        => (new DateTimeImmutable('now', new DateTimeZone('Asia/Ho_Chi_Minh')))->format('H:i d/m/Y'),
            'full_name'         => $fullName,
            'phone'             => $phone,
            'address'           => $detail . ', ' . $province,
            'shipping_short'    => $ship['short'],
            'shipping_color'    => $ship['color'],
            'shipping_name'     => $ship['name'],
            'shipping_service'  => $ship['service'],
            'eta_text'          => $eta,
            'shipping_fee'      => $shipFee,
            'payment_code'      => $payCode,
            'payment_name'      => $shop['payment'][$payCode]['name'],
            'transfer_content'  => 'SHAMPOO ' . $code,
            'voucher_code'      => $voucherCode,
            'subtotal'          => $subtotal,
            'shipping_discount' => $shipDiscount,
            'order_discount'    => $orderDiscount,
            'grand_total'       => $grandTotal,
            'items'             => array_values($items),
            'bank_info'         => $payCode === 'bank_transfer' ? $shop['bank'] : null,
        ];

        // Chỉ bỏ các sản phẩm đã mua khỏi giỏ, sản phẩm chưa chọn vẫn còn
        foreach (array_keys($items) as $id) {
            unset($_SESSION['cart'][$id]);
        }
        unset($_SESSION['checkout_ids']);
        $this->redirect('?controller=Home&action=orderSuccess');
    }

    public function orderSuccess()
    {
        if (empty($_SESSION['last_order'])) {
            $this->redirect('?controller=Home&action=cartDetail');
        }
        $order = $_SESSION['last_order'];
        require_once 'view/home/order_success.php';
    }
}
?>
