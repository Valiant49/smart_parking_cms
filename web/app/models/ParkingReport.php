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

    public function parkingActivity(string $from, string $until, string $period): array {
        $periodColumn = $this->periodColumn('time_in', $period);
        return $this->query(
            "SELECT $periodColumn AS report_period, COUNT(*) AS total,
                    COALESCE(SUM(status = 'completed'), 0) AS completed
             FROM parking_records
             WHERE time_in >= ? AND time_in < ?
             GROUP BY report_period
             ORDER BY report_period DESC",
            [$from . ' 00:00:00', $until . ' 00:00:00']
        )->fetchAll();
    }

    public function accessActivity(string $from, string $until, string $period): array {
        $periodColumn = $this->periodColumn('logged_at', $period);
        return $this->query(
            "SELECT $periodColumn AS report_period, COUNT(*) AS total,
                    COALESCE(SUM(access_result = 'denied'), 0) AS denied
             FROM entry_exit_logs
             WHERE logged_at >= ? AND logged_at < ?
             GROUP BY report_period
             ORDER BY report_period DESC",
            [$from . ' 00:00:00', $until . ' 00:00:00']
        )->fetchAll();
    }

    public function occupancySummary(): array {
        return $this->query(
            "SELECT status, COUNT(*) AS total
             FROM parking_slots
             WHERE archived_at IS NULL
             GROUP BY status"
        )->fetchAll();
    }

    public function peakHours(string $from, string $until): array {
        return $this->query(
            "SELECT HOUR(time_in) AS hour_of_day, COUNT(*) AS total
             FROM parking_records
             WHERE time_in >= ? AND time_in < ?
             GROUP BY HOUR(time_in)
             ORDER BY total DESC, hour_of_day ASC",
            [$from . ' 00:00:00', $until . ' 00:00:00']
        )->fetchAll();
    }

    private function periodColumn(string $column, string $period): string {
        if ($period === 'week') {
            return "DATE_FORMAT(DATE_SUB(DATE($column), INTERVAL WEEKDAY($column) DAY), '%Y-%m-%d')";
        }
        if ($period === 'month') {
            return "DATE_FORMAT($column, '%Y-%m')";
        }
        return "DATE($column)";
    }
}
