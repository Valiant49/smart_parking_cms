<?php
class Controller {
    protected function view(string $view, array $data = []) {
        if (empty($data['bare']) && Auth::check() && !isset($data['unreadNotificationCount'])) {
            require_once __DIR__ . '/../app/models/Notification.php';
            $user = Auth::user();
            $data['unreadNotificationCount'] = (new Notification())->unreadCount((int) $user['id']);
        }
        extract($data);
        require __DIR__ . '/../app/views/layouts/header.php';
        require __DIR__ . "/../app/views/$view.php";
        require __DIR__ . '/../app/views/layouts/footer.php';
    }

    protected function redirect(string $url) {
        header("Location: $url");
        exit;
    }

    protected function json(array $data, int $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode($data);
        exit;
    }
}