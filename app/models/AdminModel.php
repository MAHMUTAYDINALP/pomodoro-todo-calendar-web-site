<?php
final class AdminModel{
    private $pdo;

    public function __construct($pdo){
        $this->pdo = $pdo;
    }

    public function getAllUsers(){
        $stmt = $this->pdo->query("SELECT * FROM users");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateUserRole($userId, $isAdmin){
        $stmt = $this->pdo->prepare("UPDATE users SET Is_Admin = ? WHERE User_Id = ?");
        return $stmt->execute([$isAdmin, $userId]);
    }

    public function forceLogout($userId){
        $stmt = $this->pdo->prepare("UPDATE users SET Remember_Token = NULL, Is_Online = 0 WHERE User_Id = ?");
        return $stmt->execute([$userId]);
    }

    public function getUserById($userId){
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE User_Id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}