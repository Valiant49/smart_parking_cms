-- Apply once to an existing smart_parking database after backing it up.
-- New installations should use smart_parking_schema.sql instead.

ALTER TABLE users
  ADD COLUMN archived_at DATETIME NULL,
  ADD KEY idx_users_archived (archived_at);

ALTER TABLE vehicles
  ADD COLUMN archived_at DATETIME NULL,
  ADD KEY idx_vehicles_archived (archived_at);

ALTER TABLE rfid_cards
  DROP INDEX vehicle_id,
  ADD COLUMN archived_at DATETIME NULL,
  ADD COLUMN active_vehicle_id INT UNSIGNED
    GENERATED ALWAYS AS (IF(archived_at IS NULL, vehicle_id, NULL)) STORED,
  ADD UNIQUE KEY uq_active_rfid_vehicle (active_vehicle_id),
  ADD KEY idx_rfid_vehicle (vehicle_id),
  ADD KEY idx_rfid_cards_archived (archived_at);

ALTER TABLE device_management
  ADD COLUMN archived_at DATETIME NULL,
  ADD KEY idx_devices_archived (archived_at);

ALTER TABLE parking_slots
  DROP INDEX sensor_id,
  ADD COLUMN archived_at DATETIME NULL,
  ADD COLUMN active_sensor_id INT UNSIGNED
    GENERATED ALWAYS AS (IF(archived_at IS NULL, sensor_id, NULL)) STORED,
  ADD UNIQUE KEY uq_active_slot_sensor (active_sensor_id),
  ADD KEY idx_slots_sensor (sensor_id),
  ADD KEY idx_slots_archived (archived_at);
