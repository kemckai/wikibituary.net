<?php
// models/User.php
require_once '../config/database.php';

class User {
    private $conn;
    private $table_name = "users";

    public $id;
    public $username;
    public $email;
    public $password;
    public $password_hash;
    public $first_name;
    public $last_name;
    public $account_type;
    public $funeral_home_name;
    public $phone;
    public $address;
    public $created_at;
    public $is_active;
    public $email_verified;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                SET username=:username, email=:email, password_hash=:password_hash,
                    first_name=:first_name, last_name=:last_name, account_type=:account_type,
                    funeral_home_name=:funeral_home_name, phone=:phone, 
                    is_active=1, email_verified=0, created_at=NOW()";

        $stmt = $this->conn->prepare($query);

        // Sanitize inputs
        $this->username = htmlspecialchars(strip_tags($this->username));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->first_name = htmlspecialchars(strip_tags($this->first_name));
        $this->last_name = htmlspecialchars(strip_tags($this->last_name));
        $this->funeral_home_name = $this->funeral_home_name ? htmlspecialchars(strip_tags($this->funeral_home_name)) : null;
        $this->phone = $this->phone ? htmlspecialchars(strip_tags($this->phone)) : null;

        // Hash password
        $this->password_hash = password_hash($this->password, PASSWORD_DEFAULT);

        // Bind parameters
        $stmt->bindParam(":username", $this->username);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":password_hash", $this->password_hash);
        $stmt->bindParam(":first_name", $this->first_name);
        $stmt->bindParam(":last_name", $this->last_name);
        $stmt->bindParam(":account_type", $this->account_type);
        $stmt->bindParam(":funeral_home_name", $this->funeral_home_name);
        $stmt->bindParam(":phone", $this->phone);

        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        
        error_log("User creation failed: " . implode(", ", $stmt->errorInfo()));
        return false;
    }

    public function emailExists() {
        $query = "SELECT id, username, first_name, last_name, password_hash, account_type, is_active
                FROM " . $this->table_name . "
                WHERE email = ?
                LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->email);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->username = $row['username'];
            $this->first_name = $row['first_name'];
            $this->last_name = $row['last_name'];
            $this->password_hash = $row['password_hash'];
            $this->account_type = $row['account_type'];
            $this->is_active = $row['is_active'];
            return true;
        }
        return false;
    }

    // Check if username exists
    public function usernameExists($username) {
        $query = "SELECT id FROM " . $this->table_name . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    // Get user by email or username for login
    public function getUserForLogin($email_or_username) {
        $query = "SELECT id, username, email, password_hash, first_name, last_name, account_type, 
                         funeral_home_name, phone, is_active, email_verified
                  FROM " . $this->table_name . " 
                  WHERE (email = :email_or_username OR username = :email_or_username) 
                  AND is_active = 1 LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email_or_username", $email_or_username);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->username = $row['username'];
            $this->email = $row['email'];
            $this->password_hash = $row['password_hash'];
            $this->first_name = $row['first_name'];
            $this->last_name = $row['last_name'];
            $this->account_type = $row['account_type'];
            $this->funeral_home_name = $row['funeral_home_name'];
            $this->phone = $row['phone'];
            $this->is_active = $row['is_active'];
            $this->email_verified = $row['email_verified'];
            return true;
        }
        
        return false;
    }

    // Update verification token
    public function updateVerificationToken($user_id, $token) {
        $query = "UPDATE " . $this->table_name . " SET verification_token = :token WHERE id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":token", $token);
        $stmt->bindParam(":user_id", $user_id);
        return $stmt->execute();
    }

    // Update last login time
    public function updateLastLogin($user_id) {
        $query = "UPDATE " . $this->table_name . " SET last_login = NOW() WHERE id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        return $stmt->execute();
    }

    // Set remember token
    public function setRememberToken($user_id, $token) {
        $query = "UPDATE " . $this->table_name . " SET remember_token = :token WHERE id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":token", $token);
        $stmt->bindParam(":user_id", $user_id);
        return $stmt->execute();
    }

    // Get user by ID
    public function getById($id) {
        $query = "SELECT id, username, email, first_name, last_name, account_type, 
                         funeral_home_name, phone, address, city, state, zip_code, country,
                         is_active, email_verified, created_at
                  FROM " . $this->table_name . " 
                  WHERE id = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->username = $row['username'];
            $this->email = $row['email'];
            $this->first_name = $row['first_name'];
            $this->last_name = $row['last_name'];
            $this->account_type = $row['account_type'];
            $this->funeral_home_name = $row['funeral_home_name'];
            $this->phone = $row['phone'];
            $this->address = $row['address'];
            $this->is_active = $row['is_active'];
            $this->email_verified = $row['email_verified'];
            $this->created_at = $row['created_at'];
            return true;
        }
        return false;
    }

    // Update user subscription status
    public function updateSubscriptionStatus($user_id, $status) {
        $query = "UPDATE " . $this->table_name . " SET subscription_status = :status WHERE id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":user_id", $user_id);
        return $stmt->execute();
    }

    // Get user memorials
    public function getMemorials($user_id) {
        $query = "SELECT m.*, COUNT(mr.id) as reaction_count 
                  FROM memorials m 
                  LEFT JOIN memorial_reactions mr ON m.id = mr.memorial_id 
                  WHERE m.user_id = :user_id 
                  GROUP BY m.id 
                  ORDER BY m.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>