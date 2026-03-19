<?php
require_once __DIR__ . '/userGuard.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__.'/../../config/db.php';

if (isset($_SESSION['user_id'])) {
    return;
}

if (isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];

    $stmt = $pdo->prepare("SELECT * FROM Users WHERE Remember_Token = ?");
    $stmt->execute([$token]);
    $user = $stmt->fetch();
    if ($user) {
        $_SESSION['user_id'] = $user['User_Id'];
        $_SESSION['user_name'] = $user['Username'];
        return;
    }
}
header("Location: /login");
exit;
