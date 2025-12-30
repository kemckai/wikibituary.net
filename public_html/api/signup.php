<?php
// api/signup.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: ' . ($_SERVER['HTTP_ORIGIN'] ?? '*'));
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

session_start();
require_once '../config/database.php';
require_once '../models/User.php';

$response = ['success' => false, 'errors' => []];

try {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Invalid JSON input');
    }

    // Validate required fields
    $required = ['first_name', 'last_name', 'email', 'username', 'password', 'account_type'];
    foreach ($required as $field) {
        if (empty($input[$field])) {
            $response['errors'][$field] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
        }
    }

    // If there are validation errors, return them
    if (!empty($response['errors'])) {
        echo json_encode($response);
        exit;
    }

    // Initialize database connection
    $database = new Database();
    $db = $database->getConnection();
    
    // Check if email already exists
    $user = new User($db);
    $user->email = $input['email'];
    
    if ($user->emailExists()) {
        $response['errors']['email'] = 'Email already exists';
        echo json_encode($response);
        exit;
    }

    // Check if username already exists
    $check_username_sql = "SELECT id FROM users WHERE username = ?";
    $check_username_stmt = $db->prepare($check_username_sql);
    $check_username_stmt->execute([$input['username']]);
    
    if ($check_username_stmt->rowCount() > 0) {
        $response['errors']['username'] = 'Username already exists';
        echo json_encode($response);
        exit;
    }

    // Validate password strength
    if (strlen($input['password']) < 8) {
        $response['errors']['password'] = 'Password must be at least 8 characters long';
        echo json_encode($response);
        exit;
    }

    // Set user properties
    $user->username = $input['username'];
    $user->password = $input['password']; // This will be hashed in the create() method
    $user->first_name = $input['first_name'];
    $user->last_name = $input['last_name'];
    $user->account_type = $input['account_type'];
    $user->funeral_home_name = $input['funeral_home_name'] ?? null;
    $user->phone = $input['phone'] ?? null;

    // Create the user
    if ($user->create()) {
        $response['success'] = true;
        $response['message'] = 'Account created successfully!';
        $response['redirect_url'] = 'dashboard.php';
        
        // Automatically log the user in
        $_SESSION['user_id'] = $user->id;
        $_SESSION['username'] = $user->username;
        $_SESSION['email'] = $user->email;
        $_SESSION['account_type'] = $user->account_type;
        $_SESSION['first_name'] = $user->first_name;
        
    } else {
        $response['errors']['general'] = 'Failed to create account. Please try again.';
    }

} catch (Exception $e) {
    error_log('Signup error: ' . $e->getMessage());
    $response['errors']['general'] = 'An error occurred. Please try again.';
}

echo json_encode($response);
?>