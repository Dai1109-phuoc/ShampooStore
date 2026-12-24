<?php
<<<<<<< HEAD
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
=======
$controllerName = strtolower($_GET['controller'] ?? 'home');
$action = $_GET['action'] ?? 'index';

switch ($controllerName) {
    case 'user':
        require_once 'controller/User.php';
        $controller = new User();
        break;
    case 'admin':
        require_once 'controller/Admin.php';
        $controller = new Admin();
        break;
    case 'admincategory':
        require_once 'controller/AdminCategory.php';
        $controller = new AdminCategory();
        break;
    case 'home':
    default:
        require_once 'controller/Home.php';
        $controller = new Home();
        break;
}

if (method_exists($controller, $action)) {
    $controller->{$action}();
} else {
    $controller->index();
}
?>
>>>>>>> a04a25f02218fabcd21d3e433d445da676e0bc4e
