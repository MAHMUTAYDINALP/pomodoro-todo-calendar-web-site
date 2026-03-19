<?php
final class UserModel
{
    private $pdo;
    
    public function __construct($pdo){
        $this->pdo = $pdo;
    }

    public function getUserByEmail($email){
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE Email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateRememberToken($userId, $token){
        $stmt = $this->pdo->prepare("UPDATE users SET Remember_Token = ? WHERE User_Id = ?");
        return $stmt->execute([$token, $userId]);
    }

    public function clearRememberToken($userId){
        $stmt = $this->pdo->prepare("UPDATE users SET Remember_Token = NULL WHERE User_Id = ?");
        return $stmt->execute([$userId]);
    }

    public function emailExists($email){
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE Email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch() !== false;
    }

    public function registerUSer($username, $email, $hashedPassword){
        $stmt = $this->pdo->prepare("INSERT INTO users (Username, Email, Password) VALUES (?, ?, ?)");
        return $stmt->execute([$username, $email, $hashedPassword]);
    }

    public function updateIsOnline($userId, $isOnline){
        $stmt = $this->pdo->prepare("UPDATE users SET Is_Online = ? WHERE User_Id = ?");
        return $stmt->execute([$isOnline, $userId]);
    }
}
