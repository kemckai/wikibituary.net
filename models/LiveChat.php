<?php
// models/LiveChat.php
require_once '../config/database.php';

class LiveChat {
    private $conn;
    private $table_sessions = "live_chat_sessions";
    private $table_messages = "live_chat_messages";
    private $table_agents = "chat_agents";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function createSession($user_id, $user_name, $user_email = null) {
        $query = "INSERT INTO " . $this->table_sessions . "
                  SET user_id = :user_id, user_name = :user_name, user_email = :user_email,
                      session_status = 'waiting', created_at = NOW(), last_message_at = NOW()";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":user_name", $user_name);
        $stmt->bindParam(":user_email", $user_email);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function assignAgent($session_id) {
        // Find available agent
        $query = "SELECT id FROM " . $this->table_agents . "
                  WHERE is_online = 1 AND current_sessions < max_sessions
                  ORDER BY current_sessions ASC, last_active DESC
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $agent = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Assign agent to session
            $update_query = "UPDATE " . $this->table_sessions . "
                            SET assigned_agent_id = :agent_id, session_status = 'active'
                            WHERE id = :session_id";
            
            $update_stmt = $this->conn->prepare($update_query);
            $update_stmt->bindParam(":agent_id", $agent['id']);
            $update_stmt->bindParam(":session_id", $session_id);
            
            if ($update_stmt->execute()) {
                // Update agent session count
                $this->updateAgentSessionCount($agent['id'], 1);
                return $agent['id'];
            }
        }
        return false;
    }

    public function sendMessage($session_id, $sender_id, $sender_type, $message) {
        $query = "INSERT INTO " . $this->table_messages . "
                  SET session_id = :session_id, sender_id = :sender_id, 
                      sender_type = :sender_type, message_text = :message,
                      created_at = NOW()";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":session_id", $session_id);
        $stmt->bindParam(":sender_id", $sender_id);
        $stmt->bindParam(":sender_type", $sender_type);
        $stmt->bindParam(":message", $message);

        if ($stmt->execute()) {
            // Update session last message time
            $this->updateSessionActivity($session_id);
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function getMessages($session_id, $last_message_id = 0) {
        $query = "SELECT m.*, u.first_name, u.last_name 
                  FROM " . $this->table_messages . " m
                  LEFT JOIN users u ON m.sender_id = u.id
                  WHERE m.session_id = :session_id AND m.id > :last_message_id
                  ORDER BY m.created_at ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":session_id", $session_id);
        $stmt->bindParam(":last_message_id", $last_message_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getActiveSession($user_id) {
        $query = "SELECT * FROM " . $this->table_sessions . "
                  WHERE user_id = :user_id AND session_status IN ('active', 'waiting')
                  ORDER BY created_at DESC LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function updateSessionActivity($session_id) {
        $query = "UPDATE " . $this->table_sessions . " 
                  SET last_message_at = NOW() 
                  WHERE id = :session_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":session_id", $session_id);
        $stmt->execute();
    }

    private function updateAgentSessionCount($agent_id, $change) {
        $query = "UPDATE " . $this->table_agents . " 
                  SET current_sessions = current_sessions + :change,
                      last_active = NOW()
                  WHERE id = :agent_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":agent_id", $agent_id);
        $stmt->bindParam(":change", $change);
        $stmt->execute();
    }

    public function getOnlineAgentsCount() {
        $query = "SELECT COUNT(*) as count FROM " . $this->table_agents . " 
                  WHERE is_online = 1 AND current_sessions < max_sessions";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'];
    }

    public function isDuringBusinessHours() {
        $current_time = date('H:i');
        $current_day = date('N'); // 1 (Monday) through 7 (Sunday)
        
        // Business hours: Monday-Friday, 9 AM - 6 PM
        if ($current_day >= 1 && $current_day <= 5) {
            if ($current_time >= '09:00' && $current_time <= '18:00') {
                return true;
            }
        }
        return false;
    }

    // Additional methods for compatibility with existing code
    public function getSession($session_id) {
        $query = "SELECT * FROM " . $this->table_sessions . " 
                  WHERE id = ? 
                  LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $session_id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->session_id = $row['id'];
            $this->user_id = $row['user_id'];
            $this->user_name = $row['user_name'];
            $this->user_email = $row['user_email'];
            $this->session_status = $row['session_status'];
            $this->assigned_agent_id = $row['assigned_agent_id'];
            $this->created_at = $row['created_at'];
            $this->last_message_at = $row['last_message_at'];
            return true;
        }
        return false;
    }

    public function getUserActiveSession($user_id) {
        return $this->getActiveSession($user_id);
    }

    public function addMessage($session_id, $message_text, $sender_id = null, $sender_type = 'user') {
        return $this->sendMessage($session_id, $sender_id, $sender_type, $message_text);
    }

    public function getSessionMessages($session_id, $limit = 50) {
        $query = "SELECT m.*, u.first_name, u.last_name 
                  FROM " . $this->table_messages . " m
                  LEFT JOIN users u ON m.sender_id = u.id
                  WHERE m.session_id = ?
                  ORDER BY m.created_at ASC
                  LIMIT ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $session_id);
        $stmt->bindParam(2, $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getWaitingSessions() {
        $query = "SELECT s.*, u.username, u.first_name, u.last_name
                  FROM " . $this->table_sessions . " s
                  LEFT JOIN users u ON s.user_id = u.id
                  WHERE s.session_status = 'waiting'
                  ORDER BY s.created_at ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAgentSessions($agent_id) {
        $query = "SELECT s.*, u.username, u.first_name, u.last_name
                  FROM " . $this->table_sessions . " s
                  LEFT JOIN users u ON s.user_id = u.id
                  WHERE s.assigned_agent_id = ? AND s.session_status = 'active'
                  ORDER BY s.last_message_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $agent_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function assignToAgent($session_id, $agent_id) {
        $query = "UPDATE " . $this->table_sessions . " 
                  SET assigned_agent_id=:agent_id, session_status='active',
                      updated_at=CURRENT_TIMESTAMP
                  WHERE id=:session_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":agent_id", $agent_id);
        $stmt->bindParam(":session_id", $session_id);

        return $stmt->execute();
    }

    public function updateSessionStatus($session_id, $status) {
        $query = "UPDATE " . $this->table_sessions . " 
                  SET session_status=:status, updated_at=CURRENT_TIMESTAMP
                  WHERE id=:session_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":session_id", $session_id);

        return $stmt->execute();
    }

    public function closeSession($session_id) {
        // Get session info to update agent count
        $session = $this->getSession($session_id);
        
        // Update session status
        $this->updateSessionStatus($session_id, 'closed');
        
        // Update agent session count if assigned
        if ($session && $session['assigned_agent_id']) {
            $this->updateAgentSessionCount($session['assigned_agent_id'], -1);
        }
        
        return true;
    }

    public function getChatStats() {
        $query = "SELECT 
                    COUNT(*) as total_sessions,
                    SUM(CASE WHEN session_status = 'active' THEN 1 ELSE 0 END) as active_sessions,
                    SUM(CASE WHEN session_status = 'waiting' THEN 1 ELSE 0 END) as waiting_sessions,
                    SUM(CASE WHEN session_status = 'closed' THEN 1 ELSE 0 END) as closed_sessions
                  FROM " . $this->table_sessions;

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function markMessagesAsRead($session_id, $sender_type = 'agent') {
        $query = "UPDATE " . $this->table_messages . " 
                  SET is_read = TRUE
                  WHERE session_id = ? AND sender_type != ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $session_id);
        $stmt->bindParam(2, $sender_type);

        return $stmt->execute();
    }

    public function getUnreadMessageCount($session_id, $for_user = true) {
        $sender_type = $for_user ? 'agent' : 'user';
        $query = "SELECT COUNT(*) as unread_count
                  FROM " . $this->table_messages . "
                  WHERE session_id = ? AND sender_type = ? AND is_read = FALSE";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $session_id);
        $stmt->bindParam(2, $sender_type);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['unread_count'];
    }
}
?>