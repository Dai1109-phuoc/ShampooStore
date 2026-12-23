<?php
function formatCurrency($price)
{
    $localeInfo = localeconv();
    $decimal_point = $localeInfo["decimal_point"] ?: ",";
    $thousands_sep = $localeInfo["thousands_sep"] ?: ".";
    $symbol = "&#8363;";

    return number_format((float)$price, 2, $decimal_point, $thousands_sep) . " " . $symbol;
}

function flash($name, $message)
{
    unset($_SESSION["FLASH"][$name]);
    $_SESSION["FLASH"][$name] = $message;
}

function display_flash_message($name)
{
    if (isset($_SESSION["FLASH"][$name])) {
        echo htmlspecialchars($_SESSION["FLASH"][$name], ENT_QUOTES, "UTF-8");
        unset($_SESSION["FLASH"][$name]);
    }
}

function requireAdmin()
{
    if (($_SESSION["permission"] ?? "") !== "admin") {
        header("Location: ?controller=AdminUser&action=login");
        exit;
    }
}
