<?php
class MasterModel {
    protected $connect;
    public function __construct()
    {
        $this->connect = $GLOBALS["connect"];
    }

    public static function get_all_from($table) {
        $db = new connect();
        $select = "select * from $table";
        $result = $db->getList($select);
        return $result;
    }
}
?>