<?php 
require_once __DIR__ . '/../../helpers/middleware.php';
require_once __DIR__ . '/../../../config/db.php';
require_once __DIR__ . '/../../helpers/userGuard.php';
?>

<!DOCTYPE html>
<html lang="tr">
    <head>
        <meta charset="UTF-8">
        <title>Calendar</title>
        <link rel="stylesheet" href="/proje/public/assets/calendar.css">
    </head>
    <body>
        <?php
        
            if (!isset($month)) {
    $month = date('m');
            }

        if (!isset($year)) {

    $year = date('Y');
        }

        
if (!isset($events)) {
    $events = [];
}


            require_once __DIR__ . '/../../helpers/CalendarUtils.php';

            $prevMonth = $month - 1;
            $prevYear = $year;
            if ($prevMonth == 0) {
                $prevMonth = 12;
                $prevYear--;
            }
            $nextMonth = $month + 1;
            $nextYear = $year;
            if ($nextMonth == 13) {
                $nextMonth = 1;
                $nextYear++;
            }
            $daysInMonth = date('t', strtotime("$year-$month-01"));
        ?>
        <!-- sidebar Başlangıç -->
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
        
        
        <div class="calendar-container">
            <div class ="calendar-header">
                <a href="?month=<?= $prevMonth ?>&year=<?= $prevYear ?>" class="nav-button">←</a>
                <h2><?= date('F', strtotime("$year-$month-01")) . " " . "$year" ?></h2>
                <a href="?month=<?= $nextMonth ?>&year=<?= $nextYear ?>" class="nav-button">→</a>
            </div>
            <div class="calendar-grid">
                <?php
                    $daysInMonth = date('t', strtotime("$year-$month-01"));
                    $firstDayOfMonth = date('N', strtotime("$year-$month-01"));
                    for ($i=1; $i < $firstDayOfMonth; $i++):
                ?>
                    <div class="calendar-day empty"></div>
                <?php endfor; ?>
                <?php
                    for($day = 1; $day <= $daysInMonth; $day++):
                        $date = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-" . str_pad($day, 2, '0', STR_PAD_LEFT);
                        $props = getDayProperties($date, $events);
                ?>
                    <div class="calendar-day <?= $props['highlightClass'] ?>" data-date="<?= $date ?>">
                        <div class="day-header">
                            <strong><?= $day ?></strong>
                            <span class="day-name"><?= $props['dayShort'] ?></span>
                        </div>
                        <?php foreach($events as $event): ?>
                            <?php if($event['Event_Date'] === $date) : ?>
                                <div class="event"><?= htmlspecialchars($event['Title']) ?></div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
        <div id="event-modal" class="event-modal hidden">
            <div class="modal-content">
                <button id="close-modal" class="close-btn">←</button>
                <div class="modal-header">
                    <div class="modal-date" id="modal-date">1</div>
                    <div class="modal-day" id="modal-day">Pzt</div>
                </div>
                <form id="event-form" method="POST">
                    <input type="hidden" id="is-admin" value="<?= $_SESSION['is_admin'] ? '1' : '0' ?>">
                    <input type="hidden" name="event_id" id="event_id">
                    <input type="text" name="title" id="event-title" placeholder="Etkinlik Başlığı" required>
                    <textarea name="description" id="event-description" placeholder="Açıklama(İsteğe Bağlı)"></textarea>
                    <input type="hidden" name="event_date" id="event-date">
                    <button type="submit">Kaydet</button>
                </form>
                <div id="event-list">
                    <div class="event-item">
                        <ul id="modal-events-list"></ul>
                    </div>
                </div>
            </div>
        </div>
        <script src="/proje/public/assets/calendar.js"></script>
    </body>
</html>