<?php
class Notification extends Model {
    protected string $table = 'notifications';
    protected string $primaryKey = 'notification_id';

    public function search(string $severity = '', string $type = '', string $read = ''): array {
        $conditions = [];
        $params = [];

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
}