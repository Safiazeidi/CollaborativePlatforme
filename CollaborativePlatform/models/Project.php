<?php
class Project {
    private $conn;
    private $table = 'projects';

    // Project properties
    public $id;
    public $title;
    public $description;
    public $owner_id;
    public $start_date;
    public $end_date;
    public $status;
    public $progress;
    public $created_at;
    public $updated_at;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

   
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                (title, description, owner_id, start_date, end_date, status) 
                VALUES (:title, :description, :owner_id, :start_date, :end_date, :status)";
        
        $stmt = $this->conn->prepare($query);
        
        // Clean data
        $title = htmlspecialchars(strip_tags($data['title']));
        $description = htmlspecialchars(strip_tags($data['description']));
        $owner_id = $data['owner_id'];
        $start_date = $data['start_date'];
        $end_date = $data['end_date'];
        $status = $data['status'] ?? 'Not Started';
        
        // Bind parameters
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':owner_id', $owner_id);
        $stmt->bindParam(':start_date', $start_date);
        $stmt->bindParam(':end_date', $end_date);
        $stmt->bindParam(':status', $status);
        
        try {
            if ($stmt->execute()) {
                $this->id = $this->conn->lastInsertId();
                
                // Add the project owner as a member
                $projectMember = new ProjectMember();
                $memberData = [
                    'project_id' => $this->id,
                    'user_id' => $owner_id,
                    'status' => 'accepted'
                ];
                $projectMember->create($memberData);
                
                return true;
            }
        } catch (PDOException $e) {
            return false;
        }
        
        return false;
    }

   
    public function getById($id) {
        $query = "SELECT p.*, u.first_name as owner_first_name, u.last_name as owner_last_name, u.username as owner_username
                FROM " . $this->table . " p
                JOIN users u ON p.owner_id = u.id
                WHERE p.id = :id LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        
        return false;
    }
    
    
    public function update($data) {
        $query = "UPDATE " . $this->table . " 
                SET title = :title, 
                    description = :description, 
                    start_date = :start_date, 
                    end_date = :end_date, 
                    status = :status, 
                    progress = :progress
                WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        // Clean data
        $title = htmlspecialchars(strip_tags($data['title']));
        $description = htmlspecialchars(strip_tags($data['description']));
        $start_date = $data['start_date'];
        $end_date = $data['end_date'];
        $status = $data['status'];
        $progress = $data['progress'];
        $id = $data['id'];
        
        // Bind parameters
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':start_date', $start_date);
        $stmt->bindParam(':end_date', $end_date);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':progress', $progress);
        $stmt->bindParam(':id', $id);
        
        try {
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
    
    
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id', $id);
        
        try {
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
    
   
    public function getByUser($userId) {
        $query = "SELECT p.*, u.first_name as owner_first_name, u.last_name as owner_last_name 
                FROM " . $this->table . " p
                JOIN users u ON p.owner_id = u.id
                JOIN project_members pm ON p.id = pm.project_id
                WHERE pm.user_id = :user_id AND pm.status = 'accepted'
                ORDER BY p.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
  
    public function getOwnedByUser($userId) {
        $query = "SELECT * FROM " . $this->table . " 
                WHERE owner_id = :owner_id 
                ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':owner_id', $userId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    
    public function getAll() {
        $query = "SELECT p.*, u.first_name as owner_first_name, u.last_name as owner_last_name, u.username as owner_username
                FROM " . $this->table . " p
                JOIN users u ON p.owner_id = u.id
                ORDER BY p.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
   
    public function updateProgress($projectId) {
        // Get task stats
        $task = new Task();
        $stats = $task->getProjectTaskStats($projectId);
        
        if ($stats) {
            $totalTasks = $stats['total'];
            $completedTasks = $stats['completed'];
            
            // Calculate progress percentage
            $progress = ($totalTasks > 0) ? round(($completedTasks / $totalTasks) * 100) : 0;
            
            // Update project progress
            $query = "UPDATE " . $this->table . " SET progress = :progress WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(':progress', $progress);
            $stmt->bindParam(':id', $projectId);
            
            return $stmt->execute();
        }
        
        return false;
    }
    
   
    public function search($search) {
        $query = "SELECT p.*, u.first_name as owner_first_name, u.last_name as owner_last_name
                FROM " . $this->table . " p
                JOIN users u ON p.owner_id = u.id
                WHERE p.title LIKE :search OR p.description LIKE :search
                ORDER BY p.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        
        $searchTerm = "%{$search}%";
        $stmt->bindParam(':search', $searchTerm);
        
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
