<?php
class AdminController {
    private $userModel;
    private $projectModel;
    private $projectMemberModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->projectModel = new Project();
        $this->projectMemberModel = new ProjectMember();
    }
    
    /*
      Admin users management
     */
    public function users() {
    
        requireAdmin();
        
        
        $search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
        
        
        if (!empty($search)) {
            $users = $this->userModel->search($search);
        } else {
            $users = $this->userModel->getAll();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_user'])) {
            $userId = (int)$_POST['user_id'];
            $firstName = sanitize($_POST['first_name']);
            $lastName = sanitize($_POST['last_name']);
            $email = sanitize($_POST['email']);
            $role = sanitize($_POST['role']);
            
          
            $errors = [];
            
            if (empty($firstName)) {
                $errors[] = 'First name is required';
            }
            
            if (empty($lastName)) {
                $errors[] = 'Last name is required';
            }
            
            if (empty($email)) {
                $errors[] = 'Email is required';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Invalid email format';
            }
            
            if (!in_array($role, ['admin', 'student', 'professional'])) {
                $errors[] = 'Invalid role selected';
            }
            
            
            if (empty($errors)) {
                $userData = [
                    'id' => $userId,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $email
                ];
                
                
                $user = $this->userModel->getById($userId);
                
                if ($user['role'] !== $role) {
                  
                    $roleUpdateQuery = "UPDATE users SET role = :role WHERE id = :id";
                    $database = new Database();
                    $conn = $database->getConnection();
                    $stmt = $conn->prepare($roleUpdateQuery);
                    $stmt->bindParam(':role', $role);
                    $stmt->bindParam(':id', $userId);
                    $stmt->execute();
                }
                
                if ($this->userModel->update($userData)) {
                    setFlashMessage('success', 'User updated successfully');
                    header('location:index.php?page=admin_users');
                } else {
                    setFlashMessage('error', 'Something went wrong. Please try again.');
                }
            } else {
                
                foreach ($errors as $error) {
                    setFlashMessage('error', $error);
                }
            }
        }
        
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
            $userId = (int)$_POST['user_id'];
            
            
            if ($userId === getCurrentUserId()) {
                setFlashMessage('error', 'You cannot delete your own account');
                header('location:index.php?page=admin_users');
                return;
            }
            
            if ($this->userModel->delete($userId)) {
                setFlashMessage('success', 'User deleted successfully');
                header('location:index.php?page=admin_users');
            } else {
                setFlashMessage('error', 'Something went wrong. Please try again.');
            }
        }
        
       
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/admin/users.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
    
    /* Admin projects management */
    public function projects() {
       
        requireAdmin();
        
        $search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
        
        
        if (!empty($search)) {
            $projects = $this->projectModel->search($search);
        } else {
            $projects = $this->projectModel->getAll();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_project'])) {
            $projectId = (int)$_POST['project_id'];
            $title = sanitize($_POST['title']);
            $description = sanitize($_POST['description']);
            $startDate = sanitize($_POST['start_date']);
            $endDate = sanitize($_POST['end_date']);
            $status = sanitize($_POST['status']);
            
            $errors = [];
            
            if (empty($title)) {
                $errors[] = 'Project title is required';
            }
            
            if (empty($description)) {
                $errors[] = 'Project description is required';
            }
            
            if (empty($startDate)) {
                $errors[] = 'Start date is required';
            }
            
            if (empty($endDate)) {
                $errors[] = 'End date is required';
            }
            
            if ($startDate > $endDate) {
                $errors[] = 'End date must be after start date';
            }
            
            if (!in_array($status, ['Not Started', 'In Progress', 'Completed'])) {
                $errors[] = 'Invalid status selected';
            }
            
            if (empty($errors)) {
               
                $project = $this->projectModel->getById($projectId);
                
                $projectData = [
                    'id' => $projectId,
                    'title' => $title,
                    'description' => $description,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'status' => $status,
                    'progress' => $project['progress']
                ];
                
                if ($this->projectModel->update($projectData)) {
                    setFlashMessage('success', 'Project updated successfully');
                    header('location:index.php?page=admin_projects');
                } else {
                    setFlashMessage('error', 'Something went wrong. Please try again.');
                }
            } else {
                
                foreach ($errors as $error) {
                    setFlashMessage('error', $error);
                }
            }
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_project'])) {
            $projectId = (int)$_POST['project_id'];
            
            if ($this->projectModel->delete($projectId)) {
                setFlashMessage('success', 'Project deleted successfully');
                header('location:index.php?page=admin_projects');
            } else {
                setFlashMessage('error', 'Something went wrong. Please try again.');
            }
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['view_members'])) {
            $projectId = (int)$_POST['project_id'];
            
            
            $project = $this->projectModel->getById($projectId);
            
            if (!$project) {
                setFlashMessage('error', 'Project not found');
                header('location:index.php?page=admin_projects');
                return;
            }
            
            
            $members = $this->projectMemberModel->getProjectMembers($projectId);
            
            echo '<script>
                $(document).ready(function() {
                    $("#projectMembersModal").modal("show");
                });
            </script>';
        }
        
        // Display admin projects page
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/admin/projects.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
}
?>
