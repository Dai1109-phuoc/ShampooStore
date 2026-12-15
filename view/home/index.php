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
                                    | a href="?controller=Admin&action=index">Trang quản trị</a>
                                <?php } ?>
                                | <a href="?controller=dangnhap&action=logout">Đăng xuất</a>
                            <?php } else { ?>
                                <a href="?controller=dangnhap&action=login">Đăng nhập</a> | 
                                <a href="?controller=dangnhap&action=register">Đăng ký</a>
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
                            <form class="tg-formtheme tg-formsearch">
                                <fieldset>
                                    <input type="text" name="search" class="typeahead form-control" placeholder="Tìm dầu gội, sữa tắm, ...">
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
                                    <ul>
                                        <li class="menu-item-has-children menu-item-has-mega-menu">
                                            <a href="javascript:void(0);">Tất cả danh mục</a>
                                            <div class="mega-menu">
                                                <ul class="tg-themetabnav" role="tablist">
                                                    <li role="presentation" class="active">
                                                        <a href="#dg" aria-controls="dg" role="tab" data-toggle="tab">Dầu gội</a>
                                                    </li>
                                                    <li role="presentation">
                                                        <a href="#st" aria-controls="st" role="tab" data-toggle="tab">Sữa tắm</a>
                                                    </li>
                                                    <li role="presentation">
                                                        <a href="#ddvs" aria-controls="ddvs" role="tab" data-toggle="tab">Dung dịch vệ sinh</a>
                                                    </li>
                                                    <li role="presentation">
                                                        <a href="#tdnh" aria-controls="tdnh" role="tab" data-toggle="tab">Tinh dầu nước hoa</a>
                                                    </li>
                                                    <li role="presentation">
                                                        <a href="#dgtd" aria-controls="dgtd" role="tab" data-toggle="tab">Dầu gội thảo dược</a>
                                                    </li>
                                                    <li role="presentation">
                                                        <a href="#stn" aria-controls="stn" role="tab" data-toggle="tab">Sữa tắm nam</a>
                                                    </li>
                                                    <li role="presentation">
                                                        <a href="#sthh" aria-controls="sthh" role="tab" data-toggle="tab">Sữa tắm hương hoa</a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content tg-themetabcontent">
                                                    <div role="tabpanel" class="tab-pane active" id="dg">
                                                        <ul>
                                                            <li>
                                                                <div class="tg-linkstitle">
                                                                    <h2>Thương hiệu phổ biến</h2>
                                                                </div>
                                                                <ul>
                                                                    <li><a href="javascript:void(0);">Dove</a></li>
                                                                    <li><a href="javascript:void(0);">Head & Shoulders</a></li>
                                                                    <li><a href="javascript:void(0);">Pantene</a></li>
                                                                    <li><a href="javascript:void(0);">Sunsilk</a></li>
                                                                    <li><a href="javascript:void(0);">Tresemme</a></li>
                                                                </ul>
                                                                <a class="tg-btnviewall" href="javascript:void(0);">View All</a>
                                                            </li>
                                                            <li>
                                                                <div class="tg-linkstitle">
                                                                    <h2>Chăm sóc tóc</h2>
                                                                </div>
                                                                <ul>
                                                                    <li><a href="javascript:void(0);">Trị gàu & ngứa</a></li>
                                                                    <li><a href="javascript:void(0);">Dưỡng tóc mềm mượt</a></li>
                                                                    <li><a href="javascript:void(0);">Phục hồi tóc hư tổn</a></li>
                                                                    <li><a href="javascript:void(0);">Ngăn rụng tóc</a></li>
                                                                    <li><a href="javascript:void(0);">Dầu gội thảo dược</a></li>
                                                                </ul>
                                                                <a class="tg-btnviewall" href="javascript:void(0);">View All</a>
                                                            </li>
                                                            <li>
                                                                <div class="tg-linkstitle">
                                                                    <h2>Nhu cầu khác</h2>
                                                                </div>
                                                                <ul>
                                                                    <li><a href="javascript:void(0);">Sữa tắm dưỡng ẩm</a></li>
                                                                    <li><a href="javascript:void(0);">Sữa tắm nam</a></li>
                                                                    <li><a href="javascript:void(0);">Sữa tắm hương hoa</a></li>
                                                                    <li><a href="javascript:void(0);">Tinh dầu nước hoa</a></li>
                                                                    <li><a href="javascript:void(0);">Dung dịch vệ sinh</a></li>
                                                                </ul>
                                                                <a class="tg-btnviewall" href="javascript:void(0);">View All</a>
                                                            </li>
                                                        </ul>
                                                        <ul>
                                                            <li>
                                                                <figure><img src="public/images/img-01.png" alt="image description"></figure>
                                                                <div class="tg-textbox">
                                                                    <h3>More Than<span>500+</span>Sản phẩm chăm sóc tóc & cơ thể</h3>
                                                                    <div class="tg-description">
                                                                        <p>Đa dạng dầu gội, sữa tắm và sản phẩm chăm sóc cá nhân chính hãng cho cả gia đình.</p>
                                                                    </div>
                                                                    <a class="tg-btn" href="javascript:void(0);">view all</a>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div role="tabpanel" class="tab-pane" id="st">
                                                        <ul>
                                                            <li>
                                                                <div class="tg-linkstitle">
                                                                    <h2>Thương hiệu phổ biến</h2>
                                                                </div>
                                                                <ul>
                                                                    <li><a href="javascript:void(0);">Dove</a></li>
                                                                    <li><a href="javascript:void(0);">Hazeline</a></li>
                                                                    <li><a href="javascript:void(0);">Enchanteur</a></li>
                                                                    <li><a href="javascript:void(0);">Lifebuoy</a></li>
                                                                    <li><a href="javascript:void(0);">Romano</a></li>
                                                                </ul>
                                                                <a class="tg-btnviewall" href="javascript:void(0);">View All</a>
                                                            </li>
                                                            <li>
                                                                <div class="tg-linkstitle">
                                                                    <h2>Dòng sữa tắm</h2>
                                                                </div>
                                                                <ul>
                                                                    <li><a href="javascript:void(0);">Sữa tắm dưỡng ẩm</a></li>
                                                                    <li><a href="javascript:void(0);">Sữa tắm nam</a></li>
                                                                    <li><a href="javascript:void(0);">Sữa tắm hương hoa</a></li>
                                                                    <li><a href="javascript:void(0);">Sữa tắm dưỡng da</a></li>
                                                                    <li><a href="javascript:void(0);">Sữa tắm thư giãn</a></li>
                                                                </ul>
                                                                <a class="tg-btnviewall" href="javascript:void(0);">View All</a>
                                                            </li>
                                                            <li>
                                                                <div class="tg-linkstitle">
                                                                    <h2>Chăm sóc đi kèm</h2>
                                                                </div>
                                                                <ul>
                                                                    <li><a href="javascript:void(0);">Dầu gội</a></li>
                                                                    <li><a href="javascript:void(0);">Dầu gội thảo dược</a></li>
                                                                    <li><a href="javascript:void(0);">Dung dịch vệ sinh</a></li>
                                                                    <li><a href="javascript:void(0);">Tinh dầu nước hoa</a></li>
                                                                    <li><a href="javascript:void(0);">Combo tắm gội</a></li>
                                                                </ul>
                                                                <a class="tg-btnviewall" href="javascript:void(0);">View All</a>
                                                            </li>
                                                        </ul>
                                                        <ul>
                                                            <li>
                                                                <figure><img src="public/images/img-01.png" alt="image description"></figure>
                                                                <div class="tg-textbox">
                                                                    <h3>More Than<span>500+</span>Sản phẩm chăm sóc tóc & cơ thể</h3>
                                                                    <div class="tg-description">
                                                                        <p>Đa dạng dầu gội, sữa tắm và sản phẩm chăm sóc cá nhân chính hãng cho cả gia đình.</p>
                                                                    </div>
                                                                    <a class="tg-btn" href="javascript:void(0);">view all</a>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div role="tabpanel" class="tab-pane" id="ddvs">
                                                        <ul>
                                                            <li>
                                                                <div class="tg-linkstitle">
                                                                    <h2>Công dụng chính</h2>
                                                                </div>
                                                                <ul>
                                                                    <li><a href="javascript:void(0);">Dịu nhẹ hằng ngày</a></li>
                                                                    <li><a href="javascript:void(0);">Cân bằng độ pH</a></li>
                                                                    <li><a href="javascript:void(0);">Khử mùi & làm mát</a></li>
                                                                    <li><a href="javascript:void(0);">Dưỡng ẩm làm dịu</a></li>
                                                                    <li><a href="javascript:void(0);">Hỗ trợ giảm ngứa rát</a></li>
                                                                </ul>
                                                                <a class="tg-btnviewall" href="javascript:void(0);">View All</a>
                                                            </li>
                                                            <li>
                                                                <div class="tg-linkstitle">
                                                                    <h2>Thành phần & hương</h2>
                                                                </div>
                                                                <ul>
                                                                    <li><a href="javascript:void(0);">Chiết xuất trầu không</a></li>
                                                                    <li><a href="javascript:void(0);">Lô hội & cúc la mã</a></li>
                                                                    <li><a href="javascript:void(0);">Trà xanh kháng khuẩn</a></li>
                                                                    <li><a href="javascript:void(0);">Hương thảo mộc nhẹ</a></li>
                                                                    <li><a href="javascript:void(0);">Không xà phòng / Dịu nhẹ</a></li>
                                                                </ul>
                                                                <a class="tg-btnviewall" href="javascript:void(0);">View All</a>
                                                            </li>
                                                            <li>
                                                                <div class="tg-linkstitle">
                                                                    <h2>Danh mục liên quan</h2>
                                                                </div>
                                                                <ul>
                                                                    <li><a href="javascript:void(0);">Sữa tắm</a></li>
                                                                    <li><a href="javascript:void(0);">Sữa tắm hương hoa</a></li>
                                                                    <li><a href="javascript:void(0);">Dầu gội</a></li>
                                                                    <li><a href="javascript:void(0);">Dầu gội thảo dược</a></li>
                                                                    <li><a href="javascript:void(0);">Tinh dầu nước hoa</a></li>
                                                                </ul>
                                                                <a class="tg-btnviewall" href="javascript:void(0);">View All</a>
                                                            </li>
                                                        </ul>
                                                        <ul>
                                                            <li>
                                                                <figure><img src="public/images/img-01.png" alt="image description"></figure>
                                                                <div class="tg-textbox">
                                                                    <h3>More Than<span>500+</span>Sản phẩm chăm sóc tóc & cơ thể</h3>
                                                                    <div class="tg-description">
                                                                        <p>Sản phẩm vệ sinh dịu nhẹ, an toàn và phù hợp sử dụng mỗi ngày.</p>
                                                                    </div>
                                                                    <a class="tg-btn" href="javascript:void(0);">view all</a>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div role="tabpanel" class="tab-pane" id="tdnh">
                                                        <ul>
                                                            <li>
                                                                <div class="tg-linkstitle">
                                                                    <h2>Thương hiệu tinh dầu</h2>
                                                                </div>
                                                                <ul>
                                                                    <li><a href="javascript:void(0);">Dior</a></li>
                                                                    <li><a href="javascript:void(0);">Chanel</a></li>
                                                                    <li><a href="javascript:void(0);">Gucci</a></li>
                                                                    <li><a href="javascript:void(0);">Romano</a></li>
                                                                    <li><a href="javascript:void(0);">X-Men</a></li>
                                                                </ul>
                                                                <a class="tg-btnviewall" href="javascript:void(0);">View All</a>
                                                            </li>
                                                            <li>
                                                                <div class="tg-linkstitle">
                                                                    <h2>Nhóm hương nổi bật</h2>
                                                                </div>
                                                                <ul>
                                                                    <li><a href="javascript:void(0);">Hương gỗ trầm ấm</a></li>
                                                                    <li><a href="javascript:void(0);">Hương hoa thanh mát</a></li>
                                                                    <li><a href="javascript:void(0);">Hương cam chanh tươi</a></li>
                                                                    <li><a href="javascript:void(0);">Hương vani ngọt ngào</a></li>
                                                                    <li><a href="javascript:void(0);">Hương thảo mộc unisex</a></li>
                                                                </ul>
                                                                <a class="tg-btnviewall" href="javascript:void(0);">View All</a>
                                                            </li>
                                                            <li>
                                                                <div class="tg-linkstitle">
                                                                    <h2>Không gian & cách dùng</h2>
                                                                </div>
                                                                <ul>
                                                                    <li><a href="javascript:void(0);">Thơm cơ thể & quần áo</a></li>
                                                                    <li><a href="javascript:void(0);">Thơm phòng ngủ</a></li>
                                                                    <li><a href="javascript:void(0);">Thơm phòng khách</a></li>
                                                                    <li><a href="javascript:void(0);">Thơm tủ quần áo</a></li>
                                                                    <li><a href="javascript:void(0);">Dùng hằng ngày / đi tiệc</a></li>
                                                                </ul>
                                                                <a class="tg-btnviewall" href="javascript:void(0);">View All</a>
                                                            </li>
                                                        </ul>
                                                        <ul>
                                                            <li>
                                                                <figure><img src="public/images/img-01.png" alt="image description"></figure>
                                                                <div class="tg-textbox">
                                                                    <h3>More Than<span>500+</span>Sản phẩm chăm sóc tóc & cơ thể</h3>
                                                                    <div class="tg-description">
                                                                        <p>Tinh dầu nước hoa đậm đặc, lưu hương bền lâu cho cơ thể và không gian sống.</p>
                                                                    </div>
                                                                    <a class="tg-btn" href="javascript:void(0);">view all</a>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div role="tabpanel" class="tab-pane" id="dgtd">
                                                        <ul>
                                                            <li>
                                                                <div class="tg-linkstitle">
                                                                    <h2>Thảo dược tự nhiên</h2>
                                                                </div>
                                                                <ul>
                                                                    <li><a href="javascript:void(0);">Bồ kết & hương nhu</a></li>
                                                                    <li><a href="javascript:void(0);">Bưởi & sả chanh</a></li>
                                                                    <li><a href="javascript:void(0);">Gừng & hà thủ ô</a></li>
                                                                    <li><a href="javascript:void(0);">Nha đam & trà xanh</a></li>
                                                                    <li><a href="javascript:void(0);">Hương thảo & bạc hà</a></li>
                                                                </ul>
                                                                <a class="tg-btnviewall" href="javascript:void(0);">View All</a>
                                                            </li>
                                                            <li>
                                                                <div class="tg-linkstitle">
                                                                    <h2>Hiệu quả chăm tóc</h2>
                                                                </div>
                                                                <ul>
                                                                    <li><a href="javascript:void(0);">Giảm gãy rụng tóc</a></li>
                                                                    <li><a href="javascript:void(0);">Sạch gàu dịu nhẹ</a></li>
                                                                    <li><a href="javascript:void(0);">Giúp tóc dày bồng</a></li>
                                                                    <li><a href="javascript:void(0);">Nuôi dưỡng da đầu</a></li>
                                                                    <li><a href="javascript:void(0);">Dịu nhẹ ít kích ứng</a></li>
                                                                </ul>
                                                                <a class="tg-btnviewall" href="javascript:void(0);">View All</a>
                                                            </li>
                                                            <li>
                                                                <div class="tg-linkstitle">
                                                                    <h2>Danh mục liên quan</h2>
                                                                </div>
                                                                <ul>
                                                                    <li><a href="javascript:void(0);">Dầu gội</a></li>
                                                                    <li><a href="javascript:void(0);">Sữa tắm</a></li>
                                                                    <li><a href="javascript:void(0);">Sữa tắm hương hoa</a></li>
                                                                    <li><a href="javascript:void(0);">Tinh dầu nước hoa</a></li>
                                                                    <li><a href="javascript:void(0);">Dung dịch vệ sinh</a></li>
                                                                </ul>
                                                                <a class="tg-btnviewall" href="javascript:void(0);">View All</a>
                                                            </li>
                                                        </ul>
                                                        <ul>
                                                            <li>
                                                                <figure><img src="public/images/img-01.png" alt="image description"></figure>
                                                                <div class="tg-textbox">
                                                                    <h3>More Than<span>500+</span>Sản phẩm chăm sóc tóc & cơ thể</h3>
                                                                    <div class="tg-description">
                                                                        <p>Dầu gội chiết xuất thảo dược lành tính, chăm sóc tóc và da đầu êm dịu.</p>
                                                                    </div>
                                                                    <a class="tg-btn" href="javascript:void(0);">view all</a>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div role="tabpanel" class="tab-pane" id="stn">
                                                        <ul>
                                                            <li>
                                                                <div class="tg-linkstitle">
                                                                    <h2>Thương hiệu cho nam</h2>
                                                                </div>
                                                                <ul>
                                                                    <li><a href="javascript:void(0);">Romano</a></li>
                                                                    <li><a href="javascript:void(0);">X-Men</a></li>
                                                                    <li><a href="javascript:void(0);">Dove Men</a></li>
                                                                    <li><a href="javascript:void(0);">Head & Shoulder</a></li>
                                                                    <li><a href="javascript:void(0);">Lynx</a></li>
                                                                </ul>
                                                                <a class="tg-btnviewall" href="javascript:void(0);">View All</a>
                                                            </li>
                                                            <li>
                                                                <div class="tg-linkstitle">
                                                                    <h2>Phong cách & hương</h2>
                                                                </div>
                                                                <ul>
                                                                    <li><a href="javascript:void(0);">Hương gỗ nam tính</a></li>
                                                                    <li><a href="javascript:void(0);">Hương bạc hà mát lạnh</a></li>
                                                                    <li><a href="javascript:void(0);">Hương thảo mộc mạnh mẽ</a></li>
                                                                    <li><a href="javascript:void(0);">Hương trầm ấm áp</a></li>
                                                                    <li><a href="javascript:void(0);">Khử mùi & sảng khoái</a></li>
                                                                </ul>
                                                                <a class="tg-btnviewall" href="javascript:void(0);">View All</a>
                                                            </li>
                                                            <li>
                                                                <div class="tg-linkstitle">
                                                                    <h2>Danh mục liên quan</h2>
                                                                </div>
                                                                <ul>
                                                                    <li><a href="javascript:void(0);">Dầu gội</a></li>
                                                                    <li><a href="javascript:void(0);">Dầu gội thảo dược</a></li>
                                                                    <li><a href="javascript:void(0);">Sữa tắm</a></li>
                                                                    <li><a href="javascript:void(0);">Sữa tắm hương hoa</a></li>
                                                                    <li><a href="javascript:void(0);">Tinh dầu nước hoa</a></li>
                                                                </ul>
                                                                <a class="tg-btnviewall" href="javascript:void(0);">View All</a>
                                                            </li>
                                                        </ul>
                                                        <ul>
                                                            <li>
                                                                <figure><img src="public/images/img-01.png" alt="image description"></figure>
                                                                <div class="tg-textbox">
                                                                    <h3>More Than<span>500+</span>Sản phẩm chăm sóc tóc & cơ thể</h3>
                                                                    <div class="tg-description">
                                                                        <p>Sữa tắm dành cho nam giúp làm sạch sâu, mát lạnh và giữ hương bền bỉ.</p>
                                                                    </div>
                                                                    <a class="tg-btn" href="javascript:void(0);">view all</a>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div role="tabpanel" class="tab-pane" id="sthh">
                                                        <ul>
                                                            <li>
                                                                <div class="tg-linkstitle">
                                                                    <h2>Thương hiệu nổi bật</h2>
                                                                </div>
                                                                <ul>
                                                                    <li><a href="javascript:void(0);">Dove</a></li>
                                                                    <li><a href="javascript:void(0);">Chanel</a></li>
                                                                    <li><a href="javascript:void(0);">Dior</a></li>
                                                                    <li><a href="javascript:void(0);">Gucci</a></li>
                                                                    <li><a href="javascript:void(0);">Sunsilk</a></li>
                                                                </ul>
                                                                <a class="tg-btnviewall" href="javascript:void(0);">View All</a>
                                                            </li>
                                                            <li>
                                                                <div class="tg-linkstitle">
                                                                    <h2>Nhóm hương hoa</h2>
                                                                </div>
                                                                <ul>
                                                                    <li><a href="javascript:void(0);">Hương hoa hồng quyến rũ</a></li>
                                                                    <li><a href="javascript:void(0);">Hương hoa nhài thanh khiết</a></li>
                                                                    <li><a href="javascript:void(0);">Hương oải hương thư giãn</a></li>
                                                                    <li><a href="javascript:void(0);">Hương hoa anh đào dịu ngọt</a></li>
                                                                    <li><a href="javascript:void(0);">Hương hoa cỏ mùa xuân</a></li>
                                                                </ul>
                                                                <a class="tg-btnviewall" href="javascript:void(0);">View All</a>
                                                            </li>
                                                            <li>
                                                                <div class="tg-linkstitle">
                                                                    <h2>Danh mục liên quan</h2>
                                                                </div>
                                                                <ul>
                                                                    <li><a href="javascript:void(0);">Sữa tắm</a></li>
                                                                    <li><a href="javascript:void(0);">Sữa tắm nam</a></li>
                                                                    <li><a href="javascript:void(0);">Tinh dầu nước hoa</a></li>
                                                                    <li><a href="javascript:void(0);">Dầu gội</a></li>
                                                                    <li><a href="javascript:void(0);">Dung dịch vệ sinh</a></li>
                                                                </ul>
                                                                <a class="tg-btnviewall" href="javascript:void(0);">View All</a>
                                                            </li>
                                                        </ul>
                                                        <ul>
                                                            <li>
                                                                <figure><img src="public/images/img-01.png" alt="image description"></figure>
                                                                <div class="tg-textbox">
                                                                    <h3>More Than<span>500+</span>Sản phẩm chăm sóc tóc & cơ thể</h3>
                                                                    <div class="tg-description">
                                                                        <p>Sữa tắm hương hoa dịu ngọt, dưỡng ẩm mềm mịn và lưu hương suốt ngày dài.</p>
                                                                    </div>
                                                                    <a class="tg-btn" href="javascript:void(0);">view all</a>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="menu-item-has-children current-menu-item">
                                            <a href="index.php">Trang chủ</a>
                                            <ul class="sub-menu">
                                                <li><a href="javascript:void(0);">Sản phẩm mới</a></li>
                                                <li><a href="javascript:void(0);">Combo tắm gội</a></li>
                                                <li><a href="javascript:void(0);">Hàng chính hãng</a></li>
                                            </ul>
                                        </li>
                                        <li class="menu-item-has-children">
                                            <a href="javascript:void(0);">Thương hiệu</a>
                                            <ul class="sub-menu">
                                                <li><a href="javascript:void(0);">Danh sách thương hiệu</a></li>
                                                <li><a href="javascript:void(0);">Thương hiệu nổi bật</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="javascript:void(0);">Bán chạy</a></li>
                                        <li><a href="javascript:void(0);">Khuyến mãi tuần</a></li>
                                        <li class="menu-item-has-children">
                                            <a href="javascript:void(0);">Tin tức</a>
                                            <ul class="sub-menu">
                                                <li><a href="javascript:void(0);">Tất cả tin tức</a></li>
                                                <li><a href="javascript:void(0);">Mẹo làm đẹp & chăm sóc</a></li>
                                                <li><a href="javascript:void(0);">Chi tiết tin tức</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="javascript:void(0);">Contact</a></li>
                                        <li class="menu-item-has-children">
                                            <a href="javascript:void(0);"><i class="icon-menu"></i></a>
                                            <ul class="sub-menu">
                                                <li class="menu-item-has-children">
                                                    <a href="javascript:void(0);">Products</a>
                                                    <ul class="sub-menu">
                                                        <li><a href="javascript:void(0);">Products</a></li>
                                                        <li><a href="javascript:void(0);">Product Detail</a></li>
                                                    </ul>
                                                </li>
                                                <li><a href="javascript:void(0);">About Us</a></li>
                                                <li><a href="javascript:void(0);">404 Error</a></li>
                                                <li><a href="javascript:void(0);">Coming Soon</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                            </nav>
                            <div class="tg-wishlistandcart">
                                <div class="dropdown tg-themedropdown tg-wishlistdropdown">
                                    <a href="javascript:void(0);" id="tg-wishlisst" class="tg-btnthemedropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <span class="tg-themebadge">3</span>
                                        <i class="icon-heart"></i>
                                    </a>
                                    <div class="dropdown-menu tg-themedropdownmenu" aria-labelledby="tg-wishlisst">
                                        <div class="tg-description">
                                            <p>Chưa có sản phẩm nào trong danh sách yêu thích!</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="dropdown tg-themedropdown tg-minicartdropdown">
                                    <a href="javascript:void(0);" id="tg-minicart" class="tg-btnthemedropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <span class="tg-themebadge">3</span>
                                        <i class="icon-cart"></i>
                                    </a>
                                    <div class="dropdown-menu tg-themedropdownmenu" aria-labelledby="tg-minicart">
                                        <div class="tg-minicartbody">
                                            <div class="tg-minicarproduct">
                                                <figure>
                                                    <img src="public/images/img-01.jpg" alt="image description">
                                                </figure>
                                                <div class="tg-minicarproductdata">
                                                    <h5><a href="javascript:void(0);">Dầu gội Dove phục hồi hư tổn</a></h5>
                                                    <h6><a href="javascript:void(0);">145.000đ</a></h6>
                                                </div>
                                            </div>
                                            <div class="tg-minicarproduct">
                                                <figure>
                                                    <img src="public/images/img-02.jpg" alt="image description">
                                                </figure>
                                                <div class="tg-minicarproductdata">
                                                    <h5><a href="javascript:void(0);">Sữa tắm Romano hương gỗ</a></h5>
                                                    <h6><a href="javascript:void(0);">139.000đ</a></h6>
                                                </div>
                                            </div>
                                            <div class="tg-minicarproduct">
                                                <figure>
                                                    <img src="public/images/img-03.jpg" alt="image description">
                                                </figure>
                                                <div class="tg-minicarproductdata">
                                                    <h5><a href="javascript:void(0);">Dầu gội thảo dược bưởi & sả chanh</a></h5>
                                                    <h6><a href="javascript:void(0);">165.000đ</a></h6>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tg-minicartfoot">
                                            <a class="tg-btnemptycart" href="javascript:void(0);">
                                                <i class="fa fa-trash-o"></i>
                                                <span>Xóa giỏ hàng</span>
                                            </a>
                                            <span class="tg-subtotal">Subtotal: <strong>449.000đ</strong></span>
                                            <div class="tg-btns">
                                                <a class="tg-btn tg-active" href="javascript:void(0);">Xem giỏ hàng</a>
                                                <a class="tg-btn" href="javascript:void(0);">Thanh toán</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
                                <div class="item">
                                    <div class="tg-postbook">
                                        <figure class="tg-featureimg">
                                            <div class="tg-bookimg">
                                                <div class="tg-frontcover">
                                                    <a href="?controller=Home&action=detail&id=<?php echo $item['shampoo_id']; ?>">
                                                        <img src="public/images/<?php echo $item['img']; ?>" alt="<?php echo $item['shampoo_name']; ?>">
                                                    </a>
                                                </div>
                                                <div class="tg-backcover">
                                                    <a href="?controller=Home&action=detail&id=<?php echo $item['shampoo_id']; ?>">
                                                        <img src="public/images/<?php echo $item['img']; ?>" alt="<?php echo $item['shampoo_name']; ?>">
                                                    </a>
                                                </div>
                                            </div>
                                            <a class="tg-btnaddtowishlist" href="javascript:void(0);">
                                                <i class="icon-heart"></i>
                                                <span>add to wishlist</span>
                                            </a>
                                        </figure>
                                        <div class="tg-postbookcontent">
                                            <ul class="tg-bookscategories">
                                                <li><a href="javascript:void(0);"><?php echo $item["cat_name"] ?? ""; ?></a></li>
                                            </ul>
                                            <div class="tg-themetagbox"><span class="tg-themetag">sale</span></div>
                                            <div class="tg-booktitle">
                                                <h3><a href="?controller=Home&action=detail&id=<?php echo $item['shampoo_id']; ?>"><?php echo $item["shampoo_name"]; ?></a></h3>
                                            </div>
                                            <span class="tg-bookwriter">Brand: <a href="javascript:void(0);"><?php echo $item["br_name"] ?? "Chính hãng"; ?></a></span>
                                            <span class="tg-stars"><span></span></span>
                                            <span class="tg-bookprice">
                                                <ins><?php echo number_format((float)$item["price"], 0, ',', '.'); ?>đ</ins>
                                            </span>
                                            <a class="tg-btn tg-btnstyletwo" href="?controller=Home&action=detail&id=<?php echo $item['shampoo_id']; ?>">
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
                                    <h3><a href="javascript:void(0);">Combo Dầu Gội & Sữa Tắm Chăm Sóc Toàn Diện</a></h3>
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
                                                    <h3><a href="javascript:void(0);">Dầu gội bưởi & sả chanh</a></h3>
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
                                        <h3><a href="javascript:void(0);">Dầu gội bưởi & sả chanh</a></h3>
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

    <!--************************************
            Footer Start
    *************************************-->
    <footer id="tg-footer" class="tg-footer tg-haslayout">
        <div class="tg-footerarea">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <ul class="tg-clientservices">
                            <li class="tg-devlivery">
                                <span class="tg-clientserviceicon"><i class="icon-rocket"></i></span>
                                <div class="tg-titlesubtitle">
                                    <h3>Fast Delivery</h3>
                                    <p>Giao hàng nhanh toàn quốc</p>
                                </div>
                            </li>
                            <li class="tg-discount">
                                <span class="tg-clientserviceicon"><i class="icon-tag"></i></span>
                                <div class="tg-titlesubtitle">
                                    <h3>Open Discount</h3>
                                    <p>Nhiều ưu đãi hấp dẫn</p>
                                </div>
                            </li>
                            <li class="tg-quality">
                                <span class="tg-clientserviceicon"><i class="icon-leaf"></i></span>
                                <div class="tg-titlesubtitle">
                                    <h3>Eyes On Quality</h3>
                                    <p>Cam kết sản phẩm chính hãng</p>
                                </div>
                            </li>
                            <li class="tg-support">
                                <span class="tg-clientserviceicon"><i class="icon-heart"></i></span>
                                <div class="tg-titlesubtitle">
                                    <h3>24/7 Support</h3>
                                    <p>Hỗ trợ tư vấn tận tâm</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="tg-threecolumns">
                        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                            <div class="tg-footercol">
                                <strong class="tg-logo"><a href="javascript:void(0);"><img src="public/images/flogo.png" alt="image description"></a></strong>
                                <ul class="tg-contactinfo">
                                    <li>
                                        <i class="icon-apartment"></i>
                                        <address>TP. Hồ Chí Minh, Việt Nam</address>
                                    </li>
                                    <li>
                                        <i class="icon-phone-handset"></i>
                                        <span>
                                            <em>0900 123 456</em>
                                            <em>0900 654 321</em>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="icon-clock"></i>
                                        <span>Phục vụ 7 ngày trong tuần (8:00 - 21:00)</span>
                                    </li>
                                    <li>
                                        <i class="icon-envelope"></i>
                                        <span>
                                            <em><a href="mailto:support@shampoostore.local">support@shampoostore.local</a></em>
                                            <em><a href="mailto:info@shampoostore.local">info@shampoostore.local</a></em>
                                        </span>
                                    </li>
                                </ul>
                                <ul class="tg-socialicons">
                                    <li class="tg-facebook"><a href="javascript:void(0);"><i class="fa fa-facebook"></i></a></li>
                                    <li class="tg-twitter"><a href="javascript:void(0);"><i class="fa fa-twitter"></i></a></li>
                                    <li class="tg-linkedin"><a href="javascript:void(0);"><i class="fa fa-linkedin"></i></a></li>
                                    <li class="tg-googleplus"><a href="javascript:void(0);"><i class="fa fa-google-plus"></i></a></li>
                                    <li class="tg-rss"><a href="javascript:void(0);"><i class="fa fa-rss"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                            <div class="tg-footercol tg-widget tg-widgetnavigation">
                                <div class="tg-widgettitle">
                                    <h3>Thông tin & hỗ trợ</h3>
                                </div>
                                <div class="tg-widgetcontent">
                                    <ul>
                                        <li><a href="javascript:void(0);">Điều khoản sử dụng</a></li>
                                        <li><a href="javascript:void(0);">Chính sách bán hàng</a></li>
                                        <li><a href="javascript:void(0);">Đổi trả sản phẩm</a></li>
                                        <li><a href="javascript:void(0);">Bảo mật thông tin</a></li>
                                        <li><a href="javascript:void(0);">Liên hệ</a></li>
                                    </ul>
                                    <ul>
                                        <li><a href="javascript:void(0);">Về ShampooStore</a></li>
                                        <li><a href="javascript:void(0);">Câu hỏi thường gặp</a></li>
                                        <li><a href="javascript:void(0);">Đánh giá khách hàng</a></li>
                                        <li><a href="javascript:void(0);">Khuyến mãi</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4">
                            <div class="tg-footercol tg-widget tg-widgettopsellingauthors">
                                <div class="tg-widgettitle">
                                    <h3>Thương hiệu nổi bật</h3>
                                </div>
                                <div class="tg-widgetcontent">
                                    <ul>
                                        <li>
                                            <figure><a href="javascript:void(0);"><img src="public/images/author/imag-09.jpg" alt="image description"></a></figure>
                                            <div class="tg-authornamebooks">
                                                <h4><a href="javascript:void(0);">Dove</a></h4>
                                                <p>Dầu gội & sữa tắm dưỡng ẩm</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure><a href="javascript:void(0);"><img src="public/images/author/imag-10.jpg" alt="image description"></a></figure>
                                            <div class="tg-authornamebooks">
                                                <h4><a href="javascript:void(0);">Romano</a></h4>
                                                <p>Chăm sóc cá nhân nam giới</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure><a href="javascript:void(0);"><img src="public/images/author/imag-11.jpg" alt="image description"></a></figure>
                                            <div class="tg-authornamebooks">
                                                <h4><a href="javascript:void(0);">Sunsilk</a></h4>
                                                <p>Dưỡng tóc mềm mượt & thảo dược</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tg-newsletter">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                        <h4>Đăng ký nhận bản tin ưu đãi!</h4>
                        <h5>Nhận thông tin khuyến mãi và sản phẩm mới nhất từ ShampooStore.</h5>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                        <form class="tg-formtheme tg-formnewsletter">
                            <fieldset>
                                <input type="email" name="email" class="form-control" placeholder="Nhập địa chỉ email của bạn">
                                <button type="button"><i class="icon-envelope"></i></button>
                            </fieldset>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="tg-footerbar">
            <a id="tg-btnbacktotop" class="tg-btnbacktotop" href="javascript:void(0);"><i class="icon-chevron-up"></i></a>
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <span class="tg-paymenttype"><img src="public/images/paymenticon.png" alt="image description"></span>
                        <span class="tg-copyright">2026 All Rights Reserved By &copy; ShampooStore</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!--************************************
            Footer End
    *************************************-->
</div>
<!--************************************
        Wrapper End
*************************************-->