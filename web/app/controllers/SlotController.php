<?php
require_once __DIR__ . '/../models/ParkingSlot.php';

class SlotController extends Controller {
    private const STATUSES = ['available', 'occupied', 'reserved', 'maintenance'];

    public function index(): void {
        $term = trim((string) ($_GET['q'] ?? ''));
        $this->view('slots/index', [
            'title' => 'Parking Slots',
            'slots' => (new ParkingSlot())->search($term),
            'search' => $term,
        ]);
    }

    public function create(): void {
        $this->showForm('slots/create', 'Add Parking Slot', $this->emptySlot(), null);
    }

    public function store(): void {
        $slot = $this->validatedInput();
        if (is_string($slot)) {
            $this->showForm('slots/create', 'Add Parking Slot', $this->submittedInput(), $slot, 422);
            return;
        }

        $model = new ParkingSlot();
        $error = $this->uniqueError($model, $slot);
        if ($error !== null) {
            $this->showForm('slots/create', 'Add Parking Slot', $slot, $error, 422);
            return;
        }
        try {
            $model->create($slot);
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23000') throw $exception;
            $this->showForm('slots/create', 'Add Parking Slot', $slot, 'Slot number or sensor assignment is already in use.', 422);
            return;
        }
        $this->redirect('/slots');
    }

    public function edit(string $id): void {
        $slotId = $this->recordId($id);
        $slot = (new ParkingSlot())->findActive($slotId);
        if (!$slot) {
            http_response_code(404);
            exit('Parking slot not found');
        }
        $this->showForm('slots/edit', 'Edit Parking Slot', $slot, null, 200, $slotId);
    }

    public function update(string $id): void {
        $slotId = $this->recordId($id);
        $model = new ParkingSlot();
        $existing = $model->findActive($slotId);
        if (!$existing) {
            http_response_code(404);
            exit('Parking slot not found');
        }
        $slot = $this->validatedInput();
        if (is_string($slot)) {
            $this->showForm('slots/edit', 'Edit Parking Slot', array_merge($existing, $this->submittedInput()), $slot, 422, $slotId);
            return;
        }
        $error = $this->uniqueError($model, $slot, $slotId);
        if ($error !== null) {
            $this->showForm('slots/edit', 'Edit Parking Slot', array_merge($existing, $slot), $error, 422, $slotId);
            return;
        }
        try {
            $model->update($slotId, $slot);
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23000') throw $exception;
            $this->showForm('slots/edit', 'Edit Parking Slot', array_merge($existing, $slot), 'Slot number or sensor assignment is already in use.', 422, $slotId);
            return;
        }
        $this->redirect('/slots');
    }

    public function delete(string $id): void {
        $slotId = $this->recordId($id);
        $model = new ParkingSlot();
        if (!$model->findActive($slotId)) {
            http_response_code(404);
            exit('Parking slot not found');
        }
        $model->archive($slotId);
        $this->redirect('/slots');
    }

    private function showForm(string $view, string $title, array $slot, ?string $error, int $status = 200, int $slotId = 0): void {
        http_response_code($status);
        $this->view($view, [
            'title' => $title,
            'slot' => $slot,
            'statuses' => self::STATUSES,
            'sensors' => (new ParkingSlot())->sensorOptions($slotId),
            'error' => $error,
        ]);
    }

    private function uniqueError(ParkingSlot $model, array $slot, int $exceptId = 0): ?string {
        if ($model->numberExists($slot['slot_number'], $exceptId)) return 'That slot number is already in use.';
        if ($slot['sensor_id'] !== null && $model->sensorAssigned($slot['sensor_id'], $exceptId)) {
            return 'That sensor is already assigned to an active slot.';
        }
        return null;
    }

    private function validatedInput(): array|string {
        $slot = $this->submittedInput();
        if ($slot['slot_number'] === '' || strlen($slot['slot_number']) > 10) {
            return 'Slot number is required and must be 10 characters or fewer.';
        }
        if (!in_array($slot['status'], self::STATUSES, true)) return 'Choose a valid slot status.';
        if ($slot['sensor_id'] === -1) return 'Choose a valid ultrasonic sensor.';
        if ($slot['sensor_id'] !== null && !(new ParkingSlot())->sensorExists($slot['sensor_id'])) {
            return 'Choose an active ultrasonic sensor or leave the slot unassigned.';
        }
        return $slot;
    }

    private function submittedInput(): array {
        $sensorId = trim((string) ($_POST['sensor_id'] ?? ''));
        return [
            'slot_number' => strtoupper(trim((string) ($_POST['slot_number'] ?? ''))),
            'sensor_id' => $sensorId === '' ? null : (ctype_digit($sensorId) && (int) $sensorId > 0 ? (int) $sensorId : -1),
            'status' => trim((string) ($_POST['status'] ?? 'available')),
        ];
    }

    private function emptySlot(): array {
        return ['slot_number' => '', 'sensor_id' => null, 'status' => 'available'];
    }

    private function recordId(string $id): int {
        if (!ctype_digit($id) || (int) $id < 1) {
            http_response_code(404);
            exit('Parking slot not found');
        }
        return (int) $id;
    }
}