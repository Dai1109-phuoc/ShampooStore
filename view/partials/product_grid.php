<?php
// Biến cần có: $items, $total, $page, $totalPages
// $baseParams: tham số GET giữ nguyên khi chuyển trang (controller, action, keyword/id...)
$baseParams = $baseParams ?? [];
$pageUrl = function ($p) use ($baseParams) {
    return '?' . http_build_query($baseParams + ['page' => $p]);
};

// Hiển thị tối đa 5 số trang quanh trang hiện tại
$windowStart = max(1, $page - 2);
$windowEnd = min($totalPages, $windowStart + 4);
$windowStart = max(1, $windowEnd - 4);
?>
<div class="row sp-grid">
    <?php foreach ($items as $item) {
        $rawId = (string)($item['shampoo_id'] ?? '');
        $spId = urlencode($rawId);
        $spName = htmlspecialchars($item['shampoo_name'] ?? '', ENT_QUOTES, 'UTF-8');
        $spImg = htmlspecialchars($item['img'] ?? '', ENT_QUOTES, 'UTF-8');
        $spCat = htmlspecialchars($item['cat_name'] ?? '', ENT_QUOTES, 'UTF-8');
        $spBrand = htmlspecialchars(!empty($item['br_name']) ? $item['br_name'] : 'Chính hãng', ENT_QUOTES, 'UTF-8');
        $spPrice = (float)($item['price'] ?? 0);
    ?>
        <div class="col-xs-6 col-sm-4 col-md-3" style="margin-bottom: 30px;">
            <div class="tg-postbook">
                <figure class="tg-featureimg">
                    <div class="tg-bookimg">
                        <div class="tg-frontcover">
                            <a href="?controller=Home&action=detail&id=<?php echo $spId; ?>">
                                <img src="public/images/<?php echo $spImg; ?>" alt="<?php echo $spName; ?>">
                            </a>
                        </div>
                    </div>
                </figure>
                <div class="tg-postbookcontent">
                    <ul class="tg-bookscategories">
                        <li><a href="?controller=Home&action=category&id=<?php echo urlencode($item['cat_id'] ?? ''); ?>"><?php echo $spCat; ?></a></li>
                    </ul>
                    <div class="tg-booktitle">
                        <h3><a href="?controller=Home&action=detail&id=<?php echo $spId; ?>"><?php echo $spName; ?></a></h3>
                    </div>
                    <span class="tg-bookwriter">Brand: <a href="javascript:void(0);"><?php echo $spBrand; ?></a></span>
                    <span class="tg-bookprice">
                        <ins><?php echo number_format($spPrice, 0, ',', '.'); ?>đ</ins>
                    </span>
                    <a class="tg-btn tg-btnstyletwo" href="?controller=Home&action=detail&id=<?php echo $spId; ?>">
                        <i class="fa fa-shopping-basket"></i>
                        <em>Xem chi tiết</em>
                    </a>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<?php if ($totalPages > 1) { ?>
    <!-- Bootstrap 4.0 pagination: https://getbootstrap.com/docs/4.0/components/pagination/ -->
    <nav aria-label="Phân trang">
        <ul class="pagination justify-content-center">
            <?php if ($page <= 1) { ?>
                <li class="page-item disabled"><span class="page-link" aria-hidden="true">&laquo;</span></li>
            <?php } else { ?>
                <li class="page-item">
                    <a class="page-link" href="<?php echo $pageUrl($page - 1); ?>" aria-label="Trang trước"><span aria-hidden="true">&laquo;</span></a>
                </li>
            <?php } ?>

            <?php for ($p = $windowStart; $p <= $windowEnd; $p++) { ?>
                <?php if ($p === $page) { ?>
                    <li class="page-item active" aria-current="page">
                        <span class="page-link"><?php echo $p; ?> <span class="sr-only">(hiện tại)</span></span>
                    </li>
                <?php } else { ?>
                    <li class="page-item"><a class="page-link" href="<?php echo $pageUrl($p); ?>"><?php echo $p; ?></a></li>
                <?php } ?>
            <?php } ?>

            <?php if ($page >= $totalPages) { ?>
                <li class="page-item disabled"><span class="page-link" aria-hidden="true">&raquo;</span></li>
            <?php } else { ?>
                <li class="page-item">
                    <a class="page-link" href="<?php echo $pageUrl($page + 1); ?>" aria-label="Trang sau"><span aria-hidden="true">&raquo;</span></a>
                </li>
            <?php } ?>
        </ul>
    </nav>
<?php } ?>
