<?php
require_once "controller/{$controller}.php";
switch ($controller) {
    case "Admin":
        $controller = new Admin();
        break;
    case "AdminCategory":
        $controller = new AdminCategory();
        break;
    case "AdminShampoo":
        $controller = new AdminShampoo();
        break;
    case "AdminUser":
        $controller = new AdminUser();
        break;
<<<<<<< HEAD
    case "AdminOrder":
        $controller = new AdminOrder();
        break;
    default:
        $controller = new Admin();
        $action = 'index';
}
$controller->{$action}();
?>
=======
}
$controller->{$action}();
?>
>>>>>>> a04a25f02218fabcd21d3e433d445da676e0bc4e
