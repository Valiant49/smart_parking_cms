<?php
require_once __DIR__ . '/../../models/DeviceApi.php';

class ApiController extends Controller {
    protected function jsonBody(): array {
        $contentType = strtolower((string) ($_SERVER['CONTENT_TYPE'] ?? ''));
        if (strpos($contentType, 'application/json') !== 0) {
            $this->apiError(415, 'content_type_required', 'Send the request body as application/json.');
        }

        $body = file_get_contents('php://input');
        if ($body === false || strlen($body) > 8192) {
            $this->apiError(413, 'request_too_large', 'The JSON request body must be 8 KB or smaller.');
        }

        $decoded = json_decode($body);
        if (!is_object($decoded)) {
            $this->apiError(400, 'invalid_json', 'Send a valid JSON object.');
        }

        return get_object_vars($decoded);
    }

    protected function requireDevice(array $allowedTypes = [], bool $allowMaintenance = false): array {
        $key = trim((string) ($_SERVER['HTTP_X_DEVICE_KEY'] ?? ''));
        if (!preg_match('/^[a-f0-9]{64}$/i', $key)) {
            $this->apiError(401, 'invalid_device_key', 'A valid X-Device-Key header is required.');
        }

        $device = (new DeviceApi())->findByKeyHash(hash('sha256', $key));
        if (!$device) {
            $this->apiError(401, 'invalid_device_key', 'The device key is invalid or has been revoked.');
        }

        if ($allowedTypes && !in_array($device['device_type'], $allowedTypes, true)) {
            $this->apiError(403, 'device_type_not_allowed', 'This endpoint is not available to this device type.');
        }

        if (!$allowMaintenance && $device['status'] === 'maintenance') {
            $this->apiError(409, 'device_in_maintenance', 'This device is in maintenance mode.');
        }

        return $device;
    }

    protected function apiError(int $status, string $code, string $message): void {
        $this->json([
            'ok' => false,
            'error' => [
                'code' => $code,
                'message' => $message,
            ],
        ], $status);
    }
}
