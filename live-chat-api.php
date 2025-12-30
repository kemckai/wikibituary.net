<?php
// live-chat-api.php
session_start();
require_once "config/database.php";
require_once "models/LiveChat.php";

header('Content-Type: application/json');

$database = new Database();
$db = $database->getConnection();
$liveChat = new LiveChat($db);

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'check_hours':
        echo json_encode([
            'during_business_hours' => $liveChat->isDuringBusinessHours(),
            'online_agents' => $liveChat->getOnlineAgentsCount()
        ]);
        break;

    case 'start_session':
        $input = json_decode(file_get_contents('php://input'), true);
        $user_id = $_SESSION['user_id'] ?? null;
        $user_name = $input['user_name'] ?? 'Guest';
        $user_email = $input['user_email'] ?? null;

        // Check if user already has active session
        if ($user_id) {
            $activeSession = $liveChat->getActiveSession($user_id);
            if ($activeSession) {
                echo json_encode([
                    'success' => true,
                    'session_id' => $activeSession['id'],
                    'welcome_message' => 'Welcome back! Continuing your previous conversation.'
                ]);
                exit;
            }
        }

        if ($liveChat->isDuringBusinessHours() || $liveChat->getOnlineAgentsCount() > 0) {
            $session_id = $liveChat->createSession($user_id, $user_name, $user_email);
            
            if ($session_id) {
                // Try to assign agent (will assign if available)
                $liveChat->assignAgent($session_id);
                
                echo json_encode([
                    'success' => true,
                    'session_id' => $session_id,
                    'welcome_message' => 'Hello! Thank you for contacting Wikibituary support. How can we help you today?'
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to create chat session']);
            }
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Our support team is currently offline. Business hours are Monday-Friday, 9AM-6PM. Please leave a message and we will respond when we return.'
            ]);
        }
        break;

    case 'send_message':
        $input = json_decode(file_get_contents('php://input'), true);
        $session_id = $input['session_id'] ?? null;
        $message = $input['message'] ?? '';
        $user_id = $_SESSION['user_id'] ?? null;

        if ($session_id && $message) {
            $message_id = $liveChat->sendMessage($session_id, $user_id, 'user', $message);
            echo json_encode(['success' => (bool)$message_id]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
        }
        break;

    case 'get_messages':
        $session_id = $_GET['session_id'] ?? null;
        $last_message_id = $_GET['last_id'] ?? 0;

        if ($session_id) {
            $messages = $liveChat->getMessages($session_id, $last_message_id);
            echo json_encode(['success' => true, 'messages' => $messages]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Session ID required']);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
?>
