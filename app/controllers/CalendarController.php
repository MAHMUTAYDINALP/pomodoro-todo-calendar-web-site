<?php
require __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../models/EventModel.php';
function calendar(){
    require __DIR__ . '/../helpers/auth.php';
    global $pdo;
    $eventModel = new EventModel($pdo);
    $userId = $_SESSION['user_id'];
    $year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');
    $month = isset($_GET['month']) ? (int)$_GET['month'] : date('n');
    $currentYear = date('Y');
    $targetValue = $year * 100 + $month;
    $minValue = ($currentYear - 1) * 100 + 12;
    $maxValue = ($currentYear + 1) * 100 + 1;

    if (!isset($_GET['year']) || !isset($_GET['month'])) {
        $todayMonth = date('n');
        $todayYear = date('Y');
        header("Location: " . BASE_URL . "/calendar?month={$todayMonth}&year={$todayYear}");
        exit;
    }

    if ($targetValue < $minValue) {
        header("Location: " . BASE_URL . "/calendar?month=12" . "&year=" . ($currentYear - 1));
        exit;
    }
    elseif ($targetValue > $maxValue) {
        header("Location: " . BASE_URL . "/calendar?month=1" . "&year=" . ($currentYear + 1));
        exit;
    }
    $startDate = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-01";
    $endDate = date("Y-m-t", strtotime($startDate));
    $events = $eventModel->getEventsForMonth($userId, $startDate, $endDate);

    require __DIR__ . '/../views/calendar/index.php';
}

function isAjaxRequest(){
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

function addEvent(){
    require __DIR__ . '/../helpers/auth.php';
    global $pdo;
    $eventModel = new EventModel($pdo);
    $isAjax =  isAjaxRequest();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $userId = $_SESSION['user_id'] ?? null;
        $isAdmin = $_SESSION['is_admin'];
        if (!$userId) {
            if ($isAjax) {
                http_response_code(401);
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Oturum açmanız gerekiyor.']);
            }
            else {
                header("Location: " . BASE_URL . "/login");
            }
            exit;
        }

        $eventDate = $_POST['event_date'] ?? null;
        $eventTitle = trim($_POST['title'] ?? '');
        $eventDescription = trim($_POST['description'] ?? '');

        if (!$eventDate || !$eventTitle) {
            if ($isAjax) {
                http_response_code(400);
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Tarih ve başlık zorunludur.']);
            }
            else {
                header("Location: " . BASE_URL . "/calendar?error=1");
            }
            exit;
        }
        $eventModel->addEvent($userId, $eventDate, $eventTitle, $eventDescription, $isAdmin);

        if ($isAjax) {
            header('Conetnt-Type: application/json');
            echo json_encode(['success' => true]);
        }
        else {
            header("Location: " . BASE_URL . "/calendar?month=" . date('n', strtotime($eventDate)) . "&year=" . date('Y', strtotime($eventDate)));
        }
        exit;
    }
    else{
        if ($isAjax) {
            http_response_code(405);
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Yalnızca POST destekleniyor.']);
        }
        else {
            header("Location: " . BASE_URL . "/calendar");
        }
        exit;
    }
}

function getEventsByDate(){
    header("Content-Type: application/json");
    require __DIR__ . '/../helpers/auth.php';
    global $pdo;
    $eventModel = new EventModel($pdo);
    $userId = $_SESSION['user_id'] ?? null;
    $date = $_GET['date'] ?? null;
    if (!$userId || !$date) {
        http_response_code(400);
        echo json_encode(['error' => 'Eksik veri.']);
        return;
    }

    $events = $eventModel->getEventsByDate($userId, $date);
    echo json_encode($events);
}

function updateEvents(){
    require __DIR__ . '/../helpers/auth.php';
    global $pdo;
    $eventModel = new EventModel($pdo);

    header('Content-Type: application/json');

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $userId = $_SESSION['user_id'] ?? null;
        $eventId = $_POST['event_id'] ?? null;
        $title = trim($_POST['title']) ?? '';
        $description = trim($_POST['description']) ?? '';
        $isAdmin = $_SESSION['is_admin'];

        if (!$userId || !$eventId || !$title) {
            http_response_code(400);
            echo json_encode(['error' => 'Eksik veri.']);
            exit;
        }

        $success = $eventModel->updateEvent($eventId, $userId, $title, $description, $isAdmin);

        if ($success) {
            echo json_encode(['success' => true]);
        }
        else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Etkinlik güncellenemedi.']);
        }
        exit;
    }
    else {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Geçersiz istek.']);
        exit;
    }
}

function deleteEvent(){
    require __DIR__ . '/../helpers/auth.php';
    global $pdo;
    $eventModel = new EventModel($pdo);
    header('Content-Type: application/json');

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $userId = $_SESSION['user_id'] ?? null;
        $eventId = $_POST['event_id'] ?? null;
        $isAdmin = $_SESSION['is_admin'];

        if (!$userId || !$eventId) {
            http_response_code(400);
            echo json_encode(['error' => 'Eksik veri.']);
            exit;
        }

        $deleted = $eventModel->deleteEvent($eventId, $userId, $isAdmin);
        if ($deleted) {
            echo json_encode(['success' => true]);
        }
        else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Etkinlik silinemedi.']);
        }
        exit;
    }
    else {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Geçersiz istek.']);
        exit;
    }
}
