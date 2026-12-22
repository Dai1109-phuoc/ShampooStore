<div id="tg-wrapper" class="tg-wrapper tg-haslayout">
    <?php require_once 'view/partials/header.php';?>

    <?php
        $item = null;
        if (!empty($detail)) {
            $item = isset($detail['shampoo_id']) ? $detail : (is_array($detail) ? reset($detail) : null);
        }
        $unitPrice = (float)($item['price'] ?? 0);
    ?>
    <style>
        .pd-breadcrumb { background: #f7f7f7; border-bottom: 1px solid #eee; padding: 14px 0; margin-bottom: 0; }
    .pd-breadcrumb ul { margin: 0; padding: 0; list-style: none; font-size: 13px; color: #777; }
    .pd-breadcrumb li { display: inline-block; }
    .pd-breadcrumb li + li:before { content: "/"; margin: 0 8px; color: #bbb; }
    .pd-breadcrumb a { color: #555; }
    .pd-breadcrumb a:hover { color: #77b748; }
    .pd-card { background: #fff; padding: 25px; border: 1px solid #eee; border-radius: 4px; box-shadow: 0 2px 10px rgba(0,0,0,.04); }
    .pd-image { border: 1px solid #eee; padding: 8px; background: #fff; text-align: center; }
    .pd-image img { width: 100%; max-width: 320px; height: auto; }
    .pd-perks { margin-top: 15px; }
    .pd-perks p { margin: 0 0 8px; color: #555; }
    .pd-perks i { color: #77b748; margin-right: 6px; }
    .pd-cat { color: #777; margin-bottom: 5px; }
    .pd-badge { display: inline-block; background: #f05a28; color: #fff; padding: 2px 8px; font-size: 11px; text-transform: uppercase; margin-bottom: 8px; }
    .pd-title { margin: 0 0 10px; line-height: 1.3; }
    .pd-price { font-size: 24px; font-weight: 700; color: #77b748; margin-bottom: 4px; }
    .pd-unit { font-size: 13px; color: #888; margin-bottom: 14px; }
    .pd-qty { display: inline-flex; align-items: center; border: 1px solid #ddd; border-radius: 3px; overflow: hidden; }
    .pd-qty button { width: 38px; height: 38px; border: none; background: #f5f5f5; font-size: 18px; cursor: pointer; line-height: 1; }
    .pd-qty button:hover { background: #77b748; color: #fff; }
    .pd-qty input { width: 60px; height: 38px; border: none; border-left: 1px solid #ddd; border-right: 1px solid #ddd; text-align: center; font-size: 15px; -moz-appearance: textfield; }
    .pd-qty input::-webkit-outer-spin-button, .pd-qty input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .pd-total { margin: 16px 0; padding: 12px 15px; background: #f9fbf6; border: 1px dashed #77b748; border-radius: 3px; font-size: 15px; }
    .pd-total strong { font-size: 20px; color: #f05a28; margin-left: 6px; }
    .pd-actions { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
    .pd-actions form { margin: 0; }
    </style>

    <!-- Breadcrumb-->
    <div class="pd-breadcrumb">
        <div class="container">
            <ul>
                <li><a href="index.php">Trang chủ</a></li>
                <li><?php echo htmlspecialchars($item['cat_name'] ?? 'Sản phẩm'); ?></li>
                <li><?php echo htmlspecialchars($item['shampoo_name'] ?? 'Chi tiết sản phẩm'); ?></li>
            </ul>
        </div>
    </div>

    <main id="tg-main" class="tg-main tg-haslayout">
        <div class="tg-sectionspace" tg-haslayout>
            <div class="container">
                <div class="row">
                    <aside id="tg-sidebar" class="col-xs-12 col-sm-4 col-md-3">
                        <div class="tg-widget tg-catagories">
                            <div class="tg-widgettitle">
                                <h3>Danh mục sản phẩm</h3>
                            </div>
                            <div class="tg-widgetcontent">
                                <ul>
                                    <li><a href="index.php"><span>Dầu gội</span><em>120</em></a></li>
                                    <li><a href="index.php"><span>Sữa tắm</span><em>95</em></a></li>
                                    <li><a href="index.php"><span>Dung dịch vệ sinh</span><em>45</em></a></li>
                                    <li><a href="index.php"><span>Tinh dầu nước hoa</span><em>60</em></a></li>
                                    <li><a href="index.php"><span>Dầu gội thảo dược</span><em>80</em></a></li>
                                    <li><a href="index.php"><span>Sữa tắm nam</span><em>55</em></a></li>
                                    <li><a href="index.php"><span>Sữa tắm hương hoa</span><em>70</em></a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="tg-widget tg-trending">
                            <div class="tg-widgettitle">
                                <h3>Trending Products</h3>
                            </div>
                            <div class="tg-widgetcontent">
                                <ul>
                                    <?php if (!empty($trending)) { foreach ($trending as $trend) { ?>
                                        <li>
                                        <article class="tg-post">
                                            <figure>
                                                <a href="?controller=Home&action=detail&id=<?php echo $trend['shampoo_id']; ?>">
                                                    <img src="public/images/<?php echo $trend['img']; ?>" alt="<?php echo htmlspecialchars($trend['shampoo_name']); ?>" style="width: 65px; height: 65px; object-fit: cover;">
                                                </a>
                                            </figure>
                                            <div class="tg-postcontent">
                                                <div class="tg-posttitle">
                                                    <h4>
                                                        <a href="?controller=Home&action=detail&id=<?php echo $trend['shampoo_id']; ?>">
                                                            <?php echo htmlspecialchars($trend['shampoo_name']); ?>
                                                        </a>
                                                    </h4>
                                                </div>
                                                <span class="tg-bookwriter">
                                                    Brand: <a href="javascript:void(0);"><?php echo htmlspecialchars($trend['br_name'] ?? 'Chính hãng'); ?></a>
                                                </span>
                                            </div>
                                        </article>
                                    </li>
                                    <?php } } ?>
                                </ul>
                            </div>
                        </div>
                    </aside>

                         <!-- Cột phải: Chi tiết sản phẩm -->
                    <div class="col-xs-12 col-sm-8 col-md-9">
                        <div class="pd-card">
                        <?php if (!empty($item)) { ?>
                            <div class="row">
                                <div class="col-xs-12 col-sm-5 col-md-5">
                                    <div class="pd-image">
                                        <img src="public/images/<?php echo htmlspecialchars($item['img'] ?? ''); ?>" alt="<?php echo htmlspecialchars($item['shampoo_name'] ?? ''); ?>">
                                    </div>
                                    <div class="pd-perks">
                                        <p><i class="fa fa-check-circle"></i> Hàng chính hãng 100%</p>
                                        <p><i class="fa fa-truck"></i> Giao hàng nhanh toàn quốc</p>
                                    </div>
                                </div>

                                <div class="col-xs-12 col-sm-7 col-md-7">
                                    <p class="pd-cat"><?php echo htmlspecialchars($item['cat_name'] ?? 'Sản phẩm'); ?></p>
                                    <span class="pd-badge">SALE</span>
                                    <h2 class="pd-title"><?php echo htmlspecialchars($item['shampoo_name'] ?? ''); ?></h2>

                                    <div class="pd-price"><?php echo number_format($unitPrice, 0, ',', '.'); ?> VND</div>
                                    <div class="pd-unit">Đơn giá / 1 sản phẩm</div>

                                    <p style="margin-bottom: 10px;"><strong>Brand:</strong> <?php echo htmlspecialchars($item['br_name'] ?? 'Chính hãng'); ?></p>
                                    <p style="margin-bottom: 18px; line-height: 1.6;"><?php echo nl2br(htmlspecialchars($item['description'] ?? '')); ?></p>

                                    <form action="?controller=Home&action=addCart" method="post">
                                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($item['shampoo_id'] ?? ''); ?>">
                                        <input type="hidden" name="title" value="<?php echo htmlspecialchars($item['shampoo_name'] ?? ''); ?>">
                                        <input type="hidden" name="price" value="<?php echo htmlspecialchars($item['price'] ?? 0); ?>">
                                        <input type="hidden" name="img" value="<?php echo htmlspecialchars($item['img'] ?? ''); ?>">

                                        <div style="margin-bottom: 4px;"><strong>Số lượng:</strong></div>
                                        <div class="pd-qty">
                                            <button type="button" id="pd-minus" aria-label="Giảm">&minus;</button>
                                            <input id="num-product" type="number" name="num-product" value="1" min="1" max="99" data-price="<?php echo $unitPrice; ?>">
                                            <button type="button" id="pd-plus" aria-label="Tăng">+</button>
                                        </div>

                                        <div class="pd-total">
                                            Thành tiền:
                                            <strong id="pd-total"><?php echo number_format($unitPrice, 0, ',', '.'); ?> VND</strong>
                                        </div>

                                        <div class="pd-actions">
                                            <button type="submit" class="tg-btn tg-btnstyletwo tg-active" style="border: none; cursor: pointer;">
                                                <i class="fa fa-shopping-basket"></i>
                                                <em>Add To Basket</em>
                                            </button>
                                            <a class="tg-btn" href="index.php"><em>Quay lại</em></a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php } else { ?>
                            <p>Không tìm thấy sản phẩm này.</p>
                        <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        (function () {
            var input = document.getElementById('num-product');
            if (!input) return;
            var totalEl = document.getElementById('pd-total');
            var price = parseFloat(input.getAttribute('data-price')) || 0;
            var min = parseInt(input.min, 10) || 1;
            var max = parseInt(input.max, 10) || 99;

        function getQty() {
            var q = parseInt(input.value, 10);
            if (isNaN(q) || q < min) q = min;
            if (q > max) q = max;
            return q;
        }
        function render() {
            totalEl.textContent = new Intl.NumberFormat('vi-VN').format(price * getQty()) + ' VND';
        }
        function setQty(q) {
            input.value = Math.min(max, Math.max(min, q));
            render();
        }

        document.getElementById('pd-minus').addEventListener('click', function () { setQty(getQty() - 1); });
        document.getElementById('pd-plus').addEventListener('click', function () { setQty(getQty() + 1); });
        input.addEventListener('input', render);
        input.addEventListener('change', function () { setQty(getQty()); });
        })();
    </script>   

    <?php require 'view/partials/footer.php'; ?>
</div>   