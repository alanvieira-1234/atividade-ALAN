<?php

class DBController {
    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $database = "SALA13";
    private $conn;

    function __construct() {
        $this->conn = $this->connectDB();
    }

    function connectDB() {
        $conn = mysqli_connect($this->host, $this->user, $this->password, $this->database);
        if (!$conn) {
            die("Erro na conexão: " . mysqli_connect_error());
        }
        return $conn;
    }

    function runQuery($query) {
        $result = mysqli_query($this->conn, $query);
        while($row=mysqli_fetch_assoc($result)) {
            $resultset[] = $row;
        }
        if(!empty($resultset))
            return $resultset;
    }

    function executeQuery($query) {
        return mysqli_query($this->conn, $query);
    }

    function getLastInsertID() {
        return mysqli_insert_id($this->conn);
    }
}
