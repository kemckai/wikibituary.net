<?php
// fix-admin.php
require_once "config/database.php";

echo "<h2>🔧 Fixing Admin User</h2>";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    echo "<p style='color: green;'>✅ Database connected successfully!</p>";
    
    // Fix the admin user - add missing last_name
    $update_sql = "UPDATE users SET 
                  first_name = 'System', 
                  last_name = 'Administrator',
                  account_type = 'individual'
                  WHERE username = 'admin'";
    
    $stmt = $db->prepare($update_sql);
    if ($stmt->execute()) {
        echo "<p style='color: green;'>✅ Admin user updated successfully!</p>";
    }
    
    // Verify the fix
    $stmt = $db->query("SELECT * FROM users WHERE username = 'admin'");
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "<h3>✅ Fixed Admin User:</h3>";
    echo "<ul>";
    echo "<li><strong>ID:</strong> " . $admin['id'] . "</li>";
    echo "<li><strong>Username:</strong> " . $admin['username'] . "</li>";
    echo "<li><strong>Email:</strong> " . $admin['email'] . "</li>";
    echo "<li><strong>First Name:</strong> " . $admin['first_name'] . "</li>";
    echo "<li><strong>Last Name:</strong> " . $admin['last_name'] . "</li>";
    echo "<li><strong>Account Type:</strong> " . $admin['account_type'] . "</li>";
    echo "</ul>";
    
    echo "<h3>🔑 Test Login:</h3>";
    echo "<p><strong>Username:</strong> admin</p>";
    echo "<p><strong>Password:</strong> password</p>";
    
    echo "<p><a href='test-signup.php' style='background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Test Signup Now</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>

