<?php

require_once '../utils/Model.php';

class UserModel extends Model {
    public function __construct() {
        $this->getDatabaseConnection();
        $this->setCollection('users');
    }

    public function getUserByLogin(string $login) {
        return $this->collection->findOne(['login' => $login]);
    }

    public function getUserById($id) {
        return $this->collection->findOne(['_id' => $id]);
    }

    public function isLoginOccupied(string $login): bool {
        return !($this->getUserByLogin($login) == null);
    }

    public function createNewUser(string $email, string $login, string $password) {
        return $this->collection->insertOne([
            'email' => $email,
            'login' => $login,
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ]);
    }
}