<?php

class User {

    private $conn;
    private $table = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login($username, $password) {

        $sql = "SELECT * FROM " . $this->table . "
                WHERE username = ?
                AND password = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss",$username,$password);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }
}
?>