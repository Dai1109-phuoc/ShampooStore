<?php
$orders   = $orders ?? [];
$counts   = $counts ?? ['all' => 0];
$statuses = $statuses ?? [];
$curStatus = $_GET['status'] ?? '';
$keyword   = trim($_GET['q'] ?? '');

$paymentLabels = [
    'cod'           => 'COD - Thanh toán khi nhận',
    'bank_transfer' => 'Chuyển khoản ngân hàng',
    'momo'          => 'Ví MoMo',
    'zalopay'       => 'ZaloPay',
];
?>
<style>
.order-tabs { display:flex; gap:4px; flex-wrap:wrap; margin-bottom:18px; border-bottom:1px solid #eee; padding-bottom:0; }
.order-tabs a {
    padding:10px 16px; font-size:13px; color:#666; text-decoration:none;
    border-bottom:2px solid transparent; margin-bottom:-1px; white-space:nowrap;
}
.order-tabs a:hover { color:#51cbce; text-decoration:none; }
.order-tabs a.active { color:#51cbce; border-bottom-color:#51cbce; font-weight:600; }
.order-tabs .badge-count {
    display:inline-block; min-width:18px; padding:1px 6px; border-radius:10px;
    background:#eee; color:#555; font-size:11px; margin-left:4px;
}
.order-tabs a.active .badge-count { background:#51cbce; color:#fff; }
.status-badge {
    display:inline-block; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:600; color:#fff;
}
.order-search { display:flex; gap:8px; margin-bottom:16px; flex-wrap:wrap; }
.order-search input { max-width:280px; }
.table td, .table th { vertical-align:middle !important; font-size:13px; }
.order-code { font-weight:600; color:#333; }
.btn-xs { padding:3px 8px; font-size:12px; }
</style>

<div class="wrapper">
    <?php include_once "./view/admin/menu.php"; ?>
    <div class="main-panel">
        <?php include_once "./view/admin/navbar.php"; ?>
        <div class="content">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Quản lý đơn hàng</h4>
                            <p class="card-category">Xem, xác nhận và cập nhật trạng thái đơn hàng</p>
                        </div>
                        <div class="card-body">
                            <?php if (isset($_SESSION["FLASH"]["success"])) { ?>
                                <div class="alert alert-success"><?php display_flash_message("success"); ?></div>
                            <?php } ?>
                            <?php if (isset($_SESSION["FLASH"]["error"])) { ?>
                                <div class="alert alert-danger"><?php display_flash_message("error"); ?></div>
                            <?php } ?>

                            <div class="order-tabs">
                                <a href="?controller=AdminOrder&action=index<?php echo $keyword ? '&q='.urlencode($keyword) : ''; ?>"
                                   class="<?php echo $curStatus === '' ? 'active' : ''; ?>">
                                    Tất cả <span class="badge-count"><?php echo (int)($counts['all'] ?? 0); ?></span>
                                </a>
                                <?php foreach ($statuses as $st => $meta) { ?>
                                    <a href="?controller=AdminOrder&action=index&status=<?php echo urlencode($st); ?><?php echo $keyword ? '&q='.urlencode($keyword) : ''; ?>"
                                       class="<?php echo $curStatus === $st ? 'active' : ''; ?>">
                                        <?php echo htmlspecialchars($meta['label']); ?>
                                        <span class="badge-count"><?php echo (int)($counts[$st] ?? 0); ?></span>
                                    </a>
                                <?php } ?>
                            </div>

                            <form class="order-search" method="get" action="">
                                <input type="hidden" name="controller" value="AdminOrder">
                                <input type="hidden" name="action" value="index">
                                <?php if ($curStatus !== '') { ?>
                                    <input type="hidden" name="status" value="<?php echo htmlspecialchars($curStatus); ?>">
                                <?php } ?>
                                <input type="text" name="q" class="form-control form-control-sm"
                                       placeholder="Mã đơn, tên KH, SĐT..."
                                       value="<?php echo htmlspecialchars($keyword); ?>">
                                <button type="submit" class="btn btn-sm btn-primary">Tìm</button>
                                <?php if ($keyword !== '') { ?>
                                    <a href="?controller=AdminOrder&action=index<?php echo $curStatus ? '&status='.urlencode($curStatus) : ''; ?>"
                                       class="btn btn-sm btn-outline-secondary">Xóa lọc</a>
                                <?php } ?>
                            </form>

                            <form method="post" action="?controller=AdminOrder&action=bulkConfirm" id="bulkForm">
                                <div class="mb-2">
                                    <button type="submit" class="btn btn-sm btn-info"
                                            onclick="return confirm('Xác nhận các đơn đã chọn?');">
                                        Xác nhận đơn đã chọn
                                    </button>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="text-primary">
                                            <tr>
                                                <th style="width:36px"><input type="checkbox" id="checkAll"></th>
                                                <th>Mã đơn</th>
                                                <th>Khách hàng</th>
                                                <th>SĐT</th>
                                                <th>Tổng tiền</th>
                                                <th>Thanh toán</th>
                                                <th>Trạng thái</th>
                                                <th>Ngày tạo</th>
                                                <th>Hành động</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php if (empty($orders)) { ?>
                                            <tr>
                                                <td colspan="9" class="text-center text-muted py-4">Không có đơn hàng nào.</td>
                                            </tr>
                                        <?php } else { foreach ($orders as $o) {
                                            $st = $o['Status'] ?? 'Chờ xác nhận';
                                            $meta = $statuses[$st] ?? ['color' => '#999'];
                                            $pay = $o['Payment_Method'] ?? 'cod';
                                            $payLabel = $paymentLabels[$pay] ?? $pay;
                                            $canConfirm = ($st === 'Chờ xác nhận');
                                        ?>
                                            <tr>
                                                <td>
                                                    <?php if ($canConfirm) { ?>
                                                        <input type="checkbox" name="ids[]" value="<?php echo (int)$o['Id_HoaDon']; ?>" class="order-check">
                                                    <?php } ?>
                                                </td>
                                                <td>
                                                    <a class="order-code" href="?controller=AdminOrder&action=detail&id=<?php echo (int)$o['Id_HoaDon']; ?>">
                                                        <?php echo htmlspecialchars($o['Order_Code'] ?? ('#' . $o['Id_HoaDon'])); ?>
                                                    </a>
                                                </td>
                                                <td><?php echo htmlspecialchars($o['fullName'] ?? ''); ?></td>
                                                <td><?php echo htmlspecialchars($o['Phone'] ?? ''); ?></td>
                                                <td class="font-weight-bold"><?php echo number_format((int)($o['Total'] ?? 0), 0, ',', '.'); ?> đ</td>
                                                <td><small><?php echo htmlspecialchars($payLabel); ?></small></td>
                                                <td>
                                                    <span class="status-badge" style="background:<?php echo $meta['color']; ?>">
                                                        <?php echo htmlspecialchars($st); ?>
                                                    </span>
                                                </td>
                                                <td><small><?php echo htmlspecialchars($o['Create_date'] ?? ''); ?></small></td>
                                                <td>
                                                    <a class="btn btn-sm btn-outline-primary btn-xs" href="?controller=AdminOrder&action=detail&id=<?php echo (int)$o['Id_HoaDon']; ?>">Chi tiết</a>
                                                    <?php if ($canConfirm) { ?>
                                                        <form method="post" action="?controller=AdminOrder&action=updateStatus" style="display:inline">
                                                            <input type="hidden" name="id" value="<?php echo (int)$o['Id_HoaDon']; ?>">
                                                            <input type="hidden" name="status" value="Đã xác nhận">
                                                            <input type="hidden" name="back" value="list">
                                                            <button type="submit" class="btn btn-sm btn-success btn-xs" onclick="return confirm('Xác nhận đơn này?');">Xác nhận</button>
                                                        </form>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                        <?php } } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include_once "./view/admin/footer.php"; ?>
    </div>
</div>
<script>
document.getElementById('checkAll') && document.getElementById('checkAll').addEventListener('change', function () {
    var checked = this.checked;
    document.querySelectorAll('.order-check').forEach(function (cb) { cb.checked = checked; });
});
</script>