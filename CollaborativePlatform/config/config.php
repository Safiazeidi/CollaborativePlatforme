<?php


// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);


session_start();

// Define base paths
define('ROOT_PATH', dirname(dirname(__FILE__)));
define('BASE_URL', 'https://' . $_SERVER['HTTP_HOST'] . '/');
define('ASSETS_URL', BASE_URL . 'assets/');

// File uploads settings
define('UPLOAD_PATH', ROOT_PATH . '/uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip']);


date_default_timezone_set('UTC');


require_once ROOT_PATH . '/config/database.php';


require_once ROOT_PATH . '/utils/helpers.php';
require_once ROOT_PATH . '/utils/auth.php';


function loadModel($model) {
    require_once ROOT_PATH . '/models/' . $model . '.php';
    return new $model();
}


function loadController($controller) {
    require_once ROOT_PATH . '/controllers/' . $controller . '.php';
    return new $controller();
}


function loadModels() {
    $models = [
        'User', 
        'Project', 
        'Task', 
        'Message', 
        'Notification', 
        'Document', 
        'ProjectMember'
    ];
    
    foreach ($models as $model) {
        require_once ROOT_PATH . '/models/' . $model . '.php';
    }
}


loadModels();
?>
