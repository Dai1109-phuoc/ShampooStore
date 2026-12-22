<?php
ob_start(); // để header() chuyển trang được sau khi layout đã in HTML
setlocale(LC_NUMERIC, "vi_VN");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "config/db.php";
require_once "model/master.php";
require_once "config/const.php";

$connect = new connect();

if (isset($_GET["controller"], $_GET["action"])) {
    $controller = $_GET["controller"];
    $action = $_GET["action"];
} else {
    $controller = "Home";
    $action = "index";
}

if (strpos($controller, "Admin") !== false)
    require_once "view/admin/layout.php";
else
    require_once "view/layout.php";
?>