<?php
class Database {
    private $conn;

    public function __construct($host = "localhost", $user = "root", $pass = "", $dbname = "beer3") {

        $this->conn = new mysqli($host, $user, $pass, $dbname);
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }

    }

    public function query($sql) {
        return $this->conn->query($sql);
    }

    public function escape($string) {
        return $this->conn->real_escape_string($string);
    }

    public function getConnection() {
        return $this->conn;
    }
}

$db = new Database();
