<?php
// Giỏ hàng nhỏ trên thanh menu
$cart = $_SESSION['cart'] ?? [];
$soLuong = 0;
$tongTien = 0;
foreach ($cart as $value) {
    $soLuong += $value['sl'];
    $tongTien += $value['price'] * $value['sl'];
}
?>
<div class="dropdown tg-themedropdown tg-minicartdropdown">
    <a href="javascript:void(0);" id="tg-minicart" class="tg-btnthemedropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <span class="tg-themebadge"><?php echo $soLuong; ?></span>
        <i class="icon-cart"></i>
    </a>
    <div class="dropdown-menu tg-themedropdownmenu" aria-labelledby="tg-minicart">
        <div class="tg-minicartbody">
            <?php if (empty($cart)) { ?>
                <div class="tg-description"><p>Giỏ hàng đang trống!</p></div>
            <?php } ?>
            <?php foreach ($cart as $value) { ?>
                <div class="tg-minicarproduct">
                    <figure>
                        <img src="public/images/<?php echo htmlspecialchars($value['img']); ?>" alt="<?php echo htmlspecialchars($value['title']); ?>" style="width: 70px;">
                    </figure>
                    <div class="tg-minicarproductdata">
                        <h5><a href="?controller=Home&action=detail&id=<?php echo urlencode($value['id']); ?>"><?php echo htmlspecialchars($value['title']); ?></a></h5>
                        <h6><a href="javascript:void(0);"><?php echo $value['sl']; ?> x <?php echo number_format($value['price'], 0, ',', '.'); ?>đ</a></h6>
                    </div>
                </div>
            <?php } ?>
        </div>
        <div class="tg-minicartfoot">
            <a class="tg-btnemptycart" href="?controller=Home&action=deleteCart">
                <i class="fa fa-trash-o"></i>
                <span>Xóa giỏ hàng</span>
            </a>
            <span class="tg-subtotal">Subtotal: <strong><?php echo number_format($tongTien, 0, ',', '.'); ?>đ</strong></span>
            <div class="tg-btns">
                <a class="tg-btn tg-active" href="?controller=Home&action=cartDetail">Xem giỏ hàng</a>
                <a class="tg-btn" href="?controller=Home&action=hoaDon">Thanh toán</a>
            </div>
        </div>
    </div>
</div>
