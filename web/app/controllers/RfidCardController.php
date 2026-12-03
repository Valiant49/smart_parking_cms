<?php
require_once __DIR__ . '/../models/RfidCard.php';

class RfidCardController extends Controller {
    private const STATUSES = ['active', 'inactive', 'lost', 'blocked'];

    public function index(): void {
        $term = trim((string) ($_GET['q'] ?? ''));
        $statusMessage = $_SESSION['rfid_card_status_message'] ?? null;
        unset($_SESSION['rfid_card_status_message']);

        $this->view('rfid_cards/index', [
            'title' => 'RFID Cards',
            'cards' => (new RfidCard())->search($term),
            'search' => $term,
            'statusMessage' => $statusMessage,
        ]);
    }

    public function create(): void {
        $this->showForm('rfid_cards/create', 'Add RFID Card', $this->emptyCard(), null);
    }

    public function store(): void {
        $card = $this->validatedInput();
        if (is_string($card)) {
            $this->showForm('rfid_cards/create', 'Add RFID Card', $this->submittedInput(), $card, 422);
            return;
        }

        $model = new RfidCard();
        $error = $this->uniqueError($model, $card);
        if ($error !== null) {
            $this->showForm('rfid_cards/create', 'Add RFID Card', $card, $error, 422);
            return;
        }

        try {
            $model->create($card);
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23000') throw $exception;
            $this->showForm('rfid_cards/create', 'Add RFID Card', $card, 'Card UID or vehicle assignment is already in use.', 422);
            return;
        }
        $this->redirect('/rfid-cards');
    }

    public function edit(string $id): void {
        $cardId = $this->recordId($id);
        $card = (new RfidCard())->findActive($cardId);
        if (!$card) {
            http_response_code(404);
            exit('RFID card not found');
        }
        $this->showForm('rfid_cards/edit', 'Edit RFID Card', $card, null, 200, $cardId);
    }

    public function update(string $id): void {
        $cardId = $this->recordId($id);
        $model = new RfidCard();
        $existing = $model->findActive($cardId);
        if (!$existing) {
            http_response_code(404);
            exit('RFID card not found');
        }

        $card = $this->validatedInput();
        if (is_string($card)) {
            $this->showForm('rfid_cards/edit', 'Edit RFID Card', array_merge($existing, $this->submittedInput()), $card, 422, $cardId);
            return;
        }
        $error = $this->uniqueError($model, $card, $cardId);
        if ($error !== null) {
            $this->showForm('rfid_cards/edit', 'Edit RFID Card', array_merge($existing, $card), $error, 422, $cardId);
            return;
        }

        try {
            $model->update($cardId, $card);
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23000') throw $exception;
            $this->showForm('rfid_cards/edit', 'Edit RFID Card', array_merge($existing, $card), 'Card UID or vehicle assignment is already in use.', 422, $cardId);
            return;
        }
        $this->redirect('/rfid-cards');
    }

    public function delete(string $id): void {
        $cardId = $this->recordId($id);
        $model = new RfidCard();
        if (!$model->findActive($cardId)) {
            http_response_code(404);
            exit('RFID card not found');
        }
        $model->archive($cardId);
        $this->redirect('/rfid-cards');
    }

    public function updateStatus(string $id): void {
        $cardId = $this->recordId($id);
        $status = trim((string) ($_POST['status'] ?? ''));
        if (!in_array($status, ['lost', 'blocked'], true)) {
            http_response_code(422);
            exit('Card status must be lost or blocked');
        }

        $model = new RfidCard();
        $card = $model->findActive($cardId);
        if (!$card) {
            http_response_code(404);
            exit('RFID card not found');
        }

        $model->updateStatus($cardId, $status);
        $_SESSION['rfid_card_status_message'] =
            'Card ' . $card['card_uid'] . ' marked as ' . $status . '. Gate access is denied until the card is restored.';
        $this->redirect('/rfid-cards');
    }

    private function showForm(string $view, string $title, array $card, ?string $error, int $status = 200, int $cardId = 0): void {
        http_response_code($status);
        $this->view($view, [
            'title' => $title,
            'card' => $card,
            'statuses' => self::STATUSES,
            'vehicles' => (new RfidCard())->vehicleOptions($cardId),
            'error' => $error,
        ]);
    }

    private function uniqueError(RfidCard $model, array $card, int $exceptId = 0): ?string {
        if ($model->uidExists($card['card_uid'], $exceptId)) return 'That card UID is already in use.';
        if ($card['vehicle_id'] !== null && $model->vehicleAssigned($card['vehicle_id'], $exceptId)) {
            return 'That vehicle already has an active RFID card.';
        }
        return null;
    }

    private function validatedInput(): array|string {
        $card = $this->submittedInput();
        if ($card['card_uid'] === '' || strlen($card['card_uid']) > 20 || !preg_match('/^[A-F0-9]+$/', $card['card_uid'])) {
            return 'Card UID is required and must be up to 20 hexadecimal characters.';
        }
        if (!in_array($card['status'], self::STATUSES, true)) return 'Choose a valid card status.';
        if ($card['vehicle_id'] !== null) {
            $model = new RfidCard();
            if (!$model->vehicleExists($card['vehicle_id'])) return 'Choose an active vehicle or leave the card unassigned.';
        }
        foreach (['issued_at', 'expires_at'] as $field) {
            if ($card[$field] !== null && !$this->validDate($card[$field])) return 'Enter valid issue and expiry dates.';
        }
        if ($card['issued_at'] !== null && $card['expires_at'] !== null && $card['expires_at'] < $card['issued_at']) {
            return 'Expiry date cannot be before issue date.';
        }
        return $card;
    }

    private function validDate(string $date): bool {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }

    private function submittedInput(): array {
        $vehicleId = trim((string) ($_POST['vehicle_id'] ?? ''));
        return [
            'card_uid' => strtoupper(trim((string) ($_POST['card_uid'] ?? ''))),
            'vehicle_id' => $vehicleId === '' ? null : (ctype_digit($vehicleId) && (int) $vehicleId > 0 ? (int) $vehicleId : -1),
            'status' => trim((string) ($_POST['status'] ?? 'active')),
            'issued_at' => trim((string) ($_POST['issued_at'] ?? '')) ?: null,
            'expires_at' => trim((string) ($_POST['expires_at'] ?? '')) ?: null,
        ];
    }

    private function emptyCard(): array {
        return ['card_uid' => '', 'vehicle_id' => null, 'status' => 'active', 'issued_at' => '', 'expires_at' => ''];
    }

    private function recordId(string $id): int {
        if (!ctype_digit($id) || (int) $id < 1) {
            http_response_code(404);
            exit('RFID card not found');
        }
        return (int) $id;
    }
}