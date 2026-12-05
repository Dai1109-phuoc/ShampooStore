<?php
class ModelCategory{
    public function getCategoryById($id){
        $sql = "SELECT * FROM category WHERE cat_id = '$id'";
        return $GLOBALS["connect"]->getInstance($sql);
    }

    public function insertCategory($id, $name){
        $sql = "INSERT INTO category VALUES ('$id', '$name')";
        return $GLOBALS["connect"]->exec($sql);
    }
}