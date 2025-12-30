<?php
// setup-database.php - Quick database setup and test
require_once 'config/database.php';

echo "<h2>Database Setup and Test</h2>";

try {
    $database = new Database();
    $db = $database->getConnection();
    echo "✅ Database connection successful<br><br>";
    
    // Check if users table exists
    $query = "SHOW TABLES LIKE 'users'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        echo "✅ Users table exists<br>";
        
        // Show table structure
        $query = "DESCRIBE users";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<h3>Users Table Structure:</h3>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
        foreach ($columns as $column) {
            echo "<tr>";
            echo "<td>" . $column['Field'] . "</td>";
            echo "<td>" . $column['Type'] . "</td>";
            echo "<td>" . $column['Null'] . "</td>";
            echo "<td>" . $column['Key'] . "</td>";
            echo "<td>" . $column['Default'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Test user creation
        echo "<h3>Test User Creation:</h3>";
        require_once 'models/User.php';
        $user = new User($db);
        
        $user->username = 'test_' . time();
        $user->email = 'test_' . time() . '@example.com';
        $user->password = 'testpass123';
        $user->first_name = 'Test';
        $user->last_name = 'User';
        $user->account_type = 'individual';
        
        if ($user->create()) {
            echo "✅ Test user created successfully (ID: " . $user->id . ")<br>";
            
            // Clean up test user
            $query = "DELETE FROM users WHERE id = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$user->id]);
            echo "✅ Test user cleaned up<br>";
        } else {
            echo "❌ Test user creation failed<br>";
        }
        
    } else {
        echo "❌ Users table does not exist<br>";
        echo "<h3>To create the database:</h3>";
        echo "<ol>";
        echo "<li>Import the database_schema.sql file</li>";
        echo "<li>Or run: <code>mysql -u username -p database_name < database_schema.sql</code></li>";
        echo "</ol>";
    }
    
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
    echo "<h3>Check your database configuration:</h3>";
    echo "<ul>";
    echo "<li>Database host, username, password in config/database.php</li>";
    echo "<li>Database exists and is accessible</li>";
    echo "<li>User has CREATE, INSERT, UPDATE, DELETE permissions</li>";
    echo "</ul>";
}
?>
