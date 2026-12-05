<?php
class ParkingSlot extends Model {
    protected string $table = 'parking_slots';
    protected string $primaryKey = 'slot_id';
    protected array $fillable = [
        'slot_number',
        'sensor_id',
        'status',
    ];

    public function search(string $term = ''): array {
        $like = '%' . $term . '%';
        return $this->query(
            "SELECT s.slot_id, s.slot_number, s.sensor_id, s.status, d.device_name AS sensor_name
             FROM parking_slots s
             LEFT JOIN device_management d ON d.device_id = s.sensor_id
             WHERE s.archived_at IS NULL
               AND (s.slot_number LIKE ? OR d.device_name LIKE ?)
             ORDER BY s.slot_number",
            [$like, $like]
        )->fetchAll();
    }

    public function findActive(int $id): array|false {
        return $this->query(
            "SELECT * FROM parking_slots WHERE slot_id = ? AND archived_at IS NULL",
            [$id]
        )->fetch();
    }

    public function numberExists(string $number, int $exceptId = 0): bool {
        return (int) $this->query(
            "SELECT COUNT(*) FROM parking_slots WHERE slot_number = ? AND slot_id <> ?",
            [$number, $exceptId]
        )->fetchColumn() > 0;
    }

    public function sensorExists(int $deviceId): bool {
        return (int) $this->query(
            "SELECT COUNT(*) FROM device_management
             WHERE device_id = ? AND device_type = 'ultrasonic_sensor' AND archived_at IS NULL",
            [$deviceId]
        )->fetchColumn() > 0;
    }

    public function sensorAssigned(int $deviceId, int $exceptSlotId = 0): bool {
        return (int) $this->query(
            "SELECT COUNT(*) FROM parking_slots
             WHERE sensor_id = ? AND archived_at IS NULL AND slot_id <> ?",
            [$deviceId, $exceptSlotId]
        )->fetchColumn() > 0;
    }

    public function sensorOptions(int $currentSlotId = 0): array {
        return $this->query(
            "SELECT d.device_id, d.device_name
             FROM device_management d
             LEFT JOIN parking_slots s
               ON s.sensor_id = d.device_id AND s.archived_at IS NULL AND s.slot_id <> ?
             WHERE d.device_type = 'ultrasonic_sensor'
               AND d.archived_at IS NULL AND s.slot_id IS NULL
             ORDER BY d.device_name",
            [$currentSlotId]
        )->fetchAll();
    }

    public function create(array $slot): void {
        $this->query(
            "INSERT INTO parking_slots (slot_number, sensor_id, status) VALUES (?, ?, ?)",
            array_values($slot)
        );
    }

    public function update(int $id, array $slot): void {
        $this->query(
            "UPDATE parking_slots SET slot_number = ?, sensor_id = ?, status = ?
             WHERE slot_id = ? AND archived_at IS NULL",
            array_merge(array_values($slot), [$id])
        );
    }

    public function archive(int $id): void {
        $this->query(
            "UPDATE parking_slots SET archived_at = CURRENT_TIMESTAMP
             WHERE slot_id = ? AND archived_at IS NULL",
            [$id]
        );
    }
}