<?php
class Device extends Model {
    protected string $table = 'device_management';
    protected string $primaryKey = 'device_id';
    protected array $fillable = [
        'device_name',
        'device_type',
        'location',
        'api_key',
        'ip_address',
        'firmware_version',
        'status',
        'installed_at',
    ];

    public function search(string $term = '', string $type = '', string $status = ''): array {
        $sql = "SELECT device_id, device_name, device_type, location, ip_address,
                       firmware_version, status, last_seen_at, installed_at,
                       (api_key IS NOT NULL AND api_key <> '') AS api_key_configured
                FROM device_management
                WHERE archived_at IS NULL
                  AND (:term = '' OR device_name LIKE :name OR device_type LIKE :device_type OR location LIKE :location)
                  AND (:type = '' OR device_type = :selected_type)
                  AND (:status = '' OR status = :selected_status)
                ORDER BY device_name";

        return $this->query($sql, [
            'term' => $term,
            'name' => '%' . $term . '%',
            'device_type' => '%' . $term . '%',
            'location' => '%' . $term . '%',
            'type' => $type,
            'selected_type' => $type,
            'status' => $status,
            'selected_status' => $status,
        ])->fetchAll();
    }

    public function summary(): array {
        return $this->query(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(status = 'online'), 0) AS online,
                    COALESCE(SUM(status = 'offline'), 0) AS offline,
                    COALESCE(SUM(status IN ('faulty', 'maintenance')), 0) AS attention
             FROM device_management
             WHERE archived_at IS NULL"
        )->fetch();
    }

    public function findById(int $id): array|false {
        return $this->query(
            "SELECT device_id, device_name, device_type, location, ip_address,
                    firmware_version, status, last_seen_at, installed_at,
                    (api_key IS NOT NULL AND api_key <> '') AS api_key_configured
             FROM device_management
             WHERE device_id = ? AND archived_at IS NULL",
            [$id]
        )->fetch();
    }

    public function create(array $device): void {
        $this->query(
            "INSERT INTO device_management
                (device_name, device_type, location, ip_address, firmware_version, status)
             VALUES (?, ?, ?, ?, ?, ?)",
            [
                $device['device_name'],
                $device['device_type'],
                $device['location'],
                $device['ip_address'],
                $device['firmware_version'],
                $device['status'],
            ]
        );
    }

    public function nameExists(string $name, int $exceptId = 0): bool {
        return (int) $this->query(
            "SELECT COUNT(*) FROM device_management WHERE device_name = ? AND device_id <> ?",
            [$name, $exceptId]
        )->fetchColumn() > 0;
    }

    public function update(int $id, array $device): void {
        $this->query(
            "UPDATE device_management
             SET device_name = ?, device_type = ?, location = ?, ip_address = ?,
                 firmware_version = ?, status = ?
             WHERE device_id = ?",
            [
                $device['device_name'],
                $device['device_type'],
                $device['location'],
                $device['ip_address'],
                $device['firmware_version'],
                $device['status'],
                $id,
            ]
        );
    }

    public function archive(int $id): void {
        $this->query(
            "UPDATE device_management SET archived_at = CURRENT_TIMESTAMP
             WHERE device_id = ? AND archived_at IS NULL",
            [$id]
        );
    }
}