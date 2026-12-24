<?php
$order = $order ?? ($_SESSION['last_order'] ?? []);
$items = $order['items'] ?? [];
$bankInfo = $order['bank_info'] ?? null;

$orderId          = (string)($order['order_id'] ?? '');
$createdAt        = (string)($order['created_at'] ?? '');
$fullName         = (string)($order['full_name'] ?? '');
$phone            = (string)($order['phone'] ?? '');
$address          = (string)($order['address'] ?? '');
$shipShort        = (string)($order['shipping_short'] ?? '');
$shipColor        = (string)($order['shipping_color'] ?? '#77b748');
$shipName         = (string)($order['shipping_name'] ?? '');
$shipService      = (string)($order['shipping_service'] ?? '');
$etaText          = (string)($order['eta_text'] ?? '');
$shippingFee      = (int)($order['shipping_fee'] ?? 0);
$payCode          = (string)($order['payment_code'] ?? 'cod');
$payName          = (string)($order['payment_name'] ?? '');
$transferContent  = (string)($order['transfer_content'] ?? ('SHAMPOO' . $orderId));
$voucherCode      = (string)($order['voucher_code'] ?? '');
$subtotal         = (int)($order['subtotal'] ?? 0);
$shippingDiscount = (int)($order['shipping_discount'] ?? 0);
$orderDiscount    = (int)($order['order_discount'] ?? 0);
$grandTotal       = (int)($order['grand_total'] ?? 0);

$totalQty = 0;
foreach ($items as $it) {
    $totalQty += (int)($it['sl'] ?? 1);
}

$remainingCartCount = 0;
foreach (($_SESSION['cart'] ?? []) as $cItem) {
    $remainingCartCount += (int)($cItem['sl'] ?? 1);
}
?>
<style>
.os-wrapper,
.os-main,
.os-section {
    overflow-x: clip;
    overflow-y: visible;
}
.os-section {
    --os-green: #77b748;
    --os-green-dark: #5c9634;
    --os-green-soft: #f1f8eb;
    background: #f5f5f5;
    padding: 0 0 56px;
}
.os-section h2,
.os-section h3,
.os-section h4,
.os-section button,
.os-section a,
.os-section label {
    text-transform: none;
}
/* Thanh tiêu đề + tiến trình 3 bước khớp trang Thanh toán */
.os-subbar {
    background: #fff;
    border-bottom: 1px solid rgba(0, 0, 0, 0.08);
    padding: 14px 0;
    margin-bottom: 20px;
}
.os-subbar-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
.os-subbar-title {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 0;
    font-size: 20px;
    font-weight: 500;
    color: var(--os-green);
}
.os-subbar-brand {
    font-weight: 700;
    color: var(--os-green);
    text-decoration: none;
}
.os-subbar-brand:hover {
    color: var(--os-green-dark);
    text-decoration: none;
}
.os-subbar-divider {
    width: 1px;
    height: 22px;
    background: var(--os-green);
    opacity: 0.45;
}
.os-steps {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #888;
}
.os-step {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #888;
    text-decoration: none;
}
.os-step:hover {
    color: var(--os-green);
    text-decoration: none;
}
.os-step-num {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #e9ecef;
    color: #666;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 600;
}
.os-step.done {
    color: var(--os-green);
}
.os-step.done .os-step-num {
    background: var(--os-green-soft);
    color: var(--os-green);
    border: 1px solid var(--os-green);
}
.os-step.active {
    color: #222;
    font-weight: 600;
}
.os-step.active .os-step-num {
    background: var(--os-green);
    color: #fff;
}
.os-step-sep {
    color: #ccc;
}
/* Thẻ chung */
.os-card {
    background: #fff;
    border-radius: 3px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06);
    margin-bottom: 14px;
    overflow: hidden;
}
.os-hero {
    text-align: center;
    padding: 32px 24px 26px;
}
.os-check-circle {
    width: 68px;
    height: 68px;
    border-radius: 50%;
    background: var(--os-green-soft);
    border: 2px solid var(--os-green);
    color: var(--os-green);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    margin-bottom: 14px;
}
.os-hero h2 {
    margin: 0 0 8px;
    font-size: 24px;
    font-weight: 700;
    color: #222;
}
.os-hero p {
    margin: 0 auto 22px;
    max-width: 560px;
    font-size: 14px;
    color: #666;
    line-height: 1.55;
}
.os-meta-grid {
    display: flex;
    flex-wrap: wrap;
    border-top: 1px solid #f0f2f5;
    padding-top: 18px;
    gap: 12px 0;
}
.os-meta-cell {
    flex: 1 1 25%;
    min-width: 150px;
    padding: 4px 12px;
    border-right: 1px dashed #e2e6ea;
    text-align: center;
}
.os-meta-cell:last-child {
    border-right: 0;
}
.os-meta-label {
    font-size: 12px;
    color: #888;
    margin-bottom: 4px;
}
.os-meta-value {
    font-size: 15px;
    font-weight: 700;
    color: #222;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    justify-content: center;
    flex-wrap: wrap;
}
.os-meta-value.total {
    color: var(--os-green);
    font-size: 17px;
}
/* Timeline trạng thái đơn hàng */
.os-timeline {
    display: flex;
    justify-content: space-between;
    padding: 20px 24px;
    position: relative;
}
.os-tl-item {
    flex: 1;
    text-align: center;
    position: relative;
}
.os-tl-item:not(:last-child)::after {
    content: "";
    position: absolute;
    top: 18px;
    left: calc(50% + 22px);
    right: calc(-50% + 22px);
    height: 2px;
    background: #e5e8ec;
    z-index: 0;
}
.os-tl-item.done:not(:last-child)::after {
    background: var(--os-green);
}
.os-tl-icon {
    position: relative;
    z-index: 1;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    margin: 0 auto 8px;
    background: #f2f4f6;
    color: #9aa0a6;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    border: 2px solid #e5e8ec;
}
.os-tl-item.done .os-tl-icon {
    background: var(--os-green);
    color: #fff;
    border-color: var(--os-green);
}
.os-tl-item.current .os-tl-icon {
    background: var(--os-green-soft);
    color: var(--os-green);
    border-color: var(--os-green);
}
.os-tl-title {
    font-size: 13px;
    font-weight: 600;
    color: #333;
}
.os-tl-sub {
    font-size: 11px;
    color: #888;
    margin-top: 2px;
}
/* Thẻ chi tiết */
.os-stripe {
    height: 3px;
    background-image: repeating-linear-gradient(
        45deg,
        #77b748,
        #77b748 24px,
        transparent 24px,
        transparent 34px,
        #a5d67f 34px,
        #a5d67f 58px,
        transparent 58px,
        transparent 68px
    );
    background-color: #f8fcf4;
}
.os-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 20px;
    border-bottom: 1px solid #f0f2f5;
    gap: 10px;
}
.os-card-title {
    margin: 0;
    font-size: 15px;
    font-weight: 600;
    color: #222;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.os-card-title i {
    color: var(--os-green);
}
.os-card-body {
    padding: 16px 20px;
}
.os-info-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 14px;
    padding: 9px 0;
    border-bottom: 1px solid #f4f6f8;
    font-size: 13px;
}
.os-info-row:first-child {
    padding-top: 0;
}
.os-info-row:last-child {
    border-bottom: 0;
    padding-bottom: 0;
}
.os-info-label {
    color: #777;
    flex-shrink: 0;
    min-width: 130px;
}
.os-info-val {
    color: #222;
    font-weight: 500;
    text-align: right;
    word-break: break-word;
}
.os-carrier-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 42px;
    height: 22px;
    padding: 0 6px;
    border-radius: 3px;
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    margin-right: 6px;
}
.os-eta-highlight {
    color: #0b7a6c;
    font-weight: 600;
}
/* Khối chuyển khoản ngân hàng */
.os-bank-card {
    border: 1px dashed var(--os-green);
    background: #fbfff7;
}
.os-bank-card .os-card-head {
    background: var(--os-green-soft);
    border-bottom-color: #d7ecc6;
}
.os-copy-btn {
    border: 1px solid var(--os-green);
    background: #fff;
    color: var(--os-green-dark);
    font-size: 11px;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 3px;
    margin-left: 6px;
    cursor: pointer;
    white-space: nowrap;
}
.os-copy-btn:hover {
    background: var(--os-green);
    color: #fff;
}
.os-bank-note {
    margin: 12px 0 0;
    padding: 9px 12px;
    background: #fffefb;
    border: 1px solid #f5e2a8;
    border-radius: 3px;
    font-size: 12px;
    color: #555;
    line-height: 1.5;
}
/* Danh sách sản phẩm cột phải */
.os-shop-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    color: #333;
    margin-bottom: 12px;
}
.os-mall-badge {
    display: inline-block;
    background: var(--os-green);
    color: #fff;
    font-size: 10px;
    font-weight: 600;
    padding: 2px 6px;
    border-radius: 2px;
}
.os-order-list {
    max-height: 280px;
    overflow-y: auto;
    padding-right: 4px;
    margin-bottom: 12px;
}
.os-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid #f0f2f5;
}
.os-item:first-child {
    padding-top: 0;
}
.os-item:last-child {
    border-bottom: 0;
    padding-bottom: 0;
}
.os-thumb {
    position: relative;
    width: 56px;
    height: 56px;
    flex-shrink: 0;
    border: 1px solid #ececec;
    border-radius: 3px;
    background: #fff;
}
.os-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    border-radius: 2px;
}
.os-qty-badge {
    position: absolute;
    top: -6px;
    right: -6px;
    min-width: 20px;
    height: 20px;
    padding: 0 5px;
    border-radius: 10px;
    background: var(--os-green);
    color: #fff;
    font-size: 11px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
}
.os-item-info {
    flex: 1;
    min-width: 0;
}
.os-item-name {
    font-size: 13px;
    font-weight: 500;
    color: #222;
    line-height: 1.35;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin-bottom: 3px;
}
.os-item-unit {
    font-size: 12px;
    color: #888;
}
.os-item-sub {
    font-size: 13px;
    font-weight: 600;
    color: #333;
    white-space: nowrap;
}
.os-divider {
    border-top: 1px dashed #ddd;
    margin: 12px 0;
}
.os-calc-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13px;
    color: #555;
    margin-bottom: 8px;
}
.os-calc-row.discount {
    color: var(--os-green-dark);
}
.os-total-row {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    margin: 4px 0 16px;
}
.os-total-row span {
    font-size: 15px;
    font-weight: 600;
    color: #222;
}
.os-total-row strong {
    font-size: 22px;
    font-weight: 700;
    color: var(--os-green);
}
.os-actions {
    display: flex;
    flex-direction: column;
    gap: 9px;
}
.os-btn-primary,
.os-btn-secondary {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    width: 100%;
    height: 42px;
    border-radius: 3px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.15s ease;
}
.os-btn-primary {
    background: var(--os-green);
    color: #fff;
    border: 0;
}
.os-btn-primary:hover {
    background: var(--os-green-dark);
    color: #fff;
    text-decoration: none;
}
.os-btn-secondary {
    background: #fff;
    color: #444;
    border: 1px solid #d5d8dc;
}
.os-btn-secondary:hover {
    border-color: var(--os-green);
    color: var(--os-green-dark);
    text-decoration: none;
}
.os-remaining-note {
    margin-top: 12px;
    padding: 9px 12px;
    background: #f8f9fa;
    border: 1px solid #e6e8eb;
    border-radius: 3px;
    text-align: center;
    font-size: 12px;
    color: #555;
}
.os-remaining-note a {
    color: var(--os-green-dark);
    font-weight: 600;
    text-decoration: none;
}
.os-remaining-note a:hover {
    text-decoration: underline;
}
@media (max-width: 767px) {
    .os-meta-cell {
        flex: 1 1 50%;
        border-right: 0;
        border-bottom: 1px dashed #e9ecef;
        padding-bottom: 10px;
    }
    .os-meta-cell:last-child {
        border-bottom: 0;
    }
    .os-timeline {
        flex-direction: column;
        gap: 14px;
        align-items: flex-start;
        padding: 16px 20px;
    }
    .os-tl-item {
        display: flex;
        align-items: center;
        gap: 12px;
        text-align: left;
    }
    .os-tl-item:not(:last-child)::after {
        display: none;
    }
    .os-tl-icon {
        margin: 0;
        flex-shrink: 0;
    }
    .os-info-row {
        flex-direction: column;
        gap: 3px;
    }
    .os-info-val {
        text-align: left;
    }
}
@media print {
    header#tg-header,
    footer#tg-footer,
    .os-subbar,
    .os-timeline,
    .os-actions,
    .os-copy-btn,
    .os-remaining-note,
    .os-stripe {
        display: none !important;
    }
    .os-section {
        background: #fff !important;
        padding: 0 !important;
    }
    .os-card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
        break-inside: avoid;
    }
    .os-order-list {
        max-height: none !important;
        overflow: visible !important;
    }
}
</style>

<div id="tg-wrapper" class="tg-wrapper tg-haslayout os-wrapper">
    <?php require_once 'view/partials/header.php'; ?>

    <main id="tg-main" class="tg-main tg-haslayout os-main">
        <section class="os-section tg-haslayout">
            <!-- Thanh tiến trình 3 bước -->
            <div class="os-subbar">
                <div class="container">
                    <div class="os-subbar-inner">
                        <h2 class="os-subbar-title">
                            <a href="index.php" class="os-subbar-brand">ShampooStore</a>
                            <span class="os-subbar-divider"></span>
                            <span>Hoàn tất đơn hàng</span>
                        </h2>
                        <div class="os-steps">
                            <a href="?controller=Home&action=cartDetail" class="os-step done">
                                <span class="os-step-num"><i class="fa fa-check"></i></span>
                                <span>Giỏ hàng</span>
                            </a>
                            <span class="os-step-sep">/</span>
                            <span class="os-step done">
                                <span class="os-step-num"><i class="fa fa-check"></i></span>
                                <span>Thanh toán</span>
                            </span>
                            <span class="os-step-sep">/</span>
                            <span class="os-step active">
                                <span class="os-step-num">3</span>
                                <span>Hoàn tất</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container">
                <!-- Khung xác nhận đặt hàng thành công -->
                <div class="os-card os-hero">
                    <div class="os-check-circle">
                        <i class="fa fa-check"></i>
                    </div>
                    <h2>Đặt hàng thành công!</h2>
                    <p>
                        Cảm ơn <strong><?php echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?></strong> đã mua sắm tại ShampooStore.
                        Đơn hàng của bạn đã được ghi nhận và nhân viên sẽ sớm liên hệ qua số <strong><?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?></strong> để xác nhận.
                    </p>

                    <div class="os-meta-grid">
                        <div class="os-meta-cell">
                            <div class="os-meta-label">Mã đơn hàng</div>
                            <div class="os-meta-value">
                                <span>#<?php echo htmlspecialchars($orderId, ENT_QUOTES, 'UTF-8'); ?></span>
                                <button type="button" class="os-copy-btn js-copy" data-copy="<?php echo htmlspecialchars($orderId, ENT_QUOTES, 'UTF-8'); ?>">Sao chép</button>
                            </div>
                        </div>
                        <div class="os-meta-cell">
                            <div class="os-meta-label">Thời gian đặt</div>
                            <div class="os-meta-value"><?php echo htmlspecialchars($createdAt, ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                        <div class="os-meta-cell">
                            <div class="os-meta-label">Dự kiến nhận hàng</div>
                            <div class="os-meta-value os-eta-highlight"><?php echo htmlspecialchars($etaText, ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                        <div class="os-meta-cell">
                            <div class="os-meta-label">Tổng thanh toán</div>
                            <div class="os-meta-value total"><?php echo number_format($grandTotal, 0, ',', '.'); ?>đ</div>
                        </div>
                    </div>
                </div>

                <!-- Tiến trình xử lý đơn hàng -->
                <div class="os-card os-timeline">
                    <div class="os-tl-item done">
                        <div class="os-tl-icon"><i class="fa fa-file-text-o"></i></div>
                        <div>
                            <div class="os-tl-title">Đã đặt hàng</div>
                            <div class="os-tl-sub"><?php echo htmlspecialchars($createdAt, ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                    </div>
                    <div class="os-tl-item current">
                        <div class="os-tl-icon"><i class="fa fa-clock-o"></i></div>
                        <div>
                            <div class="os-tl-title"><?php echo $payCode === 'bank_transfer' ? 'Chờ chuyển khoản' : 'Chờ xác nhận'; ?></div>
                            <div class="os-tl-sub">Đang chờ xử lý</div>
                        </div>
                    </div>
                    <div class="os-tl-item">
                        <div class="os-tl-icon"><i class="fa fa-truck"></i></div>
                        <div>
                            <div class="os-tl-title">Đang vận chuyển</div>
                            <div class="os-tl-sub"><?php echo htmlspecialchars($shipShort, ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                    </div>
                    <div class="os-tl-item">
                        <div class="os-tl-icon"><i class="fa fa-check-circle"></i></div>
                        <div>
                            <div class="os-tl-title">Nhận hàng</div>
                            <div class="os-tl-sub"><?php echo htmlspecialchars($etaText, ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Cột trái -->
                    <div class="col-xs-12 col-md-7">
                        <?php if ($payCode === 'bank_transfer' && is_array($bankInfo)) { ?>
                            <div class="os-card os-bank-card">
                                <div class="os-card-head">
                                    <h3 class="os-card-title">
                                        <i class="fa fa-university"></i>
                                        Thông tin chuyển khoản ngân hàng
                                    </h3>
                                </div>
                                <div class="os-card-body">
                                    <div class="os-info-row">
                                        <span class="os-info-label">Ngân hàng</span>
                                        <span class="os-info-val"><?php echo htmlspecialchars($bankInfo['bank_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                    <div class="os-info-row">
                                        <span class="os-info-label">Số tài khoản</span>
                                        <span class="os-info-val">
                                            <?php echo htmlspecialchars($bankInfo['account_no'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                            <button type="button" class="os-copy-btn js-copy" data-copy="<?php echo htmlspecialchars($bankInfo['account_no'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">Sao chép</button>
                                        </span>
                                    </div>
                                    <div class="os-info-row">
                                        <span class="os-info-label">Chủ tài khoản</span>
                                        <span class="os-info-val"><?php echo htmlspecialchars($bankInfo['account_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                    <div class="os-info-row">
                                        <span class="os-info-label">Chi nhánh</span>
                                        <span class="os-info-val"><?php echo htmlspecialchars($bankInfo['branch'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                    <div class="os-info-row">
                                        <span class="os-info-label">Số tiền cần chuyển</span>
                                        <span class="os-info-val" style="color: #5c9634; font-size: 15px;">
                                            <?php echo number_format($grandTotal, 0, ',', '.'); ?>đ
                                            <button type="button" class="os-copy-btn js-copy" data-copy="<?php echo $grandTotal; ?>">Sao chép</button>
                                        </span>
                                    </div>
                                    <div class="os-info-row">
                                        <span class="os-info-label">Nội dung chuyển khoản</span>
                                        <span class="os-info-val" style="color: #5c9634;">
                                            <?php echo htmlspecialchars($transferContent, ENT_QUOTES, 'UTF-8'); ?>
                                            <button type="button" class="os-copy-btn js-copy" data-copy="<?php echo htmlspecialchars($transferContent, ENT_QUOTES, 'UTF-8'); ?>">Sao chép</button>
                                        </span>
                                    </div>
                                    <div class="os-bank-note">
                                        <i class="fa fa-info-circle" style="color: #d49b1a;"></i>
                                        Vui lòng nhập chính xác nội dung <strong><?php echo htmlspecialchars($transferContent, ENT_QUOTES, 'UTF-8'); ?></strong> khi chuyển khoản để cửa hàng đối soát và giao đơn nhanh nhất.
                                    </div>
                                </div>
                            </div>
                        <?php } ?>

                        <div class="os-card">
                            <div class="os-stripe"></div>
                            <div class="os-card-head">
                                <h3 class="os-card-title">
                                    <i class="fa fa-map-marker"></i>
                                    Thông tin nhận hàng &amp; vận chuyển
                                </h3>
                            </div>
                            <div class="os-card-body">
                                <div class="os-info-row">
                                    <span class="os-info-label">Người nhận</span>
                                    <span class="os-info-val"><?php echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?></span>
                                </div>
                                <div class="os-info-row">
                                    <span class="os-info-label">Số điện thoại</span>
                                    <span class="os-info-val"><?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?></span>
                                </div>
                                <div class="os-info-row">
                                    <span class="os-info-label">Địa chỉ giao hàng</span>
                                    <span class="os-info-val"><?php echo htmlspecialchars($address, ENT_QUOTES, 'UTF-8'); ?></span>
                                </div>
                                <div class="os-info-row">
                                    <span class="os-info-label">Đơn vị vận chuyển</span>
                                    <span class="os-info-val">
                                        <span class="os-carrier-badge" style="background: <?php echo htmlspecialchars($shipColor, ENT_QUOTES, 'UTF-8'); ?>;">
                                            <?php echo htmlspecialchars($shipShort, ENT_QUOTES, 'UTF-8'); ?>
                                        </span>
                                        <?php echo htmlspecialchars($shipName, ENT_QUOTES, 'UTF-8'); ?>
                                        <?php if ($shipService !== '') { ?>
                                            &ndash; <?php echo htmlspecialchars($shipService, ENT_QUOTES, 'UTF-8'); ?>
                                        <?php } ?>
                                    </span>
                                </div>
                                <div class="os-info-row">
                                    <span class="os-info-label">Thời gian dự kiến</span>
                                    <span class="os-info-val os-eta-highlight">
                                        <i class="fa fa-calendar-check-o"></i>
                                        <?php echo htmlspecialchars($etaText, ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </div>
                                <div class="os-info-row">
                                    <span class="os-info-label">Phương thức thanh toán</span>
                                    <span class="os-info-val">
                                        <i class="fa <?php echo $payCode === 'bank_transfer' ? 'fa-university' : 'fa-money'; ?>" style="color: #77b748; margin-right: 4px;"></i>
                                        <?php echo htmlspecialchars($payName, ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cột phải -->
                    <div class="col-xs-12 col-md-5">
                        <div class="os-card">
                            <div class="os-card-head">
                                <h3 class="os-card-title">
                                    <i class="fa fa-shopping-bag"></i>
                                    Chi tiết đơn hàng (<?php echo $totalQty; ?>)
                                </h3>
                            </div>
                            <div class="os-card-body">
                                <div class="os-shop-tag">
                                    <span class="os-mall-badge">Chính hãng</span>
                                    <span>ShampooStore Official</span>
                                </div>

                                <div class="os-order-list">
                                    <?php foreach ($items as $item) :
                                        $itTitle = htmlspecialchars($item['title'] ?? '', ENT_QUOTES, 'UTF-8');
                                        $itImg   = htmlspecialchars($item['img'] ?? '', ENT_QUOTES, 'UTF-8');
                                        $itPrice = (int)($item['price'] ?? 0);
                                        $itSl    = (int)($item['sl'] ?? 1);
                                        $itSub   = $itPrice * $itSl;
                                    ?>
                                        <div class="os-item">
                                            <div class="os-thumb">
                                                <img src="public/images/<?php echo $itImg; ?>" alt="<?php echo $itTitle; ?>">
                                                <span class="os-qty-badge"><?php echo $itSl; ?></span>
                                            </div>
                                            <div class="os-item-info">
                                                <div class="os-item-name"><?php echo $itTitle; ?></div>
                                                <div class="os-item-unit"><?php echo number_format($itPrice, 0, ',', '.'); ?>đ &times; <?php echo $itSl; ?></div>
                                            </div>
                                            <div class="os-item-sub"><?php echo number_format($itSub, 0, ',', '.'); ?>đ</div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="os-divider"></div>

                                <div class="os-calc-row">
                                    <span>Tổng tiền hàng (<?php echo $totalQty; ?> sản phẩm)</span>
                                    <strong><?php echo number_format($subtotal, 0, ',', '.'); ?>đ</strong>
                                </div>
                                <div class="os-calc-row">
                                    <span>Phí vận chuyển (<?php echo htmlspecialchars($shipShort, ENT_QUOTES, 'UTF-8'); ?>)</span>
                                    <strong><?php echo number_format($shippingFee, 0, ',', '.'); ?>đ</strong>
                                </div>
                                <?php if ($shippingDiscount > 0) { ?>
                                    <div class="os-calc-row discount">
                                        <span>Giảm giá phí vận chuyển</span>
                                        <strong>-<?php echo number_format($shippingDiscount, 0, ',', '.'); ?>đ</strong>
                                    </div>
                                <?php } ?>
                                <?php if ($orderDiscount > 0) { ?>
                                    <div class="os-calc-row discount">
                                        <span>Giảm giá voucher (<?php echo htmlspecialchars($voucherCode, ENT_QUOTES, 'UTF-8'); ?>)</span>
                                        <strong>-<?php echo number_format($orderDiscount, 0, ',', '.'); ?>đ</strong>
                                    </div>
                                <?php } ?>

                                <div class="os-divider"></div>

                                <div class="os-total-row">
                                    <span>Tổng thanh toán</span>
                                    <strong><?php echo number_format($grandTotal, 0, ',', '.'); ?>đ</strong>
                                </div>

                                <div class="os-actions">
                                    <a href="index.php" class="os-btn-primary">
                                        <i class="fa fa-shopping-bag"></i>
                                        Tiếp tục mua sắm
                                    </a>
                                    <button type="button" class="os-btn-secondary" onclick="window.print();">
                                        <i class="fa fa-print"></i>
                                        In hóa đơn
                                    </button>
                                </div>

                                <?php if ($remainingCartCount > 0) { ?>
                                    <div class="os-remaining-note">
                                        Bạn vẫn còn <strong><?php echo $remainingCartCount; ?> sản phẩm</strong> khác trong giỏ hàng.
                                        <a href="?controller=Home&action=cartDetail">Xem giỏ hàng</a>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php require_once 'view/partials/footer.php'; ?>
</div>

<script>
(function () {
    document.querySelectorAll('.js-copy').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var text = this.dataset.copy || '';
            var el = this;
            function done() {
                el.textContent = 'Đã chép';
                setTimeout(function () { el.textContent = 'Sao chép'; }, 1500);
            }
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(done).catch(fallbackCopy);
            } else {
                fallbackCopy();
            }
            function fallbackCopy() {
                var ta = document.createElement('textarea');
                ta.value = text;
                document.body.appendChild(ta);
                ta.select();
                try { document.execCommand('copy'); } catch (err) {}
                document.body.removeChild(ta);
                done();
            }
        });
    });
})();
</script>
