<?php
require_once "./model/MasterModel.php";

class ModelShampoo extends MasterModel
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getShampoos()
    {
        $sql = "SELECT s.*, c.cat_name
                FROM shampoo s
                LEFT JOIN category c ON s.cat_id = c.cat_id";
        return $this->connect->getList($sql);
    }

    public function getShampooById($id)
    {
        $sql = "SELECT s.*, c.cat_name
                FROM shampoo s
                LEFT JOIN category c ON s.cat_id = c.cat_id
                WHERE s.shampoo_id = '{$id}'";
        $res = $this->connect->getList($sql);
        if ($res instanceof PDOStatement) {
            return $res->fetchAll(PDO::FETCH_ASSOC);
        }
        return $res;
    }

    public function insertShampoo($data)
    {
        $sql = "INSERT INTO shampoo (name, price, cat_id, image, description)
                VALUES (
                    '{$data["name"]}',
                    '{$data["price"]}',
                    '{$data["cat_id"]}',
                    '{$data["image"]}',
                    '{$data["description"]}'
                )";
        return $this->connect->exec($sql);
    }

    public function updateShampoo($id, $data)
    {
        $sql = "UPDATE shampoo
                SET name = '{$data["name"]}',
                    price = '{$data["price"]}',
                    cat_id = '{$data["cat_id"]}',
                    image = '{$data["image"]}',
                    description = '{$data["description"]}'
                WHERE id = '{$id}'";
        return $this->connect->exec($sql);
    }

    public function deleteShampoo($id)
    {
        $sql = "UPDATE shampoo WHERE id = '{$id}'";
        return $this->connect->exec($sql);
    }
}