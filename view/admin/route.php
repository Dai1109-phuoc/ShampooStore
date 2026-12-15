<?php
require_once "controller/{$controller}.php";
switch ($controller) {
    case "Admin":
        $controller = new Admin();
        break;
    case "AdminCategory":
        $controller = new AdminCategory();
        break;
}
$controller->{$action}();
