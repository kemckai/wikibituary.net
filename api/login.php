<?php
// api/login.php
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
    if (empty($input['login_email'])) {
        $response['errors']['login_email'] = 'Email or username is required';
    }
    
    if (empty($input['login_password'])) {
        $response['errors']['login_password'] = 'Password is required';
    }

    // If there are validation errors, return them
    if (!empty($response['errors'])) {
        echo json_encode($response);
        exit;
    }

    // Initialize database connection
    $database = new Database();
    $db = $database->getConnection();
    
    // Check if user exists by email or username
    $user = new User($db);
    
    // First try by email
    $user->email = $input['login_email'];
    $userExists = $user->emailExists();
    
    // If not found by email, try by username
    if (!$userExists) {
        $check_username_sql = "SELECT id, email, first_name, last_name, password_hash, account_type FROM users WHERE username = ? AND is_active = 1";
        $check_username_stmt = $db->prepare($check_username_sql);
        $check_username_stmt->execute([$input['login_email']]);
        
        if ($check_username_stmt->rowCount() > 0) {
            $row = $check_username_stmt->fetch(PDO::FETCH_ASSOC);
            $user->id = $row['id'];
            $user->email = $row['email'];
            $user->first_name = $row['first_name'];
            $user->last_name = $row['last_name'];
            $user->password_hash = $row['password_hash'];
            $user->account_type = $row['account_type'];
            $userExists = true;
        }
    }

    if (!$userExists) {
        $response['errors']['login_email'] = 'Invalid email/username or password';
        echo json_encode($response);
        exit;
    }

    // Verify password
    if (!password_verify($input['login_password'], $user->password_hash)) {
        $response['errors']['login_email'] = 'Invalid email/username or password';
        echo json_encode($response);
        exit;
    }

    // Check if account is active
    $check_active_sql = "SELECT is_active FROM users WHERE id = ?";
    $check_active_stmt = $db->prepare($check_active_sql);
    $check_active_stmt->execute([$user->id]);
    $is_active = $check_active_stmt->fetch(PDO::FETCH_ASSOC)['is_active'];

    if (!$is_active) {
        $response['errors']['login_email'] = 'Account is deactivated. Please contact support.';
        echo json_encode($response);
        exit;
    }

    // Login successful
    $_SESSION['user_id'] = $user->id;
    $_SESSION['username'] = $user->username ?? $input['login_email'];
    $_SESSION['email'] = $user->email;
    $_SESSION['account_type'] = $user->account_type;
    $_SESSION['first_name'] = $user->first_name;
    
    // Set remember me cookie if requested
    if (!empty($input['remember_me'])) {
        $token = bin2hex(random_bytes(32));
        $expiry = time() + (30 * 24 * 60 * 60); // 30 days
        
        setcookie('remember_token', $token, $expiry, '/', '', true, true);
        
        // Store token in database (you'll need to create a remember_tokens table)
        // $store_token_sql = "INSERT INTO remember_tokens (user_id, token, expires_at) VALUES (?, ?, ?)";
        // $store_token_stmt = $db->prepare($store_token_sql);
        // $store_token_stmt->execute([$user->id, $token, date('Y-m-d H:i:s', $expiry)]);
    }

    $response['success'] = true;
    $response['message'] = 'Login successful!';
    $response['redirect_url'] = 'dashboard.php';

} catch (Exception $e) {
    error_log('Login error: ' . $e->getMessage());
    $response['errors']['general'] = 'An error occurred. Please try again.';
}

echo json_encode($response);
?>