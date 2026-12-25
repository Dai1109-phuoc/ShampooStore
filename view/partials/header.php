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