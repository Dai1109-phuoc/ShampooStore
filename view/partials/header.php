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
<<<<<<< HEAD
                                <?php include "view/home/miniwishlist.php"; ?>
                                <?php include "view/home/minicart.php"; ?>
=======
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
>>>>>>> a04a25f02218fabcd21d3e433d445da676e0bc4e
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