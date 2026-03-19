<?php

use app\controllers\listelerim\listController;
// Oturum başlatma genellikle en başta yapılır, eğer yapılmadıysa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$uri = basename($uri); // URL'nin son kısmını alır (örn: /Proje/public/list -> list)

switch ($uri) {
    case '': // Ana sayfa veya kök dizin

        case 'admin-login':
        require 'app/controllers/AuthController.php';
        adminLogin();
        break;
    case 'admin-panel':
        require 'app/controllers/AdminController.php';
        adminPanel();
        break;
    case 'update-role':
        require 'app/controllers/AdminController.php';
        updateRole();
        break;
    case 'admin-user-logout':
        require 'app/controllers/AdminController.php';
        logoutUSer();
        break;
    case 'login':
        require 'app/controllers/AuthController.php';
        login();
        break;
    case 'register':
        require 'app/controllers/AuthController.php';
        register();
        break;
    case 'logout':
        require 'app/controllers/AuthController.php';
        logout();
        break;
        case 'calendar':
        require 'app/controllers/CalendarController.php';
        calendar();
        break;
    case 'addEvent':
        require 'app/controllers/CalendarController.php';
        addEvent();
        break;
    case 'getEventsByDate':
        require 'app/controllers/CalendarController.php';
        getEventsByDate();
        break;
    case 'updateEvent':
        require 'app/controllers/CalendarController.php';
        updateEvents();
        break;
    case 'deleteEvent':
        require 'app/controllers/CalendarController.php';
        deleteEvent();
        break;
    case 'pomodoro':
        // Doğrudan view dosyasını dahil ediyoruz
        require __DIR__ . '/app/views/pomodoro/index.php';
        break;
    case 'list':
        // Listelerim sayfasını göstermek için listController'ın index metodunu çağırıyoruz
        require 'app/controllers/listelerim/listController.php';
        $controller = new listController();
        $controller->index(); // index metodunu çağır
        break;
    case 'listten pomodoroya':
        // Doğrudan view dosyasını dahil ediyoruz
        require __DIR__ . '/app/views/pomodoro/index.php';
        break;
    case 'create-list':
        // Yeni liste oluşturma isteğini listController'ın createList metoduna yönlendiriyoruz
        require 'app/controllers/listelerim/listController.php';
        $controller = new listController();
        $controller->createList(); // createList metodunu çağır
        break;
        case 'show-list':
            require 'app/controllers/listelerim/listController.php';
        $controller = new listController();
        $controller->showlist(); // createList metodunu çağır
        break;
        case 'delete-list':
    require 'app/controllers/listelerim/listController.php';
    $controller = new listController();
    $controller->deleteList();
    break;
    case 'show-task':
         require 'app/controllers/listelerim/ListController.php';
    $controller = new listController();
    $controller->showTask();
    break;
     case 'create-task':
        require 'app/controllers/listelerim/ListController.php';
        $controller = new listController();
        $controller->createTask();
        break;
case 'update-description':
    require 'app/controllers/listelerim/listController.php';
    $controller = new listController();
    $controller->updateDescription();
    break;

    case 'create-task':
    require 'app/controllers/listelerim/ListController.php';
    $controller = new listController();
    $controller->createTask();
    break;
case 'toggle-duty-status': // Yeni rota: Görev durumunu değiştirme
    require 'app/controllers/listelerim/ListController.php';
    $controller = new listController();
    $controller->toggleDutyStatus();
    break;
case 'delete-duty': // Yeni rota: Görev silme
    require 'app/controllers/listelerim/ListController.php';
    $controller = new listController();
    $controller->deleteDuty();
    break;

   


    default:
        // Tanımsız bir URL gelirse 404 hatası döndürür
        http_response_code(404);
        echo "404 - Sayfa bulunamadı.";
        break;
}