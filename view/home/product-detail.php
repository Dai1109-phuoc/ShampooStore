<main id="tg-main" class="tg-main tg-haslayout">
    <div class="tg-sectionspace tg-haslayout">
        <div class="container">
            <div class="row">
                <!-- Cột trái -->
                <aside id="tg-sidebar" class="col-xs-12 col-sm-4 col-md-3">
                    <div class="tg-widget tg-catagories">
                        <div class="tg-widgettitle">
                            <h3>Danh Mục Sản Phẩm</h3>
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
                            <h3>Sản Phẩm Nổi Bật</h3>
                        </div>
                        <div class="tg-widgetcontent">
                            <ul>
                                <?php if (!empty($result)) { foreach ($result as $trend) { ?>
                                    <li>
                                        <article class="tg-post">
                                            <figure>
                                                <a href="?controller=Home&action=detail&id=<?php echo $trend['shampoo_id']; ?>">
                                                    <img src="public/images/<?php echo $trend['img']; ?>" alt="<?php echo $trend['shampoo_name']; ?>" style="width: 65px; height: 65px; object-fit: cover;">
                                                </a>
                                            </figure>
                                            <div class="tg-postcontent">
                                                <div class="tg-posttitle">
                                                    <h4>
                                                        <a href="?controller=Home&action=detail&id=<?php echo $trend['shampoo_id']; ?>">
                                                            <?php echo $trend['shampoo_name']; ?>
                                                        </a>
                                                    </h4>
                                                </div>
                                                <span class="tg-bookwriter">
                                                    Brand: <a href="javascript:void(0);"><?php echo $trend['br_name'] ?? 'Chính hãng'; ?></a>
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
                <div class="col-xs-12 col-sm-8 col-md-9" style="background: #fff; min-height: 200px;">
                    <?php if (!empty($result)) { foreach ($result as $detail) { ?>
                        <div class="row">
                            <div class="col-xs-12 col-sm-5 col-md-5">
                                <img src="public/images/<?php echo $detail['img']; ?>" alt="<?php echo $detail['shampoo_name']; ?>" style="width: 100%; max-width: 280px; height: auto; border: 1px solid #eee;">
                                <div style="margin-top: 15px;">
                                    <div style="font-size: 22px; font-weight: 700; color: #77b748; margin-bottom: 10px;">
                                        <?php echo number_format((float)$detail['price'], 0, ',', '.'); ?> VND
                                    </div>
                                    <p><i class="fa fa-check-circle"></i> Hàng chính hãng 100%</p>
                                    <p><i class="fa fa-truck"></i> Giao hàng nhanh toàn quốc</p>
                                </div>
                            </div>

                            <div class="col-xs-12 col-sm-7 col-md-7">
                                <p style="color: #777; margin-bottom: 5px;"><?php echo $detail['cat_name'] ?? 'Sản phẩm'; ?></p>
                                <span style="display: inline-block; background: #f05a28; color: #fff; padding: 2px 8px; font-size: 11px; text-transform: uppercase; margin-bottom: 8px;">SALE</span>
                                <h2 style="margin-top: 0; margin-bottom: 10px;"><?php echo $detail['shampoo_name']; ?></h2>
                                <p style="margin-bottom: 10px;"><strong>Brand:</strong> <?php echo $detail['br_name'] ?? 'Chính hãng'; ?></p>
                                <p style="margin-bottom: 15px; line-height: 1.6;"><?php echo nl2br($detail['description']); ?></p>
                                <form action="?controller=Home&action=addCart" method="post" style="display: inline-block;">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($detail['shampoo_id']); ?>">
                                    <input type="number" name="num-product" value="1" min="1" max="99" class="form-control" style="width: 80px; display: inline-block;">
                                    <button type="submit" class="tg-btn tg-btnstyletwo tg-active">
                                        <i class="fa fa-shopping-basket"></i>
                                        <em>Thêm Vào Giỏ Hàng</em>
                                    </button>
                                </form>
                                <a class="tg-btn" href="?controller=Home&action=cartDetail" style="margin-left: 10px;">
                                    <em>Xem giỏ hàng (<?php echo array_sum(array_column($_SESSION['cart'] ?? [], 'sl')); ?>)</em>
                                </a>
                                <a class="tg-btn" href="index.php" style="margin-left: 10px;">
                                    <em>Quay lại</em>
                                </a>
                            </div>
                        </div>
                    <?php } } else { ?>
                        <p>Không tìm thấy sản phẩm này.</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</main>
