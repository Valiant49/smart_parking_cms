<?php
require_once __DIR__ . '/../models/Device.php';
require_once __DIR__ . '/../models/DeviceApi.php';

class DeviceController extends Controller {
    private const DEVICE_TYPES = [
        'controller',
        'rfid_reader',
        'barrier_servo',
        'ir_sensor',
        'ultrasonic_sensor',
        'lcd',
        'buzzer',
        'led',
    ];

    private const DEVICE_STATUSES = ['online', 'offline', 'faulty', 'maintenance'];

    public function index(): void {
        $this->renderIndex();
    }

    private function renderIndex(
        ?array $editDevice = null,
        ?string $editError = null,
        ?array $createDevice = null,
        ?string $createError = null
    ): void {
        $provisionedKey = $_SESSION['provisioned_device_key'] ?? null;
        unset($_SESSION['provisioned_device_key']);

        $term = trim((string) ($_GET['q'] ?? ''));
        $type = (string) ($_GET['type'] ?? '');
        $status = (string) ($_GET['status'] ?? '');

        if (!in_array($type, self::DEVICE_TYPES, true)) {
            $type = '';
        }
        if (!in_array($status, self::DEVICE_STATUSES, true)) {
            $status = '';
        }

        $model = new Device();
        $this->view('devices/index', [
            'title' => 'Devices',
            'devices' => $model->search($term, $type, $status),
            'summary' => $model->summary(),
            'filters' => ['q' => $term, 'type' => $type, 'status' => $status],
            'deviceTypes' => self::DEVICE_TYPES,
            'deviceStatuses' => self::DEVICE_STATUSES,
            'editDevice' => $editDevice,
            'editError' => $editError,
            'createDevice' => $createDevice,
            'createError' => $createError,
            'provisionedKey' => $provisionedKey,
        ]);
    }

    public function provisionKey(string $id): void {
        $deviceId = $this->deviceId($id);
        $device = (new Device())->findById($deviceId);
        if (!$device) {
            http_response_code(404);
            exit('Device not found');
        }

        $apiKey = bin2hex(random_bytes(32));
        $saved = (new DeviceApi())->setApiKeyHash($deviceId, hash('sha256', $apiKey));
        if (!$saved) {
            http_response_code(404);
            exit('Device not found');
        }

        $_SESSION['provisioned_device_key'] = [
            'device_name' => $device['device_name'],
            'key' => $apiKey,
        ];
        $this->redirect('/devices');
    }

    public function create(): void {
        $this->view('devices/create', [
            'title' => 'Add Device',
            'device' => $this->emptyDevice(),
            'deviceTypes' => self::DEVICE_TYPES,
            'deviceStatuses' => self::DEVICE_STATUSES,
            'error' => null,
        ]);
    }

    public function store(): void {
        $device = $this->validatedInput();
        if (is_string($device)) {
            http_response_code(422);
            $this->renderIndex(null, null, $this->submittedInput(), $device);
            return;
        }

        $model = new Device();
        if ($model->nameExists($device['device_name'])) {
            http_response_code(422);
            $this->renderIndex(null, null, $device, 'A device with that name already exists.');
            return;
        }

        try {
            $model->create($device);
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23000') {
                throw $exception;
            }

            http_response_code(422);
            $this->renderIndex(null, null, $device, 'A device with that name already exists.');
            return;
        }

        $this->redirect('/devices');
    }

    public function edit(string $id): void {
        $device = (new Device())->findById($this->deviceId($id));
        if (!$device) {
            http_response_code(404);
            exit('Device not found');
        }

        $this->view('devices/edit', [
            'title' => 'Edit Device',
            'device' => $device,
            'deviceTypes' => self::DEVICE_TYPES,
            'deviceStatuses' => self::DEVICE_STATUSES,
            'error' => null,
        ]);
    }

    public function update(string $id): void {
        $deviceId = $this->deviceId($id);
        $model = new Device();
        $existing = $model->findById($deviceId);
        if (!$existing) {
            http_response_code(404);
            exit('Device not found');
        }

        $device = $this->validatedInput();
        if (is_string($device)) {
            http_response_code(422);
            $this->renderIndex(array_merge($existing, $this->submittedInput()), $device);
            return;
        }

        if ($model->nameExists($device['device_name'], $deviceId)) {
            http_response_code(422);
            $this->renderIndex(array_merge($existing, $device), 'A device with that name already exists.');
            return;
        }

        try {
            $model->update($deviceId, $device);
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23000') {
                throw $exception;
            }

            http_response_code(422);
            $this->renderIndex(
                array_merge($existing, $device),
                'A device with that name already exists.'
            );
            return;
        }

        $this->redirect('/devices');
    }

    public function delete(string $id): void {
        $deviceId = $this->deviceId($id);
        $model = new Device();
        if (!$model->findById($deviceId)) {
            http_response_code(404);
            exit('Device not found');
        }
        $model->archive($deviceId);
        $this->redirect('/devices');
    }

    private function deviceId(string $id): int {
        if (!ctype_digit($id) || (int) $id < 1) {
            http_response_code(404);
            exit('Device not found');
        }
        return (int) $id;
    }

    private function validatedInput(): array|string {
        $device = $this->submittedInput();

        if ($device['device_name'] === '' || strlen($device['device_name']) > 60) {
            return 'Device name is required and must be 60 characters or fewer.';
        }
        if (!in_array($device['device_type'], self::DEVICE_TYPES, true)) {
            return 'Choose a valid device type.';
        }
        if (!in_array($device['status'], self::DEVICE_STATUSES, true)) {
            return 'Choose a valid device status.';
        }
        if (strlen($device['location']) > 60) {
            return 'Location must be 60 characters or fewer.';
        }
        if (strlen($device['firmware_version']) > 20) {
            return 'Firmware version must be 20 characters or fewer.';
        }
        if ($device['ip_address'] !== ''
            && filter_var($device['ip_address'], FILTER_VALIDATE_IP) === false) {
            return 'Enter a valid IPv4 or IPv6 address, or leave it blank.';
        }

        foreach (['location', 'ip_address', 'firmware_version'] as $field) {
            if ($device[$field] === '') {
                $device[$field] = null;
            }
        }

        return $device;
    }

    private function submittedInput(): array {
        return [
            'device_name' => trim((string) ($_POST['device_name'] ?? '')),
            'device_type' => trim((string) ($_POST['device_type'] ?? '')),
            'location' => trim((string) ($_POST['location'] ?? '')),
            'ip_address' => trim((string) ($_POST['ip_address'] ?? '')),
            'firmware_version' => trim((string) ($_POST['firmware_version'] ?? '')),
            'status' => trim((string) ($_POST['status'] ?? 'offline')),
        ];
    }

    private function emptyDevice(): array {
        return [
            'device_name' => '',
            'device_type' => self::DEVICE_TYPES[0],
            'location' => '',
            'ip_address' => '',
            'firmware_version' => '',
            'status' => 'offline',
        ];
    }
}