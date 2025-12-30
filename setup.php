<?php
// setup.php - Database setup script
// Run this once to set up the database

require_once 'config/database.php';

echo "Wikibituary Database Setup\n";
echo "========================\n\n";

try {
    // Connect to MySQL server (without database)
    $pdo = new PDO("mysql:host=localhost", "root", ""); // Change credentials as needed
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Read and execute the SQL schema
    $sql = file_get_contents('database_schema.sql');
    
    // Split by semicolon and execute each statement
    $statements = explode(';', $sql);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            try {
                $pdo->exec($statement);
                echo "✓ Executed: " . substr($statement, 0, 50) . "...\n";
            } catch (PDOException $e) {
                if (strpos($e->getMessage(), 'already exists') === false) {
                    echo "✗ Error: " . $e->getMessage() . "\n";
                }
            }
        }
    }
    
    echo "\n✅ Database setup completed successfully!\n";
    echo "\nNext steps:\n";
    echo "1. Update config/database.php with your MySQL credentials\n";
    echo "2. Run: php serve.php\n";
    echo "3. Visit: http://localhost:8002\n\n";
    
} catch (PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "\n";
    echo "\nPlease check your MySQL credentials in config/database.php\n";
    echo "Make sure MySQL is running and accessible.\n\n";
}
?>
