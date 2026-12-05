<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$fullName = trim((string) getenv('SMART_PARKING_ADMIN_FULL_NAME'));
$username = trim((string) getenv('SMART_PARKING_ADMIN_USERNAME'));
$email = trim((string) getenv('SMART_PARKING_ADMIN_EMAIL'));
$password = (string) getenv('SMART_PARKING_ADMIN_PASSWORD');

if ($fullName === '' || $username === '' || strlen($password) < 12) {
    fwrite(
        STDERR,
        "Set SMART_PARKING_ADMIN_FULL_NAME, SMART_PARKING_ADMIN_USERNAME, and a 12+ character SMART_PARKING_ADMIN_PASSWORD before running this script.\n"
    );
    exit(2);
}
if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    fwrite(STDERR, "SMART_PARKING_ADMIN_EMAIL must be a valid email address or empty.\n");
    exit(2);
}

$config = require __DIR__ . '/../config/database.php';
$pdo = new PDO(
    'mysql:host=' . $config['host'] . ';dbname=' . $config['name'] . ';charset=utf8mb4',
    $config['user'],
    $config['pass'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$pdo->beginTransaction();
try {
    $existingAdmin = $pdo->query(
        "SELECT COUNT(*) FROM users
         WHERE role = 'admin' AND status = 'active' AND archived_at IS NULL"
    )->fetchColumn();
    if ((int) $existingAdmin > 0) {
        $pdo->rollBack();
        fwrite(STDERR, "An active administrator already exists; no account was created.\n");
        exit(3);
    }

    $insert = $pdo->prepare(
        "INSERT INTO users (full_name, username, email, password_hash, role, status)
         VALUES (?, ?, ?, ?, 'admin', 'active')"
    );
    $insert->execute([
        $fullName,
        $username,
        $email === '' ? null : $email,
        password_hash($password, PASSWORD_DEFAULT),
    ]);
    $pdo->commit();
    fwrite(STDOUT, "Initial administrator created successfully.\n");
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    throw $exception;
} finally {
    unset($password);
}
