# Laboratory No. 5 — Technical Report
## Integration of ESP32 / IoT with Laravel 12 Web Application
### Smart Greenhouse Monitoring System

| Field | Details |
| :--- | :--- |
| **Student Name** | Kurt Nathan Gabinete, Carl Hovan Chan, Sean Marie Rabago |
| **Date** | December 17, 2026 |
| **Instructor** | Ma'am Phoebe |
| **Tools / Stack** | Laravel 12, PHP 8.2+, MySQL (XAMPP), ESP32, Arduino IDE 2.x, Postman, Chart.js |

---

## 1. System Architecture Diagram

![System Architecture Diagram](docs/system-architecture.png)

---

## 2. Data Flow Explanation

Here is how data moves through our system from the ESP32 all the way to the browser dashboard:

1. **ESP32 (`sketch_dec17a.ino`)**: Every 10 seconds, our ESP32 generates a temperature and humidity reading and formats it as a JSON payload with `device_id`, `temperature`, and `humidity`.
2. **Wi-Fi HTTP POST**: Over our local 2.4 GHz Wi-Fi network, the ESP32 sends an HTTP `POST` request to `http://<LAN-IP>:8000/api/iot/readings` with `Content-Type: application/json`, `Accept: application/json`, and our `Authorization: Bearer <IOT_DEVICE_TOKEN>` header.
3. **Laravel Auth & Validation**: `SensorReadingController::store()` checks the bearer token against `IOT_DEVICE_TOKEN` in `.env` using `hash_equals()`. If the token matches, Laravel validates the input (`device_id` up to 50 characters, `temperature` from `-40` to `85`, `humidity` from `0` to `100`, and an optional `recorded_at` date). Invalid or unauthorized requests get rejected right away with `422` or `401`.
4. **Saving to MySQL**: Valid readings are inserted into the `sensor_readings` table in our `iot_laravel` database through the `SensorReading` Eloquent model. We also update `last_seen_at` in the `iot_devices` table (and auto-register the device if it is new) so the dashboard knows the device is online. Laravel then replies with HTTP `201 Created` and the device's current `pump_status`.
5. **Live Dashboard (`/iot-dashboard`)**: When we open `/iot-dashboard`, `SensorDashboardController` loads the latest reading, the 20 most recent rows, and the list of registered devices into `iot-dashboard.blade.php`. After the page loads, a JavaScript `fetch()` function runs every 5 seconds to call `GET /api/iot/readings` and `GET /api/iot/devices`, updating the cards, chart, temperature alert banner, device online status, pump state, and history table automatically without reloading the page.

*Note on timestamps:* Because our ESP32 sketch does not send a `recorded_at` value, that column is saved as `NULL` (displayed as `Not provided` in the table), while Laravel records the time received in `created_at`. Since Laravel's default timezone in `config/app.php` is `UTC`, `created_at` runs 8 hours behind Philippine Standard Time (`UTC+8`), which is why a database time like `12:06:44Z` shows up as around `8:06:52 PM` in the browser.

---

## 3. Database Implementation

We used two tables inside our `iot_laravel` MySQL database:

- **`sensor_readings`** (`2026_12_17_103401_create_sensor_readings_table.php` / `App\Models\SensorReading`): stores `id`, `device_id` (`VARCHAR(50)`), `temperature` (`DECIMAL(6,2)`), `humidity` (`DECIMAL(6,2)`), `recorded_at` (`TIMESTAMP NULL`), `created_at`, and `updated_at`, with a composite index on `(device_id, created_at)`.
- **`iot_devices`** (`2026_12_17_220500_create_iot_devices_table.php` / `App\Models\IotDevice`): added for our extension activities to store `id`, unique `device_id`, `name`, `location`, `pump_status` (`ON` or `OFF`, default `OFF`), `pump_updated_at`, and `last_seen_at`.

---

## 4. REST API Documentation

Local base URL: `http://127.0.0.1:8000` (and `http://<LAN-IP>:8000` for the ESP32 on Wi-Fi)

| Method & Endpoint | Required Headers | Sample Payload / Query | Status Codes |
| :--- | :--- | :--- | :--- |
| **`POST /api/iot/readings`** | `Content-Type: application/json`<br>`Accept: application/json`<br>`Authorization: Bearer <TOKEN>` | `{"device_id": "ESP32-GREENHOUSE-01", "temperature": 29.5, "humidity": 68.2, "recorded_at": "2026-12-17T18:55:00+08:00"}` | `201 Created` (saved)<br>`401 Unauthorized` (bad/missing token)<br>`422 Unprocessable Entity` (validation error) |
| **`GET /api/iot/readings`** | `Accept: application/json` | Optional: `?device_id=ESP32-GREENHOUSE-01&limit=20` | `200 OK` (returns latest 20 readings as JSON array) |
| **`GET /api/iot/readings/latest`** | `Accept: application/json` | Optional: `?device_id=ESP32-GREENHOUSE-01` | `200 OK` (latest single reading)<br>`404 Not Found` (table is empty) |
| **`GET /api/iot/devices`** *(Ext. C & F)* | `Accept: application/json` | None | `200 OK` (all registered devices with online status, `last_seen_at`, and `pump_status`) |
| **`POST /api/iot/devices`** *(Ext. C)* | `Content-Type: application/json`<br>`Accept: application/json`<br>`Authorization: Bearer <TOKEN>` | `{"device_id": "ESP32-GREENHOUSE-02", "name": "Greenhouse Zone B", "location": "North Wing"}` | `201 Created`, `401 Unauthorized`, `422 Unprocessable Entity` |
| **`GET /api/iot/devices/{deviceId}/command`** *(Ext. E)* | `Accept: application/json`<br>`Authorization: Bearer <TOKEN>` | None | `200 OK` (returns current `pump_status` for the ESP32), `401`, `404` |
| **`POST /api/iot/devices/{deviceId}/command`** *(Ext. E)* | `Content-Type: application/json`<br>`Accept: application/json`<br>`Authorization: Bearer <TOKEN>` | `{"pump_status": "ON"}` (`ON` or `OFF`) | `200 OK` (updated), `401`, `404`, `422` |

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

Our Arduino sketch handles connecting the ESP32 to Wi-Fi and posting sensor readings to our Laravel API:

- **`setup()`**: Starts the Serial Monitor at `115200` baud so we can inspect logs, sets up the random generator for simulated readings, and connects the ESP32 to our Wi-Fi network.
- **Wi-Fi check / connection**: Uses `WiFi.h` in station mode (`WIFI_STA`), prints the ESP32's local IP address once connected, and checks `WiFi.status() == WL_CONNECTED` before sending so it handles dropped Wi-Fi cleanly.
- **`loop()` & HTTP POST**: Every 10 seconds, the sketch generates temperature and humidity values, builds a JSON payload, attaches the `Content-Type`, `Accept`, and `Authorization: Bearer` headers using `HTTPClient.h`, sends the `POST` request to `http://<LAN-IP>:8000/api/iot/readings`, and prints the HTTP status code (`201`) and response text to the Serial Monitor.

**Notes on our setup:**
- **Simulated readings instead of physical DHT22**: Since we did not have a physical DHT22 sensor wired to GPIO 4, we simulated realistic greenhouse values (`26.0–34.0 °C` for temperature and `55.0–80.0 %` for humidity) directly on the ESP32 while keeping the full Wi-Fi, HTTP POST, Bearer auth, validation, and MySQL flow working for real.
- **10-second interval**: We changed the send interval from the sample `30 seconds` down to `10 seconds` so we could see updates faster while testing and demonstrating the dashboard.
- **Plain HTTP for local testing only**: We used plain `HTTP` only because we were testing on our local LAN with `php artisan serve`. For a real deployment, this should use `HTTPS` so the Bearer token and readings are encrypted.

---

## 6. Extension Activities (Section XIV: Activities A–F)

On top of the core lab requirements, our team also implemented all six extension activities:

- **Activity A — Automatic refresh**: The dashboard runs `fetch()` every 5 seconds to refresh readings, cards, alerts, the chart, and device statuses without needing a manual page reload.
- **Activity B — Temperature alerts**: We added a temperature threshold input on the dashboard (default `32.0 °C`, saved in `localStorage` and configurable via `.env`). Whenever a reading goes over the threshold, a red alert banner shows up, the temperature card and table row get highlighted, and a red dashed line marks the threshold on the chart.
- **Activity C — Multiple devices**: We created the `iot_devices` table, added a device registration form on the dashboard (plus `POST /api/iot/devices`), and added a dropdown filter that queries `/api/iot/readings?device_id=...` so we can view readings per ESP32.
- **Activity D — Data visualization**: We added a Chart.js line graph that plots Temperature (`°C`) and Humidity (`%`) over time on dual Y-axes using the latest 20 readings.
- **Activity E — IoT actuator control**: Each device has a `pump_status` (`ON` / `OFF`) that can be toggled from the dashboard via a CSRF-protected web route or controlled through Bearer-authenticated API command endpoints (`GET`/`POST /api/iot/devices/{deviceId}/command`). As noted on our dashboard, a real water pump must be driven through a relay module or MOSFET driver with an external power supply and never connected straight to an ESP32 GPIO pin.
- **Activity F — Device health monitoring**: Whenever a device sends a reading, we update `last_seen_at`. The dashboard checks how many seconds have passed since the last reading and marks the device **Online** if it reported within the last 60 seconds, or **Offline** / **Never Seen** otherwise.

---

## 7. Testing & Debugging Summary

### Test Cases

| # | Test Case | Tool Used | Expected Result | Actual Result | Status |
| :---: | :--- | :--- | :--- | :--- | :--- |
| 1 | Valid `POST /api/iot/readings` | Postman | `201 Created`, saved in DB | `201 Created`, reading stored in `sensor_readings` | Pass |
| 2 | Out-of-range values (`temp: 150, hum: 120`) | Postman | `422 Unprocessable Entity` | `422` with validation errors; nothing saved | Pass |
| 3 | Missing or wrong Bearer token | Postman | `401 Unauthorized` | `401` (`"Unauthorized device."`) | Pass |
| 4 | `GET /api/iot/readings` and `/latest` | Postman | `200 OK` JSON data | `200 OK` returning stored records | Pass |
| 5 | Live ESP32 POST (`sketch_dec17a.ino`) | Serial Monitor & Browser | `HTTP 201` every 10s, live dashboard updates | Serial Monitor logged `201`; `ESP32-GREENHOUSE-01` showed Online on `/iot-dashboard` | Pass |
| 6 | Register second device & filter by ID | API & Dashboard | `201` on `POST /api/iot/devices`; filtered `GET` | `ESP32-GREENHOUSE-02` registered and filtered properly | Pass |
| 7 | Water-pump command API | API & Dashboard | `401` unauth, `422` invalid status, `200` on `ON`/`OFF` | All status codes matched; `GET .../command` returned `"ON"` | Pass |

### Issues We Ran Into and Fixed

1. **Duplicate `role` column error during migration**: When we ran `php artisan migrate`, MySQL threw an error because the `role` column on `users` already existed from Lab 4. We fixed `database/migrations/2026_11_02_144817_add_lab4_columns.php` by wrapping the column additions and drops inside `Schema::hasColumn()` checks.
2. **Port mismatch (`8001` vs. `8000`)**: At first, requests were not going through because the server and client were pointing at different ports (`8001` vs. `8000`). We fixed this by keeping `php artisan serve --host=0.0.0.0 --port=8000`, Postman, and the ESP32 `SERVER_URL` all on port `8000`.
3. **Wrong folder when running `php artisan`**: Running `php artisan` from `c:\xampp\htdocs\myproject` failed because `artisan` was inside the `app-crud` subfolder. Switching to `c:\xampp\htdocs\myproject\app-crud` fixed it.
4. **Old MQTT sketch was still uploaded on the ESP32**: When we first opened the Serial Monitor, the ESP32 was still trying to connect to an old MQTT broker from a previous activity instead of sending HTTP POST requests. Compiling and uploading `sketch_dec17a.ino` replaced the old sketch and immediately started returning `HTTP 201`.

---

## 8. Section XIII — Guide Questions (#12–#21)

**12. What is the role of Laravel in an IoT monitoring system?**  
Laravel serves as the backend between our ESP32 hardware and the web users. It receives JSON readings through REST API routes, checks the device token, validates the sensor values, saves the data to MySQL using Eloquent, handles pump commands, and displays everything on the Blade web dashboard.

**13. Why should an ESP32 send data through a REST API instead of connecting directly to MySQL?**  
If the ESP32 connected straight to MySQL, we would have to put our database username and password inside the ESP32 code and open port 3306 over the network, which is unsafe. Going through a REST API keeps the database hidden behind Laravel, lets us check bearer tokens and validate inputs first, and makes it easy to use HTTPS in production.

**14. What is the purpose of the `SensorReading` Eloquent model?**  
The `SensorReading` model connects our PHP code to the `sensor_readings` table in MySQL so we can query and insert rows without writing raw SQL. Its `$fillable` array lists which fields (`device_id`, `temperature`, `humidity`, `recorded_at`) are safe for mass assignment, and `casts()` turns `temperature` and `humidity` into floats and `recorded_at` into a datetime object automatically.

**15. Why is input validation necessary when accepting sensor readings?**  
Sensors can glitch and send bad readings like `NaN`, `150 °C`, or `120 %` humidity, and someone could also send incomplete or wrong JSON. Validation makes sure every required field is present and within realistic limits (`-40` to `85 °C` and `0` to `100 %`) before anything gets saved to MySQL, keeping our database and dashboard charts accurate.

**16. What is the difference between HTTP status codes `201`, `401`, and `422`?**
- **`201 Created`**: The request was valid and authenticated, and Laravel successfully created a new record in the database.
- **`401 Unauthorized`**: The `Authorization: Bearer` token was missing or did not match `IOT_DEVICE_TOKEN`, so access was denied.
- **`422 Unprocessable Entity`**: The device was authorized and sent valid JSON, but the data itself failed validation (like missing fields or values out of range).

**17. How does the bearer token help protect the API?**  
The bearer token works like a shared secret key between the ESP32 and Laravel. Before saving any reading or changing a pump command, Laravel checks the `Authorization: Bearer` header against `IOT_DEVICE_TOKEN` in `.env` using `hash_equals()`. Any request without the right token is blocked with HTTP `401`, stopping random people on the network from sending fake sensor data.

**18. Why must the ESP32 use the computer's LAN IP address instead of `localhost`?**  
`localhost` (`127.0.0.1`) always means "this same device." If we put `127.0.0.1` in the ESP32 code, the ESP32 tries to connect to itself instead of our laptop running Laravel. Using our computer's Wi-Fi IPv4 address (with Laravel running on `0.0.0.0:8000`) lets the ESP32 reach the server over the local network.

**19. What happens if Wi-Fi is interrupted while the ESP32 is transmitting?**  
The HTTP `POST` request fails (returning a negative error code from `HTTPClient`) or gets skipped if the Wi-Fi check sees it is disconnected, and that reading is not saved unless the sketch stores it locally for retry. On our dashboard, `last_seen_at` stops updating, so after 60 seconds the device health status switches to **Offline** until Wi-Fi comes back and the ESP32 starts posting again.

**20. How would you modify the dashboard to refresh readings automatically every five seconds?**  
We add a JavaScript function that uses `fetch('/api/iot/readings')` (and `fetch('/api/iot/devices')`), reads the JSON response, and updates the cards, chart, and table rows in the DOM. Running that function inside `setInterval(..., 5000)` refreshes the data every 5 seconds without reloading the whole page.

**21. How could you extend the system to control a water pump or trigger a temperature alert?**  
For temperature alerts, we compare the latest temperature against a configurable threshold (like `32.0 °C`) and show a warning banner and highlighted rows on the dashboard (or send an email/notification from Laravel). For water-pump control, we save each device's `pump_status` (`ON` / `OFF`) in the `iot_devices` table, let the user toggle it from the dashboard, and expose a Bearer-protected command endpoint (`GET /api/iot/devices/{deviceId}/command`) that the ESP32 polls. On the hardware side, the ESP32 must trigger the pump through a relay module or MOSFET driver with an external power supply rather than driving it directly from a GPIO pin.

---

## 9. Section XVI — References

- Laravel 12 Documentation: https://laravel.com/docs/12.x
- Arduino-ESP32 Documentation: https://documentation.espressif.com/arduino-esp32/en/latest/
- Adafruit DHT Sensor Library: https://github.com/adafruit/DHT-sensor-library
- Chart.js Documentation: https://www.chartjs.org/docs/latest/
