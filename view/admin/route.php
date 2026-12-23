<?php
$controllerKey = strtolower($_GET['controller'] ?? 'home');
$action = $_GET['action'] ?? 'index';

$routes = [
    'home' => [
        'file'    => 'controller/home.php',
        'class'   => 'Home',
        'actions' => [
            'index',
            'detail',
            'addCart',
            'cartDetail',
            'updateCart',
            'deleteCart',
            'hoaDon',
            'thanhToan',
            'toggleWishlist',
            'removeWishlist',
            'clearWishlist',
        'actions' => [
            'index', 'detail', 'addCart', 'cartDetail', 'updateCart',
            'deleteSelected', 'deleteCart', 'hoaDon', 'thanhToan',
            'toggleWishlist', 'removeWishlist', 'clearWishlist',
        ],

        ],
    ],
    'user' => [
        'file'    => 'controller/User.php',
        'class'   => 'User',
        'actions' => ['index', 'login', 'register', 'logout'],
    ],
];

$route = $routes[$controllerKey] ?? $routes['home'];
require_once $route['file'];
$controller = new $route['class']();

if (!in_array($action, $route['actions'], true)) {
    $action = 'index';
}
$controller->{$action}();
?>
