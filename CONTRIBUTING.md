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

7. Open http://localhost:8000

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