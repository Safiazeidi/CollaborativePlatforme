<?php
class UsersController {
    private $userModel;
    private $notificationModel;
    private $projectModel;
    private $taskModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->notificationModel = new Notification();
        $this->projectModel = new Project();
        $this->taskModel = new Task();
    }
    
    
    public function home() {
        if (isLoggedIn()) {
          
            header('location: index.php?page=dashboard');
        } else {
           
            require_once ROOT_PATH . '/views/layouts/header.php';
            require_once ROOT_PATH . '/views/users/login.php';
            require_once ROOT_PATH . '/views/layouts/footer.php';
        }
    }
    
    
    public function login() {
        
        if (isLoggedIn()) {
           header('location: index.php?page=dashboard');
            return;
        }
        
      
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
           
            $username = sanitize($_POST['username']);
            $password = $_POST['password'];
            
            
            $errors = [];
            
            if (empty($username)) {
                $errors[] = 'Username or email is required';
            }
            
            if (empty($password)) {
                $errors[] = 'Password is required';
            }
            
            
            if (empty($errors)) {
                $user = $this->userModel->login($username, $password);
                
                if ($user) {
                    // Login successful
                    loginUser($user);
                    setFlashMessage('success', 'Login successful. Welcome, ' . $user['username'] . '!');
                   header('location: index.php?page=dashboard');
                } else {
                    // Login failed
                    $errors[] = 'Invalid username/email or password';
                }
            }
            
          
            if (!empty($errors)) {
                foreach ($errors as $error) {
                    setFlashMessage('error', $error);
                }
            }
        }
        
    
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/users/login.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
    
    public function register() {
        // Check if already logged in
        if (isLoggedIn()) {
            header('location: index.php?page=dashboard');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
          
            $username = sanitize($_POST['username']);
            $email = sanitize($_POST['email']);
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            $first_name = sanitize($_POST['first_name']);
            $last_name = sanitize($_POST['last_name']);
            $role = sanitize($_POST['role']);
            
            // Validate input
            $errors = [];
            
            if (empty($username)) {
                $errors[] = 'Username is required';
            } elseif (strlen($username) < 3) {
                $errors[] = 'Username must be at least 3 characters';
            }
            
            if (empty($email)) {
                $errors[] = 'Email is required';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Invalid email format';
            }
            
            if (empty($password)) {
                $errors[] = 'Password is required';
            } elseif (strlen($password) < 6) {
                $errors[] = 'Password must be at least 6 characters';
            }
            
            if ($password !== $confirm_password) {
                $errors[] = 'Passwords do not match';
            }
            
            if (empty($first_name)) {
                $errors[] = 'First name is required';
            }
            
            if (empty($last_name)) {
                $errors[] = 'Last name is required';
            }
            
            if (!in_array($role, ['student', 'professional', 'admin'])) {
                $errors[] = 'Invalid role selected';
            }
            
           
            if (empty($errors)) {
                $userData = [
                    'username' => $username,
                    'email' => $email,
                    'password' => $password,
                    'first_name' => $first_name,
                    'last_name' => $last_name,
                    'role' => $role
                ];
                
                if ($this->userModel->create($userData)) {
                    // Registration successful
                    setFlashMessage('success', 'Registration successful. Please log in.');
                    header('location: index.php?page=login');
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
        
        
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/users/register.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
    
    
    public function dashboard() {
        // Require login
        requireLogin();
        
        // Get current user data
        $userId = getCurrentUserId();
        $user = $this->userModel->getById($userId);
        
        // Get user's projects
        $projects = $this->projectModel->getByUser($userId);
        
        // Get user's tasks
        $tasks = $this->taskModel->getByAssignedUser($userId);
        
        $unreadNotifications = $this->notificationModel->getUnreadCount($userId);
        
       
        $notifications = $this->notificationModel->getByUser($userId, 5);
        
        // Get invited projects
        $projectMember = new ProjectMember();
        $invitedProjects = $projectMember->getInvitedProjects($userId);
        
        
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/users/dashboard.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
    
    
    public function profile() {
        // Require login
        requireLogin();
        
        // Get current user data
        $userId = getCurrentUserId();
        $user = $this->userModel->getById($userId);
        
        // Check if form is submitted
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $first_name = sanitize($_POST['first_name']);
            $last_name = sanitize($_POST['last_name']);
            $email = sanitize($_POST['email']);
            $current_password = $_POST['current_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            
            
            $errors = [];
            
            if (empty($first_name)) {
                $errors[] = 'First name is required';
            }
            
            if (empty($last_name)) {
                $errors[] = 'Last name is required';
            }
            
            if (empty($email)) {
                $errors[] = 'Email is required';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Invalid email format';
            }
            
           
            if (!empty($current_password) || !empty($new_password) || !empty($confirm_password)) {
               
                if (!password_verify($current_password, $user['password'])) {
                    $errors[] = 'Current password is incorrect';
                }
                
                if (empty($new_password)) {
                    $errors[] = 'New password is required';
                } elseif (strlen($new_password) < 6) {
                    $errors[] = 'New password must be at least 6 characters';
                }
                
                if ($new_password !== $confirm_password) {
                    $errors[] = 'New passwords do not match';
                }
            }
            
            if (empty($errors)) {
                $userData = [
                    'id' => $userId,
                    'first_name' => $first_name,
                    'last_name' => $last_name,
                    'email' => $email
                ];
                
               
                if (!empty($new_password)) {
                    $userData['password'] = $new_password;
                }
                
                if ($this->userModel->update($userData)) {
                    // Update successful
                    setFlashMessage('success', 'Profile updated successfully');
                    
                    // Update session data
                    $_SESSION['user']['first_name'] = $first_name;
                    $_SESSION['user']['last_name'] = $last_name;
                    $_SESSION['user']['email'] = $email;
                    
                    header('location:index.php?page=profile');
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
        
     
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/users/profile.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
    
    
    public function resetPassword() {
        
        if (isLoggedIn()) {
            header('location:index.php?page=dashboard');
            return;
        }
        
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
          
            $email = sanitize($_POST['email']);
          
            $errors = [];
            
            if (empty($email)) {
                $errors[] = 'Email is required';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Invalid email format';
            }
           
            if (empty($errors)) {
                $token = $this->userModel->createPasswordResetToken($email);
                
                if ($token) {
                   
                    $resetLink = BASE_URL . 'index.php?page=reset_password_confirm&email=' . urlencode($email) . '&token=' . $token;
                    
                    setFlashMessage('success', 'Password reset instructions have been sent to your email.<br><br>For development: <a href="' . $resetLink . '">Click here to reset your password</a>');
                    
                    header('location:index.php?page=login');
                } else {
                    setFlashMessage('error', 'Email address not found');
                }
            } else {
                
                foreach ($errors as $error) {
                    setFlashMessage('error', $error);
                }
            }
        }
     
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/users/reset_password.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
    
    public function resetPasswordConfirm() {
       
        if (isLoggedIn()) {
            header('location:index.php?page=dashboard');
            return;
        }
      
        $email = isset($_GET['email']) ? $_GET['email'] : '';
        $token = isset($_GET['token']) ? $_GET['token'] : '';
       
        $valid = $this->userModel->verifyPasswordResetToken($email, $token);
        
        if (!$valid) {
            setFlashMessage('error', 'Invalid or expired reset link');
            header('location:index.php?page=login');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            
            
            $errors = [];
            
            if (empty($password)) {
                $errors[] = 'Password is required';
            } elseif (strlen($password) < 6) {
                $errors[] = 'Password must be at least 6 characters';
            }
            
            if ($password !== $confirm_password) {
                $errors[] = 'Passwords do not match';
            }
            
            
            if (empty($errors)) {
                if ($this->userModel->resetPassword($email, $password)) {
                
                    setFlashMessage('success', 'Password reset successful. You can now log in with your new password.');
                    header('location:index.php?page=login');
                } else {
                   
                    setFlashMessage('error', 'Something went wrong. Please try again.');
                }
            } else {
                // If there are errors, display them
                foreach ($errors as $error) {
                    setFlashMessage('error', $error);
                }
            }
        }
        
        // Display reset password confirmation form
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/users/reset_password_confirm.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
    
    
    public function logout() {
        // Logout user
        logoutUser();
        
        // Redirect to login page
        setFlashMessage('success', 'You have been logged out.');
        header('location:index.php?page=login');
    }
}
?>
