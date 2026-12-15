<?php
require_once 'controller/home.php';

$controllerName = strtolower($_GET['controller'] ?? 'home');
$action = $_GET['action'] ?? 'index';

switch ($controllerName) {
    case 'dangnhap':
        require_once 'controller/dangnhap.php';
        $controller = new dangnhap();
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
        $controller = new Home();
        break;
}

if (method_exists($controller, $action)) {
    $controller->{$action}();
} else {
    $controller->index();
}
?>