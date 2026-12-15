<?php
class ModelCategory extends MasterModel
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getCategories()
    {
        $sql = "SELECT * FROM category WHERE deleted = 0";
        return $this->connect->getList($sql);
    }

    public function getCategoryById($id)
    {
        $sql = "SELECT * FROM category WHERE cat_id = '{$id}'";
        return $this->connect->getInstance($sql);
    }

    public function insertCategory($id, $name)
    {
        $sql = "INSERT INTO category (cat_id, cat_name, deleted) VALUES ('{$id}', '{$name}', 0)";
        return $this->connect->exec($sql);
    }

    public function updateCategory($oldId, $id, $name)
    {
        $sql = "UPDATE category SET cat_id = '{$id}', cat_name = '{$name}' WHERE cat_id = '{$oldId}'";
        return $this->connect->exec($sql);
    }

    public function deleteCategory($id)
    {
        $sql = "UPDATE category SET deleted = 1 WHERE cat_id = '{$id}'";
        return $this->connect->exec($sql);
    }
}