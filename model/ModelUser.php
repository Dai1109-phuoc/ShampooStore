<?php
class ModelUser extends MasterModel
{
    public function usernameExists($username) {
        $stmt = $this->connect->db->prepare("SELECT id FROM `user` WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch() !== false;
    }

    public function addUser($username, $password)
    {
        $stmt = $this->connect->db->prepare(
            "INSERT INTO `user` (username, password, permission) VALUES (?, ?, 'Thành viên')"
        );
        return $stmt->execute([$username, md5($password)]);
    }

    public function checkLogin($username, $password)
    {
        $stmt = $this->connect->db->prepare(
            "SELECT * FROM `user` WHERE username = ? AND password = ?"
        );
        $stmt->execute([$username, md5($password)]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>