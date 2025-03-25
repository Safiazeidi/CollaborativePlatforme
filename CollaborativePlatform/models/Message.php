<?php
class Message {
    private $conn;
    private $table = 'messages';

    // Message properties
    public $id;
    public $project_id;
    public $sender_id;
    public $message;
    public $sent_at;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

   
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                (project_id, sender_id, message) 
                VALUES (:project_id, :sender_id, :message)";
        
        $stmt = $this->conn->prepare($query);
        
        // Clean data
        $project_id = $data['project_id'];
        $sender_id = $data['sender_id'];
        $message = htmlspecialchars(strip_tags($data['message']));
        
        // Bind parameters
        $stmt->bindParam(':project_id', $project_id);
        $stmt->bindParam(':sender_id', $sender_id);
        $stmt->bindParam(':message', $message);
        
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

    public function getByProject($projectId) {
        $query = "SELECT m.*, 
                u.username, u.first_name, u.last_name
                FROM " . $this->table . " m
                JOIN users u ON m.sender_id = u.id
                WHERE m.project_id = :project_id
                ORDER BY m.sent_at ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':project_id', $projectId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
   
    public function getLatestByProject($projectId, $limit = 20) {
        $query = "SELECT m.*, 
                u.username, u.first_name, u.last_name
                FROM " . $this->table . " m
                JOIN users u ON m.sender_id = u.id
                WHERE m.project_id = :project_id
                ORDER BY m.sent_at DESC
                LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':project_id', $projectId);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Reverse to get chronological order
        return array_reverse($result);
    }
    
    public function getNewMessages($projectId, $lastId) {
        $query = "SELECT m.*, 
                u.username, u.first_name, u.last_name
                FROM " . $this->table . " m
                JOIN users u ON m.sender_id = u.id
                WHERE m.project_id = :project_id AND m.id > :last_id
                ORDER BY m.sent_at ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':project_id', $projectId);
        $stmt->bindParam(':last_id', $lastId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
   
    public function delete($id, $senderId) {
        $query = "DELETE FROM " . $this->table . " 
                WHERE id = :id AND sender_id = :sender_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':sender_id', $senderId);
        
        try {
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>
