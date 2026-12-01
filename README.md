# SMART PARKING MANAGEMENT SYSTEM WITH RFID

## Project Requirements:
- php v8.4+
- Tailwind v4.3.5
- XAMPP

## Setup
1. Clone the repo
2. Install PHP 8.4+ and MySQL/MariaDB (or XAMPP)
3. Import database/smart_parking_schema.sql
4. Copy web/config/database.example.php to web/config/database.php and edit credentials
5. In web/, run: npm install
6. Terminal 1 (web/): tailwind watch:css
7. Terminal 2 (web/): php -S localhost:8000 -t public public/index.php
8. Open http://localhost:8000 in a browser

## Device inventory

Open `/devices` to view and filter devices stored in `device_management`, or add and edit device details in popups. API-key values are never displayed on the page.

This page manages database records only. Live device status, heartbeats, and Arduino communication require the device API endpoints and firmware integration to be implemented.

## Operations pages

The Dashboard, Monitoring, Entry/Exit Logs, Parking Records, Reports, and Notifications pages read their current values from the database. Monitoring and event history will reflect live hardware only after device heartbeats and sensor events are connected to the API.

## Database upgrade

For an existing database, back it up and apply `database/archive_managed_tables_migration.sql` once to add archival support. New installations should use the updated `database/smart_parking_schema.sql`.

The Devices, Vehicles, RFID Cards, Parking Slots, and Users pages list non-archived records. Archive actions retain rows and relationships; RFID card-to-vehicle and slot-to-sensor assignments are unique among active records.