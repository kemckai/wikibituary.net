<?php
// api/signup.php
// IMPORTANT: Set headers FIRST before any output
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: ' . ($_SERVER['HTTP_ORIGIN'] ?? '*'));
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit(0);
}

// Start output buffering to catch any unexpected output
ob_start();

// Start session
session_start();

// Initialize response array
$response = ['success' => false, 'errors' => []];

try {
    // Include required files
    require_once '../config/database.php';
    require_once '../models/User.php';
    
    // Only accept POST requests
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Only POST requests are allowed');
    }

    // Get JSON input
    $raw_input = file_get_contents('php://input');
    $input = json_decode($raw_input, true);
    
    // Log the input for debugging (remove in production)
    error_log("Signup API - Raw input: " . substr($raw_input, 0, 200));
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Invalid JSON input: ' . json_last_error_msg());
    }
    
    if (!$input || !is_array($input)) {
        throw new Exception('No data received or invalid format');
    }

    // Validate required fields
    $required = ['first_name', 'last_name', 'email', 'username', 'password', 'account_type'];
    foreach ($required as $field) {
        if (empty($input[$field]) || trim($input[$field]) === '') {
            $response['errors'][$field] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
        }
    }

    // If there are validation errors, return them
    if (!empty($response['errors'])) {
        http_response_code(400);
        ob_end_clean();
        echo json_encode($response);
        exit;
    }

    // Validate email format
    if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
        $response['errors']['email'] = 'Invalid email format';
        http_response_code(400);
        ob_end_clean();
        echo json_encode($response);
        exit;
    }

    // Validate username format (3-20 chars, alphanumeric + underscore)
    if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $input['username'])) {
        $response['errors']['username'] = 'Username must be 3-20 characters (letters, numbers, underscores only)';
        http_response_code(400);
        ob_end_clean();
        echo json_encode($response);
        exit;
    }

    // Validate password strength
    if (strlen($input['password']) < 8) {
        $response['errors']['password'] = 'Password must be at least 8 characters long';
        http_response_code(400);
        ob_end_clean();
        echo json_encode($response);
        exit;
    }

    // Validate account type
    if (!in_array($input['account_type'], ['individual', 'funeral_home'])) {
        $response['errors']['account_type'] = 'Invalid account type';
        http_response_code(400);
        ob_end_clean();
        echo json_encode($response);
        exit;
    }

    // Initialize database connection
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        if (!$db) {
            throw new Exception('Database connection failed');
        }
    } catch (Exception $db_error) {
        error_log("Database connection error in signup: " . $db_error->getMessage());
        throw new Exception('Unable to connect to database. Please try again later.');
    }
    
    // Check if email already exists
    $user = new User($db);
    $user->email = trim($input['email']);
    
    if ($user->emailExists()) {
        $response['errors']['email'] = 'This email is already registered';
        http_response_code(409); // Conflict
        ob_end_clean();
        echo json_encode($response);
        exit;
    }

    // Check if username already exists
    $check_username_sql = "SELECT id FROM users WHERE username = ?";
    $check_username_stmt = $db->prepare($check_username_sql);
    $check_username_stmt->execute([trim($input['username'])]);
    
    if ($check_username_stmt->rowCount() > 0) {
        $response['errors']['username'] = 'This username is already taken';
        http_response_code(409); // Conflict
        ob_end_clean();
        echo json_encode($response);
        exit;
    }

    // Set user properties
    $user->username = trim($input['username']);
    $user->password = $input['password']; // Will be hashed in create() method
    $user->first_name = trim($input['first_name']);
    $user->last_name = trim($input['last_name']);
    $user->account_type = $input['account_type'];
    $user->funeral_home_name = !empty($input['funeral_home_name']) ? trim($input['funeral_home_name']) : null;
    $user->phone = !empty($input['phone']) ? trim($input['phone']) : null;

    // Create the user
    if ($user->create()) {
        $response['success'] = true;
        $response['message'] = 'Account created successfully!';
        $response['redirect_url'] = '../dashboard.php';
        
        // Automatically log the user in
        $_SESSION['user_id'] = $user->id;
        $_SESSION['username'] = $user->username;
        $_SESSION['email'] = $user->email;
        $_SESSION['account_type'] = $user->account_type;
        $_SESSION['first_name'] = $user->first_name;
        $_SESSION['last_name'] = $user->last_name;
        
        error_log("User created successfully: ID=" . $user->id . ", Username=" . $user->username);
        
        http_response_code(201); // Created
        ob_end_clean();
        echo json_encode($response);
        exit;
        
    } else {
        error_log("User creation failed for username: " . $input['username']);
        $response['errors']['general'] = 'Failed to create account. Please try again.';
        http_response_code(500);
        ob_end_clean();
        echo json_encode($response);
        exit;
    }

} catch (PDOException $e) {
    error_log("Database error in signup: " . $e->getMessage());
    $response['errors']['general'] = 'Database error. Please try again later.';
    $response['debug'] = 'PDO Error: ' . $e->getMessage(); // Remove in production
    http_response_code(500);
    ob_end_clean();
    echo json_encode($response);
    exit;
    
} catch (Exception $e) {
    error_log("Signup error: " . $e->getMessage());
    $response['errors']['general'] = $e->getMessage();
    http_response_code(500);
    ob_end_clean();
    echo json_encode($response);
    exit;
}

// This should never be reached, but just in case
ob_end_clean();
echo json_encode($response);
exit;
?>
