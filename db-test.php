<?php
// db-test.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Wikibituary Database Test</h2>";

// Show configuration status
echo "<h3>📋 Configuration Check:</h3>";
if (file_exists("config/database.php")) {
    echo "<p style='color: green;'>✅ config/database.php exists</p>";
} else {
    echo "<p style='color: red;'>❌ config/database.php NOT FOUND</p>";
    die();
}

// Include the database configuration
require_once "config/database.php";

try {
    echo "<h3>🔌 Connection Attempt:</h3>";
    // Create database connection
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "<p style='color: green;'>✅ Database connected successfully!</p>";
        
        // Test if users table exists
        try {
            $stmt = $db->query("SELECT COUNT(*) as count FROM users");
            $result = $stmt->fetch();
            echo "<p style='color: green;'>✅ Users table exists with " . $result['count'] . " records</p>";
        } catch (Exception $e) {
            echo "<p style='color: red;'>❌ Users table error: " . $e->getMessage() . "</p>";
        }
        
        // Test if subscription_plans table exists
        try {
            $stmt = $db->query("SELECT COUNT(*) as count FROM subscription_plans");
            $result = $stmt->fetch();
            echo "<p style='color: green;'>✅ Subscription plans table exists with " . $result['count'] . " plans</p>";
            
            // Show the plans
            $stmt = $db->query("SELECT name, price_monthly FROM subscription_plans");
            $plans = $stmt->fetchAll();
            echo "<h3>Subscription Plans:</h3>";
            foreach ($plans as $plan) {
                echo "<p>📋 " . $plan['name'] . " - $" . $plan['price_monthly'] . "/month</p>";
            }
        } catch (Exception $e) {
            echo "<p style='color: red;'>❌ Subscription plans table error: " . $e->getMessage() . "</p>";
        }
        
        // Test other tables
        $tables = ['memorials', 'user_subscriptions', 'payments', 'live_chat_sessions'];
        foreach ($tables as $table) {
            try {
                $stmt = $db->query("SHOW TABLES LIKE '$table'");
                if ($stmt->rowCount() > 0) {
                    echo "<p style='color: green;'>✅ Table '$table' exists</p>";
                } else {
                    echo "<p style='color: orange;'>⚠️ Table '$table' doesn't exist yet</p>";
                }
            } catch (Exception $e) {
                echo "<p style='color: red;'>❌ Error checking table '$table': " . $e->getMessage() . "</p>";
            }
        }
        
    } else {
        echo "<p style='color: red;'>❌ Database connection failed - returned null</p>";
    }
    
} catch (Exception $e) {
    echo "<h3>❌ Error Details:</h3>";
    echo "<p style='color: red; background: #ffebee; padding: 15px; border-left: 4px solid #f44336;'>";
    echo "<strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "<br>";
    echo "<strong>File:</strong> " . $e->getFile() . "<br>";
    echo "<strong>Line:</strong> " . $e->getLine() . "<br>";
    echo "</p>";
    
    echo "<h3>🔧 Troubleshooting Steps:</h3>";
    echo "<div style='background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107;'>";
    echo "<strong>1. Check config/database.php:</strong><br>";
    echo "Open the file and verify these settings:<br>";
    echo "<code>";
    echo "private \$host = 'localhost';<br>";
    echo "private \$db_name = 'u123456789_wikibituary';  // Your database name<br>";
    echo "private \$username = 'u123456789_wikibituary_user';  // Your username<br>";
    echo "private \$password = 'YourActualPassword123!';  // Your password<br>";
    echo "</code><br><br>";
    
    echo "<strong>2. Get credentials from Hostinger hPanel:</strong><br>";
    echo "<ul>";
    echo "<li>Log into hPanel</li>";
    echo "<li>Go to MySQL Databases</li>";
    echo "<li>Find your database name (starts with 'u' followed by numbers)</li>";
    echo "<li>Find your username (usually matches database name with '_user' suffix)</li>";
    echo "<li>Use the password you set when creating the database</li>";
    echo "</ul><br>";
    
    echo "<strong>3. Verify database exists:</strong><br>";
    echo "Make sure you've created the database in hPanel's MySQL Databases section.<br><br>";
    
    echo "<strong>4. Check database user permissions:</strong><br>";
    echo "In hPanel, ensure the user has ALL privileges on the database.<br>";
    echo "</div>";
}

// Show server info for debugging
echo "<hr>";
echo "<h3>Server Information:</h3>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Current Directory: " . __DIR__ . "</p>";
echo "<p>Server Name: " . $_SERVER['SERVER_NAME'] . "</p>";
?>
