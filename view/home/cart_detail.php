<?php
$cartItems = $_SESSION['cart'] ?? [];

$suggestedRows = [];
if (isset($suggested)) {
    if ($suggested instanceof PDOStatement) {
        $suggestedRows = $suggested->fetchAll(PDO::FETCH_ASSOC);
    } elseif (is_array($suggested)) {
        $suggestedRows = $suggested;
    } elseif ($suggested instanceof Traversable) {
        $suggestedRows = iterator_to_array($suggested, false);
    }
}
$suggestedList = array_slice($suggestedRows, 0, 8);

$tongLoaiSP = count($cartItems);
$tongSLTatCa = 0;
$tongTienBanDau = 0;
foreach ($cartItems as $it) {
    $slIt = (int)($it['sl'] ?? 1);
    $tongSLTatCa += $slIt;
    $tongTienBanDau += (int)($it['price'] ?? 0) * $slIt;
}
?>

<style>
/* Đảm bảo position: sticky hoạt động bình thường trên layout cũ */
.cart-shopee-wrapper,
.cart-shopee-main,
.shopee-cart-section {
    overflow-x: clip;
    overflow-y: visible;
}
.shopee-cart-section {
    --sp-accent: #77b748;       
    --sp-accent-hover: #5c9634; 
    --sp-accent-soft: #f1f8eb;  
    background: #f5f5f5;
    padding: 20px 0 48px;
}
.sp-subbar {
    background: #fff;
    border-bottom: 1px solid rgba(0, 0, 0, 0.08);
    padding: 14px 0;
    margin-bottom: 16px;
}
.sp-subbar-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
.sp-subbar-title {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 20px;
    font-weight: 500;
    color: var(--sp-accent);
    margin: 0;
}
.sp-subbar-divider {
    width: 1px;
    height: 22px;
    background: var(--sp-accent);
    opacity: 0.45;
}
.sp-subbar-brand {
    font-weight: 700;
    color: var(--sp-accent);
    text-decoration: none;
}
.sp-subbar-brand:hover {
    color: var(--sp-accent-hover);
    text-decoration: none;
}
.sp-subbar-back {
    font-size: 13px;
    color: #555;
    text-decoration: none;
}
.sp-subbar-back:hover {
    color: var(--sp-accent);
}
.sp-notice-bar {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #fffefb;
    border: 1px solid #f5e2a8;
    border-radius: 2px;
    padding: 10px 18px;
    margin-bottom: 12px;
    font-size: 13px;
    color: #333;
}
.sp-notice-bar i {
    color: #00bfa5;
    font-size: 16px;
}
.sp-card {
    background: #fff;
    border-radius: 3px;
    box-shadow: 0 1px 1px 0 rgba(0, 0, 0, 0.05);
    margin-bottom: 12px;
}
.sp-checkbox {
    width: 18px;
    height: 18px;
    margin: 0 !important;
    cursor: pointer;
    accent-color: var(--sp-accent);
    flex-shrink: 0;
}
.sp-col-header {
    display: flex;
    align-items: center;
    padding: 16px 20px;
    color: #888;
    font-size: 14px;
}
.sp-col-check {
    width: 44px;
    display: flex;
    align-items: center;
    flex-shrink: 0;
}
.sp-col-product {
    flex: 1;
    min-width: 0;
    padding-right: 16px;
}
.sp-col-price {
    width: 140px;
    text-align: center;
    flex-shrink: 0;
}
.sp-col-qty {
    width: 140px;
    text-align: center;
    flex-shrink: 0;
}
.sp-col-total {
    width: 135px;
    text-align: center;
    flex-shrink: 0;
}
.sp-col-action {
    width: 120px;
    text-align: center;
    flex-shrink: 0;
}
.sp-shop-header {
    display: flex;
    align-items: center;
    padding: 14px 20px;
    border-bottom: 1px solid rgba(0, 0, 0, 0.09);
    gap: 8px;
}
.sp-mall-badge {
    display: inline-block;
    background: var(--sp-accent);
    color: #fff;
    font-size: 11px;
    font-weight: 600;
    padding: 2px 6px;
    border-radius: 2px;
    line-height: 1.2;
}
.sp-shop-name {
    font-size: 14px;
    font-weight: 600;
    color: #222;
    text-decoration: none;
}
.sp-shop-name:hover {
    color: var(--sp-accent);
    text-decoration: none;
}
.sp-item-row {
    display: flex;
    align-items: center;
    padding: 18px 20px;
    border-bottom: 1px solid rgba(0, 0, 0, 0.06);
}
.sp-item-row:last-child {
    border-bottom: 0;
}
.sp-product-info {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}
.sp-thumb {
    width: 80px;
    height: 80px;
    flex-shrink: 0;
    border: 1px solid #efefef;
    border-radius: 2px;
    overflow: hidden;
    display: block;
    background: #fff;
}
.sp-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.sp-product-meta {
    min-width: 0;
}
.sp-product-title {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    font-size: 14px;
    line-height: 1.4;
    color: rgba(0, 0, 0, 0.87);
    text-decoration: none;
    margin-bottom: 6px;
}
.sp-product-title:hover {
    color: var(--sp-accent);
    text-decoration: none;
}
.sp-product-tag {
    display: inline-block;
    font-size: 11px;
    color: var(--sp-accent);
    border: 1px solid var(--sp-accent);
    padding: 1px 5px;
    border-radius: 2px;
    background: var(--sp-accent-soft);
}
.sp-unit-price {
    font-size: 14px;
    color: rgba(0, 0, 0, 0.87);
}
.sp-stepper {
    display: inline-flex;
    align-items: center;
    background: #fff;
}
.sp-step-btn {
    width: 32px;
    height: 32px;
    border: 1px solid rgba(0, 0, 0, 0.12);
    background: #fff;
    color: rgba(0, 0, 0, 0.75);
    font-size: 16px;
    line-height: 1;
    cursor: pointer;
    padding: 0;
}
.sp-step-btn:hover {
    background: #fafafa;
    color: var(--sp-accent);
}
.sp-stepper .sl-input {
    width: 50px;
    height: 32px;
    border: 1px solid rgba(0, 0, 0, 0.12);
    border-left: 0;
    border-right: 0;
    border-radius: 0;
    box-shadow: none;
    text-align: center;
    font-size: 14px;
    padding: 0 2px;
    -moz-appearance: textfield;
}
.sp-stepper .sl-input::-webkit-outer-spin-button,
.sp-stepper .sl-input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
.sp-subtotal {
    font-size: 14px;
    font-weight: 500;
    color: var(--sp-accent);
}
.sp-action-stack {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
}
.sp-link-btn {
    background: transparent;
    border: 0;
    padding: 0;
    font-size: 13px;
    color: rgba(0, 0, 0, 0.85);
    cursor: pointer;
    text-decoration: none;
}
.sp-link-btn:hover {
    color: var(--sp-accent);
    text-decoration: none;
}
.sp-wish-link {
    font-size: 12px;
    color: #555;
    text-decoration: none;
}
.sp-wish-link:hover,
.sp-wish-link.active {
    color: var(--sp-accent);
    text-decoration: none;
}
.sp-shop-footer {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    border-top: 1px dashed rgba(0, 0, 0, 0.09);
    font-size: 13px;
    color: #555;
}
.sp-shop-footer i {
    color: #00bfa5;
}
/* Thanh chốt đơn dính đáy kiểu Shopee */
.sp-sticky-bar {
    position: sticky;
    bottom: 0;
    z-index: 25;
    background: #fff;
    border-radius: 3px;
    box-shadow: 0 -3px 12px rgba(0, 0, 0, 0.08);
    margin-top: 14px;
}
.sp-sticky-top {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 10px;
    padding: 10px 20px;
    border-bottom: 1px dashed rgba(0, 0, 0, 0.09);
    font-size: 13px;
    color: #666;
}
.sp-sticky-main {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 20px;
    gap: 16px;
    flex-wrap: wrap;
}
.sp-sticky-left {
    display: flex;
    align-items: center;
    gap: 18px;
    flex-wrap: wrap;
    font-size: 14px;
    color: #333;
}
.sp-checkall-label {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin: 0;
    font-weight: 400;
    cursor: pointer;
}
.sp-sticky-right {
    display: flex;
    align-items: center;
    gap: 18px;
    margin-left: auto;
    flex-wrap: wrap;
}
.sp-total-text {
    font-size: 15px;
    color: #222;
}
.sp-total-price {
    font-size: 24px;
    font-weight: 500;
    color: var(--sp-accent);
    margin-left: 6px;
}
.sp-buy-btn {
    background: var(--sp-accent);
    color: #fff;
    border: 0;
    border-radius: 2px;
    min-width: 190px;
    height: 42px;
    padding: 0 32px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.15s ease;
}
.sp-buy-btn:hover {
    background: var(--sp-accent-hover);
}
/* Giỏ hàng trống */
.sp-empty {
    text-align: center;
    padding: 64px 20px;
}
.sp-empty i {
    font-size: 56px;
    color: #ccc;
    margin-bottom: 14px;
}
.sp-empty h4 {
    font-size: 16px;
    color: rgba(0, 0, 0, 0.55);
    margin: 0 0 18px;
}
.sp-empty .sp-buy-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
}
/* Khối gợi ý sản phẩm bên dưới */
.sp-suggest-wrap {
    margin-top: 32px;
}
.sp-suggest-head {
    background: #fff;
    border-bottom: 4px solid var(--sp-accent);
    padding: 14px 20px;
    margin-bottom: 14px;
    text-transform: uppercase;
    font-size: 15px;
    font-weight: 600;
    color: var(--sp-accent);
    letter-spacing: 0.3px;
}
.sp-suggest-card {
    display: block;
    background: #fff;
    border: 1px solid transparent;
    border-radius: 2px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06);
    margin-bottom: 14px;
    text-decoration: none;
    color: inherit;
    transition: transform 0.15s ease, border-color 0.15s ease;
    overflow: hidden;
}
.sp-suggest-card:hover {
    border-color: var(--sp-accent);
    transform: translateY(-2px);
    text-decoration: none;
    color: inherit;
}
.sp-suggest-img {
    position: relative;
    width: 100%;
    padding-top: 100%;
    background: #fafafa;
    overflow: hidden;
}
.sp-suggest-img img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.sp-suggest-body {
    padding: 10px;
}
.sp-suggest-name {
    font-size: 13px;
    line-height: 1.35;
    height: 36px;
    color: rgba(0, 0, 0, 0.87);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin-bottom: 8px;
}
.sp-suggest-price {
    font-size: 15px;
    font-weight: 500;
    color: var(--sp-accent);
}
@media (max-width: 767px) {
    .sp-col-header {
        display: none;
    }
    .sp-item-row {
        flex-wrap: wrap;
        gap: 12px;
        padding: 14px 12px;
    }
    .sp-col-check {
        width: 28px;
    }
    .sp-col-product {
        width: calc(100% - 40px);
        flex: none;
        padding-right: 0;
    }
    .sp-col-price {
        display: none;
    }
    .sp-col-qty,
    .sp-col-total,
    .sp-col-action {
        width: auto;
    }
    .sp-col-qty {
        margin-left: 40px;
    }
    .sp-col-total {
        margin-left: auto;
    }
    .sp-sticky-main {
        padding: 12px;
    }
    .sp-sticky-right {
        width: 100%;
        justify-content: space-between;
    }
    .sp-buy-btn {
        min-width: 140px;
        padding: 0 20px;
    }
}
</style>

<div id="tg-wrapper" class="tg-wrapper tg-haslayout cart-shopee-wrapper">
    <?php require_once 'view/partials/header.php'; ?>

    <main id="tg-main" class="tg-main tg-haslayout cart-shopee-main">
        <section class="shopee-cart-section tg-haslayout">
            <div class="sp-subbar">
                <div class="container">
                    <div class="sp-subbar-inner">
                        <h2 class="sp-subbar-title">
                            <a href="index.php" class="sp-subbar-brand">ShampooStore</a>
                            <span class="sp-subbar-divider"></span>
                            <span>Giỏ hàng</span>
                        </h2>
                        <a href="index.php" class="sp-subbar-back"><i class="fa fa-angle-left"></i> Tiếp tục mua sắm</a>
                    </div>
                </div>
            </div>

            <div class="container">
                <?php if (isset($_SESSION['FLASH']['success'])) { ?>
                    <div class="alert alert-success"><?php display_flash_message('success'); ?></div>
                <?php } ?>
                <?php if (isset($_SESSION['FLASH']['error'])) { ?>
                    <div class="alert alert-danger"><?php display_flash_message('error'); ?></div>
                <?php } ?>

                <?php if (empty($cartItems)) { ?>
                    <div class="sp-card sp-empty">
                        <i class="fa fa-shopping-cart"></i>
                        <h4>Giỏ hàng của bạn còn trống</h4>
                        <a href="index.php" class="sp-buy-btn">Mua ngay</a>
                    </div>
                <?php } else { ?>
                    <div class="sp-notice-bar">
                        <i class="fa fa-truck"></i>
                        <span>Hỗ trợ kiểm tra hàng khi nhận và đổi trả nếu sản phẩm lỗi từ nhà sản xuất.</span>
                    </div>

                    <!-- Thanh tiêu đề cột kiểu Shopee -->
                    <div class="sp-card sp-col-header">
                        <div class="sp-col-check">
                            <input type="checkbox" class="sp-checkbox js-check-all" checked aria-label="Chọn tất cả sản phẩm">
                        </div>
                        <div class="sp-col-product">Sản phẩm</div>
                        <div class="sp-col-price">Đơn giá</div>
                        <div class="sp-col-qty">Số lượng</div>
                        <div class="sp-col-total">Số tiền</div>
                        <div class="sp-col-action">Thao tác</div>
                    </div>

                    <!-- Khối Shop / Cửa hàng -->
                    <div class="sp-card">
                        <div class="sp-shop-header">
                            <input type="checkbox" class="sp-checkbox js-check-all" checked aria-label="Chọn tất cả trong cửa hàng">
                            <span class="sp-mall-badge">Chính hãng</span>
                            <a href="index.php" class="sp-shop-name">ShampooStore Official</a>
                        </div>

                        <?php foreach ($cartItems as $value) :
                            $id         = (string)($value['id'] ?? '');
                            $title      = (string)($value['title'] ?? '');
                            $img        = (string)($value['img'] ?? '');
                            $price      = (int)($value['price'] ?? 0);
                            $sl         = (int)($value['sl'] ?? 1);
                            $thanhTien  = $price * $sl;
                            $detailUrl  = '?controller=Home&action=detail&id=' . urlencode($id);
                            $inWishlist = $id !== '' && isset($_SESSION['wishlist'][$id]);
                        ?>
                            <div class="sp-item-row"
                                 data-id="<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>"
                                 data-price="<?php echo $price; ?>">
                                <div class="sp-col-check">
                                    <input type="checkbox"
                                           class="sp-checkbox js-check-item"
                                           value="<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>"
                                           checked
                                           aria-label="Chọn <?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>">
                                </div>

                                <div class="sp-col-product">
                                    <div class="sp-product-info">
                                        <a href="<?php echo $detailUrl; ?>" class="sp-thumb">
                                            <img src="public/images/<?php echo htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>"
                                                 alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>">
                                        </a>
                                        <div class="sp-product-meta">
                                            <a href="<?php echo $detailUrl; ?>" class="sp-product-title">
                                                <?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>
                                            </a>
                                            <span class="sp-product-tag">Đổi trả nếu lỗi</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="sp-col-price">
                                    <span class="sp-unit-price"><?php echo number_format($price, 0, ',', '.'); ?>đ</span>
                                </div>

                                <div class="sp-col-qty">
                                    <div class="sp-stepper">
                                        <button type="button" class="sp-step-btn btn-qty-minus" aria-label="Giảm số lượng">−</button>
                                        <input type="number"
                                               value="<?php echo $sl; ?>"
                                               data-sl="<?php echo $sl; ?>"
                                               min="1"
                                               max="99"
                                               autocomplete="off"
                                               class="form-control sl-input">
                                        <button type="button" class="sp-step-btn btn-qty-plus" aria-label="Tăng số lượng">+</button>
                                    </div>
                                </div>

                                <div class="sp-col-total">
                                    <span class="sp-subtotal thanh-tien"><?php echo number_format($thanhTien, 0, ',', '.'); ?>đ</span>
                                </div>

                                <div class="sp-col-action">
                                    <div class="sp-action-stack">
                                        <form action="?controller=Home&action=updateCart" method="post" style="margin: 0;">
                                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>">
                                            <input type="hidden" name="num-product" value="0">
                                            <button type="submit" class="sp-link-btn">Xóa</button>
                                        </form>
                                        <a href="?controller=Home&action=toggleWishlist&id=<?php echo urlencode($id); ?>"
                                           class="sp-wish-link<?php echo $inWishlist ? ' active' : ''; ?>">
                                            <?php echo $inWishlist ? 'Đã thích' : 'Lưu yêu thích'; ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <div class="sp-shop-footer">
                            <i class="fa fa-shield"></i>
                            <span>Cam kết hàng chính hãng 100% — Thanh toán khi nhận hàng (COD)</span>
                        </div>
                    </div>

                    <!-- Thanh chốt đơn dính đáy -->
                    <div class="sp-sticky-bar">
                        <div class="sp-sticky-top">
                            <i class="fa fa-ticket" style="color: var(--sp-accent);"></i>
                            <span>Phí vận chuyển được xác nhận ở bước thanh toán</span>
                        </div>
                        <div class="sp-sticky-main">
                            <div class="sp-sticky-left">
                                <label class="sp-checkall-label">
                                    <input type="checkbox" class="sp-checkbox js-check-all" checked>
                                    <span>Chọn tất cả (<span id="all-count"><?php echo $tongLoaiSP; ?></span>)</span>
                                </label>
                                <button type="button" class="sp-link-btn" id="btn-delete-selected">Xóa đã chọn</button>
                                <a href="?controller=Home&action=deleteCart"
                                   class="sp-link-btn"
                                   onclick="return confirm('Xóa toàn bộ giỏ hàng?');">Xóa tất cả</a>
                            </div>

                            <div class="sp-sticky-right">
                                <div class="sp-total-text">
                                    Tổng thanh toán (<span id="selected-qty"><?php echo $tongSLTatCa; ?></span> sản phẩm):
                                    <strong class="sp-total-price" id="tong-tien"><?php echo number_format($tongTienBanDau, 0, ',', '.'); ?>đ</strong>
                                </div>
                                <button type="submit" form="checkout-selected-form" class="sp-buy-btn" id="btn-buy-now">
                                    Mua Hàng
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 2 form ẩn đặt tách biệt để tránh lồng thẻ <form> -->
                    <form id="checkout-selected-form" action="?controller=Home&action=hoaDon" method="post" style="display: none;"></form>
                    <form id="delete-selected-form" action="?controller=Home&action=deleteSelected" method="post" style="display: none;"></form>
                <?php } ?>

                <!-- Gợi ý sản phẩm kiểu Shopee -->
                <?php if (!empty($suggestedList)) { ?>
                    <div class="sp-suggest-wrap">
                        <div class="sp-suggest-head">Có thể bạn cũng thích</div>
                        <div class="row">
                            <?php foreach ($suggestedList as $sg) :
                                $sgId    = (string)($sg['shampoo_id'] ?? '');
                                $sgName  = htmlspecialchars($sg['shampoo_name'] ?? '', ENT_QUOTES, 'UTF-8');
                                $sgImg   = htmlspecialchars($sg['img'] ?? '', ENT_QUOTES, 'UTF-8');
                                $sgPrice = (float)($sg['price'] ?? 0);
                            ?>
                                <div class="col-xs-6 col-sm-4 col-md-3">
                                    <a href="?controller=Home&action=detail&id=<?php echo urlencode($sgId); ?>" class="sp-suggest-card">
                                        <div class="sp-suggest-img">
                                            <img src="public/images/<?php echo $sgImg; ?>" alt="<?php echo $sgName; ?>">
                                        </div>
                                        <div class="sp-suggest-body">
                                            <div class="sp-suggest-name"><?php echo $sgName; ?></div>
                                            <div class="sp-suggest-price"><?php echo number_format($sgPrice, 0, ',', '.'); ?>đ</div>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </section>
    </main>

    <?php require_once 'view/partials/footer.php'; ?>
</div>

<?php if (!empty($cartItems)) { ?>
<script>
(function () {
    var dinhDang = new Intl.NumberFormat('vi-VN');
    var hangDoi = Promise.resolve();
    var masterChecks = document.querySelectorAll('.js-check-all');
    var itemChecks = document.querySelectorAll('.js-check-item');

    function getCheckedIds() {
        var ids = [];
        document.querySelectorAll('.js-check-item:checked').forEach(function (cb) {
            ids.push(cb.value);
        });
        return ids;
    }

    function syncMasterChecks() {
        var total = itemChecks.length;
        var checked = document.querySelectorAll('.js-check-item:checked').length;
        masterChecks.forEach(function (mc) {
            mc.checked = total > 0 && checked === total;
            mc.indeterminate = checked > 0 && checked < total;
        });
    }

    function tinhTien() {
        var tongSelected = 0;
        var slSelected = 0;
        document.querySelectorAll('.sp-item-row').forEach(function (row) {
            var input = row.querySelector('.sl-input');
            var sl = parseInt(input.dataset.sl, 10) || 1;
            var thanhTien = Number(row.dataset.price) * sl;
            row.querySelector('.thanh-tien').textContent = dinhDang.format(thanhTien) + 'đ';

            if (row.querySelector('.js-check-item').checked) {
                tongSelected += thanhTien;
                slSelected += sl;
            }
        });
        document.getElementById('tong-tien').textContent = dinhDang.format(tongSelected) + 'đ';
        document.getElementById('selected-qty').textContent = slSelected;
    }

    function luu(id, sl) {
        var data = new FormData();
        data.append('id', id);
        data.append('num-product', sl);
        hangDoi = hangDoi.then(function () {
            return fetch('?controller=Home&action=updateCart', { method: 'POST', body: data, redirect: 'manual' });
        }).then(function (res) {
            if (res.type !== 'opaqueredirect') throw new Error();
        }).catch(function () {
            alert('Không lưu được số lượng, hãy tải lại trang.');
        });
    }

    // Gửi số lượng 0 để xóa sản phẩm rồi tải lại trang (đồng bộ cả trạng thái giỏ trống & số trên icon giỏ hàng)
    function xoaSanPham(row) {
        if (row.dataset.removing === '1') return;
        row.dataset.removing = '1';

        var id = row.dataset.id;
        var input = row.querySelector('.sl-input');
        var minusBtn = row.querySelector('.btn-qty-minus');
        var plusBtn = row.querySelector('.btn-qty-plus');

        if (input) {
            input.value = 0;
            input.disabled = true;
        }
        if (minusBtn) minusBtn.disabled = true;
        if (plusBtn) plusBtn.disabled = true;

        var data = new FormData();
        data.append('id', id);
        data.append('num-product', 0);

        hangDoi = hangDoi.then(function () {
            return fetch('?controller=Home&action=updateCart', { method: 'POST', body: data, redirect: 'manual' });
        }).then(function (res) {
            if (res.type !== 'opaqueredirect') throw new Error();
            window.location.href = '?controller=Home&action=cartDetail';
        }).catch(function () {
            row.dataset.removing = '';
            if (input) {
                input.disabled = false;
                input.value = input.dataset.sl;
            }
            if (minusBtn) minusBtn.disabled = false;
            if (plusBtn) plusBtn.disabled = false;
            alert('Không xóa được sản phẩm, hãy tải lại trang.');
        });
    }

    function capNhatSL(input, slMoi) {
        var row = input.closest('.sp-item-row');
        if (row.dataset.removing === '1') return;

        var parsed = parseInt(slMoi, 10);
        if (parsed <= 0) {
            xoaSanPham(row);
            return;
        }

        var sl = Math.max(1, Math.min(99, parsed || 1));
        input.value = sl;
        if (String(sl) === input.dataset.sl) return;
        input.dataset.sl = sl;
        tinhTien();
        luu(row.dataset.id, sl);
    }

    function fillIdsAndSubmit(form, ids) {
        form.innerHTML = '';
        ids.forEach(function (id) {
            var hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'ids[]';
            hidden.value = id;
            form.appendChild(hidden);
        });
        form.submit();
    }

    masterChecks.forEach(function (mc) {
        mc.addEventListener('change', function () {
            var state = this.checked;
            itemChecks.forEach(function (cb) { cb.checked = state; });
            masterChecks.forEach(function (other) {
                other.checked = state;
                other.indeterminate = false;
            });
            tinhTien();
        });
    });

    itemChecks.forEach(function (cb) {
        cb.addEventListener('change', function () {
            syncMasterChecks();
            tinhTien();
        });
    });

    document.querySelectorAll('.sp-stepper').forEach(function (box) {
        var input = box.querySelector('.sl-input');
        box.querySelector('.btn-qty-minus').addEventListener('click', function () {
            capNhatSL(input, (parseInt(input.dataset.sl, 10) || 1) - 1);
        });
        box.querySelector('.btn-qty-plus').addEventListener('click', function () {
            capNhatSL(input, (parseInt(input.dataset.sl, 10) || 1) + 1);
        });
        input.addEventListener('input', function () {
            var sl = parseInt(input.value, 10);
            if (!(sl >= 1)) return; // không xóa ngay khi người dùng đang xóa dở để gõ số mới
            if (sl > 99) input.value = sl = 99;
            input.dataset.sl = sl;
            tinhTien();
            luu(input.closest('.sp-item-row').dataset.id, sl);
        });
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') input.blur();
        });
        input.addEventListener('change', function () {
            var raw = input.value.trim();
            var sl = parseInt(raw, 10);
            if (raw !== '' && !isNaN(sl) && sl <= 0) {
                xoaSanPham(input.closest('.sp-item-row'));
                return;
            }
            input.value = input.dataset.sl;
        });
    });

    document.getElementById('checkout-selected-form').addEventListener('submit', function (e) {
        e.preventDefault();
        var ids = getCheckedIds();
        if (ids.length === 0) {
            alert('Bạn chưa chọn sản phẩm nào để mua.');
            return;
        }
        var form = this;
        hangDoi.then(function () { fillIdsAndSubmit(form, ids); });
    });

    document.getElementById('btn-delete-selected').addEventListener('click', function () {
        var ids = getCheckedIds();
        if (ids.length === 0) {
            alert('Vui lòng chọn ít nhất 1 sản phẩm để xóa.');
            return;
        }
        if (!confirm('Xóa ' + ids.length + ' sản phẩm đã chọn khỏi giỏ hàng?')) {
            return;
        }
        var form = document.getElementById('delete-selected-form');
        hangDoi.then(function () { fillIdsAndSubmit(form, ids); });
    });
})();
</script>
<?php } ?>

