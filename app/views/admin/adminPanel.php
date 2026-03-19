<?php 
require_once __DIR__ . '/../../helpers/middleware.php';
require_once __DIR__ . '/../../../config/db.php';
require_once __DIR__ . '/../../helpers/userGuard.php';

if (!isAdminLoggedIn($pdo)) {
    header("Location: /proje/public/login");
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr1">
    <head>
        <meta charset="UTF-8">
        <title>Admin</title>
        <link rel="stylesheet" href="/proje/public/assets/admin.css">
    </head>
    <body>
        <!-- sidebar Başlangıç -->
        <input type="checkbox" id="checkbox" hidden>
        <label class="toggle" for="checkbox">
            <div class="bars" id="bar1"></div>
            <div class="bars" id="bar2"></div>
            <div class="bars" id="bar3"></div>
        </label>
        
        <div id="sidebar" class="sidebar">
            <ul class="menu">
                <li><a href="#">📅 Takvim</a></li>
                <li><a href="">Kullanıcılar</a></li>
            </ul>
            <ul class="menu logout">
                <li><a href='#'>🚪 Çıkış</a></li>
            </ul>
        </div>
        <!-- sidebar Bitiş -->

        
        <div class="container">
            <h1>Yönetici Paneli</h1>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kullanıcı Adı</th>
                        <th>Email</th>
                        <th>Admin</th>
                        <th>Online/Offline</th>
                        <th>İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $user) : ?>
                        <tr>
                            <td><?= htmlspecialchars($user['User_Id']) ?></td>
                            <td><?= htmlspecialchars($user['Username']) ?></td>
                            <td><?= htmlspecialchars($user['Email']) ?></td>
                            <td>
                                <form action="/proje/public/update-role" method="POST">
                                    <input type="hidden" name="user_id" value="<?= $user['User_Id'] ?>">
                                    <input type="checkbox" name="is_admin" onchange="this.form.submit()" <?= $user['Is_Admin'] ? 'checked' : '' ?>>
                                </form>
                            </td>
                            <td><?= htmlspecialchars($user['Is_Online'] ? '🟢' : '🔴') ?></td>
                            <td>
                                <form action="/proje/public/admin-user-logout" method="POST">
                                    <input type="hidden" name="user_id" value="<?= $user['User_Id'] ?>">
                                    <button class="logout-btn" type="submit" <?= $user['Is_Online'] && !$user['Is_Admin'] ? '' : 'disabled' ?>>Çıkış</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </body>
</html>