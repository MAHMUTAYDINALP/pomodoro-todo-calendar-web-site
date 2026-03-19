<!DOCTYPE html>
<html lang="tr">
    <head>
        <meta charset="UTF-8">
        <title>Register</title>
        <link rel="stylesheet" href="/proje/public/assets/register.css">
    </head>
    <body>
        <div class="container">
            <div class="login-box register-box">
                <h2>Sign Up</h2>
                <?php if (!empty($error)) : ?>
                    <p class="error-message"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>
                <form method="POST" action="/proje/public/register">
                    <div class="input-box">
                        <input type="text" name="username" value="<?= htmlspecialchars($username ?? '') ?>" required />
                        <label>Kullanıcı Adı</label>
                    </div>
                    <div class="input-box">
                        <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required />
                        <label>Email</label>
                    </div>
                    <div class="input-box">
                        <input type="password" name="password" required />
                        <label>Şifre</label>
                    </div>
                    <div class="input-box">
                        <input type="password" name="password_confirm" required />
                        <label>Şifre Tekrar</label>
                    </div>
                    <button class="btn" type="submit">Kayıt Ol</button>
                    <div class="signup-link">
                        <a href="/proje/public/login">Zaten bir hesabınız var mı? Giriş Yapın</a>
                    </div>
                </form>    
            </div>
            <?php for($i=0; $i<50; $i++) : ?>
                <span style="--i : <?= $i ?>;"></span>
            <?php endfor; ?>
        </div>
    </body>
</html>