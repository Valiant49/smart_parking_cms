<?php
require_once __DIR__ . '/../models/Vehicle.php';

class VehicleController extends Controller {
    private const TYPES = ['car', 'motorcycle', 'suv', 'van', 'truck', 'other'];
    private const STATUSES = ['active', 'suspended', 'blocked'];

    public function index(): void {
        $term = trim((string) ($_GET['q'] ?? ''));
        $this->view('vehicles/index', [
            'title' => 'Vehicles',
            'vehicles' => (new Vehicle())->search($term),
            'search' => $term,
        ]);
    }

    public function create(): void {
        $this->view('vehicles/create', [
            'title' => 'Add Vehicle',
            'vehicle' => $this->emptyVehicle(),
            'types' => self::TYPES,
            'statuses' => self::STATUSES,
            'error' => null,
        ]);
    }

    public function store(): void {
        $vehicle = $this->validatedInput();
        if (is_string($vehicle)) {
            $this->showForm('vehicles/create', 'Add Vehicle', $this->submittedInput(), $vehicle, 422);
            return;
        }

        $model = new Vehicle();
        if ($model->plateExists($vehicle['plate_number'])) {
            $this->showForm('vehicles/create', 'Add Vehicle', $vehicle, 'That plate number is already in use.', 422);
            return;
        }

        try {
            $model->create($vehicle);
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23000') throw $exception;
            $this->showForm('vehicles/create', 'Add Vehicle', $vehicle, 'That plate number is already in use.', 422);
            return;
        }
        $this->redirect('/vehicles');
    }

    public function edit(string $id): void {
        $vehicle = (new Vehicle())->findActive($this->recordId($id));
        if (!$vehicle) {
            http_response_code(404);
            exit('Vehicle not found');
        }
        $this->showForm('vehicles/edit', 'Edit Vehicle', $vehicle, null);
    }

    public function update(string $id): void {
        $vehicleId = $this->recordId($id);
        $model = new Vehicle();
        $existing = $model->findActive($vehicleId);
        if (!$existing) {
            http_response_code(404);
            exit('Vehicle not found');
        }

        $vehicle = $this->validatedInput();
        if (is_string($vehicle)) {
            $this->showForm('vehicles/edit', 'Edit Vehicle', array_merge($existing, $this->submittedInput()), $vehicle, 422);
            return;
        }
        if ($model->plateExists($vehicle['plate_number'], $vehicleId)) {
            $this->showForm('vehicles/edit', 'Edit Vehicle', array_merge($existing, $vehicle), 'That plate number is already in use.', 422);
            return;
        }

        try {
            $model->update($vehicleId, $vehicle);
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23000') throw $exception;
            $this->showForm('vehicles/edit', 'Edit Vehicle', array_merge($existing, $vehicle), 'That plate number is already in use.', 422);
            return;
        }
        $this->redirect('/vehicles');
    }

    public function delete(string $id): void {
        $vehicleId = $this->recordId($id);
        $model = new Vehicle();
        if (!$model->findActive($vehicleId)) {
            http_response_code(404);
            exit('Vehicle not found');
        }
        $model->archive($vehicleId);
        $this->redirect('/vehicles');
    }

    private function showForm(string $view, string $title, array $vehicle, ?string $error, int $status = 200): void {
        http_response_code($status);
        $this->view($view, [
            'title' => $title,
            'vehicle' => $vehicle,
            'types' => self::TYPES,
            'statuses' => self::STATUSES,
            'error' => $error,
        ]);
    }

    private function validatedInput(): array|string {
        $vehicle = $this->submittedInput();
        if ($vehicle['plate_number'] === ''
            || strlen($vehicle['plate_number']) > 20
            || !preg_match('/^[A-Z0-9]+(?:[ -][A-Z0-9]+)*$/', $vehicle['plate_number'])) {
            return 'Enter a plate number using letters, numbers, and optional single spaces or hyphens (20 characters or fewer).';
        }
        if ($vehicle['owner_name'] === '' || strlen($vehicle['owner_name']) > 100) {
            return 'Owner name is required and must be 100 characters or fewer.';
        }
        if (!in_array($vehicle['vehicle_type'], self::TYPES, true)) return 'Choose a valid vehicle type.';
        if (!in_array($vehicle['status'], self::STATUSES, true)) return 'Choose a valid vehicle status.';
        foreach (['brand' => 50, 'model' => 50, 'color' => 30, 'owner_contact' => 30] as $field => $limit) {
            if (strlen($vehicle[$field]) > $limit) return ucfirst(str_replace('_', ' ', $field)) . " must be $limit characters or fewer.";
            if ($vehicle[$field] === '') $vehicle[$field] = null;
        }
        return $vehicle;
    }

    private function submittedInput(): array {
        return [
            'plate_number' => strtoupper(trim((string) ($_POST['plate_number'] ?? ''))),
            'vehicle_type' => trim((string) ($_POST['vehicle_type'] ?? 'car')),
            'brand' => trim((string) ($_POST['brand'] ?? '')),
            'model' => trim((string) ($_POST['model'] ?? '')),
            'color' => trim((string) ($_POST['color'] ?? '')),
            'owner_name' => trim((string) ($_POST['owner_name'] ?? '')),
            'owner_contact' => trim((string) ($_POST['owner_contact'] ?? '')),
            'status' => trim((string) ($_POST['status'] ?? 'active')),
        ];
    }

    private function emptyVehicle(): array {
        return $this->submittedInput();
    }

    private function recordId(string $id): int {
        if (!ctype_digit($id) || (int) $id < 1) {
            http_response_code(404);
            exit('Vehicle not found');
        }
        return (int) $id;
    }
}