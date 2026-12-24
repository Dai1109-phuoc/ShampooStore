<?php
require_once 'model/ModelShampoo.php';

class Home
{
    public function index()
    {
        $model = new ModelShampoo();
        $result = $model->getShampoos();
        require_once 'view/home/index.php';
    }

    public function detail()
    {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $model = new ModelShampoo();
            $trending  =$model->getShampoos();
            $detail = $model->getShampooById($id);
            require_once 'view/home/product-detail.php';
        }
    }

    public function addCart()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST')
            {
                $id = $_POST['id'];
                $title = $_POST['title'];
                $price = $_POST['price'];
                $img = $_POST['img'];
                $sl = isset($_POST['num-product']) ? (int)$_POST['num-product'] : 1;

                if ($sl < 1) {
                    $sl = 1;
                }

                if (!isset($_SESSION['cart'])) {
                    $_SESSION['cart'] = [];
                }

                if (isset($_SESSION['cart'][$id])) {
                    $_SESSION['cart'][$id]['sl'] = (int)$_SESSION['cart'][$id]['sl'] + $sl;
                } else {
                    $_SESSION['cart'][$id] = [
                        'id' => $id,
                        'title' => $title,
                        'price' => $price,
                        'img' => $img,
                        'sl' => $sl
                    ];
                }
            }

            header('Location: ?controller=Home&action=cartDetail');
            exit;
    }
}
?>
