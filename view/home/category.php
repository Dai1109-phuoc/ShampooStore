<?php
// Biến nhận từ Home::category(): $categoryName, $items, $total, $page, $totalPages
$catEsc = htmlspecialchars($categoryName, ENT_QUOTES, 'UTF-8');
?>
<link rel="stylesheet" href="public/css/pagination.css">
<?php require_once 'view/partials/header.php'; ?>

<main class="container" style="padding: 40px 15px; min-height: 60vh;">
    <h2 style="margin-bottom: 10px;"><?php echo $catEsc; ?></h2>

    <?php if ($total === 0) { ?>
        <p>Hiện chưa có sản phẩm nào trong danh mục này.</p>
    <?php } else { ?>
        <p style="color: #777;">Có <?php echo $total; ?> sản phẩm (trang <?php echo $page; ?>/<?php echo $totalPages; ?>)</p>
        <?php
        $baseParams = ['controller' => 'Home', 'action' => 'category', 'id' => $_GET['id']];
        require 'view/partials/product_grid.php';
        ?>
    <?php } ?>
</main>

<?php require_once 'view/partials/footer.php'; ?>
