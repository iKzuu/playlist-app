<?php

class User
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function register($username, $password)
    {
        $password = password_hash($password, PASSWORD_DEFAULT);
        return $this->conn->query("INSERT INTO users (username, password) VALUES ('$username', '$password')");
    }

    public function login($username)
    {
        $result = $this->conn->query("SELECT * FROM users WHERE
username='$username'");
        return $result->fetch_assoc();
    }
}
