<?php
class DeviceApi extends Model {
    protected string $table = 'device_management';

    public function findByKeyHash(string $keyHash): array|false {
        return $this->query(
            "SELECT device_id, device_name, device_type, status
             FROM device_management
             WHERE api_key = ? AND archived_at IS NULL",
            [$keyHash]
        )->fetch();
    }

    public function setApiKeyHash(int $deviceId, string $keyHash): bool {
        $this->query(
            "UPDATE device_management
             SET api_key = ?
             WHERE device_id = ? AND archived_at IS NULL",
            [$keyHash, $deviceId]
        );

        return $this->query(
            "SELECT COUNT(*) FROM device_management
             WHERE device_id = ? AND api_key = ? AND archived_at IS NULL",
            [$deviceId, $keyHash]
        )->fetchColumn() > 0;
    }

    public function heartbeat(int $deviceId, ?string $firmwareVersion = null, ?string $ipAddress = null): string {
        $updates = [
            "last_seen_at = CURRENT_TIMESTAMP",
            "status = CASE WHEN status = 'offline' THEN 'online' ELSE status END",
        ];
        $params = [];

        if ($firmwareVersion !== null) {
            $updates[] = 'firmware_version = ?';
            $params[] = $firmwareVersion;
        }
        if ($ipAddress !== null && filter_var($ipAddress, FILTER_VALIDATE_IP) !== false) {
            $updates[] = 'ip_address = ?';
            $params[] = $ipAddress;
        }

        $params[] = $deviceId;
        $this->query(
            'UPDATE device_management SET ' . implode(', ', $updates) . '
             WHERE device_id = ? AND archived_at IS NULL',
            $params
        );

        return (string) $this->query(
            'SELECT status FROM device_management WHERE device_id = ? AND archived_at IS NULL',
            [$deviceId]
        )->fetchColumn();
    }

    public function markStaleDevicesOffline(int $timeoutSeconds = 120): int {
        $timeoutSeconds = max(1, $timeoutSeconds);
        $this->db()->beginTransaction();
        try {
            $staleDevices = $this->query(
                "SELECT device_id, device_name
                 FROM device_management
                 WHERE archived_at IS NULL
                   AND status = 'online'
                   AND (
                       last_seen_at IS NULL
                       OR last_seen_at < DATE_SUB(CURRENT_TIMESTAMP, INTERVAL $timeoutSeconds SECOND)
                   )
                 FOR UPDATE"
            )->fetchAll();

            foreach ($staleDevices as $device) {
                $this->query(
                    "UPDATE device_management
                     SET status = 'offline'
                     WHERE device_id = ? AND status = 'online' AND archived_at IS NULL",
                    [$device['device_id']]
                );
                $this->query(
                    "INSERT INTO notifications (type, severity, title, message, device_id)
                     VALUES ('device_offline', 'warning', 'Device went offline', ?, ?)",
                    [$device['device_name'] . ' has not sent a heartbeat recently.', $device['device_id']]
                );
            }

            $this->db()->commit();
            return count($staleDevices);
        } catch (Throwable $exception) {
            if ($this->db()->inTransaction()) {
                $this->db()->rollBack();
            }
            throw $exception;
        }
    }

    public function esp32Connected(): bool {
        return (bool) $this->query(
            "SELECT COUNT(*)
             FROM device_management
             WHERE archived_at IS NULL
               AND device_type IN ('controller', 'rfid_reader')
               AND status = 'online'"
        )->fetchColumn();
    }

    public function systemStatus(): array {
        $counts = $this->query(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(status = 'available'), 0) AS available,
                    COALESCE(SUM(status = 'occupied'), 0) AS occupied,
                    COALESCE(SUM(status = 'reserved'), 0) AS reserved,
                    COALESCE(SUM(status = 'maintenance'), 0) AS maintenance
             FROM parking_slots
             WHERE archived_at IS NULL"
        )->fetch();

        $counts['slots'] = $this->query(
            "SELECT slot_number, status
             FROM parking_slots
             WHERE archived_at IS NULL
             ORDER BY slot_number"
        )->fetchAll();

        return $counts;
    }

    public function updateSlotStatus(int $deviceId, string $newStatus): array|false {
        $this->db()->beginTransaction();
        try {
            $slot = $this->query(
                "SELECT slot_id, slot_number, status
                 FROM parking_slots
                 WHERE sensor_id = ? AND archived_at IS NULL
                 FOR UPDATE",
                [$deviceId]
            )->fetch();

            if (!$slot) {
                $this->db()->rollBack();
                return false;
            }

            if ($slot['status'] === 'maintenance') {
                $this->db()->rollBack();
                return [
                    'error' => 'slot_maintenance',
                    'slot_number' => $slot['slot_number'],
                    'status' => $slot['status'],
                ];
            }

            if ($slot['status'] === 'reserved' && $newStatus === 'available') {
                $this->db()->commit();
                return [
                    'applied' => false,
                    'slot_number' => $slot['slot_number'],
                    'status' => 'reserved',
                ];
            }

            $this->query(
                "UPDATE parking_slots
                 SET status = ?, status_updated_at = CURRENT_TIMESTAMP
                 WHERE slot_id = ? AND archived_at IS NULL",
                [$newStatus, $slot['slot_id']]
            );
            $this->db()->commit();

            return [
                'applied' => true,
                'slot_number' => $slot['slot_number'],
                'status' => $newStatus,
            ];
        } catch (Throwable $exception) {
            if ($this->db()->inTransaction()) {
                $this->db()->rollBack();
            }
            throw $exception;
        }
    }
}
