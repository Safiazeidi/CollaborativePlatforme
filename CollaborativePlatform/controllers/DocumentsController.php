<?php
class DocumentsController {
    private $documentModel;
    private $projectModel;
    private $projectMemberModel;
    
    public function __construct() {
        $this->documentModel = new Document();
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
            setFlashMessage('error', 'You do not have permission to view documents for this project');
            header('location:index.php?page=projects');
            return;
        }
        
    
        $documents = $this->documentModel->getByProject($projectId);
       
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/documents/index.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
    
    
    public function upload() {
        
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
            setFlashMessage('error', 'You do not have permission to upload documents to this project');
            header('location:index.php?page=projects');
            return;
        }
       
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
          
            if (isset($_FILES['document']) && $_FILES['document']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['document'];
            
                $fileName = basename($file['name']);
                $fileSize = $file['size'];
                $fileType = $file['type'];
                $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $errors = [];
                
                if ($fileSize > MAX_FILE_SIZE) {
                    $errors[] = 'File is too large. Maximum size is ' . formatFileSize(MAX_FILE_SIZE);
                }
                
               
                if (!in_array($fileExt, ALLOWED_EXTENSIONS)) {
                    $errors[] = 'Invalid file type. Allowed types: ' . implode(', ', ALLOWED_EXTENSIONS);
                }
               
                if (empty($errors)) {
                 
                    $uploadDir = UPLOAD_PATH . 'project_' . $projectId . '/';
                    if (!file_exists($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    
                 
                    $newFileName = uniqid() . '_' . $fileName;
                    $filePath = $uploadDir . $newFileName;
                    
                    if (move_uploaded_file($file['tmp_name'], $filePath)) {
                      
                        $documentData = [
                            'project_id' => $projectId,
                            'user_id' => $userId,
                            'file_name' => $fileName,
                            'file_path' => $filePath,
                            'file_type' => $fileType,
                            'file_size' => $fileSize
                        ];
                        
                        if ($this->documentModel->upload($documentData)) {
                         
                            setFlashMessage('success', 'Document uploaded successfully');
                            header('location:index.php?page=documents&project_id=' . $projectId);
                        } else {
                           
                            unlink($filePath); 
                            setFlashMessage('error', 'Failed to add document to database. Please try again.');
                        }
                    } else {
                        
                        setFlashMessage('error', 'Failed to upload document. Please try again.');
                    }
                } else {
                 
                    foreach ($errors as $error) {
                        setFlashMessage('error', $error);
                    }
                }
            } else {
               
                $errorMessage = 'No file selected or upload error';
                if (isset($_FILES['document'])) {
                    switch ($_FILES['document']['error']) {
                        case UPLOAD_ERR_INI_SIZE:
                        case UPLOAD_ERR_FORM_SIZE:
                            $errorMessage = 'File is too large';
                            break;
                        case UPLOAD_ERR_PARTIAL:
                            $errorMessage = 'File was only partially uploaded';
                            break;
                        case UPLOAD_ERR_NO_FILE:
                            $errorMessage = 'No file was uploaded';
                            break;
                    }
                }
                setFlashMessage('error', $errorMessage);
            }
        }
        
        
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/documents/upload.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
    
   
    public function download() {
      
        requireLogin();
        
        $userId = getCurrentUserId();
        
        
        $documentId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        if (!$documentId) {
            setFlashMessage('error', 'Invalid document ID');
            header('location:index.php?page=projects');
            return;
        }
        
        $document = $this->documentModel->getById($documentId);
        
        if (!$document) {
            setFlashMessage('error', 'Document not found');
            header('location:index.php?page=projects');
            return;
        }
        

        $project = $this->projectModel->getById($document['project_id']);
        
       
        if (!$this->projectMemberModel->isUserMember($document['project_id'], $userId) && 
            $project['owner_id'] != $userId && 
            $_SESSION['user']['role'] !== 'admin') {
            setFlashMessage('error', 'You do not have permission to download this document');
            header('location:index.php?page=documents&project_id=' . $document['project_id']);
            return;
        }
        
        if (!file_exists($document['file_path'])) {
            setFlashMessage('error', 'File not found on server');
            header('location:index.php?page=documents&project_id=' . $document['project_id']);
            return;
        }
        
       
        header('Content-Description: File Transfer');
        header('Content-Type: ' . $document['file_type']);
        header('Content-Disposition: attachment; filename="' . $document['file_name'] . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($document['file_path']));
       
        ob_clean();
        flush();
        
        readfile($document['file_path']);
        exit;
    }
  
    public function delete() {
       
        requireLogin();
        
        $userId = getCurrentUserId();
        
        $documentId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        if (!$documentId) {
            setFlashMessage('error', 'Invalid document ID');
            header('location:index.php?page=projects');
            return;
        }
       
        $document = $this->documentModel->getById($documentId);
        
        if (!$document) {
            setFlashMessage('error', 'Document not found');
            header('location:index.php?page=projects');
            return;
        }
        
        $project = $this->projectModel->getById($document['project_id']);
        
        if ($document['user_id'] != $userId && $project['owner_id'] != $userId && $_SESSION['user']['role'] !== 'admin') {
            setFlashMessage('error', 'You do not have permission to delete this document');
            header('location:index.php?page=documents&project_id=' . $document['project_id']);
            return;
        }
       
        if ($this->documentModel->delete($documentId)) {
      
            setFlashMessage('success', 'Document deleted successfully');
        } else {
    
            setFlashMessage('error', 'Something went wrong. Please try again.');
        }
        
        header('location:index.php?page=documents&project_id=' . $document['project_id']);
    }
}
?>
