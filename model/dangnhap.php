<?php
require_once 'model/MasterModel.php';

class ModelDangNhap extends MasterModel
{
    public function __construct()
    {
        parent::__construct();
    }

    public function addUser($username, $password)
    {
        return parent::themUser($username, $password);
    }

    public function check($username, $password)
    {
        return parent::checkUser($username, $password);
    }

    public function userid($username, $password)
    {
        return parent::userid($username, $password);
    }
}
?>