<?php
// api/legal.php
session_start();
require_once "../config/database.php";
require_once "../models/LegalCompliance.php";

header('Content-Type: application/json');

$database = new Database();
$db = $database->getConnection();
$legalCompliance = new LegalCompliance($db);

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'accept_document':
        handleAcceptDocument($method, $legalCompliance);
        break;
    case 'check_acceptances':
        handleCheckAcceptances($method, $legalCompliance);
        break;
    case 'submit_removal_request':
        handleSubmitRemovalRequest($method, $legalCompliance);
        break;
    case 'get_removal_requests':
        handleGetRemovalRequests($method, $legalCompliance);
        break;
    case 'update_removal_status':
        handleUpdateRemovalStatus($method, $legalCompliance);
        break;
    case 'compliance_stats':
        handleComplianceStats($method, $legalCompliance);
        break;
    default:
        http_response_code(400);
        echo json_encode(array("message" => "Invalid action"));
        break;
}

// Record legal document acceptance
function handleAcceptDocument($method, $legalCompliance) {
    if ($method !== 'POST') {
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed"));
        return;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(array("message" => "Authentication required"));
        return;
    }

    $user_id = $_SESSION['user_id'];
    $document_type = $input['document_type'] ?? '';
    $version = $input['version'] ?? '1.0';
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? null;
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? null;

    if (empty($document_type)) {
        http_response_code(400);
        echo json_encode(array("message" => "Document type is required"));
        return;
    }

    $valid_types = array('privacy_policy', 'terms_of_service', 'cookie_policy');
    if (!in_array($document_type, $valid_types)) {
        http_response_code(400);
        echo json_encode(array("message" => "Invalid document type"));
        return;
    }

    $success = $legalCompliance->recordAcceptance($user_id, $document_type, $version, $ip_address, $user_agent);
    
    if ($success) {
        echo json_encode(array("message" => "Document acceptance recorded successfully"));
    } else {
        http_response_code(500);
        echo json_encode(array("message" => "Failed to record document acceptance"));
    }
}

// Check user's legal document acceptances
function handleCheckAcceptances($method, $legalCompliance) {
    if ($method !== 'GET') {
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed"));
        return;
    }

    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(array("message" => "Authentication required"));
        return;
    }

    $user_id = $_SESSION['user_id'];
    $missing_acceptances = $legalCompliance->checkRequiredAcceptances($user_id);
    $acceptance_history = $legalCompliance->getUserAcceptanceHistory($user_id);

    echo json_encode(array(
        "missing_acceptances" => $missing_acceptances,
        "acceptance_history" => $acceptance_history,
        "requires_action" => !empty($missing_acceptances)
    ));
}

// Submit content removal request
function handleSubmitRemovalRequest($method, $legalCompliance) {
    if ($method !== 'POST') {
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed"));
        return;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    
    $request_type = $input['request_type'] ?? '';
    $requester_name = $input['requester_name'] ?? '';
    $requester_email = $input['requester_email'] ?? '';
    $requester_relationship = $input['requester_relationship'] ?? '';
    $memorial_id = $input['memorial_id'] ?? null;
    $content_description = $input['content_description'] ?? '';
    $reason = $input['reason'] ?? '';

    // Validation
    if (empty($request_type) || empty($requester_name) || empty($requester_email) || 
        empty($content_description) || empty($reason)) {
        http_response_code(400);
        echo json_encode(array("message" => "All required fields must be provided"));
        return;
    }

    $valid_types = array('copyright', 'privacy', 'defamation', 'other');
    if (!in_array($request_type, $valid_types)) {
        http_response_code(400);
        echo json_encode(array("message" => "Invalid request type"));
        return;
    }

    // Validate email
    if (!filter_var($requester_email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(array("message" => "Invalid email address"));
        return;
    }

    $request_id = $legalCompliance->submitRemovalRequest(
        $request_type, $requester_name, $requester_email, 
        $requester_relationship, $memorial_id, $content_description, $reason
    );

    if ($request_id) {
        echo json_encode(array(
            "message" => "Removal request submitted successfully",
            "request_id" => $request_id
        ));
    } else {
        http_response_code(500);
        echo json_encode(array("message" => "Failed to submit removal request"));
    }
}

// Get removal requests (admin function)
function handleGetRemovalRequests($method, $legalCompliance) {
    if ($method !== 'GET') {
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed"));
        return;
    }

    // Check if user is admin (you may want to implement proper admin check)
    if (!isset($_SESSION['user_id']) || $_SESSION['account_type'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array("message" => "Admin access required"));
        return;
    }

    $status = $_GET['status'] ?? null;
    $limit = $_GET['limit'] ?? 50;

    $requests = $legalCompliance->getAllRemovalRequests($status, $limit);
    echo json_encode(array("requests" => $requests));
}

// Update removal request status (admin function)
function handleUpdateRemovalStatus($method, $legalCompliance) {
    if ($method !== 'POST') {
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed"));
        return;
    }

    // Check if user is admin
    if (!isset($_SESSION['user_id']) || $_SESSION['account_type'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array("message" => "Admin access required"));
        return;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    
    $request_id = $input['request_id'] ?? null;
    $status = $input['status'] ?? '';

    if (empty($request_id) || empty($status)) {
        http_response_code(400);
        echo json_encode(array("message" => "Request ID and status are required"));
        return;
    }

    $valid_statuses = array('pending', 'under_review', 'approved', 'denied');
    if (!in_array($status, $valid_statuses)) {
        http_response_code(400);
        echo json_encode(array("message" => "Invalid status"));
        return;
    }

    $success = $legalCompliance->updateRemovalRequestStatus($request_id, $status);
    
    if ($success) {
        echo json_encode(array("message" => "Request status updated successfully"));
    } else {
        http_response_code(500);
        echo json_encode(array("message" => "Failed to update request status"));
    }
}

// Get compliance statistics (admin function)
function handleComplianceStats($method, $legalCompliance) {
    if ($method !== 'GET') {
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed"));
        return;
    }

    // Check if user is admin
    if (!isset($_SESSION['user_id']) || $_SESSION['account_type'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array("message" => "Admin access required"));
        return;
    }

    $stats = $legalCompliance->getComplianceStats();
    echo json_encode($stats);
}
?>
