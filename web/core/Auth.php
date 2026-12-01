<!-- Auth manager for the CMS -->

<?php
require_once __DIR__ . '/../app/models/User.php';

class Auth {
    public static function attempt(string $username, string $password): bool {
        $user = (new User())->findByUsername($username);
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION = [
                'user' => [
                    'id' => (int) $user['user_id'],
                    'name' => $user['full_name'],
                    'role' => $user['role'],
                ],
            ];
            return true;
        }
        return false;
    }

    public static function check(): bool {
        return isset($_SESSION['user']['id'], $_SESSION['user']['name'], $_SESSION['user']['role']);
    }

    public static function user(): ?array {
        return self::check() ? $_SESSION['user'] : null;
    }

    public static function requireLogin(): void {
        if (!self::check()) {
            self::redirectToLogin();
        }

        $user = (new User())->findEnabledById((int) $_SESSION['user']['id']);
        if (!$user) {
            self::logout();
            self::redirectToLogin();
        }

        $_SESSION['user'] = [
            'id' => (int) $user['user_id'],
            'name' => $user['full_name'],
            'role' => $user['role'],
        ];
    }

    public static function requireRole(string $role): void {
        self::requireLogin();
        if ($_SESSION['user']['role'] !== $role) {
            http_response_code(403);
            $title = '403 Forbidden';
            $bare = false;
            require __DIR__ . '/../app/views/layouts/header.php';
            require __DIR__ . '/../app/views/errors/403.php';
            require __DIR__ . '/../app/views/layouts/footer.php';
            exit;
        }
    }

    public static function logout(): void {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return;
        }

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
    }

    private static function redirectToLogin(): void {
        header('Location: /login');
        exit;
    }
}