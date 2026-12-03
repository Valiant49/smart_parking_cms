<?php
class EntryExitLog extends Model {
    protected string $table = 'entry_exit_logs';
    protected string $primaryKey = 'log_id';
    protected array $fillable = [
        'card_uid_scanned',
        'card_id',
        'vehicle_id',
        'record_id',
        'device_id',
        'event_type',
        'access_result',
        'denial_reason',
    ];

    public function search(array $filters): array {
        $conditions = [];
        $params = [];

        if ($filters['date'] !== '') {
            $start = $filters['date'] . ' 00:00:00';
            $end = (new DateTimeImmutable($filters['date']))->modify('+1 day')->format('Y-m-d 00:00:00');
            $conditions[] = 'l.logged_at >= ? AND l.logged_at < ?';
            $params[] = $start;
            $params[] = $end;
        }

        if ($filters['result'] !== '') {
            $conditions[] = 'l.access_result = ?';
            $params[] = $filters['result'];
        }

        if ($filters['event_type'] !== '') {
            $conditions[] = 'l.event_type = ?';
            $params[] = $filters['event_type'];
        }

        $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

        return $this->query(
            "SELECT l.log_id, l.card_uid_scanned, l.event_type, l.access_result,
                    l.denial_reason, l.logged_at, v.plate_number,
                    d.device_name
             FROM entry_exit_logs l
             LEFT JOIN vehicles v ON v.vehicle_id = l.vehicle_id
             LEFT JOIN device_management d ON d.device_id = l.device_id
             $where
             ORDER BY l.logged_at DESC, l.log_id DESC",
            $params
        )->fetchAll();
    }
}