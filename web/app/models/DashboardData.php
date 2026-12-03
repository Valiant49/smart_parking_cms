<?php
class DashboardData extends Model {
    public function summary(): array {
        return [
            'slots' => $this->query(
                "SELECT COUNT(*) AS total,
                        COALESCE(SUM(status = 'available'), 0) AS available,
                        COALESCE(SUM(status = 'occupied'), 0) AS occupied,
                        COALESCE(SUM(status = 'maintenance'), 0) AS maintenance
                 FROM parking_slots
                 WHERE archived_at IS NULL"
            )->fetch(),
            'active_vehicles' => (int) $this->query(
                "SELECT COUNT(*) FROM vehicles
                 WHERE archived_at IS NULL AND status = 'active'"
            )->fetchColumn(),
            'total_transactions' => (int) $this->query(
                "SELECT COUNT(*) FROM parking_records"
            )->fetchColumn(),
            'active_sessions' => (int) $this->query(
                "SELECT COUNT(*) FROM parking_records WHERE status = 'active'"
            )->fetchColumn(),
            'online_devices' => (int) $this->query(
                "SELECT COUNT(*) FROM device_management
                 WHERE archived_at IS NULL AND status = 'online'"
            )->fetchColumn(),
            'denied_today' => (int) $this->query(
                "SELECT COUNT(*) FROM entry_exit_logs
                 WHERE access_result = 'denied'
                   AND logged_at >= CURRENT_DATE()
                   AND logged_at < CURRENT_DATE() + INTERVAL 1 DAY"
            )->fetchColumn(),
        ];
    }

    public function recentEvents(): array {
        return $this->query(
            "SELECT l.logged_at, l.event_type, l.access_result,
                    l.card_uid_scanned, l.denial_reason, v.plate_number,
                    d.device_name
             FROM entry_exit_logs l
             LEFT JOIN vehicles v ON v.vehicle_id = l.vehicle_id
             LEFT JOIN device_management d ON d.device_id = l.device_id
             ORDER BY l.logged_at DESC, l.log_id DESC
             LIMIT 5"
        )->fetchAll();
    }

    public function recentDeniedEvents(): array {
        return $this->query(
            "SELECT l.logged_at, l.event_type, l.card_uid_scanned, l.denial_reason,
                    v.plate_number, d.device_name
             FROM entry_exit_logs l
             LEFT JOIN vehicles v ON v.vehicle_id = l.vehicle_id
             LEFT JOIN device_management d ON d.device_id = l.device_id
             WHERE l.access_result = 'denied'
             ORDER BY l.logged_at DESC, l.log_id DESC
             LIMIT 5"
        )->fetchAll();
    }
}
