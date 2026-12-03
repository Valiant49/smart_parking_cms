<?php
class User extends Model {
    protected string $table = 'users';
    protected string $primaryKey = 'user_id';
    protected array $fillable = [
        'full_name',
        'username',
        'email',
        'password_hash',
        'role',
        'status',
    ];

    public function search(string $term = ''): array {
        $like = '%' . $term . '%';
        return $this->query(
            "SELECT user_id, full_name, username, email, role, status, last_login_at
             FROM users
             WHERE archived_at IS NULL
               AND (full_name LIKE ? OR username LIKE ? OR email LIKE ?)
             ORDER BY full_name",
            [$like, $like, $like]
        )->fetchAll();
    }

    public function findActive(int $id): array|false {
        return $this->query(
            "SELECT user_id, full_name, username, email, role, status
             FROM users WHERE user_id = ? AND archived_at IS NULL",
            [$id]
        )->fetch();
    }

    public function findEnabledById(int $id): array|false {
        return $this->query(
            "SELECT user_id, full_name, role
             FROM users
             WHERE user_id = ? AND status = 'active' AND archived_at IS NULL",
            [$id]
        )->fetch();
    }

    public function findByUsername(string $username): array|false {
        return $this->query(
            "SELECT * FROM users
             WHERE username = ? AND status = 'active' AND archived_at IS NULL
             LIMIT 1",
            [$username]
        )->fetch();
    }

    public function usernameExists(string $username, int $exceptId = 0): bool {
        return (int) $this->query(
            "SELECT COUNT(*) FROM users WHERE username = ? AND user_id <> ?",
            [$username, $exceptId]
        )->fetchColumn() > 0;
    }

    public function emailExists(string $email, int $exceptId = 0): bool {
        if ($email === '') {
            return false;
        }
        return (int) $this->query(
            "SELECT COUNT(*) FROM users WHERE email = ? AND user_id <> ?",
            [$email, $exceptId]
        )->fetchColumn() > 0;
    }

    public function create(array $user): void {
        $this->query(
            "INSERT INTO users (full_name, username, email, password_hash, role, status)
             VALUES (?, ?, ?, ?, ?, ?)",
            [
                $user['full_name'], $user['username'], $user['email'],
                $user['password_hash'], $user['role'], $user['status'],
            ]
        );
    }

    public function update(int $id, array $user): void {
        if ($user['password_hash'] === null) {
            $this->query(
                "UPDATE users SET full_name = ?, username = ?, email = ?, role = ?, status = ?
                 WHERE user_id = ? AND archived_at IS NULL",
                [
                    $user['full_name'], $user['username'], $user['email'],
                    $user['role'], $user['status'], $id,
                ]
            );
            return;
        }

        $this->query(
            "UPDATE users
             SET full_name = ?, username = ?, email = ?, password_hash = ?, role = ?, status = ?
             WHERE user_id = ? AND archived_at IS NULL",
            [
                $user['full_name'], $user['username'], $user['email'],
                $user['password_hash'], $user['role'], $user['status'], $id,
            ]
        );
    }

    public function archive(int $id): void {
        $this->query(
            "UPDATE users SET archived_at = CURRENT_TIMESTAMP
             WHERE user_id = ? AND archived_at IS NULL",
            [$id]
        );
    }
}