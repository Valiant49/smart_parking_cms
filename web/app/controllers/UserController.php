<?php
require_once __DIR__ . '/../models/User.php';

class UserController extends Controller {
    private const ROLES = ['admin', 'staff'];
    private const STATUSES = ['active', 'inactive'];

    public function index(): void {
        $this->renderIndex();
    }

    public function create(): void {
        $this->showForm('users/create', 'Add User', $this->emptyUser(), null);
    }

    public function store(): void {
        $user = $this->validatedInput(true);
        if (is_string($user)) {
            http_response_code(422);
            $this->renderIndex(null, null, $this->submittedInput(), $user, true);
            return;
        }

        $model = new User();
        $error = $this->uniqueError($model, $user);
        if ($error !== null) {
            http_response_code(422);
            $this->renderIndex(null, null, $user, $error, true);
            return;
        }
        try {
            $model->create($user);
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23000') throw $exception;
            http_response_code(422);
            $this->renderIndex(null, null, $user, 'Username or email is already in use.', true);
            return;
        }
        $this->redirect('/users');
    }

    public function edit(string $id): void {
        $userId = $this->recordId($id);
        $user = (new User())->findActive($userId);
        if (!$user) {
            http_response_code(404);
            exit('User not found');
        }
        $this->showForm('users/edit', 'Edit User', $user, null);
    }

    public function update(string $id): void {
        $userId = $this->recordId($id);
        $model = new User();
        $existing = $model->findActive($userId);
        if (!$existing) {
            http_response_code(404);
            exit('User not found');
        }

        $user = $this->validatedInput(false);
        if (is_string($user)) {
            http_response_code(422);
            $this->renderIndex(array_merge($existing, $this->submittedInput()), $user);
            return;
        }
        $error = $this->uniqueError($model, $user, $userId);
        if ($error !== null) {
            http_response_code(422);
            $this->renderIndex(array_merge($existing, $user), $error);
            return;
        }
        try {
            $model->update($userId, $user);
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23000') throw $exception;
            http_response_code(422);
            $this->renderIndex(array_merge($existing, $user), 'Username or email is already in use.');
            return;
        }
        $this->redirect('/users');
    }

    public function delete(string $id): void {
        $userId = $this->recordId($id);
        $model = new User();
        if (!$model->findActive($userId)) {
            http_response_code(404);
            exit('User not found');
        }
        $model->archive($userId);
        $this->redirect('/users');
    }

    private function showForm(string $view, string $title, array $user, ?string $error, int $status = 200): void {
        http_response_code($status);
        $this->view($view, [
            'title' => $title,
            'user' => $user,
            'roles' => self::ROLES,
            'statuses' => self::STATUSES,
            'error' => $error,
        ]);
    }

    private function renderIndex(
        ?array $editUser = null,
        ?string $editError = null,
        ?array $createUser = null,
        ?string $createError = null,
        bool $createOpen = false
    ): void {
        $term = trim((string) ($_GET['q'] ?? ''));
        $this->view('users/index', [
            'title' => 'Users',
            'users' => (new User())->search($term),
            'search' => $term,
            'roles' => self::ROLES,
            'statuses' => self::STATUSES,
            'editUser' => $editUser,
            'editError' => $editError,
            'createUser' => $createUser,
            'createError' => $createError,
            'createOpen' => $createOpen,
        ]);
    }

    private function uniqueError(User $model, array $user, int $exceptId = 0): ?string {
        if ($model->usernameExists($user['username'], $exceptId)) return 'That username is already in use.';
        if ($model->emailExists($user['email'] ?? '', $exceptId)) return 'That email is already in use.';
        return null;
    }

    private function validatedInput(bool $creating): array|string {
        $user = $this->submittedInput();
        if ($user['full_name'] === '' || strlen($user['full_name']) > 100) {
            return 'Full name is required and must be 100 characters or fewer.';
        }
        if ($user['username'] === '' || strlen($user['username']) > 50) {
            return 'Username is required and must be 50 characters or fewer.';
        }
        if ($user['email'] !== null && (strlen($user['email']) > 100 || !filter_var($user['email'], FILTER_VALIDATE_EMAIL))) {
            return 'Enter a valid email address of 100 characters or fewer.';
        }
        if (!in_array($user['role'], self::ROLES, true)) return 'Choose a valid user role.';
        if (!in_array($user['status'], self::STATUSES, true)) return 'Choose a valid user status.';
        if ($creating && $user['password'] === '') return 'Password is required for a new user.';
        if ($user['password'] !== '' && strlen($user['password']) < 8) return 'Password must be at least 8 characters.';
        $user['password_hash'] = $user['password'] === '' ? null : password_hash($user['password'], PASSWORD_DEFAULT);
        unset($user['password']);
        return $user;
    }

    private function submittedInput(): array {
        return [
            'full_name' => trim((string) ($_POST['full_name'] ?? '')),
            'username' => trim((string) ($_POST['username'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')) ?: null,
            'password' => (string) ($_POST['password'] ?? ''),
            'role' => trim((string) ($_POST['role'] ?? 'staff')),
            'status' => trim((string) ($_POST['status'] ?? 'active')),
        ];
    }

    private function emptyUser(): array {
        return ['full_name' => '', 'username' => '', 'email' => '', 'password' => '', 'role' => 'staff', 'status' => 'active'];
    }

    private function recordId(string $id): int {
        if (!ctype_digit($id) || (int) $id < 1) {
            http_response_code(404);
            exit('User not found');
        }
        return (int) $id;
    }
}