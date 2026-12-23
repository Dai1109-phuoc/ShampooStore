<?php
$itemsToPay = $checkoutItems ?? ($_SESSION['cart'] ?? []);
$shippingOptions = $shippingOptions ?? [];
$vouchers = $vouchers ?? [];
$paymentMethods = $paymentMethods ?? [];
$bankInfo = $bankInfo ?? [
    'bank_name'    => 'Vietcombank (Demo)',
    'account_no'   => '0123456789',
    'account_name' => 'SHAMPOOSTORE DEMO',
    'branch'       => 'Chi nhánh TP. Hồ Chí Minh',
];
$todayIso = $todayIso ?? (new DateTimeImmutable('today', new DateTimeZone('Asia/Ho_Chi_Minh')))->format('Y-m-d');

$tongTienHang = 0;
$tongSL = 0;
foreach ($itemsToPay as $value) {
    $slItem = (int)($value['sl'] ?? 1);
    $priceItem = (int)($value['price'] ?? 0);
    $tongTienHang += $priceItem * $slItem;
    $tongSL += $slItem;
}

$defaultCarrier = $shippingOptions['ghn'] ?? reset($shippingOptions);
$defaultFee = $defaultCarrier ? (int)$defaultCarrier['fee'] : 0;
$defaultTotal = $tongTienHang + $defaultFee;
?>
<style>
.ck-wrapper,
.ck-main,
.ck-section {
    overflow-x: clip;
    overflow-y: visible;
}
.ck-section {
    --ck-green: #77b748;
    --ck-green-dark: #5c9634;
    --ck-green-soft: #f1f8eb;
    background: #f5f5f5;
    padding: 0 0 56px;
}
.ck-section h2,
.ck-section h3,
.ck-section h4,
.ck-section label,
.ck-section input,
.ck-section button {
    text-transform: none;
}
.ck-subbar {
    background: #fff;
    border-bottom: 1px solid rgba(0, 0, 0, 0.08);
    padding: 14px 0;
    margin-bottom: 18px;
}
.ck-subbar-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
.ck-subbar-title {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 0;
    font-size: 20px;
    font-weight: 500;
    color: var(--ck-green);
}
.ck-subbar-brand {
    font-weight: 700;
    color: var(--ck-green);
    text-decoration: none;
}
.ck-subbar-brand:hover {
    color: var(--ck-green-dark);
    text-decoration: none;
}
.ck-subbar-divider {
    width: 1px;
    height: 22px;
    background: var(--ck-green);
    opacity: 0.45;
}
.ck-steps {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #888;
}
.ck-step {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #888;
    text-decoration: none;
}
.ck-step:hover {
    color: var(--ck-green);
    text-decoration: none;
}
.ck-step-num {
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
.ck-step.done {
    color: var(--ck-green);
}
.ck-step.done .ck-step-num {
    background: var(--ck-green-soft);
    color: var(--ck-green);
    border: 1px solid var(--ck-green);
}
.ck-step.active {
    color: #222;
    font-weight: 600;
}
.ck-step.active .ck-step-num {
    background: var(--ck-green);
    color: #fff;
}
.ck-step-sep {
    color: #ccc;
}
/* Card chung — overflow visible để dropdown tỉnh/thành không bị cắt */
.ck-card {
    position: relative;
    background: #fff;
    border-radius: 3px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06);
    margin-bottom: 14px;
    overflow: visible;
}
.ck-address-card {
    z-index: 20;
}
.ck-address-stripe {
    height: 3px;
    border-radius: 3px 3px 0 0;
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
.ck-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 15px 20px;
    border-bottom: 1px solid #f0f2f5;
    gap: 10px;
}
.ck-card-title {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: #222;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.ck-card-title i {
    color: var(--ck-green);
}
.ck-card-link {
    font-size: 13px;
    color: var(--ck-green);
    text-decoration: none;
}
.ck-card-link:hover {
    color: var(--ck-green-dark);
    text-decoration: underline;
}
.ck-card-hint {
    font-size: 12px;
    color: #777;
}
.ck-card-body {
    padding: 18px 20px;
}
.ck-section .form-group {
    margin-bottom: 16px;
}
.ck-section .form-group:last-child {
    margin-bottom: 0;
}
.ck-section label {
    font-size: 13px;
    font-weight: 600;
    color: #444;
    margin-bottom: 6px;
}
.ck-req {
    color: #d9534f;
    margin-left: 2px;
}
.ck-input {
    height: 40px;
    border: 1px solid #d5d8dc;
    border-radius: 3px;
    box-shadow: none;
    font-size: 14px;
    color: #333;
}
.ck-input:focus {
    border-color: var(--ck-green);
    box-shadow: 0 0 0 2px rgba(119, 183, 72, 0.14);
}
/* Dropdown chọn tỉnh / thành phố */
.province-picker {
    position: relative;
}
.province-trigger {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    height: 40px;
    padding: 8px 12px;
    background: #fff;
    border: 1px solid #d5d8dc;
    border-radius: 3px;
    color: #333;
    font-size: 14px;
    font-weight: 400;
    text-align: left;
    cursor: pointer;
}
.province-trigger:focus {
    outline: none;
    border-color: var(--ck-green);
    box-shadow: 0 0 0 2px rgba(119, 183, 72, 0.14);
}
.province-placeholder {
    color: #999;
}
.province-panel {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    z-index: 1000;
    margin-top: 4px;
    background: #fff;
    border: 1px solid #ccc;
    border-radius: 3px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.14);
}
.province-picker.open .province-panel {
    display: block;
}
.province-search-wrap {
    padding: 8px;
    border-bottom: 1px solid #eee;
}
.province-search-wrap .form-control {
    height: 34px;
    box-shadow: none;
}
.province-search-wrap .form-control:focus {
    border-color: var(--ck-green);
    box-shadow: none;
}
.province-list {
    max-height: 220px;
    overflow-y: auto;
    padding: 4px 0;
}
.province-group-title {
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 700;
    color: var(--ck-green-dark);
    background: #f5f8f2;
    text-transform: uppercase;
}
.province-item {
    display: block;
    width: 100%;
    padding: 8px 12px;
    border: 0;
    background: transparent;
    color: #333;
    font-size: 14px;
    font-weight: 400;
    text-align: left;
    cursor: pointer;
}
.province-item:hover {
    background: #eef6e7;
    color: #4e7e2b;
}
.province-item.active {
    background: var(--ck-green);
    color: #fff;
    font-weight: 600;
}
.province-empty {
    padding: 12px;
    color: #888;
    font-size: 13px;
    text-align: center;
}
.province-error {
    display: none;
    margin-top: 5px;
    color: #a94442;
    font-size: 13px;
}
/* Thẻ chọn đơn vị vận chuyển & phương thức thanh toán */
.ck-option-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.ck-option-card {
    display: flex !important;
    align-items: center;
    gap: 12px;
    margin: 0 !important;
    padding: 13px 15px;
    border: 1.5px solid #e2e6ea;
    border-radius: 3px;
    background: #fff;
    cursor: pointer;
    font-weight: 400 !important;
    transition: border-color 0.15s ease, background 0.15s ease;
}
.ck-option-card:hover {
    border-color: #b7d99b;
}
.ck-option-card.active {
    border-color: var(--ck-green);
    background: var(--ck-green-soft);
}
.ck-option-radio {
    margin: 0 !important;
    width: 16px;
    height: 16px;
    accent-color: var(--ck-green);
    flex-shrink: 0;
    cursor: pointer;
}
.ck-carrier-badge {
    min-width: 48px;
    height: 30px;
    padding: 0 7px;
    border-radius: 3px;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    letter-spacing: 0.3px;
}
.ck-option-content {
    flex: 1;
    min-width: 0;
}
.ck-option-title {
    font-size: 14px;
    font-weight: 600;
    color: #222;
    line-height: 1.35;
}
.ck-option-sub {
    font-size: 12px;
    color: #666;
    margin-top: 2px;
    line-height: 1.4;
}
.ck-eta-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-top: 4px;
    font-size: 12px;
    color: #0b7a6c;
    font-weight: 500;
}
.ck-option-fee {
    font-size: 14px;
    font-weight: 600;
    color: #222;
    white-space: nowrap;
}
.ck-pay-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #f4f6f8;
    color: var(--ck-green);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
    border: 1px solid #e2e6ea;
}
.ck-option-card.active .ck-pay-icon {
    background: #fff;
    border-color: #cde6b8;
}
/* Hộp thông tin chuyển khoản */
.ck-bank-box {
    display: none;
    margin-top: 12px;
    padding: 15px 16px;
    border: 1px dashed var(--ck-green);
    border-radius: 3px;
    background: #fbfff7;
}
.ck-bank-box.open {
    display: block;
}
.ck-bank-title {
    font-size: 13px;
    font-weight: 700;
    color: var(--ck-green-dark);
    margin: 0 0 10px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.ck-bank-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 6px 0;
    border-bottom: 1px solid #edf2e8;
    font-size: 13px;
}
.ck-bank-row:last-of-type {
    border-bottom: 0;
}
.ck-bank-label {
    color: #666;
}
.ck-bank-val {
    color: #222;
    font-weight: 600;
    text-align: right;
}
.ck-copy-btn {
    border: 1px solid var(--ck-green);
    background: #fff;
    color: var(--ck-green-dark);
    font-size: 12px;
    font-weight: 600;
    padding: 2px 9px;
    border-radius: 3px;
    margin-left: 8px;
    cursor: pointer;
}
.ck-copy-btn:hover {
    background: var(--ck-green);
    color: #fff;
}
.ck-bank-note {
    margin: 10px 0 0;
    font-size: 12px;
    color: #666;
    line-height: 1.5;
}
/* Mã giảm giá (Voucher) */
.ck-voucher-bar {
    display: flex;
    gap: 8px;
    margin-bottom: 8px;
}
.ck-voucher-bar .form-control {
    flex: 1;
    height: 38px;
    border: 1px solid #d5d8dc;
    border-radius: 3px;
    box-shadow: none;
    text-transform: uppercase;
    font-size: 13px;
    font-weight: 600;
}
.ck-voucher-bar .form-control:focus {
    border-color: var(--ck-green);
    box-shadow: none;
}
.ck-voucher-apply {
    height: 38px;
    padding: 0 18px;
    border: 0;
    border-radius: 3px;
    background: var(--ck-green);
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
}
.ck-voucher-apply:hover {
    background: var(--ck-green-dark);
}
.ck-voucher-msg {
    font-size: 12px;
    margin-bottom: 8px;
    min-height: 16px;
    display: none;
}
.ck-voucher-msg.ok {
    display: block;
    color: var(--ck-green-dark);
}
.ck-voucher-msg.err {
    display: block;
    color: #c0392b;
}
.ck-voucher-applied {
    display: none;
    align-items: center;
    justify-content: space-between;
    padding: 7px 11px;
    margin-bottom: 10px;
    background: var(--ck-green-soft);
    border: 1px solid #cde6b8;
    border-radius: 3px;
    font-size: 12px;
    color: var(--ck-green-dark);
}
.ck-voucher-applied.show {
    display: flex;
}
.ck-voucher-remove {
    border: 0;
    background: transparent;
    color: #c0392b;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    padding: 0;
}
.ck-voucher-chips {
    display: flex;
    flex-direction: column;
    gap: 7px;
}
.ck-vchip {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    width: 100%;
    padding: 8px 10px;
    border: 1px dashed #cdd5c7;
    border-radius: 3px;
    background: #fafafa;
    text-align: left;
    cursor: pointer;
    transition: border-color 0.15s ease, background 0.15s ease;
}
.ck-vchip:hover {
    border-color: var(--ck-green);
    background: #f5fbf0;
}
.ck-vchip.selected {
    border-style: solid;
    border-color: var(--ck-green);
    background: var(--ck-green-soft);
}
.ck-vchip.locked {
    opacity: 0.72;
}
.ck-vchip-code {
    font-size: 12px;
    font-weight: 700;
    color: var(--ck-green-dark);
}
.ck-vchip-desc {
    font-size: 11px;
    color: #666;
    margin-top: 2px;
}
.ck-vchip-action {
    font-size: 11px;
    font-weight: 600;
    color: var(--ck-green);
    white-space: nowrap;
}
/* Cột phải — Tóm tắt đơn hàng */
.ck-summary-sticky {
    position: sticky;
    top: 18px;
}
.ck-shop-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    color: #333;
    margin-bottom: 12px;
}
.ck-mall-badge {
    display: inline-block;
    background: var(--ck-green);
    color: #fff;
    font-size: 10px;
    font-weight: 600;
    padding: 2px 6px;
    border-radius: 2px;
}
.ck-order-list {
    max-height: 240px;
    overflow-y: auto;
    padding-right: 4px;
    margin-bottom: 12px;
}
.ck-order-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid #f0f2f5;
}
.ck-order-item:first-child {
    padding-top: 0;
}
.ck-order-item:last-child {
    border-bottom: 0;
    padding-bottom: 0;
}
.ck-item-thumb {
    position: relative;
    width: 58px;
    height: 58px;
    flex-shrink: 0;
    border: 1px solid #ececec;
    border-radius: 3px;
    background: #fff;
}
.ck-item-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    border-radius: 2px;
}
.ck-item-qty-badge {
    position: absolute;
    top: -6px;
    right: -6px;
    min-width: 20px;
    height: 20px;
    padding: 0 5px;
    border-radius: 10px;
    background: var(--ck-green);
    color: #fff;
    font-size: 11px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
}
.ck-item-info {
    flex: 1;
    min-width: 0;
}
.ck-item-name {
    font-size: 13px;
    font-weight: 500;
    color: #222;
    line-height: 1.35;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin-bottom: 4px;
}
.ck-item-unit {
    font-size: 12px;
    color: #888;
}
.ck-item-subtotal {
    font-size: 13px;
    font-weight: 600;
    color: #333;
    white-space: nowrap;
}
.ck-calc-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13px;
    color: #555;
    margin-bottom: 9px;
    gap: 10px;
}
.ck-calc-row.discount-row {
    display: none;
    color: var(--ck-green-dark);
}
.ck-calc-row.discount-row.show {
    display: flex;
}
.ck-eta-summary {
    background: #f5fbf8;
    border: 1px solid #d5eee6;
    border-radius: 3px;
    padding: 8px 11px;
    margin-bottom: 12px;
    font-size: 12px;
    color: #0b7a6c;
    display: flex;
    align-items: center;
    gap: 7px;
}
.ck-divider {
    border-top: 1px dashed #ddd;
    margin: 13px 0;
}
.ck-total-row {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    margin-bottom: 15px;
}
.ck-total-row span {
    font-size: 15px;
    font-weight: 600;
    color: #222;
}
.ck-total-row strong {
    font-size: 23px;
    font-weight: 600;
    color: var(--ck-green);
}
.ck-btn-submit {
    display: block;
    width: 100%;
    height: 44px;
    line-height: 44px;
    padding: 0;
    border: 0;
    border-radius: 3px;
    background: var(--ck-green);
    color: #fff;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s ease;
}
.ck-btn-submit:hover {
    background: var(--ck-green-dark);
}
.ck-back-link {
    display: block;
    text-align: center;
    margin-top: 12px;
    font-size: 13px;
    color: #666;
    text-decoration: none;
}
.ck-back-link:hover {
    color: var(--ck-green);
    text-decoration: none;
}
.ck-trust-list {
    list-style: none;
    padding: 14px 0 0;
    margin: 14px 0 0;
    border-top: 1px solid #f0f2f5;
    font-size: 12px;
    color: #666;
}
.ck-trust-list li {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 7px;
}
.ck-trust-list li:last-child {
    margin-bottom: 0;
}
.ck-trust-list li i {
    color: var(--ck-green);
    width: 16px;
    text-align: center;
}
@media (max-width: 767px) {
    .ck-steps {
        font-size: 12px;
    }
    .ck-card-body {
        padding: 15px 14px;
    }
    .ck-card-head {
        padding: 13px 14px;
    }
    .ck-option-card {
        padding: 11px 12px;
    }
}
</style>

<div id="tg-wrapper" class="tg-wrapper tg-haslayout ck-wrapper">
    <?php require_once 'view/partials/header.php'; ?>

    <main id="tg-main" class="tg-main tg-haslayout ck-main">
        <section class="ck-section tg-haslayout">
            <div class="ck-subbar">
                <div class="container">
                    <div class="ck-subbar-inner">
                        <h2 class="ck-subbar-title">
                            <a href="index.php" class="ck-subbar-brand">ShampooStore</a>
                            <span class="ck-subbar-divider"></span>
                            <span>Thanh toán</span>
                        </h2>
                        <div class="ck-steps">
                            <a href="?controller=Home&action=cartDetail" class="ck-step done">
                                <span class="ck-step-num"><i class="fa fa-check"></i></span>
                                <span>Giỏ hàng</span>
                            </a>
                            <span class="ck-step-sep">/</span>
                            <span class="ck-step active">
                                <span class="ck-step-num">2</span>
                                <span>Thanh toán</span>
                            </span>
                            <span class="ck-step-sep">/</span>
                            <span class="ck-step">
                                <span class="ck-step-num">3</span>
                                <span>Hoàn tất</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container">
                <?php if (isset($_SESSION['FLASH']['error'])) { ?>
                    <div class="alert alert-danger"><?php display_flash_message('error'); ?></div>
                <?php } ?>

                <form id="checkout-form" action="?controller=Home&action=thanhToan" method="post">
                    <input type="hidden" name="voucher_code" id="voucher_code" value="">

                    <div class="row">
                        <!-- Cột trái -->
                        <div class="col-xs-12 col-md-7">
                            <!-- 1. Thông tin người nhận -->
                            <div class="ck-card ck-address-card">
                                <div class="ck-address-stripe"></div>
                                <div class="ck-card-head">
                                    <h3 class="ck-card-title">
                                        <i class="fa fa-map-marker"></i>
                                        Địa chỉ nhận hàng
                                    </h3>
                                </div>
                                <div class="ck-card-body">
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-6">
                                            <div class="form-group">
                                                <label for="fullName">Họ và tên <span class="ck-req">*</span></label>
                                                <input type="text" name="fullName" id="fullName" class="form-control ck-input" maxlength="50" autocomplete="off" placeholder="Ví dụ: Nguyễn Văn An" pattern="[^0-9]+" title="Họ và tên không được chứa số" required>
                                            </div>
                                        </div>
                                        <div class="col-xs-12 col-sm-6">
                                            <div class="form-group">
                                                <label for="phone">Số điện thoại <span class="ck-req">*</span></label>
                                                <input type="tel" name="phone" id="phone" class="form-control ck-input" inputmode="numeric" autocomplete="off" pattern="0[0-9]{9,10}" maxlength="11" placeholder="Ví dụ: 0901234567" title="Chỉ nhập 10-11 chữ số, bắt đầu bằng số 0" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="address_detail">Địa chỉ nhà và phường/xã <span class="ck-req">*</span></label>
                                        <input type="text" name="address_detail" id="address_detail" class="form-control ck-input" maxlength="70" placeholder="Ví dụ: 123 Nguyễn Huệ, Phường Bến Nghé" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="province-trigger">Tỉnh / Thành phố <span class="ck-req">*</span></label>
                                        <div class="province-picker" id="province-picker">
                                            <input type="hidden" name="province" id="province" value="">
                                            <button type="button" id="province-trigger" class="province-trigger">
                                                <span id="province-label" class="province-placeholder">-- Chọn tỉnh / thành phố --</span>
                                                <span>&#9662;</span>
                                            </button>
                                            <div class="province-panel" id="province-panel">
                                                <div class="province-search-wrap">
                                                    <input type="text" id="province-search" class="form-control input-sm" placeholder="Tìm nhanh tỉnh / thành phố..." autocomplete="off">
                                                </div>
                                                <div class="province-list" id="province-list"></div>
                                            </div>
                                        </div>
                                        <div class="province-error" id="province-error">Vui lòng chọn tỉnh / thành phố.</div>
                                    </div>
                                </div>
                            </div>

                            <!-- 2. Đơn vị vận chuyển & thời gian giao dự kiến -->
                            <div class="ck-card">
                                <div class="ck-card-head">
                                    <h3 class="ck-card-title">
                                        <i class="fa fa-truck"></i>
                                        Đơn vị vận chuyển
                                    </h3>
                                    <span class="ck-card-hint" id="shipping-zone-label">Ước tính giao ngoại tỉnh</span>
                                </div>
                                <div class="ck-card-body">
                                    <div class="ck-option-list" id="shipping-options">
                                        <?php $firstShip = true; foreach ($shippingOptions as $carrier) :
                                            $cCode = htmlspecialchars($carrier['code'], ENT_QUOTES, 'UTF-8');
                                            $cShort = htmlspecialchars($carrier['short'], ENT_QUOTES, 'UTF-8');
                                            $cName = htmlspecialchars($carrier['name'], ENT_QUOTES, 'UTF-8');
                                            $cService = htmlspecialchars($carrier['service'], ENT_QUOTES, 'UTF-8');
                                            $cColor = htmlspecialchars($carrier['color'], ENT_QUOTES, 'UTF-8');
                                            $cFee = (int)$carrier['fee'];
                                        ?>
                                            <label class="ck-option-card js-shipping-card<?php echo $firstShip ? ' active' : ''; ?>"
                                                   data-code="<?php echo $cCode; ?>"
                                                   data-fee="<?php echo $cFee; ?>"
                                                   data-name="<?php echo $cName; ?>"
                                                   data-min-local="<?php echo (int)$carrier['min_local']; ?>"
                                                   data-max-local="<?php echo (int)$carrier['max_local']; ?>"
                                                   data-min-other="<?php echo (int)$carrier['min_other']; ?>"
                                                   data-max-other="<?php echo (int)$carrier['max_other']; ?>">
                                                <input type="radio"
                                                       name="shipping_code"
                                                       value="<?php echo $cCode; ?>"
                                                       class="ck-option-radio js-shipping-radio"
                                                       <?php echo $firstShip ? 'checked' : ''; ?>>
                                                <span class="ck-carrier-badge" style="background: <?php echo $cColor; ?>;"><?php echo $cShort; ?></span>
                                                <div class="ck-option-content">
                                                    <div class="ck-option-title"><?php echo $cName; ?> &ndash; <?php echo $cService; ?></div>
                                                    <div class="ck-eta-pill">
                                                        <i class="fa fa-calendar-check-o"></i>
                                                        <span>Dự kiến nhận hàng: <strong class="js-carrier-eta">...</strong></span>
                                                    </div>
                                                </div>
                                                <div class="ck-option-fee"><?php echo number_format($cFee, 0, ',', '.'); ?>đ</div>
                                            </label>
                                        <?php $firstShip = false; endforeach; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- 3. Phương thức thanh toán -->
                            <div class="ck-card">
                                <div class="ck-card-head">
                                    <h3 class="ck-card-title">
                                        <i class="fa fa-credit-card"></i>
                                        Phương thức thanh toán
                                    </h3>
                                </div>
                                <div class="ck-card-body">
                                    <div class="ck-option-list">
                                        <?php $firstPay = true; foreach ($paymentMethods as $pm) :
                                            $pmCode = htmlspecialchars($pm['code'], ENT_QUOTES, 'UTF-8');
                                            $pmName = htmlspecialchars($pm['name'], ENT_QUOTES, 'UTF-8');
                                            $pmDesc = htmlspecialchars($pm['desc'], ENT_QUOTES, 'UTF-8');
                                            $pmIcon = $pm['code'] === 'bank_transfer' ? 'fa-university' : 'fa-money';
                                        ?>
                                            <label class="ck-option-card js-pay-card<?php echo $firstPay ? ' active' : ''; ?>">
                                                <input type="radio"
                                                       name="payment_method"
                                                       value="<?php echo $pmCode; ?>"
                                                       class="ck-option-radio js-pay-radio"
                                                       <?php echo $firstPay ? 'checked' : ''; ?>>
                                                <span class="ck-pay-icon"><i class="fa <?php echo $pmIcon; ?>"></i></span>
                                                <div class="ck-option-content">
                                                    <div class="ck-option-title"><?php echo $pmName; ?></div>
                                                    <div class="ck-option-sub"><?php echo $pmDesc; ?></div>
                                                </div>
                                            </label>
                                        <?php $firstPay = false; endforeach; ?>
                                    </div>

                                    <!-- Chi tiết chuyển khoản khi chọn bank_transfer -->
                                    <div class="ck-bank-box" id="bank-info-box">
                                        <div class="ck-bank-title">
                                            <i class="fa fa-info-circle"></i>
                                            Thông tin chuyển khoản ngân hàng
                                        </div>
                                        <div class="ck-bank-row">
                                            <span class="ck-bank-label">Ngân hàng</span>
                                            <span class="ck-bank-val"><?php echo htmlspecialchars($bankInfo['bank_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        </div>
                                        <div class="ck-bank-row">
                                            <span class="ck-bank-label">Số tài khoản</span>
                                            <span class="ck-bank-val">
                                                <span id="bank-acc-no"><?php echo htmlspecialchars($bankInfo['account_no'], ENT_QUOTES, 'UTF-8'); ?></span>
                                                <button type="button" class="ck-copy-btn" id="btn-copy-bank">Sao chép</button>
                                            </span>
                                        </div>
                                        <div class="ck-bank-row">
                                            <span class="ck-bank-label">Chủ tài khoản</span>
                                            <span class="ck-bank-val"><?php echo htmlspecialchars($bankInfo['account_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        </div>
                                        <div class="ck-bank-row">
                                            <span class="ck-bank-label">Chi nhánh</span>
                                            <span class="ck-bank-val"><?php echo htmlspecialchars($bankInfo['branch'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        </div>
                                        <div class="ck-bank-row">
                                            <span class="ck-bank-label">Số tiền cần chuyển</span>
                                            <span class="ck-bank-val" id="bank-amount" style="color: #5c9634; font-size: 15px;">
                                                <?php echo number_format($defaultTotal, 0, ',', '.'); ?>đ
                                            </span>
                                        </div>
                                        <p class="ck-bank-note">
                                            Sau khi bấm <strong>Đặt hàng</strong>, hệ thống sẽ cấp mã hóa đơn để bạn ghi nội dung chuyển khoản theo mẫu <strong>SHAMPOO + mã hóa đơn</strong>.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Cột phải: Mã giảm giá & Tóm tắt đơn hàng -->
                        <div class="col-xs-12 col-md-5">
                            <div class="ck-summary-sticky">
                                <!-- Mã giảm giá -->
                                <div class="ck-card">
                                    <div class="ck-card-head">
                                        <h3 class="ck-card-title">
                                            <i class="fa fa-ticket"></i>
                                            Mã giảm giá (Voucher)
                                        </h3>
                                    </div>
                                    <div class="ck-card-body">
                                        <div class="ck-voucher-bar">
                                            <input type="text" id="voucher-input" class="form-control" placeholder="Nhập mã (VD: FREESHIP)" autocomplete="off">
                                            <button type="button" class="ck-voucher-apply" id="btn-apply-voucher">Áp dụng</button>
                                        </div>
                                        <div class="ck-voucher-msg" id="voucher-msg"></div>

                                        <div class="ck-voucher-applied" id="voucher-applied-pill">
                                            <span id="voucher-applied-text"></span>
                                            <button type="button" class="ck-voucher-remove" id="btn-remove-voucher">Gỡ mã</button>
                                        </div>

                                        <div class="ck-voucher-chips" id="voucher-chips">
                                            <?php foreach ($vouchers as $v) :
                                                $vCode = htmlspecialchars($v['code'], ENT_QUOTES, 'UTF-8');
                                                $vTitle = htmlspecialchars($v['title'], ENT_QUOTES, 'UTF-8');
                                                $vDesc = htmlspecialchars($v['desc'], ENT_QUOTES, 'UTF-8');
                                                $eligible = $tongTienHang >= (int)$v['min_order'];
                                            ?>
                                                <button type="button"
                                                        class="ck-vchip js-voucher-chip<?php echo $eligible ? '' : ' locked'; ?>"
                                                        data-code="<?php echo $vCode; ?>">
                                                    <div>
                                                        <div class="ck-vchip-code"><?php echo $vCode; ?> &ndash; <?php echo $vTitle; ?></div>
                                                        <div class="ck-vchip-desc"><?php echo $vDesc; ?></div>
                                                    </div>
                                                    <span class="ck-vchip-action"><?php echo $eligible ? 'Dùng mã' : 'Chưa đủ'; ?></span>
                                                </button>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tóm tắt đơn hàng -->
                                <div class="ck-card">
                                    <div class="ck-card-head">
                                        <h3 class="ck-card-title">
                                            <i class="fa fa-shopping-bag"></i>
                                            Đơn hàng của bạn (<?php echo $tongSL; ?>)
                                        </h3>
                                        <a href="?controller=Home&action=cartDetail" class="ck-card-link">Sửa giỏ hàng</a>
                                    </div>
                                    <div class="ck-card-body">
                                        <div class="ck-shop-tag">
                                            <span class="ck-mall-badge">Chính hãng</span>
                                            <span>ShampooStore Official</span>
                                        </div>

                                        <div class="ck-order-list">
                                            <?php foreach ($itemsToPay as $value) :
                                                $spTitle     = htmlspecialchars($value['title'] ?? '', ENT_QUOTES, 'UTF-8');
                                                $spImg       = htmlspecialchars($value['img'] ?? '', ENT_QUOTES, 'UTF-8');
                                                $spPrice     = (int)($value['price'] ?? 0);
                                                $spSl        = (int)($value['sl'] ?? 1);
                                                $spLineTotal = $spPrice * $spSl;
                                            ?>
                                                <div class="ck-order-item">
                                                    <div class="ck-item-thumb">
                                                        <img src="public/images/<?php echo $spImg; ?>" alt="<?php echo $spTitle; ?>">
                                                        <span class="ck-item-qty-badge"><?php echo $spSl; ?></span>
                                                    </div>
                                                    <div class="ck-item-info">
                                                        <div class="ck-item-name"><?php echo $spTitle; ?></div>
                                                        <div class="ck-item-unit">
                                                            <?php echo number_format($spPrice, 0, ',', '.'); ?>đ &times; <?php echo $spSl; ?>
                                                        </div>
                                                    </div>
                                                    <div class="ck-item-subtotal">
                                                        <?php echo number_format($spLineTotal, 0, ',', '.'); ?>đ
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>

                                        <div class="ck-eta-summary">
                                            <i class="fa fa-truck"></i>
                                            <span>Dự kiến nhận hàng: <strong id="summary-eta">...</strong></span>
                                        </div>

                                        <div class="ck-calc-row">
                                            <span>Tổng tiền hàng (<?php echo $tongSL; ?> sản phẩm)</span>
                                            <strong><?php echo number_format($tongTienHang, 0, ',', '.'); ?>đ</strong>
                                        </div>
                                        <div class="ck-calc-row">
                                            <span>Phí vận chuyển (<span id="summary-carrier-name"><?php echo $defaultCarrier ? htmlspecialchars($defaultCarrier['short'], ENT_QUOTES, 'UTF-8') : ''; ?></span>)</span>
                                            <strong id="summary-ship-fee"><?php echo number_format($defaultFee, 0, ',', '.'); ?>đ</strong>
                                        </div>
                                        <div class="ck-calc-row discount-row" id="row-ship-discount">
                                            <span>Giảm giá phí vận chuyển</span>
                                            <strong id="summary-ship-discount">0đ</strong>
                                        </div>
                                        <div class="ck-calc-row discount-row" id="row-order-discount">
                                            <span>Giảm giá voucher (<span id="summary-voucher-code"></span>)</span>
                                            <strong id="summary-order-discount">0đ</strong>
                                        </div>

                                        <div class="ck-divider"></div>

                                        <div class="ck-total-row">
                                            <span>Tổng thanh toán</span>
                                            <strong id="summary-grand-total"><?php echo number_format($defaultTotal, 0, ',', '.'); ?>đ</strong>
                                        </div>

                                        <button type="submit" class="ck-btn-submit">Đặt hàng</button>
                                        <a href="?controller=Home&action=cartDetail" class="ck-back-link">
                                            <i class="fa fa-angle-left"></i> Quay lại giỏ hàng
                                        </a>

                                        <ul class="ck-trust-list">
                                            <li><i class="fa fa-shield"></i> Cam kết sản phẩm chính hãng 100%</li>
                                            <li><i class="fa fa-truck"></i> Giao hàng toàn quốc, kiểm tra trước khi nhận</li>
                                            <li><i class="fa fa-refresh"></i> Hỗ trợ đổi trả nếu sản phẩm lỗi</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <?php require_once 'view/partials/footer.php'; ?>
</div>

<script>
(function () {
    var SUBTOTAL = <?php echo (int)$tongTienHang; ?>;
    var VOUCHERS = <?php echo json_encode($vouchers, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    var TODAY_ISO = <?php echo json_encode($todayIso); ?>;
    var dateParts = TODAY_ISO.split('-');
    var serverToday = new Date(Number(dateParts[0]), Number(dateParts[1]) - 1, Number(dateParts[2]));
    var vnd = new Intl.NumberFormat('vi-VN');

    function formatMoney(num) {
        return vnd.format(Math.max(0, Math.round(num))) + 'đ';
    }

    function addDays(base, days) {
        return new Date(base.getFullYear(), base.getMonth(), base.getDate() + days);
    }

    function pad2(n) {
        return n < 10 ? '0' + n : String(n);
    }

    function formatEta(minDays, maxDays) {
        var start = addDays(serverToday, minDays);
        var end = addDays(serverToday, maxDays);
        var startStr = pad2(start.getDate()) + '/' + pad2(start.getMonth() + 1);
        if (start.getFullYear() !== end.getFullYear()) {
            startStr += '/' + start.getFullYear();
        }
        var endStr = pad2(end.getDate()) + '/' + pad2(end.getMonth() + 1) + '/' + end.getFullYear();
        return startStr + ' - ' + endStr;
    }

    // 1. Chặn nhập / dán số ở Họ tên và chữ ở Số điện thoại (giữ nguyên con trỏ và Backspace)
    var nameInput = document.getElementById('fullName');
    var addressInput = document.getElementById('address_detail');
    var phoneInput = document.getElementById('phone');

    function sanitizeKeepCursor(input, removeRegex, maxLen) {
        var raw = input.value;
        var cleaned = raw.replace(removeRegex, '');
        if (typeof maxLen === 'number') {
            cleaned = cleaned.slice(0, maxLen);
        }
        if (raw !== cleaned) {
            var pos = typeof input.selectionStart === 'number' ? input.selectionStart : cleaned.length;
            var matches = raw.slice(0, pos).match(removeRegex);
            var offset = matches ? matches.join('').length : 0;
            input.value = cleaned;
            if (typeof input.setSelectionRange === 'function') {
                var newPos = Math.max(0, Math.min(cleaned.length, pos - offset));
                input.setSelectionRange(newPos, newPos);
            }
        }
    }

    function bindPasteFilter(input, removeRegex, maxLen) {
        input.addEventListener('paste', function (e) {
            var cd = e.clipboardData || window.clipboardData;
            if (!cd) return;
            var pasted = cd.getData('text');
            var clean = pasted.replace(removeRegex, '');
            if (clean !== pasted) {
                e.preventDefault();
                var start = this.selectionStart;
                var end = this.selectionEnd;
                var next = (this.value.slice(0, start) + clean + this.value.slice(end)).slice(0, maxLen);
                this.value = next;
                var newPos = Math.min(next.length, start + clean.length);
                this.setSelectionRange(newPos, newPos);
            }
        });
    }

    function cleanName() { sanitizeKeepCursor(nameInput, /[0-9]/g, 50); }
    function cleanPhone() { sanitizeKeepCursor(phoneInput, /\D/g, 11); }

    nameInput.addEventListener('input', function (e) {
        if (e.isComposing) return;
        cleanName();
    });
    nameInput.addEventListener('compositionend', cleanName);
    bindPasteFilter(nameInput, /[0-9]/g, 50);

    phoneInput.addEventListener('input', cleanPhone);
    bindPasteFilter(phoneInput, /\D/g, 11);

    // 2. Danh sách 34 tỉnh/thành phố Việt Nam
    var groups = [
        {
            label: 'Thành phố trực thuộc Trung ương',
            items: [
                'Thành phố Hà Nội',
                'Thành phố Hồ Chí Minh',
                'Thành phố Hải Phòng',
                'Thành phố Đà Nẵng',
                'Thành phố Cần Thơ',
                'Thành phố Huế'
            ]
        },
        {
            label: 'Tỉnh',
            items: [
                'Tỉnh An Giang',
                'Tỉnh Bắc Ninh',
                'Tỉnh Cà Mau',
                'Tỉnh Cao Bằng',
                'Tỉnh Đắk Lắk',
                'Tỉnh Điện Biên',
                'Tỉnh Đồng Nai',
                'Tỉnh Đồng Tháp',
                'Tỉnh Gia Lai',
                'Tỉnh Hà Tĩnh',
                'Tỉnh Hưng Yên',
                'Tỉnh Khánh Hòa',
                'Tỉnh Lai Châu',
                'Tỉnh Lạng Sơn',
                'Tỉnh Lào Cai',
                'Tỉnh Lâm Đồng',
                'Tỉnh Nghệ An',
                'Tỉnh Ninh Bình',
                'Tỉnh Phú Thọ',
                'Tỉnh Quảng Ngãi',
                'Tỉnh Quảng Ninh',
                'Tỉnh Quảng Trị',
                'Tỉnh Sơn La',
                'Tỉnh Tây Ninh',
                'Tỉnh Thái Nguyên',
                'Tỉnh Thanh Hóa',
                'Tỉnh Tuyên Quang',
                'Tỉnh Vĩnh Long'
            ]
        }
    ];

    var picker = document.getElementById('province-picker');
    var trigger = document.getElementById('province-trigger');
    var labelEl = document.getElementById('province-label');
    var hiddenInput = document.getElementById('province');
    var searchInput = document.getElementById('province-search');
    var listEl = document.getElementById('province-list');
    var errorEl = document.getElementById('province-error');
    var form = document.getElementById('checkout-form');

    function boDau(str) {
        return str.toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd');
    }

    function renderList(keyword) {
        var key = boDau((keyword || '').trim());
        listEl.innerHTML = '';
        var found = 0;

        groups.forEach(function (group) {
            var matched = group.items.filter(function (name) {
                return key === '' || boDau(name).indexOf(key) !== -1;
            });
            if (matched.length === 0) return;

            var title = document.createElement('div');
            title.className = 'province-group-title';
            title.textContent = group.label;
            listEl.appendChild(title);

            matched.forEach(function (name) {
                var item = document.createElement('button');
                item.type = 'button';
                item.className = 'province-item' + (hiddenInput.value === name ? ' active' : '');
                item.textContent = name;
                item.addEventListener('click', function () {
                    hiddenInput.value = name;
                    labelEl.textContent = name;
                    labelEl.classList.remove('province-placeholder');
                    errorEl.style.display = 'none';
                    closePanel();
                    updateShippingEtas();
                    recalcTotals();
                });
                listEl.appendChild(item);
                found++;
            });
        });

        if (found === 0) {
            var empty = document.createElement('div');
            empty.className = 'province-empty';
            empty.textContent = 'Không tìm thấy tỉnh / thành phố phù hợp.';
            listEl.appendChild(empty);
        }
    }

    function openPanel() {
        picker.classList.add('open');
        searchInput.value = '';
        renderList('');
        setTimeout(function () { searchInput.focus(); }, 0);
    }

    function closePanel() {
        picker.classList.remove('open');
    }

    renderList('');

    trigger.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        if (picker.classList.contains('open')) {
            closePanel();
        } else {
            openPanel();
        }
    });

    searchInput.addEventListener('input', function () {
        renderList(this.value);
    });

    document.addEventListener('click', function (e) {
        if (!picker.contains(e.target)) {
            closePanel();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closePanel();
        }
    });

    // 3. Vận chuyển, Thời gian giao dự kiến, Mã giảm giá & Phương thức thanh toán
    var shippingCards = document.querySelectorAll('.js-shipping-card');
    var shippingRadios = document.querySelectorAll('.js-shipping-radio');
    var zoneLabel = document.getElementById('shipping-zone-label');
    var summaryEtaEl = document.getElementById('summary-eta');
    var summaryCarrierNameEl = document.getElementById('summary-carrier-name');
    var summaryShipFeeEl = document.getElementById('summary-ship-fee');
    var rowShipDiscount = document.getElementById('row-ship-discount');
    var summaryShipDiscountEl = document.getElementById('summary-ship-discount');
    var rowOrderDiscount = document.getElementById('row-order-discount');
    var summaryVoucherCodeEl = document.getElementById('summary-voucher-code');
    var summaryOrderDiscountEl = document.getElementById('summary-order-discount');
    var summaryGrandTotalEl = document.getElementById('summary-grand-total');
    var bankAmountEl = document.getElementById('bank-amount');

    var voucherHidden = document.getElementById('voucher_code');
    var voucherInput = document.getElementById('voucher-input');
    var voucherMsg = document.getElementById('voucher-msg');
    var voucherAppliedPill = document.getElementById('voucher-applied-pill');
    var voucherAppliedText = document.getElementById('voucher-applied-text');
    var voucherChips = document.querySelectorAll('.js-voucher-chip');

    var payCards = document.querySelectorAll('.js-pay-card');
    var payRadios = document.querySelectorAll('.js-pay-radio');
    var bankInfoBox = document.getElementById('bank-info-box');
    var copyBankBtn = document.getElementById('btn-copy-bank');
    var bankAccNoEl = document.getElementById('bank-acc-no');

    var appliedVoucherCode = '';

    function getSelectedCarrierCard() {
        var checked = document.querySelector('.js-shipping-radio:checked');
        return checked ? checked.closest('.js-shipping-card') : shippingCards[0];
    }

    function updateShippingEtas() {
        var province = hiddenInput.value;
        var isLocal = (province === 'Thành phố Hồ Chí Minh');
        zoneLabel.textContent = province === ''
            ? 'Ước tính giao ngoại tỉnh'
            : (isLocal ? 'Nội thành TP. Hồ Chí Minh' : 'Giao đến ' + province);

        shippingCards.forEach(function (card) {
            var minD = Number(isLocal ? card.dataset.minLocal : card.dataset.minOther);
            var maxD = Number(isLocal ? card.dataset.maxLocal : card.dataset.maxOther);
            var etaEl = card.querySelector('.js-carrier-eta');
            if (etaEl) {
                etaEl.textContent = formatEta(minD, maxD);
            }
        });
    }

    function showVoucherMsg(text, isError) {
        voucherMsg.textContent = text;
        voucherMsg.className = 'ck-voucher-msg ' + (isError ? 'err' : 'ok');
    }

    function hideVoucherMsg() {
        voucherMsg.textContent = '';
        voucherMsg.className = 'ck-voucher-msg';
    }

    function syncVoucherChips() {
        voucherChips.forEach(function (chip) {
            var code = chip.dataset.code;
            var isSelected = (code === appliedVoucherCode);
            chip.classList.toggle('selected', isSelected);
            var actionEl = chip.querySelector('.ck-vchip-action');
            if (actionEl) {
                var v = VOUCHERS[code];
                var eligible = v && SUBTOTAL >= Number(v.min_order);
                actionEl.textContent = isSelected ? 'Đang dùng' : (eligible ? 'Dùng mã' : 'Chưa đủ');
            }
        });
    }

    function applyVoucher(rawCode) {
        var code = (rawCode || '').trim().toUpperCase();
        if (code === '') {
            showVoucherMsg('Vui lòng nhập mã giảm giá.', true);
            return;
        }
        var v = VOUCHERS[code];
        if (!v) {
            showVoucherMsg('Mã "' + code + '" không tồn tại hoặc đã hết hạn.', true);
            return;
        }
        if (SUBTOTAL < Number(v.min_order)) {
            var need = Number(v.min_order) - SUBTOTAL;
            showVoucherMsg('Mã ' + code + ' áp dụng cho đơn từ ' + formatMoney(v.min_order) + ' (cần thêm ' + formatMoney(need) + ').', true);
            return;
        }

        appliedVoucherCode = code;
        voucherHidden.value = code;
        voucherInput.value = code;
        voucherAppliedText.textContent = 'Đang áp dụng: ' + code + ' (' + v.title + ')';
        voucherAppliedPill.classList.add('show');
        showVoucherMsg('Áp dụng mã ' + code + ' thành công.', false);
        syncVoucherChips();
        recalcTotals();
    }

    function removeVoucher() {
        appliedVoucherCode = '';
        voucherHidden.value = '';
        voucherInput.value = '';
        voucherAppliedPill.classList.remove('show');
        hideVoucherMsg();
        syncVoucherChips();
        recalcTotals();
    }

    function recalcTotals() {
        var card = getSelectedCarrierCard();
        var shipFee = card ? Number(card.dataset.fee) : 0;
        var carrierEta = card ? card.querySelector('.js-carrier-eta').textContent : '...';
        var shortBadge = card ? card.querySelector('.ck-carrier-badge').textContent : '';

        var shipDiscount = 0;
        var orderDiscount = 0;

        if (appliedVoucherCode && VOUCHERS[appliedVoucherCode]) {
            var v = VOUCHERS[appliedVoucherCode];
            if (v.type === 'freeship') {
                shipDiscount = Math.min(shipFee, Number(v.max_discount));
            } else if (v.type === 'fixed') {
                orderDiscount = Math.min(SUBTOTAL, Number(v.value));
            } else if (v.type === 'percent') {
                orderDiscount = Math.min(SUBTOTAL, Number(v.max_discount), Math.floor(SUBTOTAL * Number(v.value) / 100));
            }
        }

        var grandTotal = Math.max(0, SUBTOTAL + shipFee - shipDiscount - orderDiscount);

        summaryCarrierNameEl.textContent = shortBadge;
        summaryEtaEl.textContent = carrierEta;
        summaryShipFeeEl.textContent = formatMoney(shipFee);

        if (shipDiscount > 0) {
            rowShipDiscount.classList.add('show');
            summaryShipDiscountEl.textContent = '-' + formatMoney(shipDiscount);
        } else {
            rowShipDiscount.classList.remove('show');
        }

        if (orderDiscount > 0) {
            rowOrderDiscount.classList.add('show');
            summaryVoucherCodeEl.textContent = appliedVoucherCode;
            summaryOrderDiscountEl.textContent = '-' + formatMoney(orderDiscount);
        } else {
            rowOrderDiscount.classList.remove('show');
        }

        var grandStr = formatMoney(grandTotal);
        summaryGrandTotalEl.textContent = grandStr;
        if (bankAmountEl) {
            bankAmountEl.textContent = grandStr;
        }
    }

    shippingRadios.forEach(function (radio) {
        radio.addEventListener('change', function () {
            shippingCards.forEach(function (c) { c.classList.remove('active'); });
            this.closest('.js-shipping-card').classList.add('active');
            recalcTotals();
        });
    });

    payRadios.forEach(function (radio) {
        radio.addEventListener('change', function () {
            payCards.forEach(function (c) { c.classList.remove('active'); });
            this.closest('.js-pay-card').classList.add('active');
            bankInfoBox.classList.toggle('open', this.value === 'bank_transfer');
        });
    });

    document.getElementById('btn-apply-voucher').addEventListener('click', function () {
        applyVoucher(voucherInput.value);
    });

    voucherInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            applyVoucher(this.value);
        }
    });

    document.getElementById('btn-remove-voucher').addEventListener('click', removeVoucher);

    voucherChips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            if (chip.dataset.code === appliedVoucherCode) {
                removeVoucher();
            } else {
                applyVoucher(chip.dataset.code);
            }
        });
    });

    copyBankBtn.addEventListener('click', function () {
        var text = bankAccNoEl.textContent.trim();
        var btn = this;
        function done() {
            btn.textContent = 'Đã chép';
            setTimeout(function () { btn.textContent = 'Sao chép'; }, 1500);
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

    updateShippingEtas();
    recalcTotals();

    // Bắt buộc chọn tỉnh/thành phố (input hidden không tự chạy HTML5 required)
    form.addEventListener('submit', function (e) {
        if (hiddenInput.value === '') {
            e.preventDefault();
            errorEl.style.display = 'block';
            openPanel();
            trigger.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });

    // 4. Thông báo lỗi HTML5 bằng tiếng Việt
    function setVietnameseValidation(el, emptyMsg, patternMsg) {
        el.addEventListener('invalid', function () {
            this.setCustomValidity('');
            if (this.validity.valueMissing) {
                this.setCustomValidity(emptyMsg);
            } else if (this.validity.patternMismatch && patternMsg) {
                this.setCustomValidity(patternMsg);
            }
        });
        el.addEventListener('input', function () {
            this.setCustomValidity('');
        });
    }

    setVietnameseValidation(nameInput, 'Vui lòng nhập họ và tên.', 'Họ và tên không được chứa chữ số.');
    setVietnameseValidation(addressInput, 'Vui lòng nhập địa chỉ nhà và phường/xã.');
    setVietnameseValidation(phoneInput, 'Vui lòng nhập số điện thoại.', 'Số điện thoại phải gồm 10-11 chữ số và bắt đầu bằng số 0.');
})();
</script>
