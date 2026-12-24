<?php
$order    = $order ?? [];
$items    = $items ?? [];
$statuses = $statuses ?? [];

$st = $order['Status'] ?? 'Chờ xác nhận';
$meta = $statuses[$st] ?? ['color' => '#999', 'label' => $st];

$paymentLabels = [
    'cod'           => 'COD - Thanh toán khi nhận hàng',
    'bank_transfer' => 'Chuyển khoản ngân hàng',
    'momo'          => 'Ví MoMo',
    'zalopay'       => 'ZaloPay',
];
$pay = $order['Payment_Method'] ?? 'cod';
$payLabel = $paymentLabels[$pay] ?? $pay;

$nextStatusMap = [
    'Chờ xác nhận'   => ['Đã xác nhận', 'Đã hủy'],
    'Đã xác nhận'    => ['Đang giao hàng', 'Đã hủy'],
    'Đang giao hàng' => ['Đã giao hàng', 'Đã hủy'],
    'Đã giao hàng'   => [],
    'Đã hủy'         => [],
];
$allowedNext = $nextStatusMap[$st] ?? [];
?>
<style>
.status-badge { display:inline-block; padding:5px 12px; border-radius:14px; font-size:13px; font-weight:600; color:#fff; }
.order-info-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px 24px; }
@media (max-width:768px){ .order-info-grid { grid-template-columns:1fr; } }
.info-box { background:#f8f9fa; border-radius:8px; padding:14px 16px; }
.info-box h6 { margin:0 0 8px; font-weight:600; color:#555; font-size:13px; text-transform:uppercase; }
.info-box p { margin:0 0 4px; font-size:14px; color:#222; }
.info-box .muted { color:#888; font-size:13px; }
.item-table td, .item-table th { vertical-align:middle !important; font-size:13px; }
.summary-row { display:flex; justify-content:space-between; padding:4px 0; font-size:14px; }
.summary-row.total { font-size:18px; font-weight:700; color:#e74c3c; border-top:1px dashed #ddd; margin-top:8px; padding-top:10px; }
.status-actions { display:flex; flex-wrap:wrap; gap:8px; margin-top:12px; }
</style>

<div class="wrapper">
    <?php include_once "./view/admin/menu.php"; ?>
    <div class="main-panel">
        <?php include_once "./view/admin/navbar.php"; ?>
        <div class="content">
            <div class="row">
                <div class="col-md-12">
                    <?php if (isset($_SESSION["FLASH"]["success"])) { ?>
                        <div class="alert alert-success"><?php display_flash_message("success"); ?></div>
                    <?php } ?>
                    <?php if (isset($_SESSION["FLASH"]["error"])) { ?>
                        <div class="alert alert-danger"><?php display_flash_message("error"); ?></div>
                    <?php } ?>

                    <div class="card">
                        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
                            <div>
                                <h4 class="card-title" style="margin-bottom:4px">
                                    Đơn hàng
                                    <span class="text-primary"><?php echo htmlspecialchars($order['Order_Code'] ?? ('#' . $order['Id_HoaDon'])); ?></span>
                                </h4>
                                <p class="card-category" style="margin:0">
                                    Tạo lúc: <?php echo htmlspecialchars($order['Create_date'] ?? ''); ?>
                                    |
                                    <span class="status-badge" style="background:<?php echo $meta['color']; ?>">
                                        <?php echo htmlspecialchars($st); ?>
                                    </span>
                                </p>
                            </div>
                            <a href="?controller=AdminOrder&action=index" class="btn btn-sm btn-outline-secondary">Quay lại danh sách</a>
                        </div>
                        <div class="card-body">
                            <div class="order-info-grid" style="margin-bottom:24px">
                                <div class="info-box">
                                    <h6>Thông tin khách hàng</h6>
                                    <p><strong><?php echo htmlspecialchars($order['fullName'] ?? ''); ?></strong></p>
                                    <p class="muted">SĐT: <?php echo htmlspecialchars($order['Phone'] ?? ''); ?></p>
                                    <p class="muted">Địa chỉ: <?php echo htmlspecialchars(($order['Address'] ?? '') . (($order['Province'] ?? '') !== '' ? ', ' . $order['Province'] : '')); ?></p>
                                </div>
                                <div class="info-box">
                                    <h6>Thanh toán và vận chuyển</h6>
                                    <p>Phương thức: <strong><?php echo htmlspecialchars($payLabel); ?></strong></p>
                                    <p class="muted">Đơn vị vận chuyển: <?php echo htmlspecialchars($order['Shipping_Code'] ?? '-'); ?></p>
                                    <p class="muted">Phí ship: <?php echo number_format((int)($order['Shipping_Fee'] ?? 0), 0, ',', '.'); ?> đ</p>
                                    <?php if (!empty($order['Voucher_Code'])) { ?>
                                        <p class="muted">Voucher: <?php echo htmlspecialchars($order['Voucher_Code']); ?> (-<?php echo number_format((int)($order['Discount'] ?? 0), 0, ',', '.'); ?> đ)</p>
                                    <?php } ?>
                                </div>
                            </div>

                            <?php if ($canEdit) { $h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }; ?>
                            <details style="margin-bottom:24px">
                                <summary class="btn btn-sm btn-outline-primary">Sửa thông tin hóa đơn</summary>
                                <form method="post" action="?controller=AdminOrder&action=updateInfo" class="info-box">
                                    <input type="hidden" name="id" value="<?php echo (int)$order['Id_HoaDon']; ?>">
                                    <input type="hidden" name="csrf" value="<?php echo $h($_SESSION['csrf']); ?>">
                                    <div class="order-info-grid">
                                        <label>Họ tên
                                            <input class="form-control" name="fullName" required maxlength="50" value="<?php echo $h($order['fullName']); ?>"></label>
                                        <label>Số điện thoại
                                            <input class="form-control" name="phone" required pattern="0[0-9]{9,10}" value="<?php echo $h($order['Phone']); ?>"></label>
                                        <label>Tỉnh / thành phố
                                            <select class="form-control" name="province" required>
                                                <option value="">Chọn tỉnh / thành phố</option>
                                                <?php foreach ($shop['provinces'] as $p) { ?>
                                                <option <?php echo $p === $order['Province'] ? 'selected' : ''; ?>><?php echo $h($p); ?></option>
                                                <?php } ?>
                                            </select></label>
                                        <label>Địa chỉ cụ thể
                                            <input class="form-control" name="address" required maxlength="200" value="<?php echo $h($order['Address']); ?>"></label>
                                        <label>Phương thức thanh toán
                                            <select class="form-control" name="payment">
                                                <?php foreach ($shop['payment'] as $code => $m) { ?>
                                                <option value="<?php echo $h($code); ?>" <?php echo $code === $pay ? 'selected' : ''; ?>><?php echo $h($m['name']); ?></option>
                                                <?php } ?>
                                            </select></label>
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-primary">Lưu thay đổi</button>
                                </form>
                            </details>
                            <?php } else { ?>
                                <p class="text-muted">Đơn ở trạng thái <?php echo htmlspecialchars($st); ?> nên không sửa được thông tin.</p>
                            <?php } ?>

                            <h5 style="margin-bottom:12px">Sản phẩm trong đơn</h5>
                            <div class="table-responsive" style="margin-bottom:16px">
                                <table class="table item-table">
                                    <thead class="text-primary">
                                        <tr>
                                            <th>#</th>
                                            <th>Sản phẩm</th>
                                            <th>Mã SP</th>
                                            <th class="text-right">Đơn giá</th>
                                            <th class="text-center">SL</th>
                                            <th class="text-right">Thành tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $i = 1;
                                    $subCalc = 0;
                                    foreach ($items as $it) {
                                        $line = (int)$it['Price'] * (int)$it['Quantity'];
                                        $subCalc += $line;
                                    ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                            <td><?php echo htmlspecialchars($it['Title'] ?? ''); ?></td>
                                            <td><code><?php echo htmlspecialchars($it['Id_Product'] ?? ''); ?></code></td>
                                            <td class="text-right"><?php echo number_format((int)$it['Price'], 0, ',', '.'); ?> đ</td>
                                            <td class="text-center"><?php echo (int)$it['Quantity']; ?></td>
                                            <td class="text-right font-weight-bold"><?php echo number_format($line, 0, ',', '.'); ?> đ</td>
                                        </tr>
                                    <?php } ?>
                                    <?php if (empty($items)) { ?>
                                        <tr><td colspan="6" class="text-center text-muted">Không có sản phẩm</td></tr>
                                    <?php } ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="row">
                                <div class="col-md-5 offset-md-7">
                                    <div class="info-box">
                                        <div class="summary-row">
                                            <span>Tạm tính</span>
                                            <span><?php echo number_format((int)($order['Subtotal'] ?? $subCalc), 0, ',', '.'); ?> đ</span>
                                        </div>
                                        <div class="summary-row">
                                            <span>Phí vận chuyển</span>
                                            <span><?php echo number_format((int)($order['Shipping_Fee'] ?? 0), 0, ',', '.'); ?> đ</span>
                                        </div>
                                        <?php if ((int)($order['Discount'] ?? 0) > 0) { ?>
                                        <div class="summary-row" style="color:#27ae60">
                                            <span>Giảm giá</span>
                                            <span>-<?php echo number_format((int)$order['Discount'], 0, ',', '.'); ?> đ</span>
                                        </div>
                                        <?php } ?>
                                        <div class="summary-row total">
                                            <span>Tổng thanh toán</span>
                                            <span><?php echo number_format((int)($order['Total'] ?? 0), 0, ',', '.'); ?> đ</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr>
                            <h5>Cập nhật trạng thái</h5>
                            <?php if (empty($allowedNext)) { ?>
                                <p class="text-muted">Đơn đã ở trạng thái cuối (<?php echo htmlspecialchars($st); ?>), không đổi thêm được.</p>
                            <?php } else { ?>
                                <div class="status-actions">
                                    <?php foreach ($allowedNext as $next) {
                                        $nMeta = $statuses[$next] ?? ['color' => '#666'];
                                    ?>
                                        <form method="post" action="?controller=AdminOrder&action=updateStatus" style="display:inline">
                                            <input type="hidden" name="id" value="<?php echo (int)$order['Id_HoaDon']; ?>">
                                            <input type="hidden" name="status" value="<?php echo htmlspecialchars($next); ?>">
                                            <input type="hidden" name="back" value="detail">
                                            <button type="submit" class="btn btn-sm btn-outline-primary"
                                                    onclick="return confirm('Chuyển sang <?php echo htmlspecialchars($next); ?>?');"
                                                    style="border-color:<?php echo $nMeta['color']; ?>;color:<?php echo $nMeta['color']; ?>">
                                                <?php echo htmlspecialchars($next); ?>
                                            </button>
                                        </form>
                                    <?php } ?>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include_once "./view/admin/footer.php"; ?>
    </div>
</div>