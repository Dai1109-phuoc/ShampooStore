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
            $trending = $model->getShampoos();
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
            // Tương thích cả bản ModelShampoo cũ (mảng 2 chiều) lẫn bản mới (1 dòng)
            $p = isset($rows['shampoo_id']) ? $rows : ($rows[0] ?? null);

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
        unset($_SESSION['checkout_ids']);
        $model = new ModelShampoo();
        $suggested = $model->getShampoos();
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

    // Xóa các sản phẩm đang được tick chọn trong giỏ
    public function deleteSelected()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ids = $_POST['ids'] ?? [];
            $count = 0;
            if (is_array($ids)) {
                foreach ($ids as $rawId) {
                    $id = (string)$rawId;
                    if (isset($_SESSION['cart'][$id])) {
                        unset($_SESSION['cart'][$id]);
                        $count++;
                    }
                }
            }
            unset($_SESSION['checkout_ids']);
            if ($count > 0) {
                flash('success', "Đã xóa {$count} sản phẩm đã chọn khỏi giỏ hàng.");
            }
        }
        header('Location: ?controller=Home&action=cartDetail');
        exit;
    }

    public function deleteCart()
    {
        unset($_SESSION['cart'], $_SESSION['checkout_ids']);
        header('Location: ?controller=Home&action=cartDetail');
        exit;
    }

    private function getCheckoutItems()
    {
        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            return [];
        }
        $ids = $_SESSION['checkout_ids'] ?? null;
        if (is_array($ids) && !empty($ids)) {
            $selected = [];
            foreach ($ids as $rawId) {
                $id = (string)$rawId;
                if (isset($cart[$id])) {
                    $selected[$id] = $cart[$id];
                }
            }
            if (!empty($selected)) {
                return $selected;
            }
        }
        return $cart;
    }

    // Cấu hình đơn vị vận chuyển
    private function getShippingOptions()
    {
        return [
            'ghn' => [
                'code'       => 'ghn',
                'short'      => 'GHN',
                'color'      => '#f26522',
                'name'       => 'Giao Hàng Nhanh (GHN)',
                'service'    => 'Giao tiêu chuẩn',
                'fee'        => 30000,
                'min_local'  => 1,
                'max_local'  => 2,
                'min_other'  => 2,
                'max_other'  => 4,
            ],
            'ghtk' => [
                'code'       => 'ghtk',
                'short'      => 'GHTK',
                'color'      => '#069255',
                'name'       => 'Giao Hàng Tiết Kiệm (GHTK)',
                'service'    => 'Giao tiết kiệm',
                'fee'        => 22000,
                'min_local'  => 2,
                'max_local'  => 3,
                'min_other'  => 3,
                'max_other'  => 5,
            ],
            'viettelpost' => [
                'code'       => 'viettelpost',
                'short'      => 'VTP',
                'color'      => '#ee0033',
                'name'       => 'Viettel Post',
                'service'    => 'Chuyển phát nhanh',
                'fee'        => 45000,
                'min_local'  => 1,
                'max_local'  => 1,
                'min_other'  => 1,
                'max_other'  => 2,
            ],
        ];
    }

    // Cấu hình mã giảm giá (tính lại ở server để chống chỉnh sửa phía trình duyệt)
    private function getVouchers()
    {
        return [
            'FREESHIP' => [
                'code'         => 'FREESHIP',
                'title'        => 'Miễn phí vận chuyển',
                'desc'         => 'Giảm tối đa 30.000đ phí ship cho đơn từ 100.000đ',
                'type'         => 'freeship',
                'value'        => 30000,
                'max_discount' => 30000,
                'min_order'    => 100000,
            ],
            'GIAM20K' => [
                'code'         => 'GIAM20K',
                'title'        => 'Giảm 20.000đ',
                'desc'         => 'Áp dụng cho đơn hàng từ 150.000đ',
                'type'         => 'fixed',
                'value'        => 20000,
                'max_discount' => 20000,
                'min_order'    => 150000,
            ],
            'GIAM10PT' => [
                'code'         => 'GIAM10PT',
                'title'        => 'Giảm 10%',
                'desc'         => 'Giảm tối đa 50.000đ cho đơn từ 200.000đ',
                'type'         => 'percent',
                'value'        => 10,
                'max_discount' => 50000,
                'min_order'    => 200000,
            ],
        ];
    }

    // Cấu hình phương thức thanh toán
    private function getPaymentMethods()
    {
        return [
            'cod' => [
                'code' => 'cod',
                'name' => 'Tiền mặt khi nhận hàng (COD)',
                'desc' => 'Kiểm tra đúng sản phẩm trước khi thanh toán trực tiếp cho nhân viên giao hàng.',
            ],
            'bank_transfer' => [
                'code' => 'bank_transfer',
                'name' => 'Chuyển khoản ngân hàng',
                'desc' => 'Chuyển khoản qua ứng dụng ngân hàng theo thông tin tài khoản hiển thị bên dưới.',
            ],
        ];
    }

    // Thay bằng thông tin ngân hàng thật của cửa hàng trước khi chạy thực tế
    private function getBankInfo()
    {
        return [
            'bank_name'    => 'Vietcombank (Demo)',
            'account_no'   => '0123456789',
            'account_name' => 'SHAMPOOSTORE DEMO',
            'branch'       => 'Chi nhánh TP. Hồ Chí Minh',
        ];
    }

    private function calcVoucherDiscount(array $voucher, int $subtotal, int $shippingFee)
    {
        $shippingDiscount = 0;
        $orderDiscount = 0;

        if ($voucher['type'] === 'freeship') {
            $shippingDiscount = min($shippingFee, (int)$voucher['max_discount']);
        } elseif ($voucher['type'] === 'fixed') {
            $orderDiscount = min($subtotal, (int)$voucher['value']);
        } elseif ($voucher['type'] === 'percent') {
            $raw = (int)floor($subtotal * (int)$voucher['value'] / 100);
            $orderDiscount = min($subtotal, (int)$voucher['max_discount'], $raw);
        }

        return [
            'shipping_discount' => $shippingDiscount,
            'order_discount'    => $orderDiscount,
        ];
    }

    private function getEtaRange(array $carrier, string $province)
    {
        $tz = new DateTimeZone('Asia/Ho_Chi_Minh');
        $today = new DateTimeImmutable('today', $tz);
        $isLocal = ($province === 'Thành phố Hồ Chí Minh');

        $minDays = $isLocal ? (int)$carrier['min_local'] : (int)$carrier['min_other'];
        $maxDays = $isLocal ? (int)$carrier['max_local'] : (int)$carrier['max_other'];

        $start = $today->modify("+{$minDays} days");
        $end = $today->modify("+{$maxDays} days");

        if ($start->format('Y') !== $end->format('Y')) {
            return $start->format('d/m/Y') . ' - ' . $end->format('d/m/Y');
        }
        return $start->format('d/m') . ' - ' . $end->format('d/m/Y');
    }

    public function hoaDon()
    {
        if (empty($_SESSION['cart'])) {
            header('Location: ?controller=Home&action=cartDetail');
            exit;
        }

        // Nhận danh sách ID sản phẩm được tick từ giỏ hàng
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $postedIds = $_POST['ids'] ?? [];
            $validIds = [];
            if (is_array($postedIds)) {
                foreach ($postedIds as $rawId) {
                    $id = (string)$rawId;
                    if (isset($_SESSION['cart'][$id]) && !in_array($id, $validIds, true)) {
                        $validIds[] = $id;
                    }
                }
            }
            if (empty($validIds)) {
                flash('error', 'Vui lòng chọn ít nhất 1 sản phẩm để thanh toán.');
                header('Location: ?controller=Home&action=cartDetail');
                exit;
            }
            $_SESSION['checkout_ids'] = $validIds;
        }

        $checkoutItems = $this->getCheckoutItems();
        if (empty($checkoutItems)) {
            header('Location: ?controller=Home&action=cartDetail');
            exit;
        }

        $shippingOptions = $this->getShippingOptions();
        $vouchers        = $this->getVouchers();
        $paymentMethods  = $this->getPaymentMethods();
        $bankInfo        = $this->getBankInfo();
        $todayIso        = (new DateTimeImmutable('today', new DateTimeZone('Asia/Ho_Chi_Minh')))->format('Y-m-d');

        require_once 'view/home/hoadon.php';
    }

    public function thanhToan()
    {
        $checkoutItems = $this->getCheckoutItems();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($checkoutItems)) {
            header('Location: ?controller=Home&action=cartDetail');
            exit;
        }

        $shippingOptions = $this->getShippingOptions();
        $vouchers        = $this->getVouchers();
        $paymentMethods  = $this->getPaymentMethods();

        $fullName      = trim($_POST['fullName'] ?? '');
        $addressDetail = trim($_POST['address_detail'] ?? '');
        $province      = trim($_POST['province'] ?? '');
        $phone         = trim($_POST['phone'] ?? '');
        $shippingCode  = trim($_POST['shipping_code'] ?? 'ghn');
        $paymentMethod = trim($_POST['payment_method'] ?? 'cod');
        $voucherCode   = strtoupper(trim($_POST['voucher_code'] ?? ''));
        $address       = $addressDetail . ', ' . $province;

        $subtotal = 0;
        foreach ($checkoutItems as $item) {
            $subtotal += (int)($item['price'] ?? 0) * (int)($item['sl'] ?? 1);
        }

        if ($fullName === '' || preg_match('/[0-9]/', $fullName) || mb_strlen($fullName, 'UTF-8') > 50) {
            flash('error', 'Họ và tên không được để trống, không chứa chữ số và tối đa 50 ký tự.');
        } elseif ($addressDetail === '' || $province === '' || mb_strlen($address, 'UTF-8') > 100) {
            flash('error', 'Vui lòng nhập đầy đủ địa chỉ và chọn tỉnh / thành phố (tổng tối đa 100 ký tự).');
        } elseif (!preg_match('/^0[0-9]{9,10}$/', $phone)) {
            flash('error', 'Số điện thoại phải gồm 10-11 chữ số và bắt đầu bằng số 0.');
        } elseif (!isset($shippingOptions[$shippingCode])) {
            flash('error', 'Đơn vị vận chuyển không hợp lệ.');
        } elseif (!isset($paymentMethods[$paymentMethod])) {
            flash('error', 'Phương thức thanh toán không hợp lệ.');
        } elseif ($voucherCode !== '' && !isset($vouchers[$voucherCode])) {
            flash('error', 'Mã giảm giá không tồn tại.');
        } elseif ($voucherCode !== '' && $subtotal < (int)$vouchers[$voucherCode]['min_order']) {
            $minText = number_format((int)$vouchers[$voucherCode]['min_order'], 0, ',', '.');
            flash('error', "Mã {$voucherCode} chỉ áp dụng cho đơn từ {$minText}đ.");
        } else {
            $carrier = $shippingOptions[$shippingCode];
            $shippingFee = (int)$carrier['fee'];
            $shippingDiscount = 0;
            $orderDiscount = 0;

            if ($voucherCode !== '') {
                $discounts = $this->calcVoucherDiscount($vouchers[$voucherCode], $subtotal, $shippingFee);
                $shippingDiscount = $discounts['shipping_discount'];
                $orderDiscount = $discounts['order_discount'];
            }

            $grandTotal = max(0, $subtotal + $shippingFee - $shippingDiscount - $orderDiscount);
            $etaText = $this->getEtaRange($carrier, $province);
            $nowText = (new DateTimeImmutable('now', new DateTimeZone('Asia/Ho_Chi_Minh')))->format('d/m/Y H:i');
            $payLabel = $paymentMethods[$paymentMethod]['name'];

            try {
                $model = new ModelHoaDon();
                $id = $model->taoHoaDon($fullName, $address, $phone, $checkoutItems);

                $_SESSION['last_order'] = [
                    'order_id'          => $id,
                    'created_at'        => $nowText,
                    'full_name'         => $fullName,
                    'phone'             => $phone,
                    'address'           => $address,
                    'shipping_short'    => $carrier['short'],
                    'shipping_color'    => $carrier['color'],
                    'shipping_name'     => $carrier['name'],
                    'shipping_service'  => $carrier['service'],
                    'eta_text'          => $etaText,
                    'shipping_fee'      => $shippingFee,
                    'payment_code'      => $paymentMethod,
                    'payment_name'      => $payLabel,
                    'bank_info'         => ($paymentMethod === 'bank_transfer') ? $this->getBankInfo() : null,
                    'transfer_content'  => 'SHAMPOO' . $id,
                    'voucher_code'      => $voucherCode,
                    'subtotal'          => $subtotal,
                    'shipping_discount' => $shippingDiscount,
                    'order_discount'    => $orderDiscount,
                    'grand_total'       => $grandTotal,
                    'items'             => array_values($checkoutItems),
                ];

                foreach (array_keys($checkoutItems) as $boughtId) {
                    unset($_SESSION['cart'][$boughtId]);
                }
                unset($_SESSION['checkout_ids']);

                header('Location: ?controller=Home&action=orderSuccess');
                exit;
            } catch (Exception $e) {
                error_log($e->getMessage());
                flash('error', 'Không lưu được hóa đơn. Hãy kiểm tra đã chạy file cart.sql chưa.');
            }
        }
        header('Location: ?controller=Home&action=hoaDon');
        exit;
    }

    public function orderSuccess()
    {
        $order = $_SESSION['last_order'] ?? null;
        if (empty($order) || !is_array($order)) {
            header('Location: index.php');
            exit;
        }
        require_once 'view/home/order_success.php';
    }

    private function redirectBack()
    {
        $host = $_SERVER['HTTP_HOST'] ?? '';
        $ref  = $_SERVER['HTTP_REFERER'] ?? '';
        $isWishlistAction = (bool)preg_match('/[?&]action=(toggleWishlist|removeWishlist|clearWishlist)\b/i', $ref);
        $safe = $host !== ''
            && !preg_match('/[\r\n]/', $ref)
            && !$isWishlistAction
            && (stripos($ref, 'http://' . $host . '/') === 0 || stripos($ref, 'https://' . $host . '/') === 0);

        header('Location: ' . ($safe ? $ref : 'index.php'));
        exit;
    }

    public function toggleWishlist()
    {
        $id = $_GET['id'] ?? '';
        if ($id !== '') {
            if (isset($_SESSION['wishlist'][$id])) {
                unset($_SESSION['wishlist'][$id]);
            } else {
                $model = new ModelShampoo();
                $rows = $model->getShampooById($id);
                $p = isset($rows['shampoo_id']) ? $rows : ($rows[0] ?? null);

                if ($p) {
                    $_SESSION['wishlist'][$id] = [
                        'id'    => $p['shampoo_id'],
                        'title' => $p['shampoo_name'],
                        'price' => (int)$p['price'],
                        'img'   => $p['img'],
                    ];
                }
            }
        }
        $this->redirectBack();
    }

    public function removeWishlist()
    {
        $id = $_GET['id'] ?? '';
        if ($id !== '' && isset($_SESSION['wishlist'][$id])) {
            unset($_SESSION['wishlist'][$id]);
        }
        $this->redirectBack();
    }

    public function clearWishlist()
    {
        unset($_SESSION['wishlist']);
        $this->redirectBack();
    }
}
?>
