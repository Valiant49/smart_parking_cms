# SMART PARKING MANAGEMENT SYSTEM WITH RFID

## Project Requirements:
- php v8.4+
- Tailwind v4.3.5
- XAMPP

## Setup
1. Clone the repo
2. Install PHP 8.4+ and MySQL/MariaDB (or XAMPP)
3. Import database/smart_parking_schema.sql
4. Configure `web/config/database.php` with your local database credentials
5. In web/, run: npm install
6. Run `npm run watch:css` from the project root
7. In another terminal, run `C:\xampp\php\php.exe -S localhost:8000 -t public public\index.php` from `web/`
8. Open http://localhost:8000 in a browser

For a fresh database, create an initial admin using the CLI bootstrap at `web/bin/create_admin.php`. Set `SMART_PARKING_ADMIN_FULL_NAME`, `SMART_PARKING_ADMIN_USERNAME`, and `SMART_PARKING_ADMIN_PASSWORD` in the current terminal before running it. The password must be at least 12 characters; the script hashes it and refuses to create another active admin.

## Device inventory

Open `/devices` to view and filter devices stored in `device_management`, or add and edit device details in popups. API-key values are never displayed on the page.

This page manages database records and one-time device API key provisioning. The server exposes authenticated heartbeat, RFID scan, slot-update, and status endpoints. Arduino firmware still needs to call those endpoints for hardware events to appear live.

## Operations pages

The Dashboard, Monitoring, Entry/Exit Logs, Parking Records, Reports, and Notifications pages read their current values from the database. Monitoring polls the authenticated CMS snapshot endpoint; device heartbeats and sensor events still require firmware integration. See [`docs/architecture.md`](docs/architecture.md) for the architecture, ERD, and API contract.

## Database upgrade

For an existing database, back it up and apply `database/archive_managed_tables_migration.sql` once to add archival support. New installations should use the updated `database/smart_parking_schema.sql`.

The Devices, Vehicles, RFID Cards, Parking Slots, and Users pages list non-archived records. Archive actions retain rows and relationships; RFID card-to-vehicle and slot-to-sensor assignments are unique among active records.