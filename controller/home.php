<?php
require_once 'model/shampoo.php';

class Home
{
    public function index()
    {
        $model = new ModelShampoo();
        $result = $model->getAllShampoos();
        require_once 'view/home/index.php';
    }

    public function detail()
    {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $model = new ModelShampoo();
            $result = $model->getShampooById($id);
            require_once 'view/home/product-detail.php';
        }
    }
}
?>