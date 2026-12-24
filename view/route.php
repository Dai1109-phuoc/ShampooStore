<?php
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

];

$route = $routes[$controllerKey] ?? $routes['home'];
require_once $route['file'];
$controller = new $route['class']();

if (!in_array($action, $route['actions'], true)) {
    $action = 'index';
}
$controller->{$action}();
