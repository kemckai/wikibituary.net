<?php
/**
 * Local Development Database Configuration
 * This file is for local development only
 * Copy this to database.php or use environment detection
 */
class Database {
    // Local development database settings
    private $host = "localhost";
    private $db_name = "wikibituary_dev";
    private $username = "root";  // Change to your local MySQL username
    private $password = "";      // Change to your local MySQL password (usually empty for root)
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name, 
                $this->username, 
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
                ]
            );
        } catch(PDOException $exception) {
            error_log("Database connection error: " . $exception->getMessage());
            
            // In development mode, show detailed errors
            if (file_exists('../db-test.php') || file_exists('db-test.php')) {
                throw $exception;
            } else {
                die("Database connection failed. Please try again later.");
            }
        }
        return $this->conn;
    }
}
?>

