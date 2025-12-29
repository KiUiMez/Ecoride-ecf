<?php
class UserModel {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function createUser($pseudo, $email, $mot_de_passe) {
       if (!$this->pdo) return false;
    
        $sql = "INSERT INTO utilisateurs (pseudo, email, mot_de_passe, credits, role, created_at) 
            VALUES (:pseudo, :email, :mot_de_passe, 20, 'utilisateur', NOW())";
        $stmt = $this->pdo->prepare($sql);
    
    return $stmt->execute([
        'pseudo' => $pseudo,
        'email' => $email,
        'mot_de_passe' => password_hash($mot_de_passe, PASSWORD_DEFAULT)
    ]);
}

    
    public function getUserByEmail($email) {
        if (!$this->pdo) return null;
        
        $sql = "SELECT * FROM utilisateurs WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        
        return $stmt->fetch();
    }
    
    public function getUserByPseudo($pseudo) {
        if (!$this->pdo) return null;
        
        $sql = "SELECT * FROM utilisateurs WHERE pseudo = :pseudo";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['pseudo' => $pseudo]);
        
        return $stmt->fetch();
    }
    
    public function getUserById($id) {
        if (!$this->pdo) return null;
        
        $sql = "SELECT * FROM utilisateurs WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        return $stmt->fetch();
    }
}
?>
