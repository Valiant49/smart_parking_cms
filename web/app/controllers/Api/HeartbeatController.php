<?php
require_once __DIR__ . '/ApiController.php';

class HeartbeatController extends ApiController {
    public function store(): void {
        $device = $this->requireDevice([], true);
        $payload = $this->jsonBody();

        $firmwareVersion = $payload['firmware_version'] ?? null;
        if ($firmwareVersion !== null
            && (!is_string($firmwareVersion) || strlen($firmwareVersion) > 20)) {
            $this->apiError(422, 'invalid_firmware_version', 'firmware_version must be a string of 20 characters or fewer.');
        }

        $status = (new DeviceApi())->heartbeat(
            (int) $device['device_id'],
            $firmwareVersion,
            (string) ($_SERVER['REMOTE_ADDR'] ?? '')
        );

        $this->json([
            'ok' => true,
            'device_id' => (int) $device['device_id'],
            'status' => $status,
            'server_time' => date(DATE_ATOM),
        ]);
    }
}
