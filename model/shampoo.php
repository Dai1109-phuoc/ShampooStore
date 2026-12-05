<?php
class ModelShampoo extends MasterModel {
    function getDuLieu() {
        //return parent::get_all_from('shampoo');
        $sql = "
            SELECT b.*, p.pub_name, c.cat_name 
            FROM book b INNER JOIN publisher p
            INNER JOIN category c
            ON b.pub_id = p.pub_id
        ";
        return $this->connect->getList($sql);
    }
}   
?>