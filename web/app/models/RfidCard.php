<?php
class RfidCard extends Model {
    protected string $table = 'rfid_cards';
    protected string $primaryKey = 'card_id';
    protected array $fillable = [
        'card_uid',
        'vehicle_id',
        'status',
        'issued_at',
        'expires_at',
    ];

    public function search(string $term = ''): array {
        $like = '%' . $term . '%';
        return $this->query(
            "SELECT c.card_id, c.card_uid, c.vehicle_id, c.status, c.issued_at, c.expires_at,
                    v.plate_number, v.owner_name
             FROM rfid_cards c
             LEFT JOIN vehicles v ON v.vehicle_id = c.vehicle_id
             WHERE c.archived_at IS NULL
               AND (c.card_uid LIKE ? OR v.plate_number LIKE ? OR v.owner_name LIKE ?)
             ORDER BY c.card_uid",
            [$like, $like, $like]
        )->fetchAll();
    }

    public function findActive(int $id): array|false {
        return $this->query(
            "SELECT * FROM rfid_cards WHERE card_id = ? AND archived_at IS NULL",
            [$id]
        )->fetch();
    }

    public function uidExists(string $uid, int $exceptId = 0): bool {
        return (int) $this->query(
            "SELECT COUNT(*) FROM rfid_cards WHERE card_uid = ? AND card_id <> ?",
            [$uid, $exceptId]
        )->fetchColumn() > 0;
    }

    public function vehicleExists(int $vehicleId): bool {
        return (int) $this->query(
            "SELECT COUNT(*) FROM vehicles WHERE vehicle_id = ? AND archived_at IS NULL",
            [$vehicleId]
        )->fetchColumn() > 0;
    }

    public function vehicleAssigned(int $vehicleId, int $exceptCardId = 0): bool {
        return (int) $this->query(
            "SELECT COUNT(*) FROM rfid_cards
             WHERE vehicle_id = ? AND archived_at IS NULL AND card_id <> ?",
            [$vehicleId, $exceptCardId]
        )->fetchColumn() > 0;
    }

    public function vehicleOptions(int $currentCardId = 0): array {
        return $this->query(
            "SELECT v.vehicle_id, v.plate_number, v.owner_name
             FROM vehicles v
             LEFT JOIN rfid_cards c
               ON c.vehicle_id = v.vehicle_id AND c.archived_at IS NULL AND c.card_id <> ?
             WHERE v.archived_at IS NULL AND c.card_id IS NULL
             ORDER BY v.plate_number",
            [$currentCardId]
        )->fetchAll();
    }

    public function create(array $card): void {
        $this->query(
            "INSERT INTO rfid_cards (card_uid, vehicle_id, status, issued_at, expires_at)
             VALUES (?, ?, ?, ?, ?)",
            array_values($card)
        );
    }

    public function update(int $id, array $card): void {
        $this->query(
            "UPDATE rfid_cards
             SET card_uid = ?, vehicle_id = ?, status = ?, issued_at = ?, expires_at = ?
             WHERE card_id = ? AND archived_at IS NULL",
            array_merge(array_values($card), [$id])
        );
    }

    public function updateStatus(int $id, string $status): void {
        $this->query(
            "UPDATE rfid_cards
             SET status = ?
             WHERE card_id = ? AND archived_at IS NULL",
            [$status, $id]
        );
    }

    public function archive(int $id): void {
        $this->query(
            "UPDATE rfid_cards SET archived_at = CURRENT_TIMESTAMP
             WHERE card_id = ? AND archived_at IS NULL",
            [$id]
        );
    }
}