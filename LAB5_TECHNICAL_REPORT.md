# LABORATORY NO. 5 — Technical Report
## Integration of ESP32 / IoT with Laravel 12 Web Application
### Smart Greenhouse Monitoring System

| Field | Details |
| :--- | :--- |
| **Student Name** | *(Enter your name)* |
| **Section** | *(Enter your section)* |
| **Date** | December 17, 2026 |
| **Instructor** | *(Enter instructor name)* |
| **Framework / Stack** | Laravel 12, PHP 8.2+, MySQL (XAMPP), ESP32 (Arduino IDE 2.x), Chart.js |

---

## 1. System Architecture Diagram

```mermaid
flowchart LR
    subgraph Hardware["IoT Edge Layer (ESP32)"]
        ESP["ESP32 Dev Board\n(sketch_dec17a.ino)\nSimulated Temp & Humidity\n10s Interval"]
        PUMP["Water Pump Actuator\n(via Relay / MOSFET Driver\n+ External Power Supply)"]
    end

    subgraph Backend["Laravel 12 Backend (http://LAN-IP:8000)"]
        API["REST API Routes\n(routes/api.php)"]
        AUTH["Bearer Token Auth\n(hash_equals vs .env\nIOT_DEVICE_TOKEN)"]
        VAL["Input Validation\n(Temp -40..85, Hum 0..100,\nPump ON/OFF)"]
        CTRL["API & Web Controllers\nSensorReadingController\nIotDeviceController\nSensorDashboardController"]
    end

    subgraph Database["MySQL Database (iot_laravel)"]
        TBL1["sensor_readings\n(id, device_id, temperature,\nhumidity, recorded_at, timestamps)"]
        TBL2["iot_devices\n(id, device_id, name, location,\npump_status, last_seen_at)"]
    end

    subgraph Client["Web Client (Browser)"]
        DASH["Blade Dashboard\n(/iot-dashboard)\nKPI Cards, Temp Alerts,\nChart.js, Device Health,\nPump Toggle, History Table"]
    end

    ESP -->|"Wi-Fi HTTP POST /api/iot/readings\n(JSON + Bearer Token)"| API
    ESP -.->|"Wi-Fi HTTP GET /api/iot/devices/{id}/command\n(Bearer Token)"| API
    ESP -->|"Control Signal (via Driver)"| PUMP
    API --> AUTH --> VAL --> CTRL
    CTRL <-->|"Eloquent ORM"| TBL1
    CTRL <-->|"Eloquent ORM"| TBL2
    DASH -->|"5s JS fetch() Polling\nGET /api/iot/readings\nGET /api/iot/devices"| API
    DASH -->|"CSRF-Protected POST\n/iot-dashboard/devices\n/iot-dashboard/devices/{id}/pump"| CTRL
```

---

## 2. Short Data Flow Explanation

1. **Telemetry Generation (`sketch_dec17a.ino`)**: Every 10 seconds, the ESP32 generates a JSON payload containing `device_id`, `temperature`, and `humidity`.
2. **Wi-Fi HTTP POST**: Using `WiFi.h` and `HTTPClient.h`, the ESP32 transmits an HTTP `POST` request over the local Wi-Fi network to `http://<LAN-IP>:8000/api/iot/readings` with `Content-Type: application/json`, `Accept: application/json`, and `Authorization: Bearer <IOT_DEVICE_TOKEN>`.
3. **Laravel Authentication & Validation**: `SensorReadingController::store()` checks the Bearer token against `IOT_DEVICE_TOKEN` in `.env` using timing-safe `hash_equals()`. Authorized requests are validated (`device_id` max 50 chars, `temperature` between `-40` and `85`, `humidity` between `0` and `100`, optional `recorded_at` date).
4. **MySQL Persistence & Health Tracking**: Valid readings are stored via the `SensorReading` Eloquent model into `iot_laravel.sensor_readings`. At the same time, `IotDevice::firstOrCreate()` registers the device if new and updates `last_seen_at` in `iot_devices` for online/offline health monitoring, returning HTTP `201 Created` along with the device's current `pump_status`.
5. **Live Web Dashboard Polling**: Opening `/iot-dashboard` renders `iot-dashboard.blade.php` with initial readings, registered devices, and Chart.js time-series visualization. A client-side `setInterval(fetchDashboardData, 5000)` script polls `GET /api/iot/readings` (filtered by selected `device_id` when active) and `GET /api/iot/devices` every 5 seconds to update the KPI cards, temperature alert banner, chart, device health badges, pump states, and history table without reloading the page.

> **Timestamp Behavior**: For ESP32 submissions, `recorded_at` is stored as `NULL` (shown as `"Not provided"` in the `Recorded At` column) because `sketch_dec17a.ino` omits a device-side timestamp. Laravel records `created_at` in the `Received At` column using its default `UTC` timezone (`config/app.php`), which is why UTC `created_at` values (e.g., `12:06:44Z`) run 8 hours behind Philippine Standard Time (`UTC+8`, e.g., `8:06:52 PM` displayed by the browser).

---

## 3. Database Implementation

Two MySQL tables in `iot_laravel` power the core lab and extension activities:

- **`sensor_readings`** (`2026_12_17_103401_create_sensor_readings_table.php` / `App\Models\SensorReading`):
  - `id` (PK), `device_id` (`VARCHAR(50)`), `temperature` (`DECIMAL(6,2)`), `humidity` (`DECIMAL(6,2)`), `recorded_at` (`TIMESTAMP NULL`), `created_at`, `updated_at`, plus a composite index on `(device_id, created_at)`.
- **`iot_devices`** (`2026_12_17_220500_create_iot_devices_table.php` / `App\Models\IotDevice`):
  - `id` (PK), `device_id` (`VARCHAR(50)` unique), `name` (`VARCHAR(100)`), `location` (`VARCHAR(100) NULL`), `pump_status` (`VARCHAR(10)` default `'OFF'`), `pump_updated_at` (`TIMESTAMP NULL`), `last_seen_at` (`TIMESTAMP NULL`), `created_at`, `updated_at`.

---

## 4. REST API Documentation

Base URL (local development): `http://127.0.0.1:8000` (or `http://<LAN-IP>:8000` for ESP32 devices)

| Method & Endpoint | Required Headers | Sample Request Payload / Query | Status Codes & Behavior |
| :--- | :--- | :--- | :--- |
| **`POST /api/iot/readings`** | `Content-Type: application/json`<br>`Accept: application/json`<br>`Authorization: Bearer <TOKEN>` | `{"device_id": "ESP32-GREENHOUSE-01", "temperature": 29.5, "humidity": 68.2, "recorded_at": "2026-12-17T18:55:00+08:00"}` | **`201 Created`**: Reading saved & `last_seen_at` updated.<br>**`401 Unauthorized`**: Missing/wrong Bearer token.<br>**`422 Unprocessable Entity`**: Invalid or out-of-range values. |
| **`GET /api/iot/readings`** | `Accept: application/json` | Optional query: `?device_id=ESP32-GREENHOUSE-01&limit=20` | **`200 OK`**: JSON array of the latest 20 readings (filtered by `device_id` if provided). |
| **`GET /api/iot/readings/latest`** | `Accept: application/json` | Optional query: `?device_id=ESP32-GREENHOUSE-01` | **`200 OK`**: Single most recent reading JSON object.<br>**`404 Not Found`**: No readings found. |
| **`GET /api/iot/devices`** *(Ext. C & F)* | `Accept: application/json` | *None* | **`200 OK`**: JSON array of registered devices with `is_online`, `seconds_since_last_seen`, `last_seen_at`, and `pump_status`. |
| **`POST /api/iot/devices`** *(Ext. C)* | `Content-Type: application/json`<br>`Accept: application/json`<br>`Authorization: Bearer <TOKEN>` | `{"device_id": "ESP32-GREENHOUSE-02", "name": "Greenhouse Zone B", "location": "North Wing"}` | **`201 Created`**: New ESP32 device registered.<br>**`401 Unauthorized`** / **`422 Unprocessable Entity`**. |
| **`GET /api/iot/devices/{deviceId}/command`** *(Ext. E)* | `Accept: application/json`<br>`Authorization: Bearer <TOKEN>` | *None* | **`200 OK`**: Returns `{"device_id", "pump_status", "pump_updated_at"}` for ESP32 actuator polling.<br>**`401`** / **`404`**. |
| **`POST /api/iot/devices/{deviceId}/command`** *(Ext. E)* | `Content-Type: application/json`<br>`Accept: application/json`<br>`Authorization: Bearer <TOKEN>` | `{"pump_status": "ON"}` (allowed: `ON`, `OFF`) | **`200 OK`**: Updates water-pump status.<br>**`401`** / **`404`** / **`422`**. |

### Sample JSON Responses

**`201 Created` (`POST /api/iot/readings`)**
```json
{
  "message": "Sensor reading saved successfully.",
  "data": {
    "id": 1,
    "device_id": "ESP32-GREENHOUSE-01",
    "temperature": 29.5,
    "humidity": 68.2,
    "recorded_at": "2026-12-17T18:55:00.000000Z",
    "created_at": "2026-12-17T11:01:04.000000Z",
    "updated_at": "2026-12-17T11:01:04.000000Z"
  },
  "pump_status": "OFF"
}
```

**`422 Unprocessable Entity` (`POST /api/iot/readings`)**
```json
{
  "message": "Validation failed.",
  "errors": {
    "temperature": ["The temperature field must be between -40 and 85."],
    "humidity": ["The humidity field must be between 0 and 100."]
  }
}
```

**`401 Unauthorized`**
```json
{
  "message": "Unauthorized device."
}
```

---

## 5. ESP32 Sketch Explanation (`sketch_dec17a.ino`)

- **`setup()`**: Initializes serial output at `115200` baud, seeds simulated sensor generation, and connects the ESP32 to the configured Wi-Fi network.
- **Wi-Fi Connection Logic**: Connects in station mode (`WiFi.mode(WIFI_STA)`), prints the assigned ESP32 IP address, and checks `WiFi.status() == WL_CONNECTED` before every transmission so dropped connections do not hang the loop.
- **`loop()` & HTTP Transmission**: Uses a timed interval to build a JSON string (`device_id`, `temperature`, `humidity`), attaches `Content-Type`, `Accept`, and `Authorization: Bearer` headers via `HTTPClient`, sends the `POST` request to `http://<LAN-IP>:8000/api/iot/readings`, and logs the HTTP status code (`201`) and server response body to the Serial Monitor.

**Lab Adaptations & Production Security Notes:**
- **Simulated Sensor Values**: Simulated readings (**26.0–34.0 °C** temperature and **55.0–80.0 %** humidity) replaced a physical DHT22 sensor wired to GPIO 4 while exercising the exact same Wi-Fi, JSON, Bearer authentication, Laravel validation, and MySQL persistence pipeline.
- **10-Second Interval**: Readings are transmitted every **10 seconds** instead of the sample **30 seconds** for faster real-time observation during lab verification.
- **Local HTTP vs. Production HTTPS**: Plain `HTTP` is used strictly for trusted local LAN classroom testing; production deployments must enforce `HTTPS` with TLS certificate verification so the Bearer token and telemetry are encrypted in transit.

---

## 6. Extension Activities Implemented (Section XIV: Activities A–F)

| Activity | Feature | Implementation Details |
| :--- | :--- | :--- |
| **Activity A** | Automatic refresh | JavaScript `fetch()` polling every 5 seconds updates all KPI cards, chart, alerts, health badges, pump controls, and history table without reloading the page. |
| **Activity B** | Temperature alerts | Configurable threshold input (default `32.0 °C`, persisted in `localStorage` / `.env` `IOT_TEMP_ALERT_THRESHOLD`) triggers a warning banner, red KPI/row highlights, and a dashed threshold line on the chart. |
| **Activity C** | Multiple devices | `iot_devices` table + dashboard registration form + `POST /api/iot/devices` + device filter dropdown filtering `/api/iot/readings?device_id=...` and `/api/iot/readings/latest?device_id=...`. |
| **Activity D** | Data visualization | Dual-axis **Chart.js** line chart plotting Temperature (`°C`), Humidity (`%`), and the alert threshold line chronologically across the latest 20 readings. |
| **Activity E** | IoT actuator control | Water-pump `ON`/`OFF` state per device, CSRF-protected dashboard toggle (`POST /iot-dashboard/devices/{deviceId}/pump`), and Bearer-protected command endpoints (`GET`/`POST /api/iot/devices/{deviceId}/command`). *Hardware safety: always use a relay module or MOSFET driver with an external power supply — never drive a pump directly from an ESP32 GPIO pin.* |
| **Activity F** | Device health monitoring | Tracks `last_seen_at` per device and displays **Online** (last reading ≤ 60s ago), **Offline**, or **Never Seen** badges with live relative timestamps (`Xs ago`). |

---

## 7. Testing & Debugging Summary

### Verification Test Cases

| # | Test Case | Tool / Source | Expected Result | Observed Result | Status |
| :---: | :--- | :--- | :--- | :--- | :--- |
| 1 | Valid `POST /api/iot/readings` | Postman | `201 Created`, reading saved | `201 Created`, record stored in MySQL | **Pass** |
| 2 | Invalid values (`temp: 150, hum: 120`) | Postman | `422 Unprocessable Entity` | `422` with validation errors; nothing saved | **Pass** |
| 3 | Missing / wrong Bearer token | Postman | `401 Unauthorized` | `401` (`"Unauthorized device."`) | **Pass** |
| 4 | `GET /api/iot/readings` & `/latest` | Postman | `200 OK` JSON response | `200 OK` returning stored readings | **Pass** |
| 5 | Live ESP32 telemetry (`sketch_dec17a.ino`) | Serial Monitor & Browser | `HTTP 201` every 10s; live dashboard updates | `HTTP 201` logged; `ESP32-GREENHOUSE-01` Online on `/iot-dashboard` | **Pass** |
| 6 | Multi-device registration & filtering | API / Dashboard | `201` on `POST /api/iot/devices`; filtered `GET` | `ESP32-GREENHOUSE-02` registered & filtered cleanly | **Pass** |
| 7 | Secure water-pump command endpoint | API / Dashboard | `401` unauth, `422` invalid, `200` on `ON`/`OFF` | All status codes verified; `GET .../command` returned `"ON"` | **Pass** |

### Debugging Issues Resolved

1. **Duplicate `role` column migration error**: Running `php artisan migrate` initially failed because `users.role` already existed from an earlier lab. **Resolution**: Added `Schema::hasColumn()` guards in `database/migrations/2026_11_02_144817_add_lab4_columns.php` so migrations execute idempotently.
2. **Port mismatch (`8001` vs. `8000`)**: API calls failed to connect when the client and Laravel server targeted different ports. **Resolution**: Standardized `php artisan serve --host=0.0.0.0 --port=8000`, Postman, and `sketch_dec17a.ino` on port `8000`.
3. **Incorrect `artisan` directory path**: Executing `php artisan` from `c:\xampp\htdocs\myproject` failed because `artisan` resides inside the Laravel app subdirectory. **Resolution**: Changed directory into `c:\xampp\htdocs\myproject\app-crud` before running Artisan commands.
4. **Legacy MQTT sketch still flashed on the ESP32**: Initial Serial Monitor output showed old MQTT broker connection attempts instead of HTTP `POST` telemetry. **Resolution**: Compiled and uploaded `sketch_dec17a.ino` to the ESP32, confirming Wi-Fi connection and `HTTP 201` responses.

---

## 8. Section XIII — Guide Questions (#12–#21)

**12. What is the role of Laravel in an IoT monitoring system?**  
Laravel acts as the centralized web backend and middleware layer between IoT hardware and end users. It exposes REST API endpoints to receive JSON telemetry over HTTP, authenticates devices, validates incoming measurements, persists clean data into MySQL via Eloquent ORM, serves actuator commands, and renders the live web dashboard for operators.

**13. Why should an ESP32 send data through a REST API instead of connecting directly to MySQL?**  
Connecting an ESP32 directly to MySQL would require storing database credentials on a physically accessible microcontroller, exposing the database port (3306) over the network, and bypassing centralized validation and business logic. A REST API enforces authentication, input validation, schema abstraction, rate/error handling, and safe encryption (HTTPS) without exposing the database directly.

**14. What is the purpose of the `SensorReading` Eloquent model?**  
`SensorReading` maps the `sensor_readings` MySQL table to a PHP class in Laravel's ORM. Its `$fillable` property safely defines which attributes (`device_id`, `temperature`, `humidity`, `recorded_at`) allow mass assignment, while `casts()` automatically converts `temperature` and `humidity` to `float` and `recorded_at` to a Carbon `datetime` instance for consistent formatting and JSON serialization.

**15. Why is input validation necessary when accepting sensor readings?**  
Hardware sensors can malfunction (e.g., returning `NaN` or physically impossible spikes like `150 °C` or `120 %` humidity), and untrusted clients could send malformed payloads. Validation enforces data types, required fields, string lengths, and physical sensor bounds (`-40` to `85 °C`, `0` to `100 %`) before writing to MySQL, preserving database integrity and accurate dashboard charts/alerts.

**16. What is the difference between HTTP status codes `201`, `401`, and `422`?**
- **`201 Created`**: The request succeeded, passed authentication and validation, and a new resource (sensor reading or device) was created in the database.
- **`401 Unauthorized`**: Authentication failed because the `Authorization: Bearer` token was missing or did not match the server's `IOT_DEVICE_TOKEN`.
- **`422 Unprocessable Entity`**: The request was authenticated and syntactically valid JSON, but failed semantic validation rules (such as missing required fields or out-of-range sensor values).

**17. How does the bearer token help protect the API?**  
The bearer token acts as a shared secret (`IOT_DEVICE_TOKEN`) that must be sent in the `Authorization: Bearer <token>` header for write/command endpoints. Laravel compares it with timing-safe `hash_equals()`, rejecting unauthorized callers with HTTP `401` before any validation or database writes occur—preventing arbitrary devices or users on the network from injecting fake readings or toggling actuators.

**18. Why must the ESP32 use the computer's LAN IP address instead of `localhost`?**  
`localhost` (`127.0.0.1`) always refers to the loopback interface of the device executing the request. On the ESP32, `127.0.0.1` points to the ESP32 itself rather than the host computer running Laravel, causing connection failure. Using the host machine's LAN IPv4 address (with Laravel bound to `0.0.0.0:8000`) routes the HTTP request across Wi-Fi to the computer.

**19. What happens if Wi-Fi is interrupted while the ESP32 is transmitting?**  
The HTTP `POST` fails and `HTTPClient::POST()` returns a negative error code (such as connection refused or timeout), or the `WiFi.status() != WL_CONNECTED` guard skips the send and logs `"Wi-Fi disconnected."` to the Serial Monitor. That individual reading is lost unless buffered locally, and the device's `last_seen_at` stops updating (causing the dashboard health monitor to mark it **Offline** after 60 seconds) until Wi-Fi reconnects and normal transmissions resume.

**20. How would you modify the dashboard to refresh readings automatically every five seconds?**  
Add a client-side JavaScript async function that calls `fetch('/api/iot/readings')` (and `fetch('/api/iot/devices')`), parses the JSON response, updates the DOM elements (KPI cards, alert state, chart data, and table rows), and schedules it with `setInterval(fetchDashboardData, 5000)`. This updates the dashboard in real time without full page reloads.

**21. How could you extend the system to control a water pump or trigger a temperature alert?**
- **Temperature alert**: Define a configurable threshold (e.g., `32.0 °C` via UI/env), compare incoming or latest temperature readings against it, and trigger visual dashboard warnings (alert banner and highlighted rows) or backend notifications (email/SMS/webhook).
- **Water-pump actuator control**: Store a per-device `pump_status` (`ON`/`OFF`) in `iot_devices`, provide a CSRF-protected dashboard toggle and Bearer-authenticated command endpoints (`GET`/`POST /api/iot/devices/{deviceId}/command`), have the ESP32 poll its command state (or read `pump_status` from the `POST /api/iot/readings` response), and switch the physical pump safely through a relay module or MOSFET driver powered by an external supply—never directly from an ESP32 GPIO pin.

---

## 9. Section XVI — References

- Laravel 12 Documentation: https://laravel.com/docs/12.x
- Arduino-ESP32 Documentation: https://documentation.espressif.com/arduino-esp32/en/latest/
- Adafruit DHT Sensor Library: https://github.com/adafruit/DHT-sensor-library
- Chart.js Documentation: https://www.chartjs.org/docs/latest/
