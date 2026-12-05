<?php
require_once __DIR__ . '/ApiController.php';

class StatusController extends ApiController {
    public function health(): void {
        $this->json([
            'ok' => true,
            'service' => 'smart-parking-api',
            'server_time' => date(DATE_ATOM),
        ]);
    }

    public function index(): void {
        $device = $this->requireDevice([], true);
        $api = new DeviceApi();
        $deviceStatus = $api->heartbeat(
            (int) $device['device_id'],
            null,
            (string) ($_SERVER['REMOTE_ADDR'] ?? '')
        );
        $api->markStaleDevicesOffline();
        $status = $api->systemStatus();

        $this->json([
            'ok' => true,
            'device_id' => (int) $device['device_id'],
            'device_status' => $deviceStatus,
            'parking' => $status,
        ]);
    }
}
