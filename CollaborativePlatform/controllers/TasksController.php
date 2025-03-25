<?php
class TasksController {
    private $taskModel;
    private $projectModel;
    private $userModel;
    private $projectMemberModel;
    
    public function __construct() {
        $this->taskModel = new Task();
        $this->projectModel = new Project();
        $this->userModel = new User();
        $this->projectMemberModel = new ProjectMember();
    }
    
   
    public function index() {
       
        requireLogin();
        
        $userId = getCurrentUserId();
        
        
        $projectId = isset($_GET['project_id']) ? (int)$_GET['project_id'] : 0;
        
        if (!$projectId) {
            setFlashMessage('error', 'Invalid project ID');
           header('location:index.php?page=projects');
            return;
        }
        
    
        $project = $this->projectModel->getById($projectId);
        
        if (!$project) {
            setFlashMessage('error', 'Project not found');
           header('location:index.php?page=projects');
            return;
        }
        
        
        if (!$this->projectMemberModel->isUserMember($projectId, $userId) && $project['owner_id'] != $userId && $_SESSION['user']['role'] !== 'admin') {
            setFlashMessage('error', 'You do not have permission to view tasks for this project');
           header('location:index.php?page=projects');
            return;
        }
        
        // Get tasks for the project
        $tasks = $this->taskModel->getByProject($projectId);
        
      
        $members = $this->projectMemberModel->getAcceptedMembers($projectId);
        
        // Display tasks list
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/tasks/index.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
    
    
    public function create() {
        // Require login
        requireLogin();
        
        $userId = getCurrentUserId();
        
    
        $projectId = isset($_GET['project_id']) ? (int)$_GET['project_id'] : 0;
        
        if (!$projectId) {
            setFlashMessage('error', 'Invalid project ID');
           header('location:index.php?page=projects');
            return;
        }
        
        
        $project = $this->projectModel->getById($projectId);
        
        if (!$project) {
            setFlashMessage('error', 'Project not found');
           header('location:index.php?page=projects');
            return;
        }
        
        
        if (!$this->projectMemberModel->isUserMember($projectId, $userId) && $project['owner_id'] != $userId && $_SESSION['user']['role'] !== 'admin') {
            setFlashMessage('error', 'You do not have permission to add tasks to this project');
           header('location:index.php?page=projects');
            return;
        }
        
      
        $members = $this->projectMemberModel->getAcceptedMembers($projectId);
        
       
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
         
            $title = sanitize($_POST['title']);
            $description = sanitize($_POST['description']);
            $assigned_to = !empty($_POST['assigned_to']) ? (int)$_POST['assigned_to'] : null;
            $status = sanitize($_POST['status']);
            $due_date = sanitize($_POST['due_date']);
            
            // Validate input
            $errors = [];
            
            if (empty($title)) {
                $errors[] = 'Task title is required';
            }
            
            if (!in_array($status, ['To Do', 'In Progress', 'Done'])) {
                $errors[] = 'Invalid status selected';
            }
            
         
            if ($assigned_to) {
                $isMember = false;
                foreach ($members as $member) {
                    if ($member['user_id'] == $assigned_to) {
                        $isMember = true;
                        break;
                    }
                }
                
                if (!$isMember) {
                    $errors[] = 'Assigned user must be a member of the project';
                }
            }
           
            if (empty($errors)) {
                $taskData = [
                    'project_id' => $projectId,
                    'title' => $title,
                    'description' => $description,
                    'assigned_to' => $assigned_to,
                    'status' => $status,
                    'due_date' => $due_date,
                    'created_by' => $userId
                ];
                
                if ($this->taskModel->create($taskData)) {
                
                    setFlashMessage('success', 'Task created successfully');
                   header('location:index.php?page=project_view&id=' . $projectId);
                } else {
                    // Something went wrong
                    setFlashMessage('error', 'Something went wrong. Please try again.');
                }
            } else {
              
                foreach ($errors as $error) {
                    setFlashMessage('error', $error);
                }
            }
        }
        
        // Display create task form
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/tasks/create.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
   
    public function edit() {
        
        requireLogin();
        
        $userId = getCurrentUserId();
       
        $taskId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        if (!$taskId) {
            setFlashMessage('error', 'Invalid task ID');
           header('location:index.php?page=projects');
            return;
        }
        
        $task = $this->taskModel->getById($taskId);
        
        if (!$task) {
            setFlashMessage('error', 'Task not found');
           header('location:index.php?page=projects');
            return;
        }
       
        $project = $this->projectModel->getById($task['project_id']);
        
        // Check if user is a member of the project
        if (!$this->projectMemberModel->isUserMember($task['project_id'], $userId) && $project['owner_id'] != $userId && $_SESSION['user']['role'] !== 'admin') {
            setFlashMessage('error', 'You do not have permission to edit tasks for this project');
           header('location:index.php?page=projects');
            return;
        }
        
        // Get project members for task assignment
        $members = $this->projectMemberModel->getAcceptedMembers($task['project_id']);
        
        // Check if form is submitted
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize POST data
            $title = sanitize($_POST['title']);
            $description = sanitize($_POST['description']);
            $assigned_to = !empty($_POST['assigned_to']) ? (int)$_POST['assigned_to'] : null;
            $status = sanitize($_POST['status']);
            $due_date = sanitize($_POST['due_date']);
            
            // Validate input
            $errors = [];
            
            if (empty($title)) {
                $errors[] = 'Task title is required';
            }
            
            if (!in_array($status, ['To Do', 'In Progress', 'Done'])) {
                $errors[] = 'Invalid status selected';
            }
            
            // Validate assigned user is a member of the project
            if ($assigned_to) {
                $isMember = false;
                foreach ($members as $member) {
                    if ($member['user_id'] == $assigned_to) {
                        $isMember = true;
                        break;
                    }
                }
                
                if (!$isMember) {
                    $errors[] = 'Assigned user must be a member of the project';
                }
            }
            
            
            if (empty($errors)) {
                $taskData = [
                    'id' => $taskId,
                    'title' => $title,
                    'description' => $description,
                    'assigned_to' => $assigned_to,
                    'status' => $status,
                    'due_date' => $due_date
                ];
                
                if ($this->taskModel->update($taskData)) {
                    // Task updated successfully
                    setFlashMessage('success', 'Task updated successfully');
                   header('location:index.php?page=project_view&id=' . $task['project_id']);
                } else {
                    // Something went wrong
                    setFlashMessage('error', 'Something went wrong. Please try again.');
                }
            } else {
                foreach ($errors as $error) {
                    setFlashMessage('error', $error);
                }
            }
        }
        
       
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/tasks/edit.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
    
    
    public function delete() {
        // Require login
        requireLogin();
        
        $userId = getCurrentUserId();
        
       
        $taskId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        if (!$taskId) {
            setFlashMessage('error', 'Invalid task ID');
           header('location:index.php?page=projects');
            return;
        }
        
        
        $task = $this->taskModel->getById($taskId);
        
        if (!$task) {
            setFlashMessage('error', 'Task not found');
           header('location:index.php?page=projects');
            return;
        }
        
        // Get project data
        $project = $this->projectModel->getById($task['project_id']);
        
       
        if ($project['owner_id'] != $userId && $task['created_by'] != $userId && $_SESSION['user']['role'] !== 'admin') {
            setFlashMessage('error', 'You do not have permission to delete this task');
           header('location:index.php?page=project_view&id=' . $task['project_id']);
            return;
        }
        
        // Delete task
        if ($this->taskModel->delete($taskId)) {
            // Task deleted successfully
            setFlashMessage('success', 'Task deleted successfully');
        } else {
            // Something went wrong
            setFlashMessage('error', 'Something went wrong. Please try again.');
        }
        
       header('location:index.php?page=project_view&id=' . $task['project_id']);
    }
   
    public function updateStatus() {
        // Require login
        requireLogin();
        
        $userId = getCurrentUserId();
        
       
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
        
      
        $taskId = isset($_POST['task_id']) ? (int)$_POST['task_id'] : 0;
        $status = isset($_POST['status']) ? sanitize($_POST['status']) : '';
        
        if (!$taskId || !in_array($status, ['To Do', 'In Progress', 'Done'])) {
            if ($isAjax) {
                echo json_encode(['success' => false, 'message' => 'Invalid task ID or status']);
                exit;
            } else {
                setFlashMessage('error', 'Invalid task ID or status');
               header('location:index.php?page=projects');
                return;
            }
        }
       
        $task = $this->taskModel->getById($taskId);
        
        if (!$task) {
            if ($isAjax) {
                echo json_encode(['success' => false, 'message' => 'Task not found']);
                exit;
            } else {
                setFlashMessage('error', 'Task not found');
               header('location:index.php?page=projects');
                return;
            }
        }
        
        if (!$this->projectMemberModel->isUserMember($task['project_id'], $userId) && 
            $task['created_by'] != $userId && 
            $task['assigned_to'] != $userId && 
            $_SESSION['user']['role'] !== 'admin') {
            
            if ($isAjax) {
                echo json_encode(['success' => false, 'message' => 'You do not have permission to update this task']);
                exit;
            } else {
                setFlashMessage('error', 'You do not have permission to update this task');
               header('location:index.php?page=project_view&id=' . $task['project_id']);
                return;
            }
        }
        
       
        if ($this->taskModel->updateStatus($taskId, $status)) {
            // Status updated successfully
            if ($isAjax) {
             
                $project = $this->projectModel->getById($task['project_id']);
                echo json_encode([
                    'success' => true, 
                    'message' => 'Task status updated successfully',
                    'progress' => $project['progress']
                ]);
                exit;
            } else {
                setFlashMessage('success', 'Task status updated successfully');
               header('location:index.php?page=project_view&id=' . $task['project_id']);
            }
        } else {
            // Something went wrong
            if ($isAjax) {
                echo json_encode(['success' => false, 'message' => 'Something went wrong. Please try again.']);
                exit;
            } else {
                setFlashMessage('error', 'Something went wrong. Please try again.');
               header('location:index.php?page=project_view&id=' . $task['project_id']);
            }
        }
    }
}
?>
