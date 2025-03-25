<?php
class MessagesController {
    private $messageModel;
    private $projectModel;
    private $projectMemberModel;
    
    public function __construct() {
        $this->messageModel = new Message();
        $this->projectModel = new Project();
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
            setFlashMessage('error', 'You do not have permission to view messages for this project');
           header('location:index.php?page=projects');
            return;
        }
        
        
        $messages = $this->messageModel->getByProject($projectId);
        
    
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/messages/index.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
    
    
    public function send() {
        // Require login
        requireLogin();
        
        $userId = getCurrentUserId();
        
       
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
        
        
        $projectId = isset($_POST['project_id']) ? (int)$_POST['project_id'] : 0;
        $messageText = isset($_POST['message']) ? sanitize($_POST['message']) : '';
        
        if (!$projectId || empty($messageText)) {
            if ($isAjax) {
                echo json_encode(['success' => false, 'message' => 'Invalid project ID or empty message']);
                exit;
            } else {
                setFlashMessage('error', 'Invalid project ID or empty message');
               header('location:index.php?page=projects');
                return;
            }
        }
        
        // Check if user is a member of the project
        if (!$this->projectMemberModel->isUserMember($projectId, $userId) && 
            !isProjectOwner($projectId) && 
            $_SESSION['user']['role'] !== 'admin') {
            
            if ($isAjax) {
                echo json_encode(['success' => false, 'message' => 'You do not have permission to send messages to this project']);
                exit;
            } else {
                setFlashMessage('error', 'You do not have permission to send messages to this project');
               header('location:index.php?page=projects');
                return;
            }
        }
        
        // Create message
        $messageData = [
            'project_id' => $projectId,
            'sender_id' => $userId,
            'message' => $messageText
        ];
        
        if ($this->messageModel->create($messageData)) {
            // Message sent successfully
            if ($isAjax) {
                
                $messages = $this->messageModel->getLatestByProject($projectId, 1);
                $message = $messages[0] ?? null;
                
                echo json_encode([
                    'success' => true, 
                    'message' => 'Message sent successfully',
                    'data' => $message
                ]);
                exit;
            } else {
                setFlashMessage('success', 'Message sent successfully');
               header('location:index.php?page=messages&project_id=' . $projectId);
            }
        } else {
            
            if ($isAjax) {
                echo json_encode(['success' => false, 'message' => 'Something went wrong. Please try again.']);
                exit;
            } else {
                setFlashMessage('error', 'Something went wrong. Please try again.');
               header('location:index.php?page=messages&project_id=' . $projectId);
            }
        }
    }
    
   
    public function getNewMessages() {
        // Require login
        requireLogin();
        
        $userId = getCurrentUserId();
        
       
        if (empty($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            exit;
        }
        
        // Get project ID and last message ID
        $projectId = isset($_GET['project_id']) ? (int)$_GET['project_id'] : 0;
        $lastId = isset($_GET['last_id']) ? (int)$_GET['last_id'] : 0;
        
        if (!$projectId) {
            echo json_encode(['success' => false, 'message' => 'Invalid project ID']);
            exit;
        }
        
        // Check if user is a member of the project
        if (!$this->projectMemberModel->isUserMember($projectId, $userId) && 
            !isProjectOwner($projectId) && 
            $_SESSION['user']['role'] !== 'admin') {
            
            echo json_encode(['success' => false, 'message' => 'You do not have permission to view messages for this project']);
            exit;
        }
        
        // Get new messages
        $messages = $this->messageModel->getNewMessages($projectId, $lastId);
        
        // Return messages as JSON
        echo json_encode([
            'success' => true,
            'data' => $messages
        ]);
        exit;
    }
}
?>
