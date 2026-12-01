<?php
class ParkingReport extends Model {
    public function parkingSummary(string $from, string $until): array {
        return $this->query(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(status = 'active'), 0) AS active,
                    COALESCE(SUM(status = 'completed'), 0) AS completed,
                    COALESCE(SUM(status = 'cancelled'), 0) AS cancelled,
                    AVG(CASE WHEN status = 'completed' THEN duration_min END) AS average_minutes
             FROM parking_records
             WHERE time_in >= ? AND time_in < ?",
            [$from . ' 00:00:00', $until . ' 00:00:00']
        )->fetch();
    }

    public function accessSummary(string $from, string $until): array {
        return $this->query(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(access_result = 'granted'), 0) AS granted,
                    COALESCE(SUM(access_result = 'denied'), 0) AS denied
             FROM entry_exit_logs
             WHERE logged_at >= ? AND logged_at < ?",
            [$from . ' 00:00:00', $until . ' 00:00:00']
        )->fetch();
    }

    public function dailyParking(string $from, string $until): array {
        return $this->query(
            "SELECT DATE(time_in) AS report_date, COUNT(*) AS total,
                    COALESCE(SUM(status = 'completed'), 0) AS completed
             FROM parking_records
             WHERE time_in >= ? AND time_in < ?
             GROUP BY DATE(time_in)
             ORDER BY report_date DESC",
            [$from . ' 00:00:00', $until . ' 00:00:00']
        )->fetchAll();
    }

    public function dailyAccess(string $from, string $until): array {
        return $this->query(
            "SELECT DATE(logged_at) AS report_date, COUNT(*) AS total,
                    COALESCE(SUM(access_result = 'denied'), 0) AS denied
             FROM entry_exit_logs
             WHERE logged_at >= ? AND logged_at < ?
             GROUP BY DATE(logged_at)
             ORDER BY report_date DESC",
            [$from . ' 00:00:00', $until . ' 00:00:00']
        )->fetchAll();
    }
}
