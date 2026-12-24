<?php $currentController = $_GET['controller'] ?? 'Admin'; ?>

<div class="sidebar" data-color="white" data-active-color="danger">
    <div class="logo">
    <a href="?controller=Admin&action=index" class="simple-text logo-mini">
        <div class="logo-image-small">
        <img src="public/backend/img/logo-small.png">
        </div>
    </a>
    <a href="?controller=Admin&action=index" class="simple-text logo-normal">
        ShampooStore
    </a>
    </div>
    <div class="sidebar-wrapper">
    <ul class="nav">
        <li class="<?php echo (!isset($_GET['controller']) || $_GET['controller'] == 'Admin') ? 'active' : ''; ?>">
        <a href="?controller=Admin&action=index">
            <i class="nc-icon nc-bank"></i>
            <p>Dashboard</p>
        </a>
        </li>
        <li class="<?php echo (isset($_GET['controller']) && $_GET['controller'] == 'AdminOrder') ? 'active' : ''; ?>">
            <a href="?controller=AdminOrder&action=index">
                <i class="nc-icon nc-cart-simple"></i>
                <p>Quản lý đơn hàng</p>
            </a>
        </li>
        <li class="<?php echo (isset($_GET['controller']) && $_GET['controller'] == 'AdminCategory') ? 'active' : ''; ?>">
        <a href="?controller=AdminCategory&action=index">
            <i class="nc-icon nc-tile-56"></i>
            <p>Quản lý danh mục</p>
        </a>
        </li>
        <li class="<?php echo (isset($_GET['controller']) && $_GET['controller'] == 'AdminShampoo') ? 'active' : ''; ?>">
            <a href="?controller=AdminShampoo&action=index">
                <i class="nc-icon nc-box-2"></i>
                <p>Quản lý sản phẩm</p>
            </a>
        </li>
    </ul>
    </div>
</div>