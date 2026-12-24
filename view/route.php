<?php
$routes = [
    'home' => [
        'file'    => 'controller/home.php',
        'class'   => 'Home',
        'actions' => ['index', 'detail', 'addCart', 'cartDetail', 'updateCart', 'deleteSelected',
                      'deleteCart', 'hoaDon', 'thanhToan', 'orderSuccess', 'toggleWishlist'],
    ],
    'user' => [
        'file'    => 'controller/User.php',
        'class'   => 'User',
        'actions' => ['login', 'register', 'logout'],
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
    'adminshampoo' => [
        'file'    => 'controller/AdminShampoo.php',
        'class'   => 'AdminShampoo',
        'actions' => ['index', 'edit', 'delete'],
    ],
    'adminuser' => [
        'file'    => 'controller/AdminUser.php',
        'class'   => 'AdminUser',
        'actions' => ['login'],
    ],
    'adminorder' => [
        'file'    => 'controller/AdminOrder.php',
        'class'   => 'AdminOrder',
        'actions' => ['index', 'detail', 'updateStatus', 'bulkConfirm'],
    ],
];

$controllerKey = strtolower($_GET['controller'] ?? 'home');
$action = $_GET['action'] ?? 'index';

$route = $routes[$controllerKey] ?? $routes['home'];
require_once $route['file'];
$controller = new $route['class']();

if (!in_array($action, $route['actions'], true) || !method_exists($controller, $action)) {
    $action = 'index';
}
$controller->{$action}();