<?php
class Vehicle extends Model {
    protected string $table = 'vehicles';
    protected string $primaryKey = 'vehicle_id';
    protected array $fillable = [
        'plate_number',
        'vehicle_type',
        'brand',
        'model',
        'color',
        'owner_name',
        'owner_contact',
        'status',
        'registered_by',
    ];

    public function search(string $term = ''): array {
        $like = '%' . $term . '%';
        return $this->query(
            "SELECT vehicle_id, plate_number, vehicle_type, brand, model, color,
                    owner_name, owner_contact, status
             FROM vehicles
             WHERE archived_at IS NULL
               AND (plate_number LIKE ? OR owner_name LIKE ? OR brand LIKE ? OR model LIKE ?)
             ORDER BY plate_number",
            [$like, $like, $like, $like]
        )->fetchAll();
    }

    public function findActive(int $id): array|false {
        return $this->query(
            "SELECT * FROM vehicles WHERE vehicle_id = ? AND archived_at IS NULL",
            [$id]
        )->fetch();
    }

    public function plateExists(string $plate, int $exceptId = 0): bool {
        return (int) $this->query(
            "SELECT COUNT(*) FROM vehicles WHERE plate_number = ? AND vehicle_id <> ?",
            [$plate, $exceptId]
        )->fetchColumn() > 0;
    }

    public function create(array $vehicle): void {
        $this->query(
            "INSERT INTO vehicles
                (plate_number, vehicle_type, brand, model, color, owner_name, owner_contact, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            array_values($vehicle)
        );
    }

    public function update(int $id, array $vehicle): void {
        $this->query(
            "UPDATE vehicles
             SET plate_number = ?, vehicle_type = ?, brand = ?, model = ?, color = ?,
                 owner_name = ?, owner_contact = ?, status = ?
             WHERE vehicle_id = ? AND archived_at IS NULL",
            array_merge(array_values($vehicle), [$id])
        );
    }

    public function archive(int $id): void {
        $this->query(
            "UPDATE vehicles SET archived_at = CURRENT_TIMESTAMP
             WHERE vehicle_id = ? AND archived_at IS NULL",
            [$id]
        );
    }
}