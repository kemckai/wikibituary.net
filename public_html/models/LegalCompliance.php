<?php
// models/LegalCompliance.php
class LegalCompliance {
    private $conn;
    private $table_acceptances = "legal_acceptances";
    private $table_removal_requests = "content_removal_requests";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Record legal document acceptance
    public function recordAcceptance($user_id, $document_type, $version, $ip_address = null, $user_agent = null) {
        $query = "INSERT INTO " . $this->table_acceptances . "
                  SET user_id = :user_id, document_type = :document_type, 
                      version = :version, ip_address = :ip_address, user_agent = :user_agent";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":document_type", $document_type);
        $stmt->bindParam(":version", $version);
        $stmt->bindParam(":ip_address", $ip_address);
        $stmt->bindParam(":user_agent", $user_agent);

        return $stmt->execute();
    }

    // Check if user has accepted a specific legal document
    public function hasAcceptedDocument($user_id, $document_type, $version = null) {
        $query = "SELECT id FROM " . $this->table_acceptances . "
                  WHERE user_id = :user_id AND document_type = :document_type";
        
        if ($version) {
            $query .= " AND version = :version";
        }
        
        $query .= " ORDER BY accepted_at DESC LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":document_type", $document_type);
        
        if ($version) {
            $stmt->bindParam(":version", $version);
        }

        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    // Get user's legal acceptance history
    public function getUserAcceptanceHistory($user_id) {
        $query = "SELECT document_type, version, accepted_at, ip_address 
                  FROM " . $this->table_acceptances . "
                  WHERE user_id = :user_id 
                  ORDER BY accepted_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Submit content removal request
    public function submitRemovalRequest($request_type, $requester_name, $requester_email, 
                                       $requester_relationship, $memorial_id, $content_description, $reason) {
        $query = "INSERT INTO " . $this->table_removal_requests . "
                  SET request_type = :request_type, requester_name = :requester_name,
                      requester_email = :requester_email, requester_relationship = :requester_relationship,
                      memorial_id = :memorial_id, content_description = :content_description,
                      reason = :reason, status = 'pending'";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":request_type", $request_type);
        $stmt->bindParam(":requester_name", $requester_name);
        $stmt->bindParam(":requester_email", $requester_email);
        $stmt->bindParam(":requester_relationship", $requester_relationship);
        $stmt->bindParam(":memorial_id", $memorial_id);
        $stmt->bindParam(":content_description", $content_description);
        $stmt->bindParam(":reason", $reason);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    // Get all removal requests (admin function)
    public function getAllRemovalRequests($status = null, $limit = 50) {
        $query = "SELECT r.*, m.title as memorial_title, m.first_name, m.last_name
                  FROM " . $this->table_removal_requests . " r
                  LEFT JOIN memorials m ON r.memorial_id = m.id";
        
        if ($status) {
            $query .= " WHERE r.status = :status";
        }
        
        $query .= " ORDER BY r.created_at DESC LIMIT :limit";

        $stmt = $this->conn->prepare($query);
        
        if ($status) {
            $stmt->bindParam(":status", $status);
        }
        
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Update removal request status
    public function updateRemovalRequestStatus($request_id, $status) {
        $query = "UPDATE " . $this->table_removal_requests . "
                  SET status = :status, updated_at = NOW()
                  WHERE id = :request_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":request_id", $request_id);

        return $stmt->execute();
    }

    // Get removal request by ID
    public function getRemovalRequest($request_id) {
        $query = "SELECT r.*, m.title as memorial_title, m.first_name, m.last_name
                  FROM " . $this->table_removal_requests . " r
                  LEFT JOIN memorials m ON r.memorial_id = m.id
                  WHERE r.id = :request_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":request_id", $request_id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get removal requests for a specific memorial
    public function getMemorialRemovalRequests($memorial_id) {
        $query = "SELECT * FROM " . $this->table_removal_requests . "
                  WHERE memorial_id = :memorial_id
                  ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":memorial_id", $memorial_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get statistics for legal compliance
    public function getComplianceStats() {
        $stats = array();

        // Legal acceptance stats
        $query = "SELECT document_type, COUNT(*) as count 
                  FROM " . $this->table_acceptances . "
                  GROUP BY document_type";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['acceptances'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Removal request stats
        $query = "SELECT status, COUNT(*) as count 
                  FROM " . $this->table_removal_requests . "
                  GROUP BY status";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['removal_requests'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Recent activity
        $query = "SELECT COUNT(*) as count 
                  FROM " . $this->table_removal_requests . "
                  WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['recent_requests'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        return $stats;
    }

    // Check if user needs to accept updated legal documents
    public function checkRequiredAcceptances($user_id) {
        $required_docs = array(
            'privacy_policy' => '1.0',
            'terms_of_service' => '1.0',
            'cookie_policy' => '1.0'
        );

        $missing_acceptances = array();

        foreach ($required_docs as $doc_type => $current_version) {
            if (!$this->hasAcceptedDocument($user_id, $doc_type, $current_version)) {
                $missing_acceptances[] = $doc_type;
            }
        }

        return $missing_acceptances;
    }
}
?>
