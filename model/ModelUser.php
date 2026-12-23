<?php
require_once 'model/MasterModel.php';

class ModelUser extends MasterModel
{
    public function findUserByEmail($email)
    {
        return $this->connect->getInstance("SELECT * FROM `users` WHERE `email` = ?", [$email]);
    }

    public function addUser($email, $rawPassword, $name, $address, $phone)
    {
        $hash = password_hash($rawPassword, PASSWORD_DEFAULT);
        $sql = "INSERT INTO `users` (`email`, `password`, `name`, `address`, `phone`)
                VALUES (?, ?, ?, ?, ?)";
        return $this->connect->exec($sql, [$email, $hash, $name, $address, $phone]);
    }

    public function verifyCustomer($email, $rawPassword)
    {
        $user = $this->findUserByEmail($email);
        if (!$user) return null;

        if ($this->verifyAndUpgrade($rawPassword, $user['password'], 'users', 'email', $user['email'])) {
            return $user;
        }
        return null;
    }

    public function verifyAdmin($username, $rawPassword)
    {
        $admin = $this->connect->getInstance("SELECT * FROM `admin` WHERE `username` = ?", [$username]);
        if (!$admin) return null;

        if ($this->verifyAndUpgrade($rawPassword, $admin['password'], 'admin', 'username', $admin['username'])) {
            return $admin;
        }
        return null;
    }

    private function verifyAndUpgrade($rawPassword, $storedPassword, $table, $pkCol, $pkVal)
    {
        $info = password_get_info($storedPassword);
        if ($info['algo'] !== null && $info['algo'] !== 0) {
            $ok = password_verify($rawPassword, $storedPassword);
            $rehash = $ok && password_needs_rehash($storedPassword, PASSWORD_DEFAULT);
        } elseif (strlen($storedPassword) === 32 && ctype_xdigit($storedPassword)) {
            $ok = hash_equals(strtolower($storedPassword), md5($rawPassword));
            $rehash = $ok;
        } else {
            $ok = hash_equals($storedPassword, $rawPassword);
            $rehash = $ok;
        }

        if ($ok && $rehash) {
            $newHash = password_hash($rawPassword, PASSWORD_DEFAULT);
            $this->connect->exec("UPDATE `{$table}` SET `password` = ? WHERE `{$pkCol}` = ?", [$newHash, $pkVal]);
        }
        return $ok;
    }
}
