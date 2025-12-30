<?php
// process_subscription.php
session_start();
require_once "config/database.php";
require_once "models/User.php";
require_once "models/Subscription.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

$user = new User($db);
$user->id = $_SESSION['user_id'];

$plan_id = $_POST['plan_id'] ?? $_GET['plan_id'] ?? null;

if ($plan_id) {
    if ($user->updateSubscription($plan_id)) {
        // In a real implementation, you would integrate with Stripe here
        // For now, we'll just update the database
        
        $_SESSION['success'] = "Subscription activated successfully!";
        header("Location: dashboard.php");
        exit();
    } else {
        $_SESSION['error'] = "Failed to update subscription.";
        header("Location: subscription.php");
        exit();
    }
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $plan_id = $input['plan_id'] ?? null;
    
    if ($plan_id && $user->updateSubscription($plan_id)) {
        echo json_encode(['success' => true, 'message' => 'Subscription updated']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update subscription']);
    }
    exit();
}
?>
