<?php
class Notification extends Model {
    protected string $table = 'notifications';
    protected string $primaryKey = 'notification_id';
    protected array $fillable = [
        'user_id',
        'type',
        'severity',
        'title',
        'message',
        'log_id',
        'device_id',
        'is_read',
        'read_at',
    ];

    public function search(
        string $severity = '',
        string $type = '',
        string $read = '',
        int $userId = 0
    ): array {
        $conditions = ['(n.user_id IS NULL OR n.user_id = ?)'];
        $params = [$userId];

        if ($severity !== '') {
            $conditions[] = 'n.severity = ?';
            $params[] = $severity;
        }
        if ($type !== '') {
            $conditions[] = 'n.type = ?';
            $params[] = $type;
        }
        if ($read !== '') {
            $conditions[] = 'n.is_read = ?';
            $params[] = $read === 'read' ? 1 : 0;
        }
        $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

        return $this->query(
            "SELECT n.notification_id, n.type, n.severity, n.title, n.message,
                    n.is_read, n.created_at, d.device_name
             FROM notifications n
             LEFT JOIN device_management d ON d.device_id = n.device_id
             $where
             ORDER BY n.created_at DESC, n.notification_id DESC
             LIMIT 100",
            $params
        )->fetchAll();
    }

    public function unreadCount(int $userId): int {
        return (int) $this->query(
            "SELECT COUNT(*) FROM notifications
             WHERE is_read = 0 AND (user_id IS NULL OR user_id = ?)",
            [$userId]
        )->fetchColumn();
    }

    public function setReadState(int $notificationId, int $userId, bool $isRead): bool {
        $readValue = $isRead ? 1 : 0;
        $this->query(
            "UPDATE notifications
             SET is_read = ?, read_at = ?
             WHERE notification_id = ? AND (user_id IS NULL OR user_id = ?)",
            [$readValue, $isRead ? date('Y-m-d H:i:s') : null, $notificationId, $userId]
        );

        return (int) $this->query(
            "SELECT COUNT(*) FROM notifications
             WHERE notification_id = ? AND (user_id IS NULL OR user_id = ?)",
            [$notificationId, $userId]
        )->fetchColumn() > 0;
    }
}