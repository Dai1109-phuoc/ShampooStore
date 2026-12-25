<?php
// Biến nhận từ Home::search(): $keyword, $items, $total, $page, $totalPages
$kwEsc = htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8');
?>
<link rel="stylesheet" href="public/css/pagination.css">
<?php require_once 'view/partials/header.php'; ?>

<main class="container" style="padding: 40px 15px; min-height: 60vh;">
    <h2 style="margin-bottom: 10px;">
        <?php if ($keyword !== '') { ?>
            Kết quả tìm kiếm cho "<strong><?php echo $kwEsc; ?></strong>"
        <?php } else { ?>
            Tìm kiếm sản phẩm
        <?php } ?>
    </h2>

    <?php if ($keyword === '') { ?>
        <p>Vui lòng nhập từ khóa vào ô tìm kiếm ở đầu trang.</p>
    <?php } elseif ($total === 0) { ?>
        <p>Không tìm thấy sản phẩm nào phù hợp với từ khóa "<?php echo $kwEsc; ?>".</p>
        <p>Gợi ý: thử từ khóa ngắn hơn, hoặc tìm theo tên danh mục / thương hiệu.</p>
    <?php } else { ?>
        <p style="color: #777;">Tìm thấy <?php echo $total; ?> sản phẩm (trang <?php echo $page; ?>/<?php echo $totalPages; ?>)</p>
        <?php
        $baseParams = ['controller' => 'Home', 'action' => 'search', 'keyword' => $keyword];
        require 'view/partials/product_grid.php';
        ?>
    <?php } ?>
</main>

<?php require_once 'view/partials/footer.php'; ?>
