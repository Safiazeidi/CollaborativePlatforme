<?php
class Task {
    private $conn;
    private $table = 'tasks';

    // Task properties
    public $id;
    public $project_id;
    public $title;
    public $description;
    public $assigned_to;
    public $status;
    public $due_date;
    public $created_by;
    public $created_at;
    public $updated_at;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

   
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                (project_id, title, description, assigned_to, status, due_date, created_by) 
                VALUES (:project_id, :title, :description, :assigned_to, :status, :due_date, :created_by)";
        
        $stmt = $this->conn->prepare($query);
        
        // Clean data
        $project_id = $data['project_id'];
        $title = htmlspecialchars(strip_tags($data['title']));
        $description = htmlspecialchars(strip_tags($data['description'] ?? ''));
        $assigned_to = $data['assigned_to'] ?? null;
        $status = $data['status'] ?? 'To Do';
        $due_date = $data['due_date'] ?? null;
        $created_by = $data['created_by'];
        
        // Bind parameters
        $stmt->bindParam(':project_id', $project_id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':assigned_to', $assigned_to);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':due_date', $due_date);
        $stmt->bindParam(':created_by', $created_by);
        
        try {
            if ($stmt->execute()) {
                $this->id = $this->conn->lastInsertId();
                
                // Update project progress
                $project = new Project();
                $project->updateProgress($project_id);
                
                // Create notification for assigned user if applicable
                if ($assigned_to && $assigned_to != $created_by) {
                    $notification = new Notification();
                    $notificationData = [
                        'user_id' => $assigned_to,
                        'related_user_id' => $created_by,
                        'project_id' => $project_id,
                        'message' => 'You have been assigned a new task: ' . $title,
                        'type' => 'task_assigned'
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

    
    public function getById($id) {
        $query = "SELECT t.*, 
                p.title as project_title,
                CONCAT(u1.first_name, ' ', u1.last_name) as assigned_name,
                CONCAT(u2.first_name, ' ', u2.last_name) as creator_name
                FROM " . $this->table . " t
                JOIN projects p ON t.project_id = p.id
                LEFT JOIN users u1 ON t.assigned_to = u1.id
                JOIN users u2 ON t.created_by = u2.id
                WHERE t.id = :id LIMIT 1";
        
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
                    assigned_to = :assigned_to, 
                    status = :status, 
                    due_date = :due_date
                WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        // Clean data
        $title = htmlspecialchars(strip_tags($data['title']));
        $description = htmlspecialchars(strip_tags($data['description'] ?? ''));
        $assigned_to = $data['assigned_to'] ?? null;
        $status = $data['status'];
        $due_date = $data['due_date'] ?? null;
        $id = $data['id'];
        
        // Get old task data for comparison
        $oldTask = $this->getById($id);
        
        // Bind parameters
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':assigned_to', $assigned_to);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':due_date', $due_date);
        $stmt->bindParam(':id', $id);
        
        try {
            if ($stmt->execute()) {
                // Update project progress
                $project = new Project();
                $project->updateProgress($oldTask['project_id']);
                
                // Create notification for newly assigned user
                if ($assigned_to && $assigned_to != $oldTask['assigned_to'] && $assigned_to != $_SESSION['user']['id']) {
                    $notification = new Notification();
                    $notificationData = [
                        'user_id' => $assigned_to,
                        'related_user_id' => $_SESSION['user']['id'],
                        'project_id' => $oldTask['project_id'],
                        'message' => 'You have been assigned a task: ' . $title,
                        'type' => 'task_assigned'
                    ];
                    $notification->create($notificationData);
                }
                
                // Notify task completion if changed to 'Done'
                if ($status == 'Done' && $oldTask['status'] != 'Done') {
                    // Notify project owner
                    $projectModel = new Project();
                    $project = $projectModel->getById($oldTask['project_id']);
                    
                    if ($project['owner_id'] != $_SESSION['user']['id']) {
                        $notification = new Notification();
                        $notificationData = [
                            'user_id' => $project['owner_id'],
                            'related_user_id' => $_SESSION['user']['id'],
                            'project_id' => $oldTask['project_id'],
                            'message' => 'Task completed: ' . $title,
                            'type' => 'task_completed'
                        ];
                        $notification->create($notificationData);
                    }
                }
                
                return true;
            }
        } catch (PDOException $e) {
            return false;
        }
        
        return false;
    }
    
    
    public function delete($id) {
        // Get task data first for project progress update
        $task = $this->getById($id);
        
        if (!$task) {
            return false;
        }
        
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id', $id);
        
        try {
            if ($stmt->execute()) {
                // Update project progress
                $project = new Project();
                $project->updateProgress($task['project_id']);
                
                return true;
            }
        } catch (PDOException $e) {
            return false;
        }
        
        return false;
    }
    
   
    public function getByProject($projectId) {
        $query = "SELECT t.*, 
                CONCAT(u1.first_name, ' ', u1.last_name) as assigned_name,
                u1.username as assigned_username
                FROM " . $this->table . " t
                LEFT JOIN users u1 ON t.assigned_to = u1.id
                WHERE t.project_id = :project_id
                ORDER BY t.status ASC, t.due_date ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':project_id', $projectId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
 
    public function getByAssignedUser($userId) {
        $query = "SELECT t.*, p.title as project_title
                FROM " . $this->table . " t
                JOIN projects p ON t.project_id = p.id
                WHERE t.assigned_to = :user_id
                ORDER BY t.status ASC, t.due_date ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
  
    public function updateStatus($id, $status) {
        // Get task data first
        $task = $this->getById($id);
        
        if (!$task) {
            return false;
        }
        
        $query = "UPDATE " . $this->table . " SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        
        try {
            if ($stmt->execute()) {
                // Update project progress
                $project = new Project();
                $project->updateProgress($task['project_id']);
                
                // Notify task completion if changed to 'Done'
                if ($status == 'Done' && $task['status'] != 'Done') {
                    // Notify project owner
                    $projectModel = new Project();
                    $project = $projectModel->getById($task['project_id']);
                    
                    if ($project['owner_id'] != $_SESSION['user']['id']) {
                        $notification = new Notification();
                        $notificationData = [
                            'user_id' => $project['owner_id'],
                            'related_user_id' => $_SESSION['user']['id'],
                            'project_id' => $task['project_id'],
                            'message' => 'Task completed: ' . $task['title'],
                            'type' => 'task_completed'
                        ];
                        $notification->create($notificationData);
                    }
                }
                
                return true;
            }
        } catch (PDOException $e) {
            return false;
        }
        
        return false;
    }
   
    public function getProjectTaskStats($projectId) {
        $query = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'Done' THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = 'To Do' THEN 1 ELSE 0 END) as todo,
                SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END) as in_progress
                FROM " . $this->table . "
                WHERE project_id = :project_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':project_id', $projectId);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        
        return false;
    }
}
?>
