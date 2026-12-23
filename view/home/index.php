<!--************************************
        Wrapper Start
*************************************-->
<div id="tg-wrapper" class="tg-wrapper tg-haslayout">
    <?php require_once 'view/partials/header.php'; ?>

    <!--************************************
            Main Start
    *************************************-->
    <main id="tg-main" class="tg-main tg-haslayout">
        <!--************************************
                Best Selling Start
        *************************************-->
        <section class="tg-sectionspace tg-haslayout">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <div class="tg-sectionhead">
                            <h2><span>People’s Choice</span>Sản phẩm bán chạy</h2>
                            <a class="tg-btn" href="javascript:void(0);">View All</a>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <div id="tg-bestsellingbooksslider" class="tg-bestsellingbooksslider tg-bestsellingbooks owl-carousel">
                            <?php if (!empty($result)) { foreach ($result as $item) { ?>
                                <?php
                                $rawId      = (string)($item['shampoo_id'] ?? '');
                                $spId       = urlencode($rawId);
                                $spName     = htmlspecialchars($item['shampoo_name'] ?? '', ENT_QUOTES, 'UTF-8');
                                $spImg      = htmlspecialchars($item['img'] ?? '', ENT_QUOTES, 'UTF-8');
                                $spCat      = htmlspecialchars($item['cat_name'] ?? '', ENT_QUOTES, 'UTF-8');
                                $spBrand    = htmlspecialchars(!empty($item['br_name']) ? $item['br_name'] : 'Chính hãng', ENT_QUOTES, 'UTF-8');
                                $spPrice    = (float)($item['price'] ?? 0);
                                $inWishlist = $rawId !== '' && isset($_SESSION['wishlist'][$rawId]);
                                ?>
                                <div class="item">
                                    <div class="tg-postbook">
                                        <figure class="tg-featureimg">
                                            <div class="tg-bookimg">
                                                <div class="tg-frontcover">
                                                    <a href="?controller=Home&action=detail&id=<?php echo $spId; ?>">
                                                        <img src="public/images/<?php echo $spImg; ?>" alt="<?php echo $spName; ?>">
                                                    </a>
                                                </div>
                                                <div class="tg-backcover">
                                                    <a href="?controller=Home&action=detail&id=<?php echo $spId; ?>">
                                                        <img src="public/images/<?php echo $spImg; ?>" alt="<?php echo $spName; ?>">
                                                    </a>
                                                </div>
                                            </div>
                                            <a class="tg-btnaddtowishlist"
                                               href="?controller=Home&action=toggleWishlist&id=<?php echo $spId; ?>"
                                               <?php if ($inWishlist) echo 'style="background:#77b748; color:#fff;"'; ?>>
                                                <i class="icon-heart"></i>
                                                <span><?php echo $inWishlist ? 'Đã yêu thích' : 'add to wishlist'; ?></span>
                                            </a>
                                        </figure>
                                        <div class="tg-postbookcontent">
                                            <ul class="tg-bookscategories">
                                                <li><a href="javascript:void(0);"><?php echo $spCat; ?></a></li>
                                            </ul>
                                            <div class="tg-themetagbox"><span class="tg-themetag">sale</span></div>
                                            <div class="tg-booktitle">
                                                <h3><a href="?controller=Home&action=detail&id=<?php echo $spId; ?>"><?php echo $spName; ?></a></h3>
                                            </div>
                                            <span class="tg-bookwriter">Brand: <a href="javascript:void(0);"><?php echo $spBrand; ?></a></span>
                                            <span class="tg-stars"><span></span></span>
                                            <span class="tg-bookprice">
                                                <ins><?php echo number_format($spPrice, 0, ',', '.'); ?>đ</ins>
                                            </span>
                                            <a class="tg-btn tg-btnstyletwo" href="?controller=Home&action=detail&id=<?php echo $spId; ?>">
                                                <i class="fa fa-shopping-basket"></i>
                                                <em>Add To Basket</em>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php } } ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--************************************
                Best Selling End
        *************************************-->

        <!--************************************
                Featured Item Start
        *************************************-->
        <section class="tg-bglight tg-haslayout">
            <div class="container">
                <div class="row">
                    <div class="tg-featureditm">
                        <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 hidden-sm hidden-xs">
                            <figure><img src="public/images/img-02.png" alt="image description"></figure>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8">
                            <div class="tg-featureditmcontent">
                                <div class="tg-themetagbox"><span class="tg-themetag">featured</span></div>
                                <div class="tg-booktitle">
                                    <h3><a href="javascript:void(0);">Combo Dầu Gội &amp; Sữa Tắm Chăm Sóc Toàn Diện</a></h3>
                                </div>
                                <span class="tg-bookwriter">Brand: <a href="javascript:void(0);">Dove</a></span>
                                <span class="tg-stars"><span></span></span>
                                <div class="tg-priceandbtn">
                                    <span class="tg-bookprice">
                                        <ins>259.000đ</ins>
                                        <del>299.000đ</del>
                                    </span>
                                    <a class="tg-btn tg-btnstyletwo tg-active" href="javascript:void(0);">
                                        <i class="fa fa-shopping-basket"></i>
                                        <em>Add To Basket</em>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--************************************
                Featured Item End
        *************************************-->

        <!--************************************
                New Release Start
        *************************************-->
        <section class="tg-sectionspace tg-haslayout">
            <div class="container">
                <div class="row">
                    <div class="tg-newrelease">
                        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                            <div class="tg-sectionhead">
                                <h2><span>Taste The New Spice</span>Sản phẩm mới</h2>
                            </div>
                            <div class="tg-description">
                                <p>Cập nhật các dòng dầu gội thảo dược, sữa tắm hương hoa và tinh dầu nước hoa mới nhất với công thức dịu nhẹ cho da và tóc.</p>
                            </div>
                            <div class="tg-btns">
                                <a class="tg-btn tg-active" href="javascript:void(0);">View All</a>
                                <a class="tg-btn" href="javascript:void(0);">Read More</a>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                            <div class="row">
                                <div class="tg-newreleasebooks">
                                    <div class="col-xs-4 col-sm-4 col-md-6 col-lg-4">
                                        <div class="tg-postbook">
                                            <figure class="tg-featureimg">
                                                <div class="tg-bookimg">
                                                    <div class="tg-frontcover"><img src="public/images/img-01.jpg" alt="image description"></div>
                                                    <div class="tg-backcover"><img src="public/images/img-01.jpg" alt="image description"></div>
                                                </div>
                                                <a class="tg-btnaddtowishlist" href="javascript:void(0);">
                                                    <i class="icon-heart"></i>
                                                    <span>add to wishlist</span>
                                                </a>
                                            </figure>
                                            <div class="tg-postbookcontent">
                                                <ul class="tg-bookscategories">
                                                    <li><a href="javascript:void(0);">Dầu gội</a></li>
                                                </ul>
                                                <div class="tg-booktitle">
                                                    <h3><a href="javascript:void(0);">Dầu gội phục hồi hư tổn</a></h3>
                                                </div>
                                                <span class="tg-bookwriter">Brand: <a href="javascript:void(0);">Dove</a></span>
                                                <span class="tg-stars"><span></span></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xs-4 col-sm-4 col-md-6 col-lg-4">
                                        <div class="tg-postbook">
                                            <figure class="tg-featureimg">
                                                <div class="tg-bookimg">
                                                    <div class="tg-frontcover"><img src="public/images/img-02.jpg" alt="image description"></div>
                                                    <div class="tg-backcover"><img src="public/images/img-02.jpg" alt="image description"></div>
                                                </div>
                                                <a class="tg-btnaddtowishlist" href="javascript:void(0);">
                                                    <i class="icon-heart"></i>
                                                    <span>add to wishlist</span>
                                                </a>
                                            </figure>
                                            <div class="tg-postbookcontent">
                                                <ul class="tg-bookscategories">
                                                    <li><a href="javascript:void(0);">Sữa tắm nam</a></li>
                                                </ul>
                                                <div class="tg-booktitle">
                                                    <h3><a href="javascript:void(0);">Sữa tắm Romano hương gỗ</a></h3>
                                                </div>
                                                <span class="tg-bookwriter">Brand: <a href="javascript:void(0);">Romano</a></span>
                                                <span class="tg-stars"><span></span></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xs-4 col-sm-4 col-md-3 col-lg-4 hidden-md">
                                        <div class="tg-postbook">
                                            <figure class="tg-featureimg">
                                                <div class="tg-bookimg">
                                                    <div class="tg-frontcover"><img src="public/images/img-03.jpg" alt="image description"></div>
                                                    <div class="tg-backcover"><img src="public/images/img-03.jpg" alt="image description"></div>
                                                </div>
                                                <a class="tg-btnaddtowishlist" href="javascript:void(0);">
                                                    <i class="icon-heart"></i>
                                                    <span>add to wishlist</span>
                                                </a>
                                            </figure>
                                            <div class="tg-postbookcontent">
                                                <ul class="tg-bookscategories">
                                                    <li><a href="javascript:void(0);">Thảo dược</a></li>
                                                </ul>
                                                <div class="tg-booktitle">
                                                    <h3><a href="javascript:void(0);">Dầu gội bưởi &amp; sả chanh</a></h3>
                                                </div>
                                                <span class="tg-bookwriter">Brand: <a href="javascript:void(0);">Sunsilk</a></span>
                                                <span class="tg-stars"><span></span></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--************************************
                New Release End
        *************************************-->

        <!--************************************
                Collection Count Start
        *************************************-->
        <section class="tg-parallax tg-bgcollectioncount tg-haslayout" data-z-index="-100" data-appear-top-offset="600" data-parallax="scroll" data-image-src="public/images/parallax/bgparallax-04.jpg">
            <div class="tg-sectionspace tg-collectioncount tg-haslayout">
                <div class="container">
                    <div class="row">
                        <div id="tg-collectioncounters" class="tg-collectioncounters">
                            <div class="tg-collectioncounter tg-drama">
                                <div class="tg-collectioncountericon">
                                    <i class="icon-bubble"></i>
                                </div>
                                <div class="tg-titlepluscounter">
                                    <h2>Dầu gội</h2>
                                    <h3 data-from="0" data-to="6179213" data-speed="8000" data-refresh-interval="50">6,179,213</h3>
                                </div>
                            </div>
                            <div class="tg-collectioncounter tg-horror">
                                <div class="tg-collectioncountericon">
                                    <i class="icon-heart-pulse"></i>
                                </div>
                                <div class="tg-titlepluscounter">
                                    <h2>Sữa tắm</h2>
                                    <h3 data-from="0" data-to="3121242" data-speed="8000" data-refresh-interval="50">3,121,242</h3>
                                </div>
                            </div>
                            <div class="tg-collectioncounter tg-romance">
                                <div class="tg-collectioncountericon">
                                    <i class="icon-heart"></i>
                                </div>
                                <div class="tg-titlepluscounter">
                                    <h2>Thảo dược</h2>
                                    <h3 data-from="0" data-to="2101012" data-speed="8000" data-refresh-interval="50">2,101,012</h3>
                                </div>
                            </div>
                            <div class="tg-collectioncounter tg-fashion">
                                <div class="tg-collectioncountericon">
                                    <i class="icon-star"></i>
                                </div>
                                <div class="tg-titlepluscounter">
                                    <h2>Tinh dầu</h2>
                                    <h3 data-from="0" data-to="1158245" data-speed="8000" data-refresh-interval="50">1,158,245</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--************************************
                Collection Count End
        *************************************-->

        <!--************************************
                Picked By Brand Start
        *************************************-->
        <section class="tg-sectionspace tg-haslayout">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <div class="tg-sectionhead">
                            <h2><span>Some Great Picks</span>Gợi ý theo thương hiệu</h2>
                            <a class="tg-btn" href="javascript:void(0);">View All</a>
                        </div>
                    </div>
                    <div id="tg-pickedbyauthorslider" class="tg-pickedbyauthor tg-pickedbyauthorslider owl-carousel">
                        <div class="item">
                            <div class="tg-postbook">
                                <figure class="tg-featureimg">
                                    <div class="tg-bookimg">
                                        <div class="tg-frontcover"><img src="public/images/img-01.jpg" alt="image description"></div>
                                    </div>
                                    <div class="tg-hovercontent">
                                        <div class="tg-description">
                                            <p>Nuôi dưỡng tóc mềm mượt và hỗ trợ giảm khô xơ sau mỗi lần gội.</p>
                                        </div>
                                        <strong class="tg-bookpage">Dung tích: 640g</strong>
                                        <strong class="tg-bookcategory">Danh mục: Dầu gội</strong>
                                        <strong class="tg-bookprice">Giá: 145.000đ</strong>
                                        <div class="tg-ratingbox"><span class="tg-stars"><span></span></span></div>
                                    </div>
                                </figure>
                                <div class="tg-postbookcontent">
                                    <div class="tg-booktitle">
                                        <h3><a href="javascript:void(0);">Dầu gội Dove phục hồi</a></h3>
                                    </div>
                                    <span class="tg-bookwriter">Brand: <a href="javascript:void(0);">Dove</a></span>
                                    <a class="tg-btn tg-btnstyletwo" href="javascript:void(0);">
                                        <i class="fa fa-shopping-basket"></i>
                                        <em>Add To Basket</em>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="tg-postbook">
                                <figure class="tg-featureimg">
                                    <div class="tg-bookimg">
                                        <div class="tg-frontcover"><img src="public/images/img-02.jpg" alt="image description"></div>
                                    </div>
                                    <div class="tg-hovercontent">
                                        <div class="tg-description">
                                            <p>Làm sạch sâu, mang lại cảm giác mát lạnh và lưu hương nam tính.</p>
                                        </div>
                                        <strong class="tg-bookpage">Dung tích: 650g</strong>
                                        <strong class="tg-bookcategory">Danh mục: Sữa tắm nam</strong>
                                        <strong class="tg-bookprice">Giá: 139.000đ</strong>
                                        <div class="tg-ratingbox"><span class="tg-stars"><span></span></span></div>
                                    </div>
                                </figure>
                                <div class="tg-postbookcontent">
                                    <div class="tg-booktitle">
                                        <h3><a href="javascript:void(0);">Sữa tắm Romano hương gỗ</a></h3>
                                    </div>
                                    <span class="tg-bookwriter">Brand: <a href="javascript:void(0);">Romano</a></span>
                                    <a class="tg-btn tg-btnstyletwo" href="javascript:void(0);">
                                        <i class="fa fa-shopping-basket"></i>
                                        <em>Add To Basket</em>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="tg-postbook">
                                <figure class="tg-featureimg">
                                    <div class="tg-bookimg">
                                        <div class="tg-frontcover"><img src="public/images/img-03.jpg" alt="image description"></div>
                                    </div>
                                    <div class="tg-hovercontent">
                                        <div class="tg-description">
                                            <p>Chiết xuất thảo dược thiên nhiên dịu nhẹ cho da đầu, giảm gãy rụng.</p>
                                        </div>
                                        <strong class="tg-bookpage">Dung tích: 500ml</strong>
                                        <strong class="tg-bookcategory">Danh mục: Thảo dược</strong>
                                        <strong class="tg-bookprice">Giá: 165.000đ</strong>
                                        <div class="tg-ratingbox"><span class="tg-stars"><span></span></span></div>
                                    </div>
                                </figure>
                                <div class="tg-postbookcontent">
                                    <div class="tg-booktitle">
                                        <h3><a href="javascript:void(0);">Dầu gội bưởi &amp; sả chanh</a></h3>
                                    </div>
                                    <span class="tg-bookwriter">Brand: <a href="javascript:void(0);">Sunsilk</a></span>
                                    <a class="tg-btn tg-btnstyletwo" href="javascript:void(0);">
                                        <i class="fa fa-shopping-basket"></i>
                                        <em>Add To Basket</em>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--************************************
                Picked By Brand End
        *************************************-->

        <!--************************************
                Testimonials Start
        *************************************-->
        <section class="tg-parallax tg-bgtestimonials tg-haslayout" data-z-index="-100" data-appear-top-offset="600" data-parallax="scroll" data-image-src="public/images/parallax/bgparallax-05.jpg">
            <div class="tg-sectionspace tg-haslayout">
                <div class="container">
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-8 col-lg-push-2">
                            <div id="tg-testimonialsslider" class="tg-testimonialsslider tg-testimonials owl-carousel">
                                <div class="item tg-testimonial">
                                    <figure><img src="public/images/author/imag-02.jpg" alt="image description"></figure>
                                    <blockquote><q>Sản phẩm chính hãng, giao hàng nhanh và mùi hương dễ chịu, dùng rất hợp cho cả gia đình.</q></blockquote>
                                    <div class="tg-testimonialauthor">
                                        <h3>Khách hàng thân thiết</h3>
                                        <span>ShampooStore</span>
                                    </div>
                                </div>
                                <div class="item tg-testimonial">
                                    <figure><img src="public/images/author/imag-02.jpg" alt="image description"></figure>
                                    <blockquote><q>Dầu gội thảo dược dịu nhẹ, dùng sau vài tuần thấy tóc bớt khô xơ và bồng bềnh hơn.</q></blockquote>
                                    <div class="tg-testimonialauthor">
                                        <h3>Minh Trang</h3>
                                        <span>Khách hàng mua sắm</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--************************************
                Testimonials End
        *************************************-->

        <!--************************************
                Call to Action Start
        *************************************-->
        <section class="tg-parallax tg-bgcalltoaction tg-haslayout" data-z-index="-100" data-appear-top-offset="600" data-parallax="scroll" data-image-src="public/images/parallax/bgparallax-06.jpg">
            <div class="tg-sectionspace tg-haslayout">
                <div class="container">
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <div class="tg-calltoaction">
                                <h2>Ưu đãi chăm sóc cơ thể mỗi tuần</h2>
                                <h3>Khám phá các combo dầu gội, sữa tắm và tinh dầu nước hoa với giá tốt nhất.</h3>
                                <a class="tg-btn tg-active" href="javascript:void(0);">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--************************************
                Call to Action End
        *************************************-->

        <!--************************************
                Latest News Start
        *************************************-->
        <section class="tg-sectionspace tg-haslayout">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <div class="tg-sectionhead">
                            <h2><span>Latest News &amp; Articles</span>Tin tức &amp; mẹo chăm sóc</h2>
                            <a class="tg-btn" href="javascript:void(0);">View All</a>
                        </div>
                    </div>
                    <div id="tg-postslider" class="tg-postslider tg-blogpost owl-carousel">
                        <article class="item tg-post">
                            <figure><a href="javascript:void(0);"><img src="public/images/blog/img-01.jpg" alt="image description"></a></figure>
                            <div class="tg-postcontent">
                                <ul class="tg-bookscategories">
                                    <li><a href="javascript:void(0);">Chăm sóc tóc</a></li>
                                </ul>
                                <div class="tg-themetagbox"><span class="tg-themetag">featured</span></div>
                                <div class="tg-posttitle">
                                    <h3><a href="javascript:void(0);">Cách chọn dầu gội phù hợp từng loại tóc</a></h3>
                                </div>
                                <span class="tg-bookwriter">By: <a href="javascript:void(0);">ShampooStore</a></span>
                                <ul class="tg-postmetadata">
                                    <li><a href="javascript:void(0);"><i class="fa fa-comment-o"></i><i>120 Comments</i></a></li>
                                    <li><a href="javascript:void(0);"><i class="fa fa-eye"></i><i>1,450 Views</i></a></li>
                                </ul>
                            </div>
                        </article>
                        <article class="item tg-post">
                            <figure><a href="javascript:void(0);"><img src="public/images/blog/img-02.jpg" alt="image description"></a></figure>
                            <div class="tg-postcontent">
                                <ul class="tg-bookscategories">
                                    <li><a href="javascript:void(0);">Chăm sóc da</a></li>
                                </ul>
                                <div class="tg-themetagbox"><span class="tg-themetag">featured</span></div>
                                <div class="tg-posttitle">
                                    <h3><a href="javascript:void(0);">Bí quyết giữ hương sữa tắm lâu suốt ngày dài</a></h3>
                                </div>
                                <span class="tg-bookwriter">By: <a href="javascript:void(0);">ShampooStore</a></span>
                                <ul class="tg-postmetadata">
                                    <li><a href="javascript:void(0);"><i class="fa fa-comment-o"></i><i>98 Comments</i></a></li>
                                    <li><a href="javascript:void(0);"><i class="fa fa-eye"></i><i>1,120 Views</i></a></li>
                                </ul>
                            </div>
                        </article>
                        <article class="item tg-post">
                            <figure><a href="javascript:void(0);"><img src="public/images/blog/img-03.jpg" alt="image description"></a></figure>
                            <div class="tg-postcontent">
                                <ul class="tg-bookscategories">
                                    <li><a href="javascript:void(0);">Thảo dược</a></li>
                                </ul>
                                <div class="tg-themetagbox"><span class="tg-themetag">featured</span></div>
                                <div class="tg-posttitle">
                                    <h3><a href="javascript:void(0);">Lợi ích của dầu gội thảo dược thiên nhiên</a></h3>
                                </div>
                                <span class="tg-bookwriter">By: <a href="javascript:void(0);">ShampooStore</a></span>
                                <ul class="tg-postmetadata">
                                    <li><a href="javascript:void(0);"><i class="fa fa-comment-o"></i><i>76 Comments</i></a></li>
                                    <li><a href="javascript:void(0);"><i class="fa fa-eye"></i><i>980 Views</i></a></li>
                                </ul>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>
        <!--************************************
                Latest News End
        *************************************-->
    </main>
    <!--************************************
            Main End
    *************************************-->

    <?php require_once 'view/partials/footer.php'; ?>
</div>
<!--************************************
        Wrapper End
*************************************-->
