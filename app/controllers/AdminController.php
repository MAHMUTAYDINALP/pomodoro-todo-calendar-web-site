<?php
require_once __DIR__ . '/../models/AdminModel.php';

function adminPanel(){
    global $pdo;
    $adminModel = new AdminModel($pdo);
    $users = $adminModel->getAllUsers();

    require __DIR__ . '/../views/admin/AdminPanel.php';
}

function updateRole(){
    global $pdo;
    $adminModel = new AdminModel($pdo);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $userId = $_POST['user_id'];
        $isAdmin = isset($_POST['is_admin']) ? 1 : 0;
        $adminModel->updateUserRole($userId, $isAdmin);
    }

    header("Location: /proje/public/admin-panel");
    exit;
}

function logoutUser(){
    global $pdo;
    $adminModel = new AdminModel($pdo);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $userId = $_POST['user_id'];
        $user = $adminModel->getUserById($userId);
        
        if ($user && $user['Is_Online']) {
            $adminModel->forceLogout($userId);
        }
    }

    header("Location: /proje/public/admin-panel");
    exit;
}