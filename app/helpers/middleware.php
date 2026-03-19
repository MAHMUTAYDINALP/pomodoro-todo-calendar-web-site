<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../models/AdminModel.php';

function isAdminLoggedIn($pdo){
    if (!isset($_SESSION['is_admin'])) {
        return false;
    }

    $adminModel = new AdminModel($pdo);

    $user = $adminModel->getUserById($_SESSION['user_id']);
    return $user && $user['Is_Admin'] == 1;
}

function enforceOnlineStatus($pdo){
    if (!isset($_SESSION['user_id'])) {
        return;
    }
    $stmt = $pdo->prepare("SELECT Is_Online FROM users WHERE User_Id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $result = $stmt->fetch();

    if (!$result || $result['Is_Online'] == 0) {
        session_unset();
        session_destroy();

        echo "<script>
                sessionStorage.setItem('redirectMessage', 'Oturumunuz sonlandırıldı. Lütfen tekrar giriş yapın.';
                window.location.href = '/proje/public/login';
            </script>";
        exit;
    }
}
?>
