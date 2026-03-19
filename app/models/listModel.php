<?php

namespace app\models;

require_once __DIR__ . '/../../config/db.php';

class listModel
{
    private $db;

    public function __construct()
    {
        global $pdo;
        $this->db = $pdo;
    }

    protected static $tableName = 'Tasks';

    public function createList($userId, $Title)
    {
        // Description ve Status kaldırıldığı için sadece User_Id ve Title
        $query = "INSERT INTO " . self::$tableName . " (User_Id, Title) VALUES (?, ?)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$userId, $Title]);
    }

    public function getAllListsByUserId($userId)
    {
        $sql = "SELECT Task_Id, Title FROM " . self::$tableName . " WHERE User_Id = ?";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$userId]);
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Listeleri çekme hatası: " . $e->getMessage());
            return [];
        }
    }
    
    public function getListById($id)
    {
        // Description kaldırıldığı için sadece Task_Id ve Title
        $query = "SELECT Task_Id, Title FROM tasks WHERE Task_Id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function deleteListById($id)
    {
        $query = "DELETE FROM tasks WHERE Task_Id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function createTask($TaskId, $content, $status)
    {
        $sql = "INSERT INTO duty (Task_Id, Content, Status) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$TaskId, $content, $status]);
    }

    public function getDutiesByTaskId($taskId)
    {
        $sql = "SELECT Duty_Id, Content, Status FROM duty WHERE Task_Id = ? ORDER BY Duty_Id ASC";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$taskId]);
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Görevleri çekme hatası: " . $e->getMessage());
            return [];
        }
    }

    // Görevin mevcut durumunu almak için yeni bir metot eklememiz gerekiyor (toggleDutyStatus için)
    public function getDutyById($dutyId)
    {
        $sql = "SELECT Duty_Id, Content, Status, Task_Id FROM duty WHERE Duty_Id = ?";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$dutyId]);
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Görev çekme hatası: " . $e->getMessage());
            return null;
        }
    }


    public function updateDutyStatus($dutyId, $status)
    {
        $sql = "UPDATE duty SET Status = ? WHERE Duty_Id = ?";
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$status, $dutyId]);
        } catch (\PDOException $e) {
            error_log("Görev durumu güncelleme hatası: " . $e->getMessage());
            return false;
        }
    }

    public function deleteDutyById($dutyId)
    {
        $sql = "DELETE FROM duty WHERE Duty_Id = ?";
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$dutyId]);
        } catch (\PDOException $e) {
            error_log("Görev silme hatası: " . $e->getMessage());
            return false;
        }
    }
}