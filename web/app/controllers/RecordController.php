<?php
require_once __DIR__ . '/../models/ParkingRecord.php';

class RecordController extends Controller {
    private const STATUSES = ['active', 'completed', 'cancelled'];

    public function index(): void {
        $term = trim((string) ($_GET['q'] ?? ''));
        $status = trim((string) ($_GET['status'] ?? ''));
        $from = trim((string) ($_GET['from'] ?? ''));
        $to = trim((string) ($_GET['to'] ?? ''));
        if (!in_array($status, self::STATUSES, true)) {
            $status = '';
        }
        if (!$this->isValidDate($from)) {
            $from = '';
        }
        if (!$this->isValidDate($to)) {
            $to = '';
        }
        if ($from !== '' && $to !== '' && $from > $to) {
            $from = '';
            $to = '';
        }

        $until = $to === ''
            ? ''
            : (new DateTimeImmutable($to))->modify('+1 day')->format('Y-m-d 00:00:00');

        $this->view('records/index', [
            'title' => 'Parking Records',
            'records' => (new ParkingRecord())->search(
                $term,
                $status,
                $from === '' ? '' : $from . ' 00:00:00',
                $until
            ),
            'filters' => ['q' => $term, 'status' => $status, 'from' => $from, 'to' => $to],
            'statuses' => self::STATUSES,
        ]);
    }

    private function isValidDate(string $date): bool {
        return $date === ''
            || (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) === 1
                && checkdate((int) substr($date, 5, 2), (int) substr($date, 8, 2), (int) substr($date, 0, 4)));
    }
}