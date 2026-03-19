<?php
require_once __DIR__ . '/../models/UserModel.php';

function login(){
    global $pdo;
    $userModel = new UserModel($pdo);

    $error = '';
    $email = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $remember = isset($_POST['remember']);

        $user = $userModel->getUserByEmail($email);

        if ($user && $user['Is_Admin']) {
            $error = "Yönetici kullanıcılar giriş yapamaz";
        }

        elseif ($user && password_verify($password, $user['Password'])) {
            session_start();
            $_SESSION['user_id'] = $user['User_Id'];
            $_SESSION['user_name'] = $user['Username'];
            $_SESSION['is_admin'] = $user['Is_Admin'];
            $userModel->updateIsOnline($user['User_Id'], 1);

            if ($remember) {
                $token = bin2hex(random_bytes(32));
                setcookie("remember_token", $token, time() + (86400 * 30), "/", "", false, true);
                $userModel->updateRememberToken($user['User_Id'], $token);
            }
            else {
                setcookie("remember_token", "", time() - 3600, "/", "", false, true);
                $userModel->clearRememberToken($user['User_Id']);
            }
            header("Location: /proje/public/pomodoro");
            exit;
        }
        else {
            $error = "E-posta veya şifre hatalı.";
        }
    }
    require __DIR__.'/../views/auth/login.php';
}

function adminLogin(){
    global $pdo;
    $userModel = new UserModel($pdo);

    $error = '';
    $email = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $remember = isset($_POST['remember']);

        $user = $userModel->getUserByEmail($email);

        if ($user && !$user['Is_Admin']) {
            $error = "Yönetici olmayan kullanıcılar giriş yapamaz";
        }
        elseif ($user && password_verify($password, $user['Password'])) {
            session_start();
            $_SESSION['user_id'] = $user['User_Id'];
            $_SESSION['user_name'] = $user['Username'];
            $_SESSION['is_admin'] = $user['Is_Admin'];
            $userModel->updateIsOnline($user['User_Id'], 1);
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                setcookie("remember_token", $token, time() + (86400 * 30), "/", "", false, true);
                $userModel->updateRememberToken($user['User_Id'], $token);
            }
            else {
                setcookie("remember_token", "", time() - 3600, "/", "", false, true);
                $userModel->clearRememberToken($user['User_Id']);
            }
            header("Location: /proje/public/admin-panel");
            exit;
        }
        else {
            $error = "E-posta veya şifre hatalı.";
        }
    }
    require __DIR__.'/../views/auth/adminLogin.php';
}

function register(){
    global $pdo;
    $userModel = new UserModel($pdo);

    $error = '';
    $success = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $password_confirm = $_POST['password_confirm'];

        if (!$username || !$email || !$password || !$password_confirm) {
            $error = "Lütfen tüm alanları doldurun";
        }
        elseif (strlen($password) < 6) {
            $error = "Şifreniz en az 6 karakter içermelidir.";
        }
        elseif ($password !== $password_confirm) {
            $error = "Şifreler eşleşmiyor";
        }
        elseif ($userModel->emailExists($email)) {
            $error = "Bu e-posta adresi kayıtlı.";
        }
        else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            if ($userModel->registerUser($username, $email, $hashedPassword)) {
                $success = "Kayıt başarılı! Giriş yapabilirsiniz.";
                header("Location: /proje/public/login?success=1");
                exit;
            }
            else {
                $error = "Kayıt sırasında bir sorun oluştu.";
            }
        }
    }
    require __DIR__ . '/../views/auth/register.php';
}

function logout(){
    session_start();
    global $pdo;
    $userModel = new UserModel($pdo);

    if (isset($_SESSION['user_id'])) {
        $userModel->updateIsOnline($_SESSION['user_id'], 0);
        $userModel->clearRememberToken($_SESSION['user_id']);
    }

    if (isset($_COOKIE['remember_token'])) {
        setcookie('remember_token', '', time() - 3600, "/", "", false, true);
    }

    session_unset();
    session_destroy();

    header("Location: /proje/public/login");
    exit;
}