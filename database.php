<?php
session_start();

abstract class Database {
    protected $conn;

    public function __construct() {
        $host = "localhost";
        $db   = "mbo_cinemaprj";
        $user = "root";
        $pass = "";

        try {
            $this->conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
}
?>
