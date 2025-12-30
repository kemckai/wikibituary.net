<?php
// setup-admin.php - Create admin user
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔧 Admin User Setup</h2>";

require_once "config/database.php";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "<p style='color: green;'>✅ Database connected successfully!</p>";
        
        // Admin credentials
        $admin_username = "admin";
        $admin_password_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'; // password
        $admin_email = "admin@wikibituary.com";
        $admin_first_name = "Admin";
        $admin_last_name = "User";
        $admin_account_type = "admin";
        
        // Check if admin already exists
        $check_query = "SELECT id FROM users WHERE username = ? OR email = ?";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->execute([$admin_username, $admin_email]);
        
        if ($check_stmt->rowCount() > 0) {
            // Update existing admin
            echo "<p style='color: orange;'>⚠️ Admin user already exists. Updating...</p>";
            
            $update_query = "UPDATE users SET 
                            username = ?,
                            email = ?,
                            password_hash = ?,
                            first_name = ?,
                            last_name = ?,
                            account_type = ?,
                            is_active = 1,
                            email_verified = 1
                            WHERE username = ? OR email = ?";
            
            $update_stmt = $db->prepare($update_query);
            
            if ($update_stmt->execute([
                $admin_username,
                $admin_email,
                $admin_password_hash,
                $admin_first_name,
                $admin_last_name,
                $admin_account_type,
                $admin_username,
                $admin_email
            ])) {
                echo "<p style='color: green;'>✅ Admin user updated successfully!</p>";
                
                // Get the updated user
                $get_query = "SELECT id, username, email, first_name, account_type FROM users WHERE username = ?";
                $get_stmt = $db->prepare($get_query);
                $get_stmt->execute([$admin_username]);
                $user = $get_stmt->fetch(PDO::FETCH_ASSOC);
                
                echo "<div style='background: #d4edda; padding: 15px; border-left: 4px solid #28a745; margin: 15px 0;'>";
                echo "<h3>✅ Admin User Details:</h3>";
                echo "<p><strong>ID:</strong> " . $user['id'] . "</p>";
                echo "<p><strong>Username:</strong> " . $user['username'] . "</p>";
                echo "<p><strong>Email:</strong> " . $user['email'] . "</p>";
                echo "<p><strong>Name:</strong> " . $user['first_name'] . " " . $user['last_name'] . "</p>";
                echo "<p><strong>Account Type:</strong> " . $user['account_type'] . "</p>";
                echo "</div>";
                
            } else {
                echo "<p style='color: red;'>❌ Failed to update admin user</p>";
            }
            
        } else {
            // Create new admin
            echo "<p>Creating new admin user...</p>";
            
            $insert_query = "INSERT INTO users 
                            (username, email, password_hash, first_name, last_name, account_type, is_active, email_verified, created_at)
                            VALUES (?, ?, ?, ?, ?, ?, 1, 1, NOW())";
            
            $insert_stmt = $db->prepare($insert_query);
            
            if ($insert_stmt->execute([
                $admin_username,
                $admin_email,
                $admin_password_hash,
                $admin_first_name,
                $admin_last_name,
                $admin_account_type
            ])) {
                $admin_id = $db->lastInsertId();
                echo "<p style='color: green;'>✅ Admin user created successfully!</p>";
                
                echo "<div style='background: #d4edda; padding: 15px; border-left: 4px solid #28a745; margin: 15px 0;'>";
                echo "<h3>✅ Admin User Details:</h3>";
                echo "<p><strong>ID:</strong> " . $admin_id . "</p>";
                echo "<p><strong>Username:</strong> " . $admin_username . "</p>";
                echo "<p><strong>Email:</strong> " . $admin_email . "</p>";
                echo "<p><strong>Name:</strong> " . $admin_first_name . " " . $admin_last_name . "</p>";
                echo "<p><strong>Account Type:</strong> " . $admin_account_type . "</p>";
                echo "</div>";
                
            } else {
                echo "<p style='color: red;'>❌ Failed to create admin user</p>";
            }
        }
        
        // Show login instructions
        echo "<div style='background: #cce5ff; padding: 15px; border-left: 4px solid #0066cc; margin: 15px 0;'>";
        echo "<h3>🔑 Login Credentials:</h3>";
        echo "<p><strong>Username:</strong> admin</p>";
        echo "<p><strong>Password:</strong> password</p>";
        echo "<p><strong>Email:</strong> admin@wikibituary.com</p>";
        echo "</div>";
        
        echo "<div style='background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; margin: 15px 0;'>";
        echo "<h3>⚠️ Security Note:</h3>";
        echo "<p>Please change the admin password after first login for security.</p>";
        echo "<p>This is a default password and should not be used in production.</p>";
        echo "</div>";
        
        echo "<p><a href='index.php'>← Back to Home</a> | <a href='dashboard.php'>Go to Dashboard</a></p>";
        
    } else {
        echo "<p style='color: red;'>❌ Database connection failed</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Make sure your database credentials are configured in config/database.php</p>";
}
?>
