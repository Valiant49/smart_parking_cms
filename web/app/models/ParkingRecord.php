<?php
class ParkingRecord extends Model {
    protected string $table = 'parking_records';
    protected string $primaryKey = 'record_id';
    protected array $fillable = [
        'vehicle_id',
        'card_id',
        'slot_id',
        'time_in',
        'time_out',
        'duration_min',
        'status',
        'remarks',
    ];

    public function search(
        string $term = '',
        string $status = '',
        string $from = '',
        string $until = ''
    ): array {
        $conditions = [];
        $params = [];

        if ($term !== '') {
            $conditions[] = '(v.plate_number LIKE ? OR c.card_uid LIKE ? OR s.slot_number LIKE ?)';
            $like = '%' . $term . '%';
            array_push($params, $like, $like, $like);
        }

        if ($status !== '') {
            $conditions[] = 'r.status = ?';
            $params[] = $status;
        }

        if ($from !== '') {
            $conditions[] = 'r.time_in >= ?';
            $params[] = $from;
        }
        if ($until !== '') {
            $conditions[] = 'r.time_in < ?';
            $params[] = $until;
        }

        $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

        return $this->query(
            "SELECT r.record_id, r.time_in, r.time_out, r.duration_min, r.status,
                    r.remarks, v.plate_number, c.card_uid, s.slot_number
             FROM parking_records r
             JOIN vehicles v ON v.vehicle_id = r.vehicle_id
             LEFT JOIN rfid_cards c ON c.card_id = r.card_id
             LEFT JOIN parking_slots s ON s.slot_id = r.slot_id
             $where
             ORDER BY r.time_in DESC, r.record_id DESC
             LIMIT 100",
            $params
        )->fetchAll();
    }
}