<?php

require_once 'config/config.php';

// Get page parameter from URL
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Define allowed pages and their controllers
$pages = [
    // Public pages
    'home' => ['controller' => 'UsersController', 'action' => 'home', 'auth' => false],
    'login' => ['controller' => 'UsersController', 'action' => 'login', 'auth' => false],
    'register' => ['controller' => 'UsersController', 'action' => 'register', 'auth' => false],
    'reset_password' => ['controller' => 'UsersController', 'action' => 'resetPassword', 'auth' => false],
    'reset_password_confirm' => ['controller' => 'UsersController', 'action' => 'resetPasswordConfirm', 'auth' => false],
    'logout' => ['controller' => 'UsersController', 'action' => 'logout', 'auth' => true],
    
    // User pages
    'dashboard' => ['controller' => 'UsersController', 'action' => 'dashboard', 'auth' => true],
    'profile' => ['controller' => 'UsersController', 'action' => 'profile', 'auth' => true],
    
    // Project pages
    'projects' => ['controller' => 'ProjectsController', 'action' => 'index', 'auth' => true],
    'project_create' => ['controller' => 'ProjectsController', 'action' => 'create', 'auth' => true],
    'project_view' => ['controller' => 'ProjectsController', 'action' => 'view', 'auth' => true],
    'project_edit' => ['controller' => 'ProjectsController', 'action' => 'edit', 'auth' => true],
    'project_delete' => ['controller' => 'ProjectsController', 'action' => 'delete', 'auth' => true],
    'project_invite' => ['controller' => 'ProjectsController', 'action' => 'invite', 'auth' => true],
    
    // Task pages
    'tasks' => ['controller' => 'TasksController', 'action' => 'index', 'auth' => true],
    'task_create' => ['controller' => 'TasksController', 'action' => 'create', 'auth' => true],
    'task_edit' => ['controller' => 'TasksController', 'action' => 'edit', 'auth' => true],
    'task_delete' => ['controller' => 'TasksController', 'action' => 'delete', 'auth' => true],
    'task_update_status' => ['controller' => 'TasksController', 'action' => 'updateStatus', 'auth' => true],
    
    // Messages pages
    'messages' => ['controller' => 'MessagesController', 'action' => 'index', 'auth' => true],
    'message_send' => ['controller' => 'MessagesController', 'action' => 'send', 'auth' => true],
    
    // Notification pages
    'notifications' => ['controller' => 'NotificationsController', 'action' => 'index', 'auth' => true],
    'notification_read' => ['controller' => 'NotificationsController', 'action' => 'markAsRead', 'auth' => true],
    'notification_handle' => ['controller' => 'NotificationsController', 'action' => 'handleInvitation', 'auth' => true],
    
    // Document pages
    'documents' => ['controller' => 'DocumentsController', 'action' => 'index', 'auth' => true],
    'document_upload' => ['controller' => 'DocumentsController', 'action' => 'upload', 'auth' => true],
    'document_download' => ['controller' => 'DocumentsController', 'action' => 'download', 'auth' => true],
    'document_delete' => ['controller' => 'DocumentsController', 'action' => 'delete', 'auth' => true],
    
    // Admin pages
    'admin_users' => ['controller' => 'AdminController', 'action' => 'users', 'auth' => true, 'admin' => true],
    'admin_projects' => ['controller' => 'AdminController', 'action' => 'projects', 'auth' => true, 'admin' => true]
];


if (!array_key_exists($page, $pages)) {
    // Redirect to 404 or home page
    setFlashMessage('error', 'Page not found');
    redirect('index.php');
    exit();
}

// Get page configuration
$pageConfig = $pages[$page];

// Check authentication requirement
if ($pageConfig['auth'] && !isLoggedIn()) {
    setFlashMessage('error', 'You must be logged in to access this page');
    redirect('index.php?page=login');
    exit();
}

// Check admin requirement
if (isset($pageConfig['admin']) && $pageConfig['admin'] && $_SESSION['user']['role'] !== 'admin') {
    setFlashMessage('error', 'You do not have permission to access this page');
    redirect('index.php?page=dashboard');
    exit();
}

// Load the controller
$controllerName = $pageConfig['controller'];
$controller = loadController($controllerName);

// Call the action
$action = $pageConfig['action'];
$controller->$action();
?>
