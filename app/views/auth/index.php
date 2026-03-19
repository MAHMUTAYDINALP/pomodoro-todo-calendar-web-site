<?php include('includes/header.php'); ?>
<?php include('includes/sidebar.php'); ?>

<div class="main">
    <div class="timer-container">
        <h1 class="timer">25:00</h1>
        <p class="focus-text">Focus</p>
        <button class="start-button">Start</button>
        <p class="today-task">TODAY<br><span>Announce Pomodoro!</span></p>
    </div>

    <?php include('todo/todo.php'); ?>
</div>

<link rel="stylesheet" href="assets/style.css">
<script src="assets/script.js"></script>
