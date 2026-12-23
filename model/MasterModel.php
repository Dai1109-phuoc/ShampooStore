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
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $table)) {
            throw new InvalidArgumentException('Tên bảng không hợp lệ');
        }
        return $this->connect->getList("SELECT * FROM `{$table}`");
    }

    public function get_by_id($table, $column, $value)
    {
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $table) || !preg_match('/^[a-zA-Z0-9_]+$/', $column)) {
            throw new InvalidArgumentException('Định danh SQL không hợp lệ');
        }
        return $this->connect->getList("SELECT * FROM `{$table}` WHERE `{$column}` = ?", [$value]);
    }
}
