<?php
class Document {
    private $conn;
    private $table = 'documents';

    
    public $id;
    public $project_id;
    public $user_id;
    public $file_name;
    public $file_path;
    public $file_type;
    public $file_size;
    public $uploaded_at;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

   
    public function upload($data) {
        $query = "INSERT INTO " . $this->table . " 
                (project_id, user_id, file_name, file_path, file_type, file_size) 
                VALUES (:project_id, :user_id, :file_name, :file_path, :file_type, :file_size)";
        
        $stmt = $this->conn->prepare($query);
        
       
        $project_id = $data['project_id'];
        $user_id = $data['user_id'];
        $file_name = htmlspecialchars(strip_tags($data['file_name']));
        $file_path = $data['file_path'];
        $file_type = $data['file_type'];
        $file_size = $data['file_size'];
        
        
        $stmt->bindParam(':project_id', $project_id);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':file_name', $file_name);
        $stmt->bindParam(':file_path', $file_path);
        $stmt->bindParam(':file_type', $file_type);
        $stmt->bindParam(':file_size', $file_size);
        
        try {
            if ($stmt->execute()) {
                $this->id = $this->conn->lastInsertId();
                
                // Create notification for project members
                $this->notifyProjectMembers($project_id, $user_id, $file_name);
                
                return true;
            }
        } catch (PDOException $e) {
            return false;
        }
        
        return false;
    }

   
    public function getById($id) {
        $query = "SELECT d.*, 
                u.username,
                u.first_name, 
                u.last_name,
                p.title as project_title
                FROM " . $this->table . " d
                JOIN users u ON d.user_id = u.id
                JOIN projects p ON d.project_id = p.id
                WHERE d.id = :id LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        
        return false;
    }
    
   
    public function getByProject($projectId) {
        $query = "SELECT d.*, 
                u.username,
                u.first_name, 
                u.last_name
                FROM " . $this->table . " d
                JOIN users u ON d.user_id = u.id
                WHERE d.project_id = :project_id
                ORDER BY d.uploaded_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':project_id', $projectId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    
    public function delete($id) {
        // Get document data first
        $document = $this->getById($id);
        
        if (!$document) {
            return false;
        }
        
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id', $id);
        
        try {
            if ($stmt->execute()) {
                // Delete the actual file
                if (file_exists($document['file_path'])) {
                    unlink($document['file_path']);
                }
                
                return true;
            }
        } catch (PDOException $e) {
            return false;
        }
        
        return false;
    }
    
    
    private function notifyProjectMembers($projectId, $userId, $fileName) {
        $projectMember = new ProjectMember();
        $members = $projectMember->getProjectMembers($projectId);
        
        $notification = new Notification();
        
        foreach ($members as $member) {
            // Don't notify the uploader
            if ($member['user_id'] != $userId) {
                $notificationData = [
                    'user_id' => $member['user_id'],
                    'related_user_id' => $userId,
                    'project_id' => $projectId,
                    'message' => 'New document uploaded: ' . $fileName,
                    'type' => 'document_uploaded'
                ];
                $notification->create($notificationData);
            }
        }
    }
}
?>
