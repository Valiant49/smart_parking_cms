<?php
require_once __DIR__ . '/../app/models/DeviceApi.php';

class DeviceAuth {
    public static function authenticate(?string $apiKey): array|false {
        $apiKey = trim((string) $apiKey);
        if (!preg_match('/^[a-f0-9]{64}$/i', $apiKey)) {
            return false;
        }

        return (new DeviceApi())->findByKeyHash(hash('sha256', $apiKey));
    }
}
