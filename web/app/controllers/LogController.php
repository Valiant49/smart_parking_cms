<?php
require_once __DIR__ . '/../models/EntryExitLog.php';

class LogController extends Controller {
    private const EVENT_TYPES = ['entry', 'exit'];
    private const RESULTS = ['granted', 'denied'];

    public function index(): void {
        $date = trim((string) ($_GET['date'] ?? ''));
        if (!$this->isValidDate($date)) {
            $date = '';
        }

        $eventType = trim((string) ($_GET['event_type'] ?? ''));
        if (!in_array($eventType, self::EVENT_TYPES, true)) {
            $eventType = '';
        }

        $result = trim((string) ($_GET['result'] ?? ''));
        if (!in_array($result, self::RESULTS, true)) {
            $result = '';
        }

        $filters = [
            'date' => $date,
            'event_type' => $eventType,
            'result' => $result,
        ];

        $this->view('logs/index', [
            'title' => 'Entry/Exit Logs',
            'logs' => (new EntryExitLog())->search($filters),
            'filters' => $filters,
            'eventTypes' => self::EVENT_TYPES,
            'results' => self::RESULTS,
        ]);
    }

    private function isValidDate(string $date): bool {
        if ($date === '') {
            return true;
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return false;
        }

        return checkdate(
            (int) substr($date, 5, 2),
            (int) substr($date, 8, 2),
            (int) substr($date, 0, 4)
        );
    }
}