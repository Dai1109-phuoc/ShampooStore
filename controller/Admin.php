<?php
require_once "./config/const.php";

class Admin
{
    public function __construct()
    {
        requireAdmin();
    }

    public function index()
    {
        require_once "view/admin/home/index.php";
    }
}
