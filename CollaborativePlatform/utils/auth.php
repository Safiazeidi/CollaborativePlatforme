<?php

function isLoggedIn() {
    return isset($_SESSION['user']) && !empty($_SESSION['user']['id']);
}


function requireLogin() {
    if (!isLoggedIn()) {
        setFlashMessage('error', 'You must be logged in to access this page');
        header('location:index.php?page=login');
        exit();
    }
}


function requireAdmin() {
    requireLogin();
    
    if ($_SESSION['user']['role'] !== 'admin') {
        setFlashMessage('error', 'You do not have permission to access this page');
        header('location:index.php?page=dashboard');
        exit();
    }
}


function getCurrentUser() {
    if (isLoggedIn()) {
        return $_SESSION['user'];
    }
    return null;
}


function getCurrentUserId() {
    if (isLoggedIn()) {
        return $_SESSION['user']['id'];
    }
    return null;
}


function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function loginUser($user) {
    // Remove sensitive data before storing in session
    unset($user['password']);
    
    // Set session
    $_SESSION['user'] = $user;
    
    // Regenerate session ID for security
    session_regenerate_id(true);
}


function logoutUser() {
    // Unset user session
    unset($_SESSION['user']);
    
    // Destroy session
    session_destroy();
}


function isProjectOwner($projectId) {
    if (!isLoggedIn()) {
        return false;
    }
    
    $project = new Project();
    $projectData = $project->getById($projectId);
    
    if (!$projectData) {
        return false;
    }
    
    return $projectData['owner_id'] == getCurrentUserId();
}


function canManageProject($projectId) {
    if (!isLoggedIn()) {
        return false;
    }
    
    // Admins can manage all projects
    if ($_SESSION['user']['role'] === 'admin') {
        return true;
    }
    
    // Check if user is the project owner
    return isProjectOwner($projectId);
}
?>
