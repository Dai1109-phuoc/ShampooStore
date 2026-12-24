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
            "mysql:host={$this->host};dbname={$this->dbname};charset=utf8",
            $this->username,
            $this->password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }

    public function getList($sql, $params = [])
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function getInstance($sql, $params = [])
    {
       $stmt = $this->getList($sql);
       if ($stmt) {
            return $this->db->query($sql)->fetch();
       }
       return null;
    }

    public function exec($sql, $params = [])
    {
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
}
