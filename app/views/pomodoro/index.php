<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pomodoro</title>
    <link rel="stylesheet" href="/Proje/public/assets/style.css">
</head>
<body>

<!--<video autoplay loop muted playsinline class="background-video">
  <source src="/Proje/public/assets/images/video2.mp4" type="video/mp4">
  Tarayıcınız video etiketini desteklemiyor.
</video> -->
    <?php require_once __DIR__ . '/../../helpers/auth.php'; ?>

    <input type="checkbox" id="checkbox" hidden>
    <label class="toggle" for="checkbox">
        <div class="bars" id="bar1"></div>
        <div class="bars" id="bar2"></div>
        <div class="bars" id="bar3"></div>
    </label>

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

    <div class="main">
        <div class="timer-container">
    <h1 id="timer" class="timer">25:00</h1>
    
   
    <div class="duration-inputs">
        <label for="pomodoro-duration">Etüt Süresi:</label>
        <input type="number" id="pomodoro-duration" value="25" min="1" max="60">
        <label for="break-duration">Mola Süresi:</label>
        <input type="number" id="break-duration" value="5" min="1" max="30">
    </div>
    <div class="etut-mola-buttons"> 
        <button id="etut-btn">Etüt</button>
        <button id="mola-btn">Mola</button>
    </div>
    <p class="focus-text">Odaklan!</p>
    <button id="start-btn" class="start-button">START</button>
</div>

        <?php #include('../app/views/todo/index.php'); ?>
    </div>
    
    <div id="todo-panel" class="todo-panel">
        <button id="toggle-todo" class="todo-toggle-btn">
            <span class="arrow"></span>
        </button>
        
        <h3>Yapılacaklar</h3>
        <form id="todo-form">
            <input type="text" id="todo-input" placeholder="Görev ekle..." required>
            <button type="submit">Ekle</button>
        </form>
        <ul id="todo-list">
            <li class="no-items">Henüz hiç görev yok.</li>
        </ul>
    </div>
    
    <script src="/Proje/public/assets/script.js"></script>
</body>
</html>