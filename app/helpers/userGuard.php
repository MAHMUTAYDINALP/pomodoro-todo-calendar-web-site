<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/middleware.php';

global $pdo;

if (!isset($_SESSION['user_id'])) {
    header("Location: /proje/public/login");
    exit;
}

enforceOnlineStatus($pdo);