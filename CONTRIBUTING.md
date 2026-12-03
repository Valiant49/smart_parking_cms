# Contributing

## Setup

1. Clone the repo.
2. Install PHP 8.1+ and MySQL/MariaDB (XAMPP works), plus Node.js.
3. Create the database and import `database/smart_parking_schema.sql`.
4. Copy `web/config/database.example.php` to `web/config/database.php` and set your credentials.
5. In `web/`, run `npm install`.
6. Run both of these from `web/`, in two terminals:

```bash
tailwind watch:css
php -S localhost:8000 -t public public/index.php
```

7. For a fresh database, create an admin from the project root by setting `SMART_PARKING_ADMIN_FULL_NAME`, `SMART_PARKING_ADMIN_USERNAME`, and a 12+ character `SMART_PARKING_ADMIN_PASSWORD` in the current terminal, then running:

```powershell
& 'C:\xampp\php\php.exe' web\bin\create_admin.php
```

The script hashes the password and refuses to add another administrator if an active one already exists. Do not save the password in a committed file.
8. Open http://localhost:8000

If the page is unstyled, hard-refresh (Ctrl+Shift+R) and check that the Tailwind terminal is still running.
Before signing in on a fresh database, create the initial admin using the `password_hash()` example at the end of `database/smart_parking_schema.sql`. The project does not install a default password.

## Workflow

- Pick an issue from the GitHub Project board and move it to **In Progress**.
- One branch per issue: `feature/<issue#>-short-name` (e.g. `feature/13-vehicle-crud`).
- Never commit directly to `main` or `dev`. Pull `dev` before you start and before you open a PR.
- Commit messages: short and imperative ("Add vehicle search filter").
- Open a PR that says `Closes #<issue>`. Another teammate must review it before merging.
- Keep PRs small. Merge often.
- Stuck for more than an hour? Post in the group chat.

## Adding a module

Copy the pattern from the Vehicles module:

1. Model in `app/models/` (extends `Model`)
2. Controller in `app/controllers/` (extends `Controller`)
3. Views in `app/views/<module>/` (`index`, `create`, `edit`)
4. Routes in `public/index.php` (add yours in your own block to avoid merge conflicts)
5. Sidebar link (already listed in `app/views/layouts/sidebar.php`)

## Role permissions

| Area | Admin | Staff |
| --- | --- | --- |
| Dashboard, Monitoring, Entry/Exit Logs, Records, Reports, Notifications | View | View |
| Vehicles, RFID Cards, Parking Slots, Devices | View, create, edit, archive | View, create, edit, archive |
| Users | View, create, edit, archive; assign roles and statuses | No access |
| Sign in / sign out | Allowed | Allowed |
| `/api/*` device endpoints | Device API-key authentication; no browser session | Device API-key authentication; no browser session |

All CMS routes require an active signed-in user. Staff and admins have the same access outside the Users module; the server enforces the Users restriction even when its sidebar link is hidden. Deactivated or archived users lose access on their next request.

## ESP32 API

Provision a device key from **Devices**. The raw key is displayed once; copy it to the ESP32 configuration and keep it secret. Rotating the key immediately revokes the old one. The database stores only the SHA-256 digest. Any raw keys saved by an older version must be rotated before use. Send the key in the `X-Device-Key` header and use JSON request bodies.

| Method and path | Device type | Body / purpose |
| --- | --- | --- |
| `GET /api/health` | Public | API availability check; no device data |
| `GET /api/status` | Any provisioned device | Returns slot counts and current slot states |
| `POST /api/heartbeat` | Any provisioned device | `{"firmware_version":"1.0.0"}`; updates last-seen, IP, and online status |
| `POST /api/slots/update` or `/api/slot-update` | Assigned ultrasonic sensor | `{"status":"occupied"}` or `{"status":"available"}` |
| `POST /api/rfid/scan` or `/api/rfid-scan` | RFID reader | `{"uid":"A3F29C1B","event_type":"entry"}` or `"exit"` |

RFID decisions return HTTP 200 with `access`, `barrier_action` (`open` or `closed`), `denial_reason`, `record_id`, `assigned_slot`, and `log_id`. Denied scans are logged and create notifications. Cards marked `lost`, `blocked`, or `inactive` are denied; use the RFID Cards page to mark a reported card lost or block it immediately, then edit its status to restore access when appropriate. Successful entry reserves an available slot and returns its number; the reader/gateway should show that assignment before the vehicle parks. A sensor cannot clear a reservation by reporting `available`; it must report `occupied` first. The assigned sensor later reports `available` after the vehicle leaves. The API does not drive a servo directly: firmware must open the barrier only when `barrier_action` is `open`.

All API routes bypass browser sessions and authenticate device traffic independently. Use HTTPS when the CMS is exposed beyond a trusted local network. See [the API controllers](web/app/controllers/Api) and [the API data model](web/app/models/DeviceApi.php) for status codes and validation.

The Monitoring page refreshes its CMS-authenticated status snapshot every five seconds. Devices are marked offline after two minutes without a heartbeat when a status snapshot is requested; installations requiring detection while the CMS is idle should schedule a periodic worker. See [the architecture and ERD](docs/architecture.md) for the full data model and API contract.

## Rules

- Controllers: no SQL. Models: no HTML. Views: no queries.
- Use PDO prepared statements. Escape all output with `e()`.
- `database/smart_parking_schema.sql` is the source of truth. If you change the schema, update that file in the same PR and tell the team to re-import.
- Don't hard-delete vehicles, records or logs. Use the `status` column.
- Filename case must match the class name exactly (Linux is case-sensitive).
- Use the existing Tailwind classes (`card`, `btn`, `badge`, `input`, `data-table`). Add new colors in `@theme` in `resources/css/app.css`.
- Never commit `web/config/database.php`, `arduino/config.h`, or any password/API key.

## Before you open a PR

- [ ] Works on a fresh database import
- [ ] Tried valid, invalid and empty input
- [ ] No PHP warnings or errors
- [ ] Screenshot attached (for UI changes)

## Using AI assistants

Read `CLAUDE.md` first. Give your AI the schema file and one existing module as a pattern, and read every line it generates before committing. You are responsible for what you push.