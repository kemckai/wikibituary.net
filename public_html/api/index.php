<?php
// api/index.php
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

require_once '../config/database.php';
require_once '../models/User.php';
require_once '../models/Memorial.php';
require_once '../models/Subscription.php';

// Get request method and URI
$method = $_SERVER['REQUEST_METHOD'];
$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);
$path = str_replace('/api/', '', $path);

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Route requests
switch ($path) {
    case 'memorials':
        handleMemorials($method, $db);
        break;
    case 'memorial':
        handleMemorial($method, $db);
        break;
    case 'users':
        handleUsers($method, $db);
        break;
    case 'auth':
        handleAuth($method, $db);
        break;
    case 'contact':
        handleContact($method, $db);
        break;
    case 'subscription':
        handleSubscription($method, $db);
        break;
    case 'plans':
        handlePlans($method, $db);
        break;
    case 'verify':
        handleVerification($method, $db);
        break;
    default:
        http_response_code(404);
        echo json_encode(array("message" => "Endpoint not found"));
        break;
}

// Handle memorials endpoints
function handleMemorials($method, $db) {
    $memorial = new Memorial($db);
    
    switch ($method) {
        case 'GET':
            $search = isset($_GET['search']) ? $_GET['search'] : '';
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
            
            if (!empty($search)) {
                $memorials = $memorial->search($search, $limit, $offset);
            } else {
                $memorials = $memorial->getPublicMemorials($limit, $offset);
            }
            
            echo json_encode(array(
                "success" => true,
                "data" => $memorials,
                "count" => count($memorials)
            ));
            break;
            
        default:
            http_response_code(405);
            echo json_encode(array("message" => "Method not allowed"));
            break;
    }
}

// Handle single memorial endpoint
function handleMemorial($method, $db) {
    $memorial = new Memorial($db);
    
    switch ($method) {
        case 'GET':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            
            if ($id > 0 && $memorial->getById($id)) {
                // Increment view count
                $memorial->incrementViews();
                
                // Get comments and reactions
                $comments = $memorial->getComments();
                $reactions = $memorial->getReactions();
                
                echo json_encode(array(
                    "success" => true,
                    "data" => array(
                        "memorial" => array(
                            "id" => $memorial->id,
                            "title" => $memorial->title,
                            "first_name" => $memorial->first_name,
                            "last_name" => $memorial->last_name,
                            "middle_name" => $memorial->middle_name,
                            "date_of_birth" => $memorial->date_of_birth,
                            "date_of_passing" => $memorial->date_of_passing,
                            "biography" => $memorial->biography,
                            "photo_url" => $memorial->photo_url,
                            "views_count" => $memorial->views_count,
                            "created_at" => $memorial->created_at
                        ),
                        "comments" => $comments,
                        "reactions" => $reactions
                    )
                ));
            } else {
                http_response_code(404);
                echo json_encode(array("message" => "Memorial not found"));
            }
            break;
            
        case 'POST':
            $data = json_decode(file_get_contents("php://input"));
            
            if (!empty($data->reaction_type)) {
                // Add reaction
                $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
                if ($id > 0 && $memorial->getById($id)) {
                    $ip_address = $_SERVER['REMOTE_ADDR'];
                    if ($memorial->addReaction($data->reaction_type, null, $ip_address)) {
                        echo json_encode(array("success" => true, "message" => "Reaction added"));
                    } else {
                        echo json_encode(array("success" => false, "message" => "Failed to add reaction"));
                    }
                } else {
                    http_response_code(404);
                    echo json_encode(array("message" => "Memorial not found"));
                }
            } elseif (!empty($data->comment_text)) {
                // Add comment
                $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
                if ($id > 0 && $memorial->getById($id)) {
                    if ($memorial->addComment($data->author_name, $data->author_email, $data->comment_text)) {
                        echo json_encode(array("success" => true, "message" => "Comment added"));
                    } else {
                        echo json_encode(array("success" => false, "message" => "Failed to add comment"));
                    }
                } else {
                    http_response_code(404);
                    echo json_encode(array("message" => "Memorial not found"));
                }
            } else {
                http_response_code(400);
                echo json_encode(array("message" => "Invalid request data"));
            }
            break;
            
        default:
            http_response_code(405);
            echo json_encode(array("message" => "Method not allowed"));
            break;
    }
}

// Handle users endpoints
function handleUsers($method, $db) {
    $user = new User($db);
    
    switch ($method) {
        case 'POST':
            $data = json_decode(file_get_contents("php://input"));
            
            if (!empty($data->email) && !empty($data->password) && !empty($data->first_name) && !empty($data->last_name)) {
                // Check if email already exists
                $user->email = $data->email;
                if ($user->emailExists()) {
                    http_response_code(400);
                    echo json_encode(array("message" => "Email already exists"));
                    return;
                }
                
                // Check if username already exists
                $user->username = $data->username ?? $data->email;
                if ($user->usernameExists()) {
                    http_response_code(400);
                    echo json_encode(array("message" => "Username already exists"));
                    return;
                }
                
                // Create user
                $user->email = $data->email;
                $user->password_hash = password_hash($data->password, PASSWORD_DEFAULT);
                $user->first_name = $data->first_name;
                $user->last_name = $data->last_name;
                $user->account_type = $data->account_type ?? 'individual';
                $user->funeral_home_name = $data->funeral_home_name ?? null;
                $user->phone = $data->phone ?? null;
                $user->address = $data->address ?? null;
                $user->city = $data->city ?? null;
                $user->state = $data->state ?? null;
                $user->zip_code = $data->zip_code ?? null;
                $user->country = $data->country ?? 'USA';
                
                if ($user->create()) {
                    echo json_encode(array(
                        "success" => true,
                        "message" => "User created successfully",
                        "user_id" => $user->id
                    ));
                } else {
                    http_response_code(500);
                    echo json_encode(array("message" => "Failed to create user"));
                }
            } else {
                http_response_code(400);
                echo json_encode(array("message" => "Missing required fields"));
            }
            break;
            
        default:
            http_response_code(405);
            echo json_encode(array("message" => "Method not allowed"));
            break;
    }
}

// Handle authentication
function handleAuth($method, $db) {
    $user = new User($db);
    
    switch ($method) {
        case 'POST':
            $data = json_decode(file_get_contents("php://input"));
            
            if (!empty($data->email) && !empty($data->password)) {
                $user->email = $data->email;
                
                if ($user->emailExists() && password_verify($data->password, $user->password_hash)) {
                    if ($user->is_active) {
                        // Generate session token (simplified)
                        $token = base64_encode($user->id . ':' . time());
                        
                        echo json_encode(array(
                            "success" => true,
                            "message" => "Login successful",
                            "token" => $token,
                            "user" => array(
                                "id" => $user->id,
                                "username" => $user->username,
                                "email" => $user->email,
                                "first_name" => $user->first_name,
                                "last_name" => $user->last_name,
                                "account_type" => $user->account_type,
                                "funeral_home_name" => $user->funeral_home_name
                            )
                        ));
                    } else {
                        http_response_code(403);
                        echo json_encode(array("message" => "Account is inactive"));
                    }
                } else {
                    http_response_code(401);
                    echo json_encode(array("message" => "Invalid email or password"));
                }
            } else {
                http_response_code(400);
                echo json_encode(array("message" => "Missing email or password"));
            }
            break;
            
        default:
            http_response_code(405);
            echo json_encode(array("message" => "Method not allowed"));
            break;
    }
}

// Handle contact form
function handleContact($method, $db) {
    switch ($method) {
        case 'POST':
            $data = json_decode(file_get_contents("php://input"));
            
            if (!empty($data->name) && !empty($data->email) && !empty($data->inquiry) && !empty($data->message)) {
                $query = "INSERT INTO contact_inquiries 
                          SET name=:name, email=:email, phone=:phone, company=:company,
                              inquiry_type=:inquiry_type, message=:message";
                
                $stmt = $db->prepare($query);
                
                $stmt->bindParam(":name", $data->name);
                $stmt->bindParam(":email", $data->email);
                $stmt->bindParam(":phone", $data->phone ?? null);
                $stmt->bindParam(":company", $data->company ?? null);
                $stmt->bindParam(":inquiry_type", $data->inquiry);
                $stmt->bindParam(":message", $data->message);
                
                if ($stmt->execute()) {
                    echo json_encode(array(
                        "success" => true,
                        "message" => "Thank you! We'll contact you within 24 hours."
                    ));
                } else {
                    http_response_code(500);
                    echo json_encode(array("message" => "Failed to submit inquiry"));
                }
            } else {
                http_response_code(400);
                echo json_encode(array("message" => "Missing required fields"));
            }
            break;
            
        default:
            http_response_code(405);
            echo json_encode(array("message" => "Method not allowed"));
            break;
    }
}

// Handle subscription requests
function handleSubscription($method, $db) {
    switch ($method) {
        case 'POST':
            $data = json_decode(file_get_contents("php://input"));
            
            if (!empty($data->subName) && !empty($data->subEmail) && !empty($data->subPhone) && !empty($data->subPlan)) {
                // This would typically integrate with Stripe or another payment processor
                // For now, we'll just log the subscription request
                
                $query = "INSERT INTO contact_inquiries 
                          SET name=:name, email=:email, phone=:phone, company=:company,
                              inquiry_type='subscription', message=:message";
                
                $stmt = $db->prepare($query);
                
                $message = "Subscription Request:\n";
                $message .= "Plan: " . $data->subPlan . "\n";
                $message .= "Address: " . ($data->subAddress ?? 'Not provided') . "\n";
                $message .= "Additional Info: " . ($data->subMessage ?? 'None');
                
                $stmt->bindParam(":name", $data->subName);
                $stmt->bindParam(":email", $data->subEmail);
                $stmt->bindParam(":phone", $data->subPhone);
                $stmt->bindParam(":company", $data->subName);
                $stmt->bindParam(":message", $message);
                
                if ($stmt->execute()) {
                    echo json_encode(array(
                        "success" => true,
                        "message" => "Subscription request submitted successfully. We'll contact you within 24 hours to complete setup."
                    ));
                } else {
                    http_response_code(500);
                    echo json_encode(array("message" => "Failed to submit subscription request"));
                }
            } else {
                http_response_code(400);
                echo json_encode(array("message" => "Missing required fields"));
            }
            break;
            
        default:
            http_response_code(405);
            echo json_encode(array("message" => "Method not allowed"));
            break;
    }
}

// Handle subscription plans
function handlePlans($method, $db) {
    $subscription = new Subscription($db);
    
    switch ($method) {
        case 'GET':
            $plans = $subscription->getActivePlans();
            echo json_encode(array(
                "success" => true,
                "data" => $plans
            ));
            break;
            
        default:
            http_response_code(405);
            echo json_encode(array("message" => "Method not allowed"));
            break;
    }
}

// Handle email verification
function handleVerification($method, $db) {
    $user = new User($db);
    
    switch ($method) {
        case 'GET':
            $token = isset($_GET['token']) ? $_GET['token'] : '';
            
            if (!empty($token)) {
                if ($user->getByVerificationToken($token)) {
                    if ($user->verifyEmail($token)) {
                        echo json_encode(array(
                            "success" => true,
                            "message" => "Email verified successfully! You can now log in."
                        ));
                    } else {
                        http_response_code(400);
                        echo json_encode(array("message" => "Invalid or expired verification token"));
                    }
                } else {
                    http_response_code(404);
                    echo json_encode(array("message" => "Verification token not found"));
                }
            } else {
                http_response_code(400);
                echo json_encode(array("message" => "Verification token required"));
            }
            break;
            
        default:
            http_response_code(405);
            echo json_encode(array("message" => "Method not allowed"));
            break;
    }
}
?>
