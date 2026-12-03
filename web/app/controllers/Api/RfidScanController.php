<?php
require_once __DIR__ . '/ApiController.php';
require_once __DIR__ . '/../../services/AccessService.php';

class RfidScanController extends ApiController {
    public function store(): void {
        $device = $this->requireDevice(['rfid_reader']);
        $payload = $this->jsonBody();

        $uid = strtoupper(trim((string) ($payload['uid'] ?? '')));
        $eventType = strtolower(trim((string) ($payload['event_type'] ?? '')));
        if ($uid === '' || strlen($uid) > 20 || !preg_match('/^[A-F0-9]+$/', $uid)) {
            $this->apiError(422, 'invalid_uid', 'uid is required and must be up to 20 hexadecimal characters.');
        }
        if (!in_array($eventType, ['entry', 'exit'], true)) {
            $this->apiError(422, 'invalid_event_type', 'event_type must be entry or exit.');
        }

        $api = new DeviceApi();
        $api->heartbeat((int) $device['device_id'], null, (string) ($_SERVER['REMOTE_ADDR'] ?? ''));
        $decision = (new AccessService())->processRfidScan(
            (int) $device['device_id'],
            $uid,
            $eventType
        );

        $this->json(['ok' => true] + $decision);
    }
}
