<?php
function formatCurrency($price)
{
    $localeInfo = localeconv();
    $decimal_point = $localeInfo["decimal_point"] ?: ",";
    $thousands_sep = $localeInfo["thousands_sep"] ?: ".";
    $symbol = "&#8363";

    return number_format(
        $price,
        2,
        $decimal_point,
        $thousands_sep
    ) . " " . $symbol;
}

function flash ($name, $message)
{
    if (isset($_SESSION["FLASH"][$name])) unset($_SESSION["FLASH"][$name]);
    $_SESSION["FLASH"][$name] = $message;
}

function display_flash_message($name)
{
    echo $_SESSION["FLASH"][$name];
    unset($_SESSION["FLASH"][$name]);
}
?>