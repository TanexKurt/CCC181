<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Laboratory No. 5 — Smart Greenhouse Monitoring System (ESP32 + Laravel 12)

**Team Members:** Kurt Nathan Gabinete, Carl Hovan Chan, Sean Marie Rabago  
**Instructor:** Ma'am Phoebe  
**Technical Report:** [LAB5_TECHNICAL_REPORT.md](LAB5_TECHNICAL_REPORT.md)

---

## Hardware Demonstration — Physical ESP32 Live Integration

### Physical ESP32 Board with Live Smart Greenhouse Dashboard
![Physical ESP32 with Live Smart Greenhouse Dashboard](docs/screenshots/00a-esp32-hardware-live-dashboard.jpg)

### Physical ESP32 Board with Live Laravel `/api/iot/readings` Logs
![Physical ESP32 with Live Laravel API Logs](docs/screenshots/00b-esp32-hardware-laravel-logs.jpg)

---

## Lab 5 Screenshots

### 1. System Architecture Diagram
![System Architecture Diagram](docs/screenshots/01-system-architecture.png)

### 2. Environment Configuration (`.env` — Database & API Logs)
![Environment Configuration - Database](docs/screenshots/02-env-config-db.png)

### 3. Environment Configuration (`.env` — IoT Device Token)
![Environment Configuration - IoT Device Token](docs/screenshots/03-env-config-token.png)

### 4. Laravel Database Migrations (`php artisan migrate:status`)
![Laravel Migration Status](docs/screenshots/04-migrate-status.png)

### 5. `SensorDashboardController` & Laravel Server (`0.0.0.0:8000`)
![SensorDashboardController and Artisan Serve](docs/screenshots/05-dashboard-controller-serve.png)

### 6. phpMyAdmin — `iot_laravel.sensor_readings` Table
![phpMyAdmin Sensor Readings](docs/screenshots/06-phpmyadmin-sensor-readings.png)

### 7. ESP32 Sketch (`sketch_dec17a.ino`) & Arduino Serial Monitor (`HTTP 201`)
![ESP32 Sketch and Serial Monitor](docs/screenshots/07-esp32-arduino-serial-monitor.png)

### 8. REST API Response — `GET /api/iot/readings` (Raw JSON)
![GET /api/iot/readings Raw JSON](docs/screenshots/08-api-readings-raw-json.png)

### 9. REST API Response — `GET /api/iot/readings` (Pretty-Printed JSON)
![GET /api/iot/readings Pretty JSON](docs/screenshots/09-api-readings-pretty-json.png)

### 10. Smart Greenhouse Monitoring Dashboard (Initial Version)
![Initial Dashboard](docs/screenshots/10-dashboard-initial.png)

### 11. Smart Greenhouse Dashboard — Chart.js, Device Filter, Alert Threshold & Device Health
![Dashboard with Chart.js and Device Health](docs/screenshots/11-dashboard-chart-and-health.png)

### 12. Smart Greenhouse Dashboard — Recent Sensor Readings & High Temp Alerts
![Dashboard Recent Sensor Readings Table](docs/screenshots/12-dashboard-readings-alerts.png)
