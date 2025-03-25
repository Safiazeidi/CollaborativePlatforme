<?php
class User {
    private $conn;
    private $table = 'users';

    // User properties
    public $id;
    public $username;
    public $email;
    public $password;
    public $role;
    public $first_name;
    public $last_name;
    public $profile_image;
    public $created_at;
    public $updated_at;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function create($data) {
        // Hash password
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        
        // Prepare query
        $query = "INSERT INTO " . $this->table . " 
                (username, email, password, role, first_name, last_name) 
                VALUES (:username, :email, :password, :role, :first_name, :last_name)";
        
        // Prepare statement
        $stmt = $this->conn->prepare($query);
        
        // Clean data
        $username = htmlspecialchars(strip_tags($data['username']));
        $email = htmlspecialchars(strip_tags($data['email']));
        $role = htmlspecialchars(strip_tags($data['role']));
        $first_name = htmlspecialchars(strip_tags($data['first_name']));
        $last_name = htmlspecialchars(strip_tags($data['last_name']));
        
        // Bind parameters
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':first_name', $first_name);
        $stmt->bindParam(':last_name', $last_name);
        
        // Execute query
        try {
            if ($stmt->execute()) {
                $this->id = $this->conn->lastInsertId();
                return true;
            }
        } catch (PDOException $e) {
            // Check for duplicate entry (PostgreSQL error code 23505 is for unique violation)
            if ($e->getCode() == 23505) {
                if (strpos($e->getMessage(), 'username')) {
                    setFlashMessage('error', 'Username already exists');
                } else if (strpos($e->getMessage(), 'email')) {
                    setFlashMessage('error', 'Email already exists');
                } else {
                    setFlashMessage('error', 'Error creating user. Please try again.');
                }
            } else {
                setFlashMessage('error', 'Error creating user. Please try again: ' . $e->getMessage());
            }
            return false;
        }
        
        return false;
    }

   
    public function getByEmail($email) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        
        $email = htmlspecialchars(strip_tags($email));
        $stmt->bindParam(':email', $email);
        
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        
        return false;
    }
    
  
    public function getByUsername($username) {
        $query = "SELECT * FROM " . $this->table . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        
        $username = htmlspecialchars(strip_tags($username));
        $stmt->bindParam(':username', $username);
        
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        
        return false;
    }
    
 
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id', $id);
        
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        
        return false;
    }
    
 
    public function update($data) {
        $query = "UPDATE " . $this->table . " 
                SET first_name = :first_name, 
                    last_name = :last_name,
                    email = :email";
        
        // Add password update if provided
        if (!empty($data['password'])) {
            $query .= ", password = :password";
        }
        
        $query .= " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        // Clean data
        $first_name = htmlspecialchars(strip_tags($data['first_name']));
        $last_name = htmlspecialchars(strip_tags($data['last_name']));
        $email = htmlspecialchars(strip_tags($data['email']));
        $id = $data['id'];
        
        // Bind parameters
        $stmt->bindParam(':first_name', $first_name);
        $stmt->bindParam(':last_name', $last_name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':id', $id);
        
        // Bind password if provided
        if (!empty($data['password'])) {
            $password = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt->bindParam(':password', $password);
        }
        
        try {
            if ($stmt->execute()) {
                return true;
            }
        } catch (PDOException $e) {
            // Handle duplicate email (PostgreSQL unique violation)
            if ($e->getCode() == 23505 && strpos($e->getMessage(), 'email')) {
                setFlashMessage('error', 'Email already exists');
            } else {
                setFlashMessage('error', 'Error updating profile. Please try again: ' . $e->getMessage());
            }
            return false;
        }
        
        return false;
    }
    
   
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id', $id);
        
        try {
            if ($stmt->execute()) {
                return true;
            }
        } catch (PDOException $e) {
            return false;
        }
        
        return false;
    }
    
   
    public function login($username, $password) {
        // Check if username is email
        if (filter_var($username, FILTER_VALIDATE_EMAIL)) {
            $user = $this->getByEmail($username);
        } else {
            $user = $this->getByUsername($username);
        }
        
        // Check if user exists
        if (!$user) {
            return false;
        }
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            return $user;
        }
        
        return false;
    }
    
  
    public function createPasswordResetToken($email) {
        // Check if email exists
        $user = $this->getByEmail($email);
        if (!$user) {
            return false;
        }
        
        // Generate token
        $token = bin2hex(random_bytes(16));
        
        // Delete any existing tokens for this email
        $query = "DELETE FROM password_reset WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        // Insert new token
        $query = "INSERT INTO password_reset (email, token) VALUES (:email, :token)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':token', $token);
        
        if ($stmt->execute()) {
            return $token;
        }
        
        return false;
    }
    
   
    public function verifyPasswordResetToken($email, $token) {
        $query = "SELECT * FROM password_reset 
                WHERE email = :email AND token = :token 
                AND created_at > (NOW() - INTERVAL '1 hour')
                LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':token', $token);
        
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
   
    public function resetPassword($email, $password) {
        $query = "UPDATE " . $this->table . " SET password = :password WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        
        $password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':email', $email);
        
        // Delete any tokens for this email
        $deleteQuery = "DELETE FROM password_reset WHERE email = :email";
        $deleteStmt = $this->conn->prepare($deleteQuery);
        $deleteStmt->bindParam(':email', $email);
        $deleteStmt->execute();
        
        return $stmt->execute();
    }
    
   
    public function getAll() {
        $query = "SELECT id, username, email, role, first_name, last_name, created_at FROM " . $this->table . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    
    public function getByRole($role) {
        $query = "SELECT id, username, email, role, first_name, last_name FROM " . $this->table . " 
                WHERE role = :role 
                ORDER BY first_name, last_name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':role', $role);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
  
    public function search($search) {
        $query = "SELECT id, username, email, role, first_name, last_name FROM " . $this->table . " 
                WHERE username LIKE :search 
                OR email LIKE :search 
                OR first_name LIKE :search 
                OR last_name LIKE :search 
                LIMIT 20";
        
        $stmt = $this->conn->prepare($query);
        
        $searchTerm = "%{$search}%";
        $stmt->bindParam(':search', $searchTerm);
        
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
