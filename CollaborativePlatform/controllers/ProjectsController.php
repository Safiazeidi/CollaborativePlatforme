<?php
class ProjectsController {
    private $projectModel;
    private $userModel;
    private $taskModel;
    private $projectMemberModel;
    private $messageModel;
    private $notificationModel;
    private $documentModel;
    
    public function __construct() {
        $this->projectModel = new Project();
        $this->userModel = new User();
        $this->taskModel = new Task();
        $this->projectMemberModel = new ProjectMember();
        $this->messageModel = new Message();
        $this->notificationModel = new Notification();
        $this->documentModel = new Document();
    }
    
    
    public function index() {
        // Require login
        requireLogin();
        
        $userId = getCurrentUserId();
        
        // Get user's projects
        $projects = $this->projectModel->getByUser($userId);
        
        // Display projects list
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/projects/index.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
    
    /* Create new project
     */
    public function create() {
        // Require login
        requireLogin();
        
        $userId = getCurrentUserId();
        
        // Check if form is submitted
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize POST data
            $title = sanitize($_POST['title']);
            $description = sanitize($_POST['description']);
            $start_date = sanitize($_POST['start_date']);
            $end_date = sanitize($_POST['end_date']);
            
            // Validate input
            $errors = [];
            
            if (empty($title)) {
                $errors[] = 'Project title is required';
            }
            
            if (empty($description)) {
                $errors[] = 'Project description is required';
            }
            
            if (empty($start_date)) {
                $errors[] = 'Start date is required';
            }
            
            if (empty($end_date)) {
                $errors[] = 'End date is required';
            }
            
            if ($start_date > $end_date) {
                $errors[] = 'End date must be after start date';
            }
            
            // If no errors, create project
            if (empty($errors)) {
                $projectData = [
                    'title' => $title,
                    'description' => $description,
                    'owner_id' => $userId,
                    'start_date' => $start_date,
                    'end_date' => $end_date,
                    'status' => 'Not Started'
                ];
                
                if ($this->projectModel->create($projectData)) {
                    // Project created successfully
                    setFlashMessage('success', 'Project created successfully');
                    header('location:index.php?page=projects');
                } else {
                    // Something went wrong
                    setFlashMessage('error', 'Something went wrong. Please try again.');
                }
            } else {
                // If there are errors, display them
                foreach ($errors as $error) {
                    setFlashMessage('error', $error);
                }
            }
        }
        
        // Display create project form
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/projects/create.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
   
    public function view() {
        // Require login
        requireLogin();
        
        $userId = getCurrentUserId();
        
        // Get project ID from URL
        $projectId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        if (!$projectId) {
            setFlashMessage('error', 'Invalid project ID');
            header('location:index.php?page=projects');
            return;
        }
        
        // Get project data
        $project = $this->projectModel->getById($projectId);
        
        if (!$project) {
            setFlashMessage('error', 'Project not found');
            header('location:index.php?page=projects');
            return;
        }
        
        // Check if user is a member of the project
        if (!$this->projectMemberModel->isUserMember($projectId, $userId) && $project['owner_id'] != $userId && $_SESSION['user']['role'] !== 'admin') {
            setFlashMessage('error', 'You do not have permission to view this project');
            header('location:index.php?page=projects');
            return;
        }
        
        // Get project members
        $members = $this->projectMemberModel->getAcceptedMembers($projectId);
        
        // Get project tasks
        $tasks = $this->taskModel->getByProject($projectId);
        
        // Get task statistics
        $taskStats = $this->taskModel->getProjectTaskStats($projectId);
        
        // Get project messages
        $messages = $this->messageModel->getLatestByProject($projectId);
        
        // Get project documents
        $documents = $this->documentModel->getByProject($projectId);
        
        // Display project details
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/projects/view.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
    
    /* Edit project
     */
    public function edit() {
        // Require login
        requireLogin();
        
        $userId = getCurrentUserId();
        
        // Get project ID from URL
        $projectId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        if (!$projectId) {
            setFlashMessage('error', 'Invalid project ID');
            header('location:index.php?page=projects');
            return;
        }
        
        // Get project data
        $project = $this->projectModel->getById($projectId);
        
        if (!$project) {
            setFlashMessage('error', 'Project not found');
            header('location:index.php?page=projects');
            return;
        }
        
        // Check if user is the project owner or admin
        if ($project['owner_id'] != $userId && $_SESSION['user']['role'] !== 'admin') {
            setFlashMessage('error', 'You do not have permission to edit this project');
            header('location:index.php?page=projects');
            return;
        }
        
        // Check if form is submitted
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $title = sanitize($_POST['title']);
            $description = sanitize($_POST['description']);
            $start_date = sanitize($_POST['start_date']);
            $end_date = sanitize($_POST['end_date']);
            $status = sanitize($_POST['status']);
            
            // Validate input
            $errors = [];
            
            if (empty($title)) {
                $errors[] = 'Project title is required';
            }
            
            if (empty($description)) {
                $errors[] = 'Project description is required';
            }
            
            if (empty($start_date)) {
                $errors[] = 'Start date is required';
            }
            
            if (empty($end_date)) {
                $errors[] = 'End date is required';
            }
            
            if ($start_date > $end_date) {
                $errors[] = 'End date must be after start date';
            }
            
            if (!in_array($status, ['Not Started', 'In Progress', 'Completed'])) {
                $errors[] = 'Invalid status selected';
            }
            
            // If no errors, update project
            if (empty($errors)) {
                $projectData = [
                    'id' => $projectId,
                    'title' => $title,
                    'description' => $description,
                    'start_date' => $start_date,
                    'end_date' => $end_date,
                    'status' => $status,
                    'progress' => $project['progress']
                ];
                
                if ($this->projectModel->update($projectData)) {
                    // Project updated successfully
                    setFlashMessage('success', 'Project updated successfully');
                    header('location:index.php?page=project_view&id=' . $projectId);
                } else {
                    // Something went wrong
                    setFlashMessage('error', 'Something went wrong. Please try again.');
                }
            } else {
                // If there are errors, display them
                foreach ($errors as $error) {
                    setFlashMessage('error', $error);
                }
            }
        }
        
        // Display edit project form
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/projects/edit.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
    
    /* Delete project
     */
    public function delete() {
        // Require login
        requireLogin();
        
        $userId = getCurrentUserId();
        
        // Get project ID from URL
        $projectId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        if (!$projectId) {
            setFlashMessage('error', 'Invalid project ID');
            header('location:index.php?page=projects');
            return;
        }
        
        // Get project data
        $project = $this->projectModel->getById($projectId);
        
        if (!$project) {
            setFlashMessage('error', 'Project not found');
            header('location:index.php?page=projects');
            return;
        }
        
        // Check if user is the project owner or admin
        if ($project['owner_id'] != $userId && $_SESSION['user']['role'] !== 'admin') {
            setFlashMessage('error', 'You do not have permission to delete this project');
            header('location:index.php?page=projects');
            return;
        }
        
        // Delete project
        if ($this->projectModel->delete($projectId)) {
            // Project deleted successfully
            setFlashMessage('success', 'Project deleted successfully');
        } else {
            // Something went wrong
            setFlashMessage('error', 'Something went wrong. Please try again.');
        }
        
        header('location:index.php?page=projects');
    }
    
    /*
      Invite members to project
     */
    public function invite() {
        // Require login
        requireLogin();
        
        $userId = getCurrentUserId();
        
        // Get project ID from URL
        $projectId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        if (!$projectId) {
            setFlashMessage('error', 'Invalid project ID');
            header('location:index.php?page=projects');
            return;
        }
        
        // Get project data
        $project = $this->projectModel->getById($projectId);
        
        if (!$project) {
            setFlashMessage('error', 'Project not found');
            header('location:index.php?page=projects');
            return;
        }
        
        // Check if user is the project owner or admin
        if ($project['owner_id'] != $userId && $_SESSION['user']['role'] !== 'admin') {
            setFlashMessage('error', 'You do not have permission to invite members to this project');
            header('location:index.php?page=projects');
            return;
        }
        
        // Get current project members
        $members = $this->projectMemberModel->getProjectMembers($projectId);
        
        // Extract member IDs
        $memberIds = array_column($members, 'user_id');
        
        //  (not already members)
        $availableUsers = [];
        $allUsers = $this->userModel->getAll();
        
        foreach ($allUsers as $user) {
            if (!in_array($user['id'], $memberIds)) {
                $availableUsers[] = $user;
            }
        }
        
        // Check if form is submitted
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['invite'])) {
            // Get selected user ID
            $inviteUserId = (int)$_POST['user_id'];
            
            // Validate selection
            if (!$inviteUserId) {
                setFlashMessage('error', 'Please select a user to invite');
            } else {
                // Check if user is already a member
                if (in_array($inviteUserId, $memberIds)) {
                    setFlashMessage('error', 'User is already a member of this project');
                } else {
                    // Invite user
                    $memberData = [
                        'project_id' => $projectId,
                        'user_id' => $inviteUserId,
                        'status' => 'pending'
                    ];
                    
                    if ($this->projectMemberModel->create($memberData)) {
                        // Invitation sent successfully
                        setFlashMessage('success', 'Invitation sent successfully');
                        header('location:index.php?page=project_invite&id=' . $projectId);
                    } else {
                        // Something went wrong
                        setFlashMessage('error', 'Something went wrong. Please try again.');
                    }
                }
            }
        }
        
        // Check if remove member form is submitted
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove'])) {
            // Get member ID to remove
            $removeUserId = (int)$_POST['member_id'];
            
            // Remove member
            if ($this->projectMemberModel->removeMember($projectId, $removeUserId)) {
                // Member removed successfully
                setFlashMessage('success', 'Member removed successfully');
                header('location:index.php?page=project_invite&id=' . $projectId);
            } else {
                // Something went wrong
                setFlashMessage('error', 'Something went wrong. Please try again.');
            }
        }
        
        // Display invite members form
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/projects/invite.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
}
?>
