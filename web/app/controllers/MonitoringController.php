<?php
require_once __DIR__ . '/../models/Device.php';
require_once __DIR__ . '/../models/DeviceApi.php';
require_once __DIR__ . '/../models/ParkingSlot.php';

class MonitoringController extends Controller {
    public function index(): void {
        (new DeviceApi())->markStaleDevicesOffline();
        $this->view('monitoring/index', [
            'title' => 'Monitoring',
            'devices' => (new Device())->search(),
            'slots' => (new ParkingSlot())->search(),
        ]);
    }

    public function status(): void {
        (new DeviceApi())->markStaleDevicesOffline();
        $devices = array_map(
            static fn(array $device): array => [
                'device_id' => (int) $device['device_id'],
                'device_name' => $device['device_name'],
                'device_type' => $device['device_type'],
                'status' => $device['status'],
                'last_seen_at' => $device['last_seen_at'],
            ],
            (new Device())->search()
        );
        $slots = array_map(
            static fn(array $slot): array => [
                'slot_id' => (int) $slot['slot_id'],
                'slot_number' => $slot['slot_number'],
                'sensor_name' => $slot['sensor_name'],
                'status' => $slot['status'],
            ],
            (new ParkingSlot())->search()
        );

        $this->json([
            'ok' => true,
            'devices' => $devices,
            'slots' => $slots,
            'updated_at' => date(DATE_ATOM),
        ]);
    }
}
