<?php
class MasterModel
{
    protected $connect;

    public function __construct()
    {
        $this->connect = new connect();
    }

    public function get_all_from($table)
    {
        $sql = "SELECT * FROM {$table}";
        return $this->connect->getList($sql);
    }

    public function get_by_id($table, $column, $value)
    {
        $sql = "SELECT * FROM {$table} WHERE {$column} = '{$value}'";
        return $this->connect->getList($sql);
    }

    public function themUser($username, $password)
    {
        $query = "INSERT INTO `user` (`id`, `username`, `password`, `permission`)
                  VALUES (null, '{$username}', '{$password}', 'Thành viên')";
        return $this->connect->exec($query);
    }

    public function checkUser($username, $password)
    {
        $select = "SELECT * FROM `user` WHERE `username` = '{$username}' AND `password` = '{$password}'";
        $result = $this->connect->getInstance($select);
        return $result != null;
    }

    public function userid($username, $password)
    {
        $select = "SELECT * FROM `user` WHERE `username` = '{$username}' AND `password` = '{$password}'";
        return $this->connect->getInstance($select);
    }
}
?>