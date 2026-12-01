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
        $this->db->beginTransaction();
        try {
            $slot = $this->query(
                "SELECT slot_id, slot_number, status
                 FROM parking_slots
                 WHERE sensor_id = ? AND archived_at IS NULL
                 FOR UPDATE",
                [$deviceId]
            )->fetch();

            if (!$slot) {
                $this->db->rollBack();
                return false;
            }

            if ($slot['status'] === 'maintenance') {
                $this->db->rollBack();
                return [
                    'error' => 'slot_maintenance',
                    'slot_number' => $slot['slot_number'],
                    'status' => $slot['status'],
                ];
            }

            if ($slot['status'] === 'reserved' && $newStatus === 'available') {
                $this->db->commit();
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
            $this->db->commit();

            return [
                'applied' => true,
                'slot_number' => $slot['slot_number'],
                'status' => $newStatus,
            ];
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function processRfidScan(int $deviceId, string $uid, string $eventType): array {
        $this->db->beginTransaction();
        try {
            $card = $this->query(
                "SELECT c.card_id, c.card_uid, c.vehicle_id, c.status AS card_status,
                        (c.issued_at IS NULL OR c.issued_at <= CURRENT_TIMESTAMP) AS is_issued,
                        (c.expires_at IS NULL OR c.expires_at >= CURRENT_TIMESTAMP) AS is_unexpired,
                        v.status AS vehicle_status
                 FROM rfid_cards c
                 LEFT JOIN vehicles v
                   ON v.vehicle_id = c.vehicle_id AND v.archived_at IS NULL
                 WHERE c.card_uid = ? AND c.archived_at IS NULL
                 FOR UPDATE",
                [$uid]
            )->fetch();

            $cardId = $card ? (int) $card['card_id'] : null;
            $vehicleId = $card && $card['vehicle_id'] !== null ? (int) $card['vehicle_id'] : null;
            $recordId = null;
            $slotNumber = null;
            $denialReason = null;

            if (!$card) {
                $denialReason = 'unregistered_card';
            } elseif ($card['card_status'] === 'lost') {
                $denialReason = 'card_lost';
            } elseif ($card['card_status'] !== 'active'
                || !(bool) $card['is_issued']
                || !(bool) $card['is_unexpired']) {
                $denialReason = 'card_inactive';
            } elseif ($vehicleId === null || $card['vehicle_status'] === null) {
                $denialReason = 'unregistered_card';
            } elseif ($card['vehicle_status'] !== 'active') {
                $denialReason = 'vehicle_blocked';
            } elseif ($eventType === 'entry') {
                $activeRecord = $this->query(
                    "SELECT record_id
                     FROM parking_records
                     WHERE vehicle_id = ? AND status = 'active'
                     FOR UPDATE",
                    [$vehicleId]
                )->fetch();

                if ($activeRecord) {
                    $denialReason = 'already_inside';
                } else {
                    $slot = $this->query(
                        "SELECT slot_id, slot_number
                         FROM parking_slots
                         WHERE status = 'available' AND archived_at IS NULL
                         ORDER BY slot_number
                         LIMIT 1
                         FOR UPDATE"
                    )->fetch();

                    if (!$slot) {
                        $denialReason = 'lot_full';
                    } else {
                        try {
                            $this->query(
                                "INSERT INTO parking_records
                                    (vehicle_id, card_id, slot_id, time_in, status)
                                 VALUES (?, ?, ?, CURRENT_TIMESTAMP, 'active')",
                                [$vehicleId, $cardId, $slot['slot_id']]
                            );
                            $recordId = (int) $this->db->lastInsertId();
                        } catch (PDOException $exception) {
                            $isDuplicate = $exception->getCode() === '23000'
                                && isset($exception->errorInfo[1])
                                && (int) $exception->errorInfo[1] === 1062;
                            if (!$isDuplicate) {
                                throw $exception;
                            }
                            $denialReason = 'already_inside';
                        }

                        if ($denialReason === null) {
                            $this->query(
                                "UPDATE parking_slots
                                 SET status = 'reserved', status_updated_at = CURRENT_TIMESTAMP
                                 WHERE slot_id = ? AND status = 'available' AND archived_at IS NULL",
                                [$slot['slot_id']]
                            );
                            $slotNumber = (string) $slot['slot_number'];
                        }
                    }
                }
            } else {
                $activeRecord = $this->query(
                    "SELECT record_id, slot_id
                     FROM parking_records
                     WHERE vehicle_id = ? AND status = 'active'
                     FOR UPDATE",
                    [$vehicleId]
                )->fetch();

                if (!$activeRecord) {
                    $denialReason = 'not_inside';
                } else {
                    $recordId = (int) $activeRecord['record_id'];
                    $this->query(
                        "UPDATE parking_records
                         SET status = 'completed',
                             time_out = CURRENT_TIMESTAMP,
                             duration_min = GREATEST(TIMESTAMPDIFF(MINUTE, time_in, CURRENT_TIMESTAMP), 0)
                         WHERE record_id = ? AND status = 'active'",
                        [$recordId]
                    );
                    if ($activeRecord['slot_id'] !== null) {
                        $this->query(
                            "UPDATE parking_slots
                             SET status = 'available', status_updated_at = CURRENT_TIMESTAMP
                             WHERE slot_id = ? AND status = 'reserved' AND archived_at IS NULL",
                            [$activeRecord['slot_id']]
                        );
                    }
                }
            }

            $accessResult = $denialReason === null ? 'granted' : 'denied';
            $this->query(
                "INSERT INTO entry_exit_logs
                    (card_uid_scanned, card_id, vehicle_id, record_id, device_id,
                     event_type, access_result, denial_reason)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
                [$uid, $cardId, $vehicleId, $recordId, $deviceId, $eventType, $accessResult, $denialReason]
            );
            $logId = (int) $this->db->lastInsertId();

            if ($denialReason !== null) {
                $this->createDenialNotification($deviceId, $logId, $uid, $eventType, $denialReason);
            }

            $this->db->commit();

            return [
                'access' => $accessResult,
                'barrier_action' => $accessResult === 'granted' ? 'open' : 'closed',
                'denial_reason' => $denialReason,
                'record_id' => $recordId,
                'assigned_slot' => $slotNumber,
                'log_id' => $logId,
            ];
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    private function createDenialNotification(
        int $deviceId,
        int $logId,
        string $uid,
        string $eventType,
        string $reason
    ): void {
        $type = $reason === 'lot_full'
            ? 'lot_full'
            : ($reason === 'card_lost' ? 'lost_card_used' : 'unauthorized_access');
        $severity = $reason === 'card_lost' ? 'critical' : 'warning';
        $title = $reason === 'lot_full'
            ? 'Parking lot full'
            : ($reason === 'card_lost' ? 'Lost RFID card used' : 'Access denied');
        $message = strtoupper($eventType) . ' denied for card ' . $uid . ': ' . str_replace('_', ' ', $reason) . '.';

        $this->query(
            "INSERT INTO notifications (type, severity, title, message, log_id, device_id)
             VALUES (?, ?, ?, ?, ?, ?)",
            [$type, $severity, $title, $message, $logId, $deviceId]
        );
    }
}
