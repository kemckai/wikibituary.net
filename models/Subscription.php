<?php
// models/Subscription.php
require_once '../config/database.php';

class Subscription {
    private $conn;
    private $table_name = "subscription_plans";

    public $id;
    public $name;
    public $description;
    public $price_monthly;
    public $price_yearly;
    public $max_memorials;
    public $features;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE is_active = 1 ORDER BY price_monthly ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getPlanById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->name = $row['name'];
            $this->description = $row['description'];
            $this->price_monthly = $row['price_monthly'];
            $this->price_yearly = $row['price_yearly'];
            $this->max_memorials = $row['max_memorials'];
            $this->features = $row['features'];
            return true;
        }
        return false;
    }

    // Get all active subscription plans (for API compatibility)
    public function getActivePlans() {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE is_active = TRUE 
                  ORDER BY price_monthly ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Create new subscription plan
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET name=:name, description=:description, price_monthly=:price_monthly,
                      price_yearly=:price_yearly, max_memorials=:max_memorials, features=:features";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->features = json_encode($this->features);

        // Bind values
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":price_monthly", $this->price_monthly);
        $stmt->bindParam(":price_yearly", $this->price_yearly);
        $stmt->bindParam(":max_memorials", $this->max_memorials);
        $stmt->bindParam(":features", $this->features);

        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }

    // Update subscription plan
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET name=:name, description=:description, price_monthly=:price_monthly,
                      price_yearly=:price_yearly, max_memorials=:max_memorials, features=:features
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->features = json_encode($this->features);

        // Bind values
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":price_monthly", $this->price_monthly);
        $stmt->bindParam(":price_yearly", $this->price_yearly);
        $stmt->bindParam(":max_memorials", $this->max_memorials);
        $stmt->bindParam(":features", $this->features);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    // Deactivate subscription plan
    public function deactivate() {
        $query = "UPDATE " . $this->table_name . " 
                  SET is_active = FALSE 
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    // Get plan statistics
    public function getPlanStats() {
        $query = "SELECT sp.id, sp.name, sp.price_monthly, sp.max_memorials,
                         COUNT(us.id) as subscriber_count,
                         SUM(CASE WHEN us.status = 'active' THEN 1 ELSE 0 END) as active_subscribers
                  FROM subscription_plans sp
                  LEFT JOIN user_subscriptions us ON sp.id = us.plan_id
                  WHERE sp.is_active = TRUE
                  GROUP BY sp.id, sp.name, sp.price_monthly, sp.max_memorials
                  ORDER BY sp.price_monthly ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Calculate savings for yearly plan
    public function getYearlySavings() {
        if ($this->price_yearly && $this->price_monthly) {
            $monthly_total = $this->price_monthly * 12;
            $savings = $monthly_total - $this->price_yearly;
            $savings_percentage = round(($savings / $monthly_total) * 100);
            return array(
                'amount' => $savings,
                'percentage' => $savings_percentage
            );
        }
        return null;
    }

    // Check if plan allows unlimited memorials
    public function isUnlimited() {
        return $this->max_memorials == 0;
    }

    // Get formatted features list
    public function getFormattedFeatures() {
        if ($this->features) {
            $features = json_decode($this->features, true);
            return is_array($features) ? $features : array();
        }
        return array();
    }
}
?>
