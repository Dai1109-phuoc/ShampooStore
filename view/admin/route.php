<?php
// Chỉ cho phép gọi các controller admin đã khai báo (chống nạp file tùy ý qua URL)
$adminControllers = ["Admin", "AdminShampoo", "AdminCategory", "AdminUser", "AdminOrder"];

if (!in_array($controller, $adminControllers, true)) {
    $controller = "Admin";
    $action = "index";
}

require_once "controller/{$controller}.php";
$controllerObj = new $controller();

// Action không tồn tại hoặc là hàm nội bộ (bắt đầu bằng "_") thì về trang chính
if (!method_exists($controllerObj, $action) || strpos($action, "_") === 0) {
    header("Location: ?controller=Admin&action=index");
    exit;
}

$controllerObj->{$action}();
