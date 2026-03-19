<!DOCTYPE html>
<html lang = "tr">
    <head>
        <meta charset = "UTF-8">
        <title>Login</title>
        <link rel = "stylesheet" href = "/proje/public/assets/login.css">
    </head>
    <body>
        <?php if(isset($_GET['success']) && $_GET['success'] == '1'): ?>
            <script>alert("Kayıt başarılı!")</script>
        <?php endif; ?>
        <div class = "container">
            <div class = "login-box">
                <h2>Login</h2>
                <?php if (!empty($error)) : ?>
                    <p style = "color: red; text-align: center;"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>
                <form method = "POST" action = "/proje/public/login">
                    <div class = "input-box">
                        <input type = "email" name = "email" required value = "<?= htmlspecialchars($email ?? '') ?>" />
                        <label>Email</label> 
                    </div>
                    <div class = "input-box">
                        <input type = "password" name = "password" required />
                        <label>Password</label>
                    </div>
                    <div class = "checkbox-container">
                        <input type="checkbox" id = "remember" name = "remember">
                        <label for="remember">Remember me</label>
                    </div>
                    <button class = "btn" type = "submit">Login</button>
                    <div class = "signup-link">
                        <a href="/proje/public/register">Sign Up</a>
                    </div>
                </form>
            </div>
            <?php for ($i=0; $i < 50; $i++) : ?>
                <span style = "--i : <?= $i ?>;"></span>
            <?php endfor; ?>
        </div>
        <div class="admin-link">
            <a href="/proje/public/admin-login">Admin Girişi</a>
        </div>
    </body>
</html>