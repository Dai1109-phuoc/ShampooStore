<?php
// Lấy toàn bộ sản phẩm một lần để dùng cho cả slider và các khối giới thiệu
$result = $result->fetchAll(PDO::FETCH_ASSOC);
$giaSP  = array_column($result, 'price', 'shampoo_id');
$gia = function ($id) use ($giaSP) {
    return isset($giaSP[$id]) ? number_format($giaSP[$id], 0, ',', '.') . 'đ' : 'Liên hệ';
};
?>
<!--************************************
        Wrapper Start
*************************************-->
<div id="tg-wrapper" class="tg-wrapper tg-haslayout">
    <!--************************************
            Header Start
    *************************************-->
    <header id="tg-header" class="tg-header tg-headervtwo tg-haslayout">
        <div class="tg-topbar">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <ul class="tg-addnav">
                            <li>
                                <a href="javascript:void(0);">
                                    <i class="icon-envelope"></i>
                                    <em>Contact</em>
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0);">
                                    <i class="icon-question-circle"></i>
                                    <em>Help</em>
                                </a>
                            </li>
                        </ul>
                        <div class = "tg-userlogin">
                            <?php if (isset($_SESSION['check'])) { ?>
                                <span>Xin chào, <strong><?php echo $_SESSION['check']; ?></strong></span>
                                <?php if (($_SESSION['permission'] ?? '') === 'admin' || $_SESSION['check'] === 'admin') {?>
                                    | <a href="?controller=Admin&action=index">Trang quản trị</a>
                                <?php } ?>
                                | <a href="?controller=User&action=logout">Đăng xuất</a>
                            <?php } else { ?>
                                <a href="?controller=User&action=login">Đăng nhập</a> | 
                                <a href="?controller=User&action=register">Đăng ký</a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tg-middlecontainer">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <strong class="tg-logo"><a href="index.php"><img src="public/images/logo.png" alt="ShampooStore"></a></strong>
                        <div class="tg-searchbox">
                            <form class="tg-formtheme tg-formsearch" method="get" action="index.php">
                                <input type="hidden" name="controller" value="Home">
                                <input type="hidden" name="action" value="search">
                                <fieldset>
                                    <input type="text" name="keyword" class="typeahead form-control" value="<?php echo htmlspecialchars(is_string($_GET['keyword'] ?? null) ? $_GET['keyword'] : '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Tìm dầu gội, sữa tắm, ...">
                                    <button type="submit" class="tg-btn">Search</button>
                                </fieldset>
                                <a href="javascript:void(0);">+ Advanced Search</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tg-navigationarea">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <div class="tg-navigationholder">
                            <nav id="tg-nav" class="tg-nav">
                                <div class="navbar-header">
                                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#tg-navigation" aria-expanded="false">
                                        <span class="sr-only">Toggle navigation</span>
                                        <span class="icon-bar"></span>
                                        <span class="icon-bar"></span>
                                        <span class="icon-bar"></span>
                                    </button>
                                </div>
                                <div id="tg-navigation" class="collapse navbar-collapse tg-navigation">
                                    <?php require 'view/partials/main_nav.php'; ?>
                                </div>
                            </nav>
                            <div class="tg-wishlistandcart">
                                <?php include "view/home/miniwishlist.php"; ?>
                                <?php include "view/home/minicart.php"; ?>
                                <div class="dropdown tg-themedropdown tg-currencydropdown">
                                    <a href="javascript:void(0);" id="tg-currenty" class="tg-btnthemedropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <span>VND</span>
                                    </a>
                                    <ul class="dropdown-menu tg-themedropdownmenu" aria-labelledby="tg-currenty">
                                        <li>
                                            <a href="javascript:void(0);">
                                                <i>₫</i>
                                                <span>Việt Nam Đồng</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);">
                                                <i>$</i>
                                                <span>Us Dollar</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);">
                                                <i>€</i>
                                                <span>Euro</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!--************************************
            Header End
    *************************************-->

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
                            <figure><a href="?controller=Home&action=detail&id=SP19"><img src="public/images/img-02.png" alt="image description"></a></figure>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8">
                            <div class="tg-featureditmcontent">
                                <div class="tg-themetagbox"><span class="tg-themetag">featured</span></div>
                                <div class="tg-booktitle">
                                    <h3><a href="?controller=Home&action=detail&id=SP19">Combo Dầu Gội &amp; Sữa Tắm Chăm Sóc Toàn Diện</a></h3>
                                </div>
                                <span class="tg-bookwriter">Brand: <a href="javascript:void(0);">Dove</a></span>
                                <span class="tg-stars"><span></span></span>
                                <div class="tg-priceandbtn">
                                    <span class="tg-bookprice">
                                        <ins><?php echo $gia('SP19'); ?></ins>
                                        <del>299.000đ</del>
                                    </span>
                                    <a class="tg-btn tg-btnstyletwo tg-active" href="?controller=Home&action=detail&id=SP19">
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
                                                    <div class="tg-frontcover"><a href="?controller=Home&action=detail&id=SP13"><img src="public/images/blog/img-01.jpg" alt="image description"></a></div>
                                                    <div class="tg-backcover"><a href="?controller=Home&action=detail&id=SP13"><img src="public/images/blog/img-01.jpg" alt="image description"></a></div>
                                                </div>
                                                <a class="tg-btnaddtowishlist" href="?controller=Home&action=toggleWishlist&id=SP13">
                                                    <i class="icon-heart"></i>
                                                    <span>add to wishlist</span>
                                                </a>
                                            </figure>
                                            <div class="tg-postbookcontent">
                                                <ul class="tg-bookscategories">
                                                    <li><a href="javascript:void(0);">Dầu gội</a></li>
                                                </ul>
                                                <div class="tg-booktitle">
                                                    <h3><a href="?controller=Home&action=detail&id=SP13">Dầu gội phục hồi hư tổn</a></h3>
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
                                                    <div class="tg-frontcover"><a href="?controller=Home&action=detail&id=SP14"><img src="public/images/blog/img-02.jpg" alt="image description"></a></div>
                                                    <div class="tg-backcover"><a href="?controller=Home&action=detail&id=SP14"><img src="public/images/blog/img-02.jpg" alt="image description"></a></div>
                                                </div>
                                                <a class="tg-btnaddtowishlist" href="?controller=Home&action=toggleWishlist&id=SP14">
                                                    <i class="icon-heart"></i>
                                                    <span>add to wishlist</span>
                                                </a>
                                            </figure>
                                            <div class="tg-postbookcontent">
                                                <ul class="tg-bookscategories">
                                                    <li><a href="javascript:void(0);">Sữa tắm nam</a></li>
                                                </ul>
                                                <div class="tg-booktitle">
                                                    <h3><a href="?controller=Home&action=detail&id=SP14">Sữa tắm Romano</a></h3>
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
                                                    <div class="tg-frontcover"><a href="?controller=Home&action=detail&id=SP15"><img src="public/images/blog/img-03.jpg" alt="image description"></a></div>
                                                    <div class="tg-backcover"><a href="?controller=Home&action=detail&id=SP15"><img src="public/images/blog/img-03.jpg" alt="image description"></a></div>
                                                </div>
                                                <a class="tg-btnaddtowishlist" href="?controller=Home&action=toggleWishlist&id=SP15">
                                                    <i class="icon-heart"></i>
                                                    <span>add to wishlist</span>
                                                </a>
                                            </figure>
                                            <div class="tg-postbookcontent">
                                                <ul class="tg-bookscategories">
                                                    <li><a href="javascript:void(0);">Thảo dược</a></li>
                                                </ul>
                                                <div class="tg-booktitle">
                                                    <h3><a href="?controller=Home&action=detail&id=SP15">Dầu gội bưởi</a></h3>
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
                                        <div class="tg-frontcover"><a href="?controller=Home&action=detail&id=SP16"><img src="public/images/blog/img-04.jpg" alt="image description"></a></div>
                                    </div>
                                    <div class="tg-hovercontent">
                                        <div class="tg-description">
                                            
                                        </div>
                                        <strong class="tg-bookpage">Dung tích: 280g</strong>
                                        <strong class="tg-bookcategory">Danh mục: Da mặt </strong>
                                        <strong class="tg-bookprice">Giá: <?php echo $gia('SP16'); ?></strong>
                                        <div class="tg-ratingbox"><span class="tg-stars"><span></span></span></div>
                                    </div>
                                </figure>
                                <div class="tg-postbookcontent">
                                    <div class="tg-booktitle">
                                        <h3><a href="?controller=Home&action=detail&id=SP16">Tẩy Tế Bào Chết Dove Hoa Anh Đào</a></h3>
                                    </div>
                                    <span class="tg-bookwriter">Brand: <a href="javascript:void(0);">Dove</a></span>
                                    <a class="tg-btn tg-btnstyletwo" href="?controller=Home&action=detail&id=SP16">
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
                                        <div class="tg-frontcover"><a href="?controller=Home&action=detail&id=SP17"><img src="public/images/blog/img-06.jpg" alt="image description"></a></div>
                                    </div>
                                    <div class="tg-hovercontent">
                                        <div class="tg-description">
                                           
                                        </div>
                                        <strong class="tg-bookpage">Dung tích: 50ml</strong>
                                        <strong class="tg-bookcategory">Danh mục: Lăng nách</strong>
                                        <strong class="tg-bookprice">Giá: <?php echo $gia('SP17'); ?></strong>
                                        <div class="tg-ratingbox"><span class="tg-stars"><span></span></span></div>
                                    </div>
                                </figure>
                                <div class="tg-postbookcontent">
                                    <div class="tg-booktitle">
                                        <h3><a href="?controller=Home&action=detail&id=SP17">Lăn Khử Mùi Romano Classic</a></h3>
                                    </div>
                                    <span class="tg-bookwriter">Brand: <a href="javascript:void(0);">Romano</a></span>
                                    <a class="tg-btn tg-btnstyletwo" href="?controller=Home&action=detail&id=SP17">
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
                                        <div class="tg-frontcover"><a href="?controller=Home&action=detail&id=SP18"><img src="public/images/blog/img-05.jpg" alt="image description"></a></div>
                                    </div>
                                    <div class="tg-hovercontent">
                                        <div class="tg-description">
                                            
                                        </div>
                                        <strong class="tg-bookpage">Dung tích: 631ml</strong>
                                        <strong class="tg-bookcategory">Danh mục: Dầu gội</strong>
                                        <strong class="tg-bookprice">Giá: <?php echo $gia('SP18'); ?></strong>
                                        <div class="tg-ratingbox"><span class="tg-stars"><span></span></span></div>
                                    </div>
                                </figure>
                                <div class="tg-postbookcontent">
                                    <div class="tg-booktitle">
                                        <h3><a href="?controller=Home&action=detail&id=SP18">Dầu gội </a></h3>
                                    </div>
                                    <span class="tg-bookwriter">Brand: <a href="javascript:void(0);">Sunsilk</a></span>
                                    <a class="tg-btn tg-btnstyletwo" href="?controller=Home&action=detail&id=SP18">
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
        <section class="tg-parallax tg-bgtestimonials tg-haslayout" data-z-index="-100" data-appear-top-offset="600" data-parallax="scroll" data-image-src="public/images/parallax/bgparallax-04.jpg">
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
                            <figure><a href="javascript:void(0);"><img src="public/images/blog/img-07.jpg" alt="image description"></a></figure>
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
                            <figure><a href="javascript:void(0);"><img src="public/images/blog/img-08.jpg" alt="image description"></a></figure>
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
                            <figure><a href="javascript:void(0);"><img src="public/images/blog/img-09.jpg" alt="image description"></a></figure>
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
