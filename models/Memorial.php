<?php
// models/Memorial.php
require_once '../config/database.php';

class Memorial {
    private $conn;
    private $table_name = "memorials";

    public $id;
    public $user_id;
    public $title;
    public $first_name;
    public $last_name;
    public $middle_name;
    public $date_of_birth;
    public $date_of_passing;
    public $biography;
    public $photo_url;
    public $is_public;
    public $custom_url;
    public $views_count;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create memorial
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET user_id=:user_id, title=:title, first_name=:first_name, 
                      last_name=:last_name, middle_name=:middle_name,
                      date_of_birth=:date_of_birth, date_of_passing=:date_of_passing,
                      biography=:biography, photo_url=:photo_url, is_public=:is_public,
                      custom_url=:custom_url";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->first_name = htmlspecialchars(strip_tags($this->first_name));
        $this->last_name = htmlspecialchars(strip_tags($this->last_name));
        $this->middle_name = htmlspecialchars(strip_tags($this->middle_name));
        $this->biography = htmlspecialchars(strip_tags($this->biography));
        $this->photo_url = htmlspecialchars(strip_tags($this->photo_url));
        $this->custom_url = htmlspecialchars(strip_tags($this->custom_url));

        // Bind values
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":first_name", $this->first_name);
        $stmt->bindParam(":last_name", $this->last_name);
        $stmt->bindParam(":middle_name", $this->middle_name);
        $stmt->bindParam(":date_of_birth", $this->date_of_birth);
        $stmt->bindParam(":date_of_passing", $this->date_of_passing);
        $stmt->bindParam(":biography", $this->biography);
        $stmt->bindParam(":photo_url", $this->photo_url);
        $stmt->bindParam(":is_public", $this->is_public);
        $stmt->bindParam(":custom_url", $this->custom_url);

        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }

    // Get all public memorials
    public function getPublicMemorials($limit = 10, $offset = 0) {
        $query = "SELECT m.*, u.funeral_home_name,
                         COUNT(DISTINCT mc.id) as comment_count,
                         COUNT(DISTINCT mr.id) as reaction_count
                  FROM " . $this->table_name . " m
                  LEFT JOIN users u ON m.user_id = u.id
                  LEFT JOIN memorial_comments mc ON m.id = mc.memorial_id AND mc.is_approved = TRUE
                  LEFT JOIN memorial_reactions mr ON m.id = mr.memorial_id
                  WHERE m.is_public = TRUE
                  GROUP BY m.id
                  ORDER BY m.created_at DESC
                  LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get memorial by ID
    public function getById($id) {
        $query = "SELECT m.*, u.funeral_home_name
                  FROM " . $this->table_name . " m
                  LEFT JOIN users u ON m.user_id = u.id
                  WHERE m.id = ? AND m.is_public = TRUE
                  LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->user_id = $row['user_id'];
            $this->title = $row['title'];
            $this->first_name = $row['first_name'];
            $this->last_name = $row['last_name'];
            $this->middle_name = $row['middle_name'];
            $this->date_of_birth = $row['date_of_birth'];
            $this->date_of_passing = $row['date_of_passing'];
            $this->biography = $row['biography'];
            $this->photo_url = $row['photo_url'];
            $this->is_public = $row['is_public'];
            $this->custom_url = $row['custom_url'];
            $this->views_count = $row['views_count'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            return true;
        }
        return false;
    }

    // Search memorials
    public function search($search_term, $limit = 10, $offset = 0) {
        $query = "SELECT m.*, u.funeral_home_name,
                         COUNT(DISTINCT mc.id) as comment_count,
                         COUNT(DISTINCT mr.id) as reaction_count
                  FROM " . $this->table_name . " m
                  LEFT JOIN users u ON m.user_id = u.id
                  LEFT JOIN memorial_comments mc ON m.id = mc.memorial_id AND mc.is_approved = TRUE
                  LEFT JOIN memorial_reactions mr ON m.id = mr.memorial_id
                  WHERE m.is_public = TRUE 
                  AND (m.title LIKE :search_term 
                       OR m.first_name LIKE :search_term 
                       OR m.last_name LIKE :search_term)
                  GROUP BY m.id
                  ORDER BY m.created_at DESC
                  LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($query);
        $search_term = "%" . $search_term . "%";
        $stmt->bindParam(":search_term", $search_term);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Increment view count
    public function incrementViews() {
        $query = "UPDATE " . $this->table_name . " 
                  SET views_count = views_count + 1 
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }

    // Get memorial comments
    public function getComments() {
        $query = "SELECT mc.*, u.username
                  FROM memorial_comments mc
                  LEFT JOIN users u ON mc.user_id = u.id
                  WHERE mc.memorial_id = :memorial_id AND mc.is_approved = TRUE
                  ORDER BY mc.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":memorial_id", $this->id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get memorial reactions
    public function getReactions() {
        $query = "SELECT reaction_type, COUNT(*) as count
                  FROM memorial_reactions
                  WHERE memorial_id = :memorial_id
                  GROUP BY reaction_type";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":memorial_id", $this->id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Add comment
    public function addComment($author_name, $author_email, $comment_text, $user_id = null) {
        $query = "INSERT INTO memorial_comments 
                  SET memorial_id=:memorial_id, user_id=:user_id, 
                      author_name=:author_name, author_email=:author_email, 
                      comment_text=:comment_text";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":memorial_id", $this->id);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":author_name", $author_name);
        $stmt->bindParam(":author_email", $author_email);
        $stmt->bindParam(":comment_text", $comment_text);

        return $stmt->execute();
    }

    // Add reaction
    public function addReaction($reaction_type, $user_id = null, $ip_address = null) {
        $query = "INSERT INTO memorial_reactions 
                  SET memorial_id=:memorial_id, user_id=:user_id, 
                      reaction_type=:reaction_type, ip_address=:ip_address
                  ON DUPLICATE KEY UPDATE created_at = CURRENT_TIMESTAMP";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":memorial_id", $this->id);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":reaction_type", $reaction_type);
        $stmt->bindParam(":ip_address", $ip_address);

        return $stmt->execute();
    }
}
?>
