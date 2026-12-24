<?php
// Được gọi từ Home::addCart()
$id = $_POST['id'] ?? '';
$sl = max(1, (int)($_POST['num-product'] ?? 1));

// Lấy tên, giá, ảnh từ database (không lấy từ form để khách không sửa được giá)
$model = new ModelShampoo();
$product = $model->findShampoo($id);

if ($product) {
    if (isset($_SESSION['cart'][$id])) { // đã có trong giỏ: cộng thêm
        $sl += $_SESSION['cart'][$id]['sl'];
    }
    $_SESSION['cart'][$id] = array(
        "id"    => $product['shampoo_id'],
        "title" => $product['shampoo_name'],
        "price" => (int)$product['price'],
        "img"   => $product['img'],
        "sl"    => min($sl, 99),
    );
}
