<?php
class ModelUser extends MasterModel
{
    public function addUser($email, $password, $fullname, $address, $phone)
    {
        $sql = "INSERT INTO user VALUES('$email', '$password', '$fullname', '$address', '$phone')";
        return $this->connect->exec($sql);
    }

    public function sLogin($email, $password)
    {
        $sql = "SELECT * FROM user WHERE email = '$email' AND password = '$password' AND permission = 'admin'";
        return $this->connect->getInstance($sql);
    }
}
?>