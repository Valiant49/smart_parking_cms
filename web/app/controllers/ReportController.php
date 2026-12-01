<?php
require_once __DIR__ . '/../models/ParkingReport.php';

class ReportController extends Controller {
    public function index(): void {
        $today = new DateTimeImmutable('today');
        $from = trim((string) ($_GET['from'] ?? $today->modify('-6 days')->format('Y-m-d')));
        $to = trim((string) ($_GET['to'] ?? $today->format('Y-m-d')));
        $error = null;

        if (!$this->isValidDate($from) || !$this->isValidDate($to) || $from > $to) {
            $from = $today->modify('-6 days')->format('Y-m-d');
            $to = $today->format('Y-m-d');
            $error = 'Choose a valid date range where the start date is not after the end date.';
        }

        $until = (new DateTimeImmutable($to))->modify('+1 day')->format('Y-m-d');
        $model = new ParkingReport();
        $parkingByDate = $model->dailyParking($from, $until);
        $accessByDate = $model->dailyAccess($from, $until);
        $daily = [];

        foreach ($parkingByDate as $row) {
            $daily[$row['report_date']] = [
                'parking_total' => (int) $row['total'],
                'completed' => (int) $row['completed'],
                'access_total' => 0,
                'denied' => 0,
            ];
        }
        foreach ($accessByDate as $row) {
            if (!isset($daily[$row['report_date']])) {
                $daily[$row['report_date']] = [
                    'parking_total' => 0,
                    'completed' => 0,
                    'access_total' => 0,
                    'denied' => 0,
                ];
            }
            $daily[$row['report_date']]['access_total'] = (int) $row['total'];
            $daily[$row['report_date']]['denied'] = (int) $row['denied'];
        }
        krsort($daily);

        $this->view('reports/index', [
            'title' => 'Reports',
            'filters' => ['from' => $from, 'to' => $to],
            'error' => $error,
            'parking' => $model->parkingSummary($from, $until),
            'access' => $model->accessSummary($from, $until),
            'daily' => $daily,
        ]);
    }

    private function isValidDate(string $date): bool {
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) === 1
            && checkdate((int) substr($date, 5, 2), (int) substr($date, 8, 2), (int) substr($date, 0, 4));
    }
}