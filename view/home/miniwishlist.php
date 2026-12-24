<?php
// Danh sách yêu thích trên thanh menu (dùng $_SESSION['wishlist'])
$wishlist = $_SESSION['wishlist'] ?? [];
$soLuongYeuThich = count($wishlist);
?>
<div class="dropdown tg-themedropdown tg-wishlistdropdown tg-minicartdropdown">
    <a href="javascript:void(0);" id="tg-wishlisst" class="tg-btnthemedropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <span class="tg-themebadge"><?php echo $soLuongYeuThich; ?></span>
        <i class="icon-heart"></i>
    </a>
    <div class="dropdown-menu tg-themedropdownmenu" aria-labelledby="tg-wishlisst">
        <div class="tg-minicartbody">
            <?php if (empty($wishlist)) { ?>
                <div class="tg-description">
                    <p>Chưa có sản phẩm nào trong danh sách yêu thích!</p>
                </div>
            <?php } else { ?>
                <?php foreach ($wishlist as $value) { ?>
                    <div class="tg-minicarproduct">
                        <figure>
                            <img src="public/images/<?php echo htmlspecialchars($value['img'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                 alt="<?php echo htmlspecialchars($value['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                 style="width: 70px;">
                        </figure>
                        <div class="tg-minicarproductdata">
                            <h5>
                                <a href="?controller=Home&action=detail&id=<?php echo urlencode($value['id']); ?>">
                                    <?php echo htmlspecialchars($value['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                            </h5>
                            <h6>
                                <a href="javascript:void(0);"><?php echo number_format((float)$value['price'], 0, ',', '.'); ?>đ</a>
                                &nbsp;|&nbsp;
                                <a href="?controller=Home&action=removeWishlist&id=<?php echo urlencode($value['id']); ?>" style="color: #e74c3c;">Xóa</a>
                            </h6>
                        </div>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
        <?php if (!empty($wishlist)) { ?>
            <div class="tg-minicartfoot">
                <a class="tg-btnemptycart" href="?controller=Home&action=clearWishlist" onclick="return confirm('Xóa toàn bộ danh sách yêu thích?');">
                    <i class="fa fa-trash-o"></i>
                    <span>Xóa tất cả</span>
                </a>
            </div>
        <?php } ?>
    </div>
</div>
