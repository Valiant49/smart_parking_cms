<?php
require_once __DIR__ . '/ApiController.php';

class SlotUpdateController extends ApiController {
    public function store(): void {
        $device = $this->requireDevice(['ultrasonic_sensor']);
        $payload = $this->jsonBody();

        $status = strtolower(trim((string) ($payload['status'] ?? '')));
        if (!in_array($status, ['available', 'occupied'], true)) {
            $this->apiError(422, 'invalid_slot_status', 'status must be available or occupied.');
        }

        $api = new DeviceApi();
        $api->heartbeat((int) $device['device_id'], null, (string) ($_SERVER['REMOTE_ADDR'] ?? ''));
        $result = $api->updateSlotStatus((int) $device['device_id'], $status);

        if ($result === false) {
            $this->apiError(404, 'slot_not_assigned', 'This ultrasonic sensor is not assigned to an active parking slot.');
        }
        if (isset($result['error'])) {
            $this->apiError(409, $result['error'], 'The assigned parking slot is in maintenance mode.');
        }

        $this->json(['ok' => true] + $result);
    }
}
