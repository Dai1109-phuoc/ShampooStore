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

if (method_exists($controller, $action)) {
    $controller->{$action}();
} else {
    $controller->index();
}
?>