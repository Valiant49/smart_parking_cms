<?php
require_once __DIR__ . '/../models/Device.php';
require_once __DIR__ . '/../models/ParkingSlot.php';

class MonitoringController extends Controller {
    public function index(): void {
        $this->view('monitoring/index', [
            'title' => 'Monitoring',
            'devices' => (new Device())->search(),
            'slots' => (new ParkingSlot())->search(),
        ]);
    }
}
