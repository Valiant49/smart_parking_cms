<?php
require_once __DIR__ . '/../models/ParkingRecord.php';

class RecordController extends Controller {
    private const STATUSES = ['active', 'completed', 'cancelled'];

    public function index(): void {
        $term = trim((string) ($_GET['q'] ?? ''));
        $status = trim((string) ($_GET['status'] ?? ''));
        if (!in_array($status, self::STATUSES, true)) {
            $status = '';
        }

        $this->view('records/index', [
            'title' => 'Parking Records',
            'records' => (new ParkingRecord())->search($term, $status),
            'filters' => ['q' => $term, 'status' => $status],
            'statuses' => self::STATUSES,
        ]);
    }
}