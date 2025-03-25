<?php
class Notification {
    private $conn;
    private $table = 'notifications';

    // Notification properties
    public $id;
    public $user_id;
    public $related_user_id;
    public $project_id;
    public $message;
    public $type;
    public $is_read;
    public $created_at;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                (user_id, related_user_id, project_id, message, type) 
                VALUES (:user_id, :related_user_id, :project_id, :message, :type)";
        
        $stmt = $this->conn->prepare($query);
        
        // Clean data
        $user_id = $data['user_id'];
        $related_user_id = $data['related_user_id'] ?? null;
        $project_id = $data['project_id'] ?? null;
        $message = htmlspecialchars(strip_tags($data['message']));
        $type = $data['type'];
        
        // Bind parameters
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':related_user_id', $related_user_id);
        $stmt->bindParam(':project_id', $project_id);
        $stmt->bindParam(':message', $message);
        $stmt->bindParam(':type', $type);
        
        try {
            if ($stmt->execute()) {
                $this->id = $this->conn->lastInsertId();
                return true;
            }
        } catch (PDOException $e) {
            return false;
        }
        
        return false;
    }

    
    public function getByUser($userId, $limit = 10) {
        $query = "SELECT n.*, 
                u.username as related_username, 
                u.first_name as related_first_name, 
                u.last_name as related_last_name,
                p.title as project_title
                FROM " . $this->table . " n
                LEFT JOIN users u ON n.related_user_id = u.id
                LEFT JOIN projects p ON n.project_id = p.id
                WHERE n.user_id = :user_id
                ORDER BY n.created_at DESC
                LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
  
    public function getUnreadCount($userId) {
        $query = "SELECT COUNT(*) as count
                FROM " . $this->table . "
                WHERE user_id = :user_id AND is_read = FALSE";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) $result['count'];
    }
  
    public function markAsRead($id, $userId) {
        $query = "UPDATE " . $this->table . " 
                SET is_read = TRUE
                WHERE id = :id AND user_id = :user_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':user_id', $userId);
        
        try {
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
    
    
    public function markAllAsRead($userId) {
        $query = "UPDATE " . $this->table . " 
                SET is_read = TRUE
                WHERE user_id = :user_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        
        try {
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
    

    public function getById($id, $userId) {
        $query = "SELECT * FROM " . $this->table . " 
                WHERE id = :id AND user_id = :user_id LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        
        return false;
    }
    
  
    public function delete($id, $userId) {
        $query = "DELETE FROM " . $this->table . " 
                WHERE id = :id AND user_id = :user_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':user_id', $userId);
        
        try {
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>
