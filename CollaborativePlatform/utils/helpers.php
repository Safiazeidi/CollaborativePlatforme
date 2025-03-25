<?php

function redirect($url) {
    header("Location: " . BASE_URL . $url);
    exit;
}

function setFlashMessage($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}


function getFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}


function displayFlashMessage() {
    $flash = getFlashMessage();
    if ($flash) {
        $type = $flash['type'];
        $message = $flash['message'];
        
        $alertClass = 'alert-info';
        if ($type === 'success') $alertClass = 'alert-success';
        if ($type === 'error') $alertClass = 'alert-danger';
        if ($type === 'warning') $alertClass = 'alert-warning';
        
        echo '<div class="alert ' . $alertClass . ' alert-dismissible fade show" role="alert">';
        echo $message;
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
        echo '</div>';
    }
}


function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function formatDate($date, $format = 'd M Y') {
    return date($format, strtotime($date));
}

function calculateProgress($totalTasks, $completedTasks) {
    if ($totalTasks == 0) {
        return 0;
    }
    return round(($completedTasks / $totalTasks) * 100);
}
function generateToken($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

function hasRole($role) {
    if (!isset($_SESSION['user']) || !isset($_SESSION['user']['role'])) {
        return false;
    }
    return $_SESSION['user']['role'] === $role;
}

function isProjectMember($projectId, $userId) {
    $projectMember = new ProjectMember();
    return $projectMember->isUserMember($projectId, $userId);
}

function getUserDisplayName($user) {
    if (isset($user['first_name']) && isset($user['last_name'])) {
        return $user['first_name'] . ' ' . $user['last_name'];
    }
    return $user['username'];
}


function formatFileSize($bytes) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= pow(1024, $pow);
    return round($bytes, 2) . ' ' . $units[$pow];
}
?>
