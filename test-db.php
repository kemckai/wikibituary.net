<?php
echo "<h2>Database Connection Test</h2>";

try {
    require_once "config/database.php";

    $database = new Database();
    $db = $database->getConnection();

    if ($db) {
        echo "✅ Database connected successfully!<br><br>";
        
        // Test query
        try {
            $stmt = $db->query("SELECT COUNT(*) as count FROM users");
            $result = $stmt->fetch();
            echo "✅ Users table exists with " . $result['count'] . " records<br>";
        } catch (PDOException $e) {
            echo "❌ Users table error: " . $e->getMessage() . "<br>";
        }
        
        // Test subscription plans
        try {
            $stmt = $db->query("SELECT COUNT(*) as count FROM subscription_plans");
            $result = $stmt->fetch();
            echo "✅ Subscription plans: " . $result['count'] . " plans loaded<br>";
        } catch (PDOException $e) {
            echo "⚠️ Subscription plans table not found (this is OK if not set up yet)<br>";
        }
        
        // Show all tables
        echo "<br><h3>Available Tables:</h3>";
        $stmt = $db->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>" . $table . "</li>";
        }
        echo "</ul>";
        
    } else {
        echo "❌ Database connection failed";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
    echo "<br><br>";
    echo "<strong>Common Issues:</strong><br>";
    echo "1. Check database credentials in config/database.php<br>";
    echo "2. Verify database exists in hPanel<br>";
    echo "3. Ensure user has proper permissions<br>";
}
?>
