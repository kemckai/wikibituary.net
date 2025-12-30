<?php
// api/chat.php
session_start();
require_once '../config/database.php';
require_once '../models/LiveChat.php';
require_once '../models/User.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

$database = new Database();
$db = $database->getConnection();
$chat = new LiveChat($db);

// Get request method and action
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// Route requests
switch ($action) {
    case 'start_session':
        handleStartSession($method, $chat, $db);
        break;
    case 'get_session':
        handleGetSession($method, $chat);
        break;
    case 'send_message':
        handleSendMessage($method, $chat);
        break;
    case 'get_messages':
        handleGetMessages($method, $chat);
        break;
    case 'get_waiting_sessions':
        handleGetWaitingSessions($method, $chat);
        break;
    case 'assign_session':
        handleAssignSession($method, $chat);
        break;
    case 'close_session':
        handleCloseSession($method, $chat);
        break;
    case 'agent_sessions':
        handleAgentSessions($method, $chat);
        break;
    case 'mark_read':
        handleMarkRead($method, $chat);
        break;
    case 'stats':
        handleChatStats($method, $chat);
        break;
    case 'check_hours':
        handleCheckBusinessHours($method, $chat);
        break;
    default:
        http_response_code(404);
        echo json_encode(array("message" => "Action not found"));
        break;
}

// Start new chat session
function handleStartSession($method, $chat, $db) {
    if ($method !== 'POST') {
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed"));
        return;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['user_name'])) {
        http_response_code(400);
        echo json_encode(array("message" => "User name required"));
        return;
    }

    $user_name = $input['user_name'];
    $user_email = $input['user_email'] ?? null;
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

    // Check if user already has an active session
    if ($user_id && $chat->getUserActiveSession($user_id)) {
        echo json_encode(array(
            "success" => true,
            "session_id" => $chat->session_id,
            "message" => "Existing session found"
        ));
        return;
    }

    if ($chat->createSession($user_name, $user_email, $user_id)) {
        // Try to assign to available agent
        $agent = $chat->getAvailableAgent();
        if ($agent) {
            $chat->assignToAgent($chat->session_id, $agent['user_id']);
            $chat->updateAgentSessionCount($agent['user_id'], true);
        }

        echo json_encode(array(
            "success" => true,
            "session_id" => $chat->session_id,
            "status" => $agent ? 'active' : 'waiting',
            "message" => $agent ? 'Connected to agent' : 'Waiting for agent'
        ));
    } else {
        http_response_code(500);
        echo json_encode(array("message" => "Failed to create session"));
    }
}

// Get session details
function handleGetSession($method, $chat) {
    if ($method !== 'GET') {
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed"));
        return;
    }

    $session_id = $_GET['session_id'] ?? null;
    
    if (!$session_id) {
        http_response_code(400);
        echo json_encode(array("message" => "Session ID required"));
        return;
    }

    if ($chat->getSession($session_id)) {
        echo json_encode(array(
            "success" => true,
            "session" => array(
                "id" => $chat->session_id,
                "user_name" => $chat->user_name,
                "user_email" => $chat->user_email,
                "status" => $chat->session_status,
                "assigned_agent_id" => $chat->assigned_agent_id,
                "created_at" => $chat->created_at,
                "last_message_at" => $chat->last_message_at
            )
        ));
    } else {
        http_response_code(404);
        echo json_encode(array("message" => "Session not found"));
    }
}

// Send message
function handleSendMessage($method, $chat) {
    if ($method !== 'POST') {
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed"));
        return;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['session_id']) || !isset($input['message'])) {
        http_response_code(400);
        echo json_encode(array("message" => "Session ID and message required"));
        return;
    }

    $session_id = $input['session_id'];
    $message = $input['message'];
    $sender_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    $sender_type = isset($_SESSION['user_id']) ? 'user' : 'user';

    // Check if session exists
    if (!$chat->getSession($session_id)) {
        http_response_code(404);
        echo json_encode(array("message" => "Session not found"));
        return;
    }

    if ($chat->addMessage($session_id, $message, $sender_id, $sender_type)) {
        echo json_encode(array(
            "success" => true,
            "message" => "Message sent"
        ));
    } else {
        http_response_code(500);
        echo json_encode(array("message" => "Failed to send message"));
    }
}

// Get session messages
function handleGetMessages($method, $chat) {
    if ($method !== 'GET') {
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed"));
        return;
    }

    $session_id = $_GET['session_id'] ?? null;
    $limit = $_GET['limit'] ?? 50;
    
    if (!$session_id) {
        http_response_code(400);
        echo json_encode(array("message" => "Session ID required"));
        return;
    }

    $messages = $chat->getSessionMessages($session_id, $limit);
    
    echo json_encode(array(
        "success" => true,
        "messages" => $messages
    ));
}

// Get waiting sessions (for agents)
function handleGetWaitingSessions($method, $chat) {
    if ($method !== 'GET') {
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed"));
        return;
    }

    // Check if user is logged in and is an agent
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(array("message" => "Authentication required"));
        return;
    }

    $sessions = $chat->getWaitingSessions();
    
    echo json_encode(array(
        "success" => true,
        "sessions" => $sessions
    ));
}

// Assign session to agent
function handleAssignSession($method, $chat) {
    if ($method !== 'POST') {
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed"));
        return;
    }

    // Check if user is logged in and is an agent
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(array("message" => "Authentication required"));
        return;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    $session_id = $input['session_id'] ?? null;
    
    if (!$session_id) {
        http_response_code(400);
        echo json_encode(array("message" => "Session ID required"));
        return;
    }

    if ($chat->assignToAgent($session_id, $_SESSION['user_id'])) {
        $chat->updateAgentSessionCount($_SESSION['user_id'], true);
        echo json_encode(array(
            "success" => true,
            "message" => "Session assigned"
        ));
    } else {
        http_response_code(500);
        echo json_encode(array("message" => "Failed to assign session"));
    }
}

// Close session
function handleCloseSession($method, $chat) {
    if ($method !== 'POST') {
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed"));
        return;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    $session_id = $input['session_id'] ?? null;
    
    if (!$session_id) {
        http_response_code(400);
        echo json_encode(array("message" => "Session ID required"));
        return;
    }

    if ($chat->closeSession($session_id)) {
        echo json_encode(array(
            "success" => true,
            "message" => "Session closed"
        ));
    } else {
        http_response_code(500);
        echo json_encode(array("message" => "Failed to close session"));
    }
}

// Get agent's sessions
function handleAgentSessions($method, $chat) {
    if ($method !== 'GET') {
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed"));
        return;
    }

    // Check if user is logged in and is an agent
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(array("message" => "Authentication required"));
        return;
    }

    $sessions = $chat->getAgentSessions($_SESSION['user_id']);
    
    echo json_encode(array(
        "success" => true,
        "sessions" => $sessions
    ));
}

// Mark messages as read
function handleMarkRead($method, $chat) {
    if ($method !== 'POST') {
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed"));
        return;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    $session_id = $input['session_id'] ?? null;
    $sender_type = $input['sender_type'] ?? 'agent';
    
    if (!$session_id) {
        http_response_code(400);
        echo json_encode(array("message" => "Session ID required"));
        return;
    }

    if ($chat->markMessagesAsRead($session_id, $sender_type)) {
        echo json_encode(array(
            "success" => true,
            "message" => "Messages marked as read"
        ));
    } else {
        http_response_code(500);
        echo json_encode(array("message" => "Failed to mark messages as read"));
    }
}

// Get chat statistics
function handleChatStats($method, $chat) {
    if ($method !== 'GET') {
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed"));
        return;
    }

    $stats = $chat->getChatStats();
    
    echo json_encode(array(
        "success" => true,
        "stats" => $stats
    ));
}

// Check business hours
function handleCheckBusinessHours($method, $chat) {
    if ($method !== 'GET') {
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed"));
        return;
    }

    $during_business_hours = $chat->isDuringBusinessHours();
    $online_agents_count = $chat->getOnlineAgentsCount();
    
    echo json_encode(array(
        "success" => true,
        "during_business_hours" => $during_business_hours,
        "online_agents_count" => $online_agents_count,
        "available" => $during_business_hours && $online_agents_count > 0
    ));
}
?>
