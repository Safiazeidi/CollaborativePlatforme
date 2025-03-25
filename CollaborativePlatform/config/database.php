<?php
class Database {
    private $conn;

    // Méthode pour se connecter à la base de données
    public function getConnection() {
        $this->conn = null;

        try {
            // Connexion à MySQL avec XAMPP
            $host = 'localhost';
            $dbname = 'db_collaborative';
            $username = 'root';
            $password = ''; 

            $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8";
            $this->conn = new PDO($dsn, $username, $password);
            
            
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo 'Erreur de connexion : ' . $e->getMessage();
        }

        return $this->conn;
    }
}
?>
