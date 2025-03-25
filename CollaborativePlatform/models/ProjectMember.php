<?php
class ProjectMember {
    private $conn;
    private $table = 'project_members';

    // ProjectMember properties
    public $id;
    public $project_id;
    public $user_id;
    public $status;
    public $joined_at;
    public $updated_at;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

 
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                (project_id, user_id, status) 
                VALUES (:project_id, :user_id, :status)";
        
        $stmt = $this->conn->prepare($query);
        
        // Clean data
        $project_id = $data['project_id'];
        $user_id = $data['user_id'];
        $status = $data['status'] ?? 'pending';
        
        // Bind parameters
        $stmt->bindParam(':project_id', $project_id);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':status', $status);
        
        try {
            if ($stmt->execute()) {
                $this->id = $this->conn->lastInsertId();
                
                // Create notification for invited user if status is pending
                if ($status === 'pending') {
                    // Get project details
                    $project = new Project();
                    $projectData = $project->getById($project_id);
                    
                    if ($projectData) {
                        $notification = new Notification();
                        $notificationData = [
                            'user_id' => $user_id,
                            'related_user_id' => $projectData['owner_id'],
                            'project_id' => $project_id,
                            'message' => 'You have been invited to join the project: ' . $projectData['title'],
                            'type' => 'project_invitation'
                        ];
                        $notification->create($notificationData);
                    }
                }
                
                return true;
            }
        } catch (PDOException $e) {
            // Check for duplicate entry
            if ($e->getCode() == 23000) {
                // Member already exists
                return false;
            }
            return false;
        }
        
        return false;
    }

    
    public function getMember($project_id, $user_id) {
        $query = "SELECT pm.*, 
                u.username, u.first_name, u.last_name, u.email, u.role
                FROM " . $this->table . " pm
                JOIN users u ON pm.user_id = u.id
                WHERE pm.project_id = :project_id AND pm.user_id = :user_id
                LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':project_id', $project_id);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        
        return false;
    }
   
    public function isUserMember($project_id, $user_id) {
        $query = "SELECT * FROM " . $this->table . " 
                WHERE project_id = :project_id AND user_id = :user_id AND status = 'accepted'
                LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':project_id', $project_id);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
   
    public function getProjectMembers($project_id) {
        $query = "SELECT pm.*, 
                u.username, u.first_name, u.last_name, u.email, u.role
                FROM " . $this->table . " pm
                JOIN users u ON pm.user_id = u.id
                WHERE pm.project_id = :project_id
                ORDER BY pm.status, pm.joined_at";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':project_id', $project_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
   
    public function getAcceptedMembers($project_id) {
        $query = "SELECT pm.*, 
                u.username, u.first_name, u.last_name, u.email, u.role
                FROM " . $this->table . " pm
                JOIN users u ON pm.user_id = u.id
                WHERE pm.project_id = :project_id AND pm.status = 'accepted'
                ORDER BY pm.joined_at";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':project_id', $project_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
   
    public function getPendingMembers($project_id) {
        $query = "SELECT pm.*, 
                u.username, u.first_name, u.last_name, u.email, u.role
                FROM " . $this->table . " pm
                JOIN users u ON pm.user_id = u.id
                WHERE pm.project_id = :project_id AND pm.status = 'pending'
                ORDER BY pm.joined_at";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':project_id', $project_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
   
    public function updateStatus($project_id, $user_id, $status) {
        $query = "UPDATE " . $this->table . " 
                SET status = :status
                WHERE project_id = :project_id AND user_id = :user_id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':project_id', $project_id);
        $stmt->bindParam(':user_id', $user_id);
        
        try {
            if ($stmt->execute()) {
                // Create notification for project owner
                $project = new Project();
                $projectData = $project->getById($project_id);
                
                if ($projectData) {
                    $user = new User();
                    $userData = $user->getById($user_id);
                    
                    $notification = new Notification();
                    $notificationData = [
                        'user_id' => $projectData['owner_id'],
                        'related_user_id' => $user_id,
                        'project_id' => $project_id,
                        'message' => $userData['username'] . ' has ' . ($status === 'accepted' ? 'accepted' : 'declined') . ' your invitation to join the project: ' . $projectData['title'],
                        'type' => 'invitation_response'
                    ];
                    $notification->create($notificationData);
                }
                
                return true;
            }
        } catch (PDOException $e) {
            return false;
        }
        
        return false;
    }
    
    
    public function removeMember($project_id, $user_id) {
        $query = "DELETE FROM " . $this->table . " 
                WHERE project_id = :project_id AND user_id = :user_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':project_id', $project_id);
        $stmt->bindParam(':user_id', $user_id);
        
        try {
            if ($stmt->execute()) {
                // Create notification for removed user
                $project = new Project();
                $projectData = $project->getById($project_id);
                
                if ($projectData) {
                    $notification = new Notification();
                    $notificationData = [
                        'user_id' => $user_id,
                        'related_user_id' => $_SESSION['user']['id'],
                        'project_id' => $project_id,
                        'message' => 'You have been removed from the project: ' . $projectData['title'],
                        'type' => 'project_removal'
                    ];
                    $notification->create($notificationData);
                }
                
                return true;
            }
        } catch (PDOException $e) {
            return false;
        }
        
        return false;
    }
    
 
    public function getInvitedProjects($user_id) {
        $query = "SELECT pm.*, 
                p.title, p.description, p.start_date, p.end_date, p.status as project_status,
                u.username as owner_username, u.first_name as owner_first_name, u.last_name as owner_last_name
                FROM " . $this->table . " pm
                JOIN projects p ON pm.project_id = p.id
                JOIN users u ON p.owner_id = u.id
                WHERE pm.user_id = :user_id AND pm.status = 'pending'
                ORDER BY pm.joined_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
