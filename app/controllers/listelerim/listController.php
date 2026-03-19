<?php

namespace app\controllers\listelerim;

require_once __DIR__ . '/../../models/listModel.php';

class listController
{
    private function getUserIdFromSession() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        return $_SESSION['user_id'] ?? null;
    }

    private function renderView($viewPath, $data = []) {
        extract($data);
        include __DIR__ . '/../../views/' . $viewPath . '.php';
    }

    public function index()
    {
        $userId = $this->getUserIdFromSession();
        $lists = [];
        if ($userId) {
            $listModel = new \app\models\listModel();
            $lists = $listModel->getAllListsByUserId($userId);
        } else {
            $_SESSION['error_message'] = 'Listeleri görmek için giriş yapmalısınız.';
            header("Location: /Proje/public/login");
            exit();
        }
        $this->renderView('listelerim/listelerim', ['lists' => $lists]);
    }

    public function createList()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error_message'] = 'Liste oluşturmak için giriş yapmalısınız.';
            header("Location: /Proje/public/login");
            exit();
        }
        $listName = $_POST['list_name'] ?? null;
        if (!$listName || trim($listName) === '') {
            $_SESSION['error_message'] = 'Liste adı boş olamaz.';
            header("Location: /Proje/public/list");
            exit();
        }
        $userId = $_SESSION['user_id'];
        $listModel = new \app\models\listModel();
        $isCreated = $listModel->createList($userId, $listName);
        if ($isCreated) {
            $_SESSION['success_message'] = 'Liste başarıyla oluşturuldu.';
        } else {
            $_SESSION['error_message'] = 'Liste oluşturulurken bir sorun oluştu.';
        }
        header("Location: /Proje/public/list");
        exit();
    }

    public function showlist()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        require_once __DIR__ . '/../../models/listModel.php';
        $listModel = new \app\models\listModel();

        $id = $_GET['list_id'] ?? null;

        if (!$id) {
            $_SESSION['error_message'] = "Liste ID belirtilmedi.";
            header("Location: /Proje/public/list");
            exit();
        }

        $list = $listModel->getListById($id);
        $listItems = [];

        if ($list) {
            $listItems = $listModel->getDutiesByTaskId($id);
        } else {
            $_SESSION['error_message'] = "Liste bulunamadı.";
            header("Location: /Proje/public/list");
            exit();
        }

        $this->renderView('listelerim/showlist', ['list' => $list, 'listItems' => $listItems]);
    }

    public function deleteList()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $listId = $_POST['list_id'] ?? null;
            if (!$listId) {
                $_SESSION['error_message'] = "Liste ID eksik.";
                header("Location: /Proje/public/list");
                exit();
            }
            $listModel = new \app\models\listModel();
            $deleted = $listModel->deleteListById($listId);
            if ($deleted) {
                $_SESSION['success_message'] = 'Liste başarıyla silindi.';
            } else {
                $_SESSION['error_message'] = 'Liste silinirken hata oluştu.';
            }
            header("Location: /Proje/public/list");
            exit();
        } else {
            http_response_code(405);
            echo "Bu istek sadece POST olmalı.";
        }
    }

    public function createTask() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $taskId = $_POST['Task_Id'] ?? null;
        $content = $_POST['item_content'] ?? null; // item_content olarak bekliyoruz

        $status = 0;

        if (!$taskId || !$content || trim($content) === '') {
            $_SESSION['error_message'] = 'Görev içeriği boş olamaz.';
            header("Location: /Proje/public/show-list?list_id=" . $taskId);
            exit();
        }

        $listModel = new \app\models\listModel();
        $success = $listModel->createTask($taskId, $content, $status);

        if ($success) {
            $_SESSION['success_message'] = 'Görev başarıyla eklendi.';
        } else {
            $_SESSION['error_message'] = 'Görev eklenirken bir hata oluştu.';
        }

        header("Location: /Proje/public/show-list?list_id=" . $taskId);
        exit();
    }

    public function toggleDutyStatus() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: /Proje/public/list");
            exit();
        }

        $dutyId = $_POST['duty_id'] ?? null;
        $taskId = $_POST['task_id'] ?? null;

        if (!$dutyId || !$taskId) {
            $_SESSION['error_message'] = 'Görev veya liste ID eksik.';
            header("Location: /Proje/public/show-list?list_id=" . $taskId);
            exit();
        }

        $listModel = new \app\models\listModel();
        $duty = $listModel->getDutyById($dutyId); // Görevin mevcut durumunu al

        if (!$duty) {
            $_SESSION['error_message'] = 'Görev bulunamadı.';
            header("Location: /Proje/public/show-list?list_id=" . $taskId);
            exit();
        }

        $newStatus = ($duty['Status'] == 1) ? 0 : 1; // Durumu tersine çevir

        $updated = $listModel->updateDutyStatus($dutyId, $newStatus);

        if ($updated) {
            $_SESSION['success_message'] = 'Görev durumu güncellendi.';
        } else {
            $_SESSION['error_message'] = 'Görev durumu güncellenirken hata oluştu.';
        }

        header("Location: /Proje/public/show-list?list_id=" . $taskId);
        exit();
    }
    
    public function deleteDuty() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: /Proje/public/list");
            exit();
        }

        $dutyId = $_POST['duty_id'] ?? null;
        $taskId = $_POST['task_id'] ?? null;

        if (!$dutyId || !$taskId) {
            $_SESSION['error_message'] = 'Görev veya liste ID eksik.';
            header("Location: /Proje/public/show-list?list_id=" . $taskId);
            exit();
        }

        $listModel = new \app\models\listModel();
        $deleted = $listModel->deleteDutyById($dutyId);

        if ($deleted) {
            $_SESSION['success_message'] = 'Görev başarıyla silindi.';
        } else {
            $_SESSION['error_message'] = 'Görev silinirken hata oluştu.';
        }

        header("Location: /Proje/public/show-list?list_id=" . $taskId);
        exit();
    }
}