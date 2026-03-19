    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>listelerim</title>
        <link rel="stylesheet" href="/Proje/public/assets/liststyle.css">
        
        
    </head>
    <body>

            <?php require_once __DIR__ . '/../../helpers/auth.php'; ?>

                <!-- Bunu <body> etiketi içindeki uygun bir yere (örn. <div class="main">'in üstüne) ekle -->

                        <!-- Menü Butonu (animasyonlu) -->
                        <input type="checkbox" id="checkbox" hidden>
                        <label class="toggle" for="checkbox">
                        <div class="bars" id="bar1"></div>
                        <div class="bars" id="bar2"></div>
                        <div class="bars" id="bar3"></div>
                        </label>

            <!-- Sidebar menü -->
               <div id="sidebar" class="sidebar">
            <ul class="menu">
            <form method = "post" action = "/Proje/public/pomodoro">
                <button id="pomodoro" class="menu-button">⏱️ Pomodoro</button>
            </form> 
            <form method="post" action="/Proje/public/calendar">
            <button id="calendar" class="menu-button">📅 Takvim</button>
            </form>
            <form method = "post" action = "/Proje/public/list">
                <button id="list" class="menu-button">🧾Listelerim</button>
            </form> 
           
        </ul>
         <form method = "post" action = "/Proje/public/logout">
                <button id="logout" class="menu-button-logout">🚪 Çıkış</button>
            </form> 
        </div>
        <!-- sidebar Bitiş -->

                
                <div class="center-list-container">
            <h2>Görev Listeleri</h2>

            <?php if (isset($_SESSION['success_message'])): ?>
                <div style="background-color: #4CAF50; color: white; padding: 10px; margin-bottom: 15px; border-radius: 5px; width: 100%; text-align: center;">
                    <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error_message'])): ?>
                <div style="background-color: #f44336; color: white; padding: 10px; margin-bottom: 15px; border-radius: 5px; width: 100%; text-align: center;">
                    <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                </div>
            <?php endif; ?>

            <form id="new-list-form" action="/Proje/public/create-list" class="new-list-form" method="POST">
                <input type="text" id="new-list-name" name="list_name" placeholder="Yeni liste adı girin..." required>
                <button type="submit" class="add-list-btn">+</button>
            </form>

            <ul id="my-dynamic-lists" class="my-lists">
                <?php if (!empty($lists)): ?>
                    <?php foreach ($lists as $list): ?>
                        <li class="list-item">
    <a href="/Proje/public/view-list-details?list_id=<?php echo htmlspecialchars($list['Task_Id']); ?>" class="list-title-link">
        <span class="list-title"><?php echo htmlspecialchars($list['Title']); ?></span>
    </a>
    
    <!-- Butonlar için container -->
    <div class="list-actions" action="/Proje/public/show-list" method="GET">
        <!-- Düzenle Butonu -->
        <a href="/Proje/public/show-list?list_id=<?php echo htmlspecialchars($list['Task_Id']); ?>" class="action-btn">👁️</a>

        
        <!-- Silme işlemi için form -->
        <form action="/Proje/public/delete-list" method="POST" style="display:inline;">
    <!-- Silinecek listenin ID’si gizli input ile gönderiliyor -->
    <input type="hidden" name="list_id" value="<?php echo htmlspecialchars($list['Task_Id']); ?>">

    <!-- Onay penceresi ile silme işlemi: return confirm(...) true dönerse form submit olur -->
    <button type="submit" class="action-btn" onclick="return confirm('Bu listeyi silmek istediğinize emin misiniz?')">🗑️</button>
</form>
    </div>
</li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li class="no-lists">Henüz hiç listeniz yok. Yeni bir liste ekleyin!</li>
                <?php endif; ?>
            </ul>
        </div>

        
        


            <?php #include('../app/views/todo/index.php'); ?>
        </div>
        
        <script src="/Proje/public/assets/script.js"></script>
    </body>
    </html>