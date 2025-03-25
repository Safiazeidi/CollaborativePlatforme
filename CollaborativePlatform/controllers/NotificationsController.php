<?php
class NotificationsController {
    private $notificationModel;
    private $projectModel;
    private $projectMemberModel;
    
    public function __construct() {
        $this->notificationModel = new Notification();
        $this->projectModel = new Project();
        $this->projectMemberModel = new ProjectMember();
    }
    
   
    public function index() {
        // Require login
        requireLogin();
        
        $userId = getCurrentUserId();
        
        // Get all notifications for the user
        $notifications = $this->notificationModel->getByUser($userId, 50);
        
        // Display notifications
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/notifications/index.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
    
   
    public function markAsRead() {
        
        requireLogin();
        
        $userId = getCurrentUserId();
        
      
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
        
        // Get notification ID
        $notificationId = isset($_POST['notification_id']) ? (int)$_POST['notification_id'] : 0;
        
       
        $markAll = isset($_POST['mark_all']) && $_POST['mark_all'] == 1;
        
        if ($markAll) {
         
            if ($this->notificationModel->markAllAsRead($userId)) {
                if ($isAjax) {
                    echo json_encode(['success' => true, 'message' => 'All notifications marked as read']);
                    exit;
                } else {
                    setFlashMessage('success', 'All notifications marked as read');
                    header('location:index.php?page=notifications');
                }
            } else {
                if ($isAjax) {
                    echo json_encode(['success' => false, 'message' => 'Something went wrong. Please try again.']);
                    exit;
                } else {
                    setFlashMessage('error', 'Something went wrong. Please try again.');
                    header('location:index.php?page=notifications');
                }
            }
        } else if ($notificationId) {
            // Mark single notification as read
            if ($this->notificationModel->markAsRead($notificationId, $userId)) {
                if ($isAjax) {
                    echo json_encode(['success' => true, 'message' => 'Notification marked as read']);
                    exit;
                } else {
                    setFlashMessage('success', 'Notification marked as read');
                    header('location:index.php?page=notifications');
                }
            } else {
                if ($isAjax) {
                    echo json_encode(['success' => false, 'message' => 'Something went wrong. Please try again.']);
                    exit;
                } else {
                    setFlashMessage('error', 'Something went wrong. Please try again.');
                    header('location:index.php?page=notifications');
                }
            }
        } else {
            if ($isAjax) {
                echo json_encode(['success' => false, 'message' => 'Invalid notification ID']);
                exit;
            } else {
                setFlashMessage('error', 'Invalid notification ID');
                header('location:index.php?page=notifications');
            }
        }
    }
    
    
    public function handleInvitation() {
        // Require login
        requireLogin();
        
        $userId = getCurrentUserId();
        
        
        $notificationId = isset($_POST['notification_id']) ? (int)$_POST['notification_id'] : 0;
        $projectId = isset($_POST['project_id']) ? (int)$_POST['project_id'] : 0;
        $action = isset($_POST['action']) ? sanitize($_POST['action']) : '';
        
        if (!$notificationId || !$projectId || !in_array($action, ['accept', 'decline'])) {
            setFlashMessage('error', 'Invalid parameters');
            header('location:index.php?page=notifications');
            return;
        }
        
        // Get notification data
        $notification = $this->notificationModel->getById($notificationId, $userId);
        
        if (!$notification || $notification['type'] !== 'project_invitation' || $notification['project_id'] != $projectId) {
            setFlashMessage('error', 'Invalid notification');
            header('location:index.php?page=notifications');
            return;
        }
        
        // Update project member status
        $status = $action === 'accept' ? 'accepted' : 'declined';
        
        if ($this->projectMemberModel->updateStatus($projectId, $userId, $status)) {
            // Mark notification as read
            $this->notificationModel->markAsRead($notificationId, $userId);
            
            // Set success message
            $message = $action === 'accept' ? 'Project invitation accepted' : 'Project invitation declined';
            setFlashMessage('success', $message);
            
            // Redirect based on action
            if ($action === 'accept') {
                header('location:index.php?page=project_view&id=' . $projectId);
            } else {
                header('location:index.php?page=notifications');
            }
        } else {
            setFlashMessage('error', 'Something went wrong. Please try again.');
            header('location:index.php?page=notifications');
        }
    }
    
   
    public function getUnreadCount() {
        // Require login
        requireLogin();
        
        $userId = getCurrentUserId();
        
      
        if (empty($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            exit;
        }
        
      
        $count = $this->notificationModel->getUnreadCount($userId);
        
        // Return count as JSON
        echo json_encode([
            'success' => true,
            'count' => $count
        ]);
        exit;
    }
}
?>
