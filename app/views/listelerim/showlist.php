<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Liste Detayları: <?php echo htmlspecialchars($list['Title'] ?? 'Liste'); ?></title>
    <link rel="stylesheet" href="/Proje/public/assets/liststyle.css"> 
    <link rel="stylesheet" href="/Proje/public/assets/listdescription.css"> 
</head>
<body>
    <?php require_once __DIR__ . '/../../helpers/auth.php'; ?>

    <input type="checkbox" id="checkbox" hidden>
    <label class="toggle" for="checkbox">
        <div class="bars" id="bar1"></div>
        <div class="bars" id="bar2"></div>
        <div class="bars" id="bar3"></div>
    </label>
    <div id="sidebar" class="sidebar">
        <ul class="menu">
            <li><a href="#">🏠 Ayarlar</a></li>
            <form method="post" action="/Proje/public/pomodoro">
                <button id="pomodoro" class="menu-button">⏱️ Pomodoro</button>
            </form>
            <li><a href="#">📅 Takvim</a></li>
            <form method="post" action="/Proje/public/list">
                <button id="list" class="menu-button">🧾Listelerim</button>
            </form>
            <form method="post" action="/Proje/public/logout">
                <button id="logout" class="menu-button-logout">🚪 Çıkış</button>
            </form>
        </ul>
    </div>
    <div class="center-list-container">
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

        <h2><?php echo htmlspecialchars($list['Title'] ?? 'Liste Başlığı Yok'); ?></h2>
        
        <form action="/Proje/public/create-task" method="POST" class="new-list-form">
            <input type="hidden" name="Task_Id" value="<?php echo htmlspecialchars($list['Task_Id']); ?>">
            <input type="text" name="item_content" placeholder="Yeni görev ekle..." required>
            <button type="submit" class="add-list-btn">+</button>
        </form>

        <ul class="my-lists">
            <?php if (!empty($listItems)): ?>
                <?php foreach ($listItems as $item): ?>
                    <li class="<?php echo $item['Status'] ? 'completed' : ''; ?>">
                        <div class="checkbox-container">
                            <input type="checkbox" id="cbx-<?php echo htmlspecialchars($item['Duty_Id']); ?>" 
                                   name="is_completed" <?php echo $item['Status'] ? 'checked' : ''; ?> 
                                   style="display: none;" 
                                   onchange="this.form.submit()" 
                                   form="toggle-status-form-<?php echo htmlspecialchars($item['Duty_Id']); ?>">
                            <label for="cbx-<?php echo htmlspecialchars($item['Duty_Id']); ?>" class="check">
                                <svg width="18px" height="18px" viewBox="0 0 18 18">
                                    <path d="M 1 9 L 1 9 c 0 -5 3 -8 8 -8 L 9 1 C 14 1 17 5 17 9 L 17 9 c 0 4 -4 8 -8 8 L 9 17 C 5 17 1 14 1 9 L 1 9 Z"></path>
                                    <polyline points="1 9 7 14 15 4"></polyline>
                                </svg>
                            </label>
                        </div>
                        
                        <form id="toggle-status-form-<?php echo htmlspecialchars($item['Duty_Id']); ?>" 
                              action="/Proje/public/toggle-duty-status" method="POST" style="display: none;">
                            <input type="hidden" name="duty_id" value="<?php echo htmlspecialchars($item['Duty_Id']); ?>">
                            <input type="hidden" name="task_id" value="<?php echo htmlspecialchars($list['Task_Id']); ?>">
                        </form>
                        
                        <span style="flex-grow: 1; text-align: left; <?php echo $item['Status'] ? 'text-decoration: line-through; opacity: 0.7;' : ''; ?>">
                            <?php echo htmlspecialchars($item['Content']); ?>
                        </span>
                        
                        <form action="/Proje/public/delete-duty" method="POST" style="display:inline-block; margin-left: 10px;">
                            <input type="hidden" name="duty_id" value="<?php echo htmlspecialchars($item['Duty_Id']); ?>">
                            <input type="hidden" name="task_id" value="<?php echo htmlspecialchars($list['Task_Id']); ?>">
                            <button type="submit" class="action-btn delete-btn" onclick="return confirm('Bu görevi silmek istediğinizden emin misiniz?');">
                                ❌
                            </button>
                        </form>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li style="text-align: center; padding: 20px; font-style: italic; opacity: 0.8;">Bu listede henüz hiç görev yok.</li>
            <?php endif; ?>
        </ul>

        <a href="/Proje/public/list" style="display: inline-block; margin-top: 20px; padding: 10px 20px; background-color: rgba(68, 187, 216, 0.5); color: white; text-decoration: none; border-radius: 5px; transition: background-color 0.3s ease, transform 0.2s ease; border: 1px solid rgba(0, 123, 255, 0.7); box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);">← Tüm Listelere Geri Dön</a>
    </div>

    <script src="/Proje/public/assets/script.js"></script>
</body>
</html>