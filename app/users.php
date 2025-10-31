<?php
class Users {
    private $conn;
    
    public function __construct() {
        $host = getenv('MYSQL_HOST') ?: 'db';
        $dbname = getenv('MYSQL_DATABASE') ?: 'app_db';
        $user = getenv('MYSQL_USER') ?: 'root';
        $pass = getenv('MYSQL_PASSWORD') ?: 'secret';
        
        try {
            $this->conn = new PDO(
                "mysql:host=$host;dbname=$dbname",
                $user,
                $pass
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
    
    public function getUsers() {
        $stmt = $this->conn->query("SELECT * FROM users");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function addUser($nombre, $email) {
        $stmt = $this->conn->prepare("INSERT INTO users (nombre, email) VALUES (?, ?)");
        return $stmt->execute([$nombre, $email]);
    }
}