<?php
// final-setup.php
require_once "config/database.php";

echo "<h2>Wikibituary Final Setup</h2>";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    echo "<p style='color: green;'>✅ Database connected successfully!</p>";
    
    // Check if admin user exists and fix if needed
    $stmt = $db->query("SELECT * FROM users WHERE username = 'admin'");
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        echo "<p>✅ Admin user exists:</p>";
        echo "<ul>";
        echo "<li><strong>ID:</strong> " . $admin['id'] . "</li>";
        echo "<li><strong>Username:</strong> " . $admin['username'] . "</li>";
        echo "<li><strong>Email:</strong> " . $admin['email'] . "</li>";
        echo "<li><strong>Name:</strong> " . $admin['first_name'] . " " . ($admin['last_name'] ?? '') . "</li>";
        echo "<li><strong>Account Type:</strong> " . $admin['account_type'] . "</li>";
        echo "</ul>";
        
        // Fix missing last_name if needed
        if (empty($admin['last_name'])) {
            $update_stmt = $db->prepare("UPDATE users SET last_name = 'Administrator' WHERE username = 'admin'");
            $update_stmt->execute();
            echo "<p style='color: green;'>✅ Fixed missing last name</p>";
        }
    }
    
    echo "<h3>Test Signup Functionality</h3>";
    echo "<p><strong>Test Credentials:</strong></p>";
    echo "<ul>";
    echo "<li><strong>Username:</strong> admin</li>";
    echo "<li><strong>Password:</strong> password</li>";
    echo "<li><strong>Email:</strong> admin@wikibituary.com</li>";
    echo "</ul>";
    
    echo "<p><a href='index.php' style='background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Website</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>

