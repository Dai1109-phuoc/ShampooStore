<?php
$controllerKey = strtolower($_GET['controller'] ?? 'home');
$action = $_GET['action'] ?? 'index';

$routes = [
    'home' => [
        'file'    => 'controller/home.php',
        'class'   => 'Home',
        'actions' => ['index', 'detail', 'addCart', 'cartDetail', 'updateCart', 'deleteCart', 'hoaDon', 'thanhToan'],
    ],
    'user' => [
        'file'    => 'controller/User.php',
        'class'   => 'User',
        'actions' => ['index', 'login', 'register', 'logout'],
    ],
        'actions' => [
        'index', 'detail', 'addCart', 'cartDetail', 'updateCart',
        'deleteSelected', 'deleteCart', 'hoaDon', 'thanhToan', 'orderSuccess',
        'toggleWishlist', 'removeWishlist', 'clearWishlist',
    ],

];

$route = $routes[$controllerKey] ?? $routes['home'];
require_once $route['file'];
$controller = new $route['class']();

if (!in_array($action, $route['actions'], true)) {
    $action = 'index';
}
$controller->{$action}();
