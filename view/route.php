<?php
// Bảng định tuyến: controller => file, class và các action được phép gọi
$routes = [
    'home' => [
        'file'    => 'controller/home.php',
        'class'   => 'Home',
        'actions' => ['index', 'detail', 'addCart', 'cartDetail', 'updateCart', 'deleteSelected',
                      'deleteCart', 'hoaDon', 'thanhToan', 'orderSuccess', 'toggleWishlist', 'search', 'category'],
    ],
    'user' => [
        'file'    => 'controller/User.php',
        'class'   => 'User',
        'actions' => ['index', 'login', 'register', 'logout'],
    ],
    'admin' => [
        'file'    => 'controller/Admin.php',
        'class'   => 'Admin',
        'actions' => ['index'],
    ],
    'admincategory' => [
        'file'    => 'controller/AdminCategory.php',
        'class'   => 'AdminCategory',
        'actions' => ['index', 'edit', 'delete'],
    ],
];

$controllerKey = strtolower($_GET['controller'] ?? 'home');
$action = $_GET['action'] ?? 'index';

$route = $routes[$controllerKey] ?? $routes['home'];
require_once $route['file'];
$controller = new $route['class']();

// Action không có trong danh sách hoặc controller chưa có hàm đó thì về index
if (!in_array($action, $route['actions'], true) || !method_exists($controller, $action)) {
    $action = 'index';
}
$controller->{$action}();
