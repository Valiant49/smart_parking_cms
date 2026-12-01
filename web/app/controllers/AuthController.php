<?php
require_once __DIR__ . '/../../core/Auth.php';

class AuthController extends Controller {
    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim((string) ($_POST['username'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            if ($username !== '' && $password !== '' && Auth::attempt($username, $password)) {
                $this->redirect('/dashboard');
            }

            http_response_code(422);
            $this->showLogin('Username or password is incorrect.');
            return;
        }

        $this->showLogin();
    }

    public function logout(): void {
        Auth::logout();
        $this->redirect('/login');
    }

    private function showLogin(?string $error = null): void {
        $this->view('auth/login', [
            'title' => 'Login',
            'bare' => true,
            'error' => $error,
        ]);
    }
}