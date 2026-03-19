<?php
final class EventModel
{
    private $pdo;

    public function __construct($pdo){
        $this->pdo = $pdo;
    }

    public function getEventsForMonth($userId, $startDate, $endDate){
        $stmt = $this->pdo->prepare("SELECT * FROM events WHERE (User_Id = ? OR User_Id IS NULL) AND Event_Date BETWEEN ? AND ?");
        $stmt->execute([$userId, $startDate, $endDate]);
        return $stmt->fetchAll();
    }

    public function addEvent($userId, $eventDate, $title, $description, $isAdmin){
        if ($isAdmin) {
            $stmt = $this->pdo->prepare("INSERT INTO events (User_Id, Event_Date, Title, Description) VALUES (NULL, ?, ?, ?)");
            return $stmt->execute([$eventDate, $title, $description]);
        }
        $stmt = $this->pdo->prepare("INSERT INTO events (User_Id, Event_Date, Title, Description) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$userId, $eventDate, $title, $description]);
    }

    public function getEventsByDate($userId, $date){
        $stmt = $this->pdo->prepare("SELECT * FROM events WHERE (User_Id = ? OR User_Id IS NULL) AND Event_Date = ?");
        $stmt->execute([$userId, $date]);
        return $stmt->fetchAll();
    }

    public function updateEvent($eventId, $userId, $title, $description, $isAdmin){
        if ($isAdmin) {
            $stmt = $this->pdo->prepare("UPDATE events SET Title = ?, Description = ? WHERE Event_Id = ?");
            return $stmt->execute([$title, $description, $eventId]);
        }
        $stmt = $this->pdo->prepare("UPDATE events SET Title = ?, Description = ? WHERE Event_Id = ? AND User_Id = ?");
        return $stmt->execute([$title, $description, $eventId, $userId]);
    }

    public function deleteEvent($eventId, $userId, $isAdmin){
        if ($isAdmin) {
            $stmt = $this->pdo->prepare("DELETE FROM events WHERE Event_Id = ?");
            return $stmt->execute([$eventId]);
        }
        $stmt = $this->pdo->prepare("DELETE FROM events WHERE Event_Id = ? AND User_Id = ?");
        return $stmt->execute([$eventId, $userId]);
    }
}
