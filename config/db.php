<?php
class connect
{
    private $host = "localhost";
    private $dbname = "shampoostore";
    private $username = "root";
    private $password = "";

    public $db = null;
    public function __construct()
    {
        $this->db = new PDO(
            "mysql:host={$this->host};dbname={$this->dbname}",
            $this->username,
            $this->password,
            [PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES UTF8"]
        );
    }

    public function getList($sql)
    {
        return $this->db->query($sql);
    }

    public function getInstance($sql)
    {
       $stmt = $this->getList($sql);
       if ($stmt) {
            return $this->db->query($sql)->fetch();
       }
       return null;
    }

    public function exec($sql)
    {
        return $this->db->exec($sql);
    }

    
}
?>