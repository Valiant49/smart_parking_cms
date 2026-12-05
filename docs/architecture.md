# Smart Parking CMS Architecture

## Overview

The application is a PHP front-controller web app backed by MySQL/MariaDB. The browser uses server-rendered PHP views and Tailwind CSS. ESP32 devices call JSON endpoints using per-device API keys; device requests do not use browser sessions.

```mermaid
flowchart LR
    Browser[Staff/Admin browser] -->|Session-authenticated GET/POST| Router[PHP front controller and Router]
    Router --> Auth[Auth and role checks]
    Router --> Controllers[Web controllers]
    Controllers --> Models[PDO models and AccessService]
    Models --> DB[(MySQL / MariaDB)]
    ESP[ESP32 RFID reader / slot sensor] -->|HTTPS JSON + X-Device-Key| API[Device API controllers]
    API --> DeviceAuth[DeviceAuth: SHA-256 key lookup]
    DeviceAuth --> DB
    API --> Access[AccessService: grant/deny and parking transactions]
    Access --> DB
    Browser -->|Authenticated polling| Monitor[Monitoring JSON endpoint]
    Monitor --> DB
```

## Data model

```mermaid
erDiagram
    USERS ||--o{ VEHICLES : registers
    VEHICLES ||--o| RFID_CARDS : assigned
    VEHICLES ||--o{ PARKING_RECORDS : parks
    RFID_CARDS ||--o{ PARKING_RECORDS : opens
    PARKING_SLOTS ||--o{ PARKING_RECORDS : allocated
    DEVICE_MANAGEMENT ||--o{ PARKING_SLOTS : senses
    DEVICE_MANAGEMENT ||--o{ ENTRY_EXIT_LOGS : reports
    RFID_CARDS ||--o{ ENTRY_EXIT_LOGS : scanned
    VEHICLES ||--o{ ENTRY_EXIT_LOGS : identifies
    PARKING_RECORDS ||--o{ ENTRY_EXIT_LOGS : records
    ENTRY_EXIT_LOGS ||--o{ NOTIFICATIONS : triggers
    DEVICE_MANAGEMENT ||--o{ NOTIFICATIONS : alerts
    USERS ||--o{ NOTIFICATIONS : receives

    USERS {
        int user_id PK
        string username
        enum role
        enum status
        datetime archived_at
    }
    VEHICLES {
        int vehicle_id PK
        string plate_number UK
        enum status
        datetime archived_at
    }
    RFID_CARDS {
        int card_id PK
        string card_uid UK
        int vehicle_id FK
        enum status
        datetime archived_at
    }
    DEVICE_MANAGEMENT {
        int device_id PK
        string api_key "SHA-256 digest"
        enum device_type
        enum status
        datetime last_seen_at
        datetime archived_at
    }
    PARKING_SLOTS {
        int slot_id PK
        int sensor_id FK
        string slot_number UK
        enum status
        datetime archived_at
    }
    PARKING_RECORDS {
        int record_id PK
        int vehicle_id FK
        int card_id FK
        int slot_id FK
        datetime time_in
        datetime time_out
        enum status
    }
    ENTRY_EXIT_LOGS {
        int log_id PK
        int device_id FK
        int card_id FK
        int vehicle_id FK
        int record_id FK
        enum event_type
        enum access_result
        enum denial_reason
    }
    NOTIFICATIONS {
        int notification_id PK
        int user_id FK
        int device_id FK
        int log_id FK
        enum type
        enum severity
        boolean is_read
    }
```

## HTTP API

All device API calls except `GET /api/health` use JSON and the `X-Device-Key` header. Keys are provisioned from the Devices page, shown once, and stored as SHA-256 digests.

| Method and path | Purpose |
| --- | --- |
| `GET /api/health` | Public liveness response |
| `GET /api/status` | Authenticated device status and slot counts |
| `POST /api/heartbeat` | Update device last-seen time, IP, firmware, and online state |
| `POST /api/rfid/scan` and `POST /api/rfid-scan` | RFID entry or exit decision |
| `POST /api/slots/update` and `POST /api/slot-update` | Update the assigned sensor's slot |
| `GET /monitoring/status` | Session-authenticated JSON snapshot for the Monitoring page |

RFID scan body:

```json
{"uid":"A3F29C1B","event_type":"entry"}
```

`event_type` is `entry` or `exit`. A successful entry reserves an available slot and returns `assigned_slot`; a successful exit completes the active parking record, computes duration, and frees its reserved slot. Responses include `access` and `barrier_action`; firmware must open the gate only for `barrier_action: "open"`.

Slot update body:

```json
{"status":"occupied"}
```

Sensors may report `occupied` or `available`. The server protects a slot reservation from being cleared before the vehicle arrives.

## Device status and notifications

Heartbeats set offline devices online. Devices with no heartbeat for two minutes are marked offline when the Monitoring snapshot or device status endpoint is requested. A transition to offline creates one `device_offline` notification. Denied scans and a full lot create notifications through `AccessService`.

This timeout check runs when a status endpoint is requested; installations that need offline detection while the CMS is idle should schedule a periodic CLI/cron worker.

## Security boundaries

- Browser routes use the PHP session and role checks; Users management is admin-only.
- Device routes bypass browser sessions and authenticate only through provisioned device keys.
- Database reads and writes use PDO prepared statements.
- Archived management rows are excluded from active module lists.
- Use HTTPS for device traffic outside an isolated development network.

## Source of schema truth

The ERD above is a conceptual view of [`database/smart_parking_schema.sql`](../database/smart_parking_schema.sql). Update the schema and this document together when relationships or API contracts change.
