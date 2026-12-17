<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Smart Greenhouse Monitoring Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, sans-serif; background: #0f172a; color: #e2e8f0; margin: 0; padding: 24px; }
        .container { max-width: 1120px; margin: 0 auto; }
        .header { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 16px; margin-bottom: 20px; }
        h1 { margin: 0 0 6px; font-size: 1.75rem; color: #f8fafc; }
        h2 { margin: 0 0 14px; font-size: 1.15rem; color: #f8fafc; }
        .subtitle { color: #94a3b8; font-size: 0.95rem; }
        .status { font-size: 0.85rem; color: #34d399; margin-top: 6px; }
        .controls { display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end; }
        .control-group { display: flex; flex-direction: column; gap: 4px; }
        .control-group label { font-size: 0.75rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; }
        select, input[type="number"], input[type="text"] {
            background: #1e293b; color: #f8fafc; border: 1px solid #334155;
            border-radius: 8px; padding: 8px 12px; font-size: 0.9rem; outline: none;
        }
        select:focus, input:focus { border-color: #38bdf8; }
        .btn {
            background: #0284c7; color: #fff; border: none; border-radius: 8px;
            padding: 8px 14px; font-size: 0.85rem; font-weight: 600; cursor: pointer;
            transition: background 0.15s ease;
        }
        .btn:hover { background: #0369a1; }
        .btn-sm { padding: 6px 10px; font-size: 0.8rem; }
        .btn-pump-on { background: #16a34a; }
        .btn-pump-on:hover { background: #15803d; }
        .btn-pump-off { background: #dc2626; }
        .btn-pump-off:hover { background: #b91c1c; }
        .btn-outline { background: transparent; border: 1px solid #475569; color: #cbd5e1; }
        .btn-outline:hover { background: #334155; }

        /* Activity B: Temperature Alert Banner */
        .alert-banner {
            display: none; align-items: center; justify-content: space-between; gap: 12px;
            background: rgba(220, 38, 38, 0.18); border: 1px solid #ef4444; color: #fecaca;
            border-radius: 10px; padding: 14px 18px; margin-bottom: 20px; font-weight: 500;
        }
        .alert-banner.visible { display: flex; }

        /* KPI Cards */
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .card { background: #1e293b; border: 1px solid #334155; border-radius: 10px; padding: 18px; transition: border-color 0.2s; }
        .card.alert { border-color: #ef4444; background: rgba(127, 29, 29, 0.25); }
        .card-label { font-size: 0.8rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; }
        .card-value { font-size: 2rem; font-weight: 700; margin-top: 6px; color: #38bdf8; }
        .card.alert .card-value { color: #f87171; }
        .card-value.humidity { color: #34d399; }
        .card-value.device { font-size: 1.2rem; color: #f8fafc; word-break: break-word; }
        .card-meta { font-size: 0.8rem; color: #94a3b8; margin-top: 6px; }

        /* Panels */
        .panel { background: #1e293b; border: 1px solid #334155; border-radius: 10px; padding: 20px; margin-bottom: 24px; }
        .panel-header { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; }
        .chart-wrapper { position: relative; height: 290px; width: 100%; }

        /* Badges */
        .badge { display: inline-flex; align-items: center; gap: 6px; padding: 3px 10px; border-radius: 999px; font-size: 0.75rem; font-weight: 600; }
        .badge-online { background: rgba(34, 197, 94, 0.16); color: #4ade80; border: 1px solid rgba(74, 222, 128, 0.35); }
        .badge-offline { background: rgba(239, 68, 68, 0.16); color: #f87171; border: 1px solid rgba(248, 113, 113, 0.35); }
        .badge-unknown { background: rgba(148, 163, 184, 0.15); color: #cbd5e1; border: 1px solid rgba(148, 163, 184, 0.3); }
        .badge-pump-on { background: rgba(56, 189, 248, 0.18); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.4); }
        .badge-pump-off { background: rgba(148, 163, 184, 0.12); color: #94a3b8; border: 1px solid rgba(148, 163, 184, 0.25); }
        .badge-alert { background: rgba(239, 68, 68, 0.2); color: #fca5a5; }
        .badge-normal { background: rgba(52, 211, 153, 0.15); color: #6ee7b7; }
        .dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
        .dot-green { background: #4ade80; }
        .dot-red { background: #f87171; }
        .dot-gray { background: #94a3b8; }

        /* Tables */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 11px 14px; text-align: left; border-bottom: 1px solid #334155; font-size: 0.9rem; }
        th { background: #0b1220; color: #94a3b8; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.04em; }
        tr:last-child td { border-bottom: none; }
        tr.row-alert { background: rgba(239, 68, 68, 0.1); }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; }

        /* Register Device Form */
        .register-form { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px; align-items: end; margin-top: 16px; padding-top: 16px; border-top: 1px solid #334155; }
        .form-msg { font-size: 0.85rem; margin-top: 8px; }
        .form-msg.ok { color: #34d399; }
        .form-msg.err { color: #f87171; }
        .safety-note {
            margin-top: 14px; padding: 10px 14px; border-radius: 8px; font-size: 0.82rem;
            background: rgba(245, 158, 11, 0.12); border: 1px solid rgba(245, 158, 11, 0.35); color: #fde68a;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>Smart Greenhouse Monitoring System</h1>
                <div class="subtitle">Live ESP32 Temperature, Humidity, Health &amp; Actuator Telemetry</div>
                <div class="status" id="refresh-status">Auto-refreshing every 5 seconds...</div>
            </div>

            <div class="controls">
                <!-- Activity C: Multiple Devices Filter -->
                <div class="control-group">
                    <label for="device-filter">Filter Device</label>
                    <select id="device-filter">
                        <option value="">All Devices</option>
                        @foreach ($devices as $device)
                            <option value="{{ $device->device_id }}" @selected($selectedDevice === $device->device_id)>
                                {{ $device->name }} ({{ $device->device_id }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Activity B: Configurable Temperature Alert Threshold -->
                <div class="control-group">
                    <label for="temp-threshold">Temp Alert Threshold (°C)</label>
                    <input type="number" id="temp-threshold" step="0.5" min="-40" max="85" value="{{ number_format($defaultTempThreshold, 1, '.', '') }}" style="width: 150px;">
                </div>
            </div>
        </div>

        <!-- Activity B: Temperature Alert Banner -->
        <div class="alert-banner" id="temp-alert-banner" role="alert">
            <span id="temp-alert-text"></span>
            <span class="badge badge-alert">HIGH TEMP ALERT</span>
        </div>

        <!-- KPI Summary Cards -->
        <div class="cards">
            <div class="card" id="temp-card">
                <div class="card-label">Latest Temperature</div>
                <div class="card-value" id="latest-temp">
                    {{ $latest ? number_format($latest->temperature, 2) . ' °C' : '--' }}
                </div>
                <div class="card-meta" id="temp-threshold-note">Threshold: {{ number_format($defaultTempThreshold, 1) }} °C</div>
            </div>

            <div class="card">
                <div class="card-label">Latest Humidity</div>
                <div class="card-value humidity" id="latest-hum">
                    {{ $latest ? number_format($latest->humidity, 2) . ' %' : '--' }}
                </div>
                <div class="card-meta">Valid range: 0 – 100 %</div>
            </div>

            <div class="card">
                <div class="card-label">Latest Device</div>
                <div class="card-value device" id="latest-device">
                    {{ $latest ? $latest->device_id : 'No data' }}
                </div>
                <div class="card-meta" id="latest-timestamp">
                    Last Received: {{ $latest ? $latest->created_at->format('M d, Y h:i:s A') : 'No readings yet' }}
                </div>
            </div>

            <div class="card">
                <div class="card-label">Device Health (Online)</div>
                <div class="card-value" id="online-summary" style="color: #4ade80;">
                    {{ $devices->filter(fn($d) => $d->isOnline())->count() }} / {{ $devices->count() }}
                </div>
                <div class="card-meta">Online window: ≤ {{ $onlineThresholdSeconds }}s since last reading</div>
            </div>
        </div>

        <!-- Activity D: Data Visualization (Chart.js) -->
        <div class="panel">
            <div class="panel-header">
                <h2>Temperature &amp; Humidity Over Time</h2>
                <span class="subtitle" id="chart-scope-label">Showing latest 20 readings (All Devices)</span>
            </div>
            <div class="chart-wrapper">
                <canvas id="telemetryChart"></canvas>
            </div>
        </div>

        <!-- Activities C, E, F: Registered Devices, Health Monitoring & Water-Pump Actuator Control -->
        <div class="panel">
            <div class="panel-header">
                <h2>Devices, Health Monitoring &amp; Water-Pump Control</h2>
                <span class="subtitle">Online if last reading ≤ {{ $onlineThresholdSeconds }}s ago</span>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Device ID</th>
                            <th>Name / Location</th>
                            <th>Health Status</th>
                            <th>Last Reading</th>
                            <th>Water Pump</th>
                            <th>Controls</th>
                        </tr>
                    </thead>
                    <tbody id="devices-body">
                        @forelse ($devices as $device)
                            <tr>
                                <td><strong>{{ $device->device_id }}</strong></td>
                                <td>{{ $device->name }}<br><span style="color:#94a3b8;font-size:0.8rem;">{{ $device->location ?? 'Unassigned' }}</span></td>
                                <td>
                                    @if ($device->isOnline())
                                        <span class="badge badge-online"><span class="dot dot-green"></span>Online</span>
                                    @elseif ($device->last_seen_at)
                                        <span class="badge badge-offline"><span class="dot dot-red"></span>Offline</span>
                                    @else
                                        <span class="badge badge-unknown"><span class="dot dot-gray"></span>Never Seen</span>
                                    @endif
                                </td>
                                <td>{{ $device->last_seen_at ? $device->secondsSinceLastSeen() . 's ago' : 'Never' }}</td>
                                <td>
                                    <span class="badge {{ $device->pump_status === 'ON' ? 'badge-pump-on' : 'badge-pump-off' }}">
                                        PUMP {{ $device->pump_status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <button type="button"
                                            class="btn btn-sm {{ $device->pump_status === 'ON' ? 'btn-pump-off' : 'btn-pump-on' }}"
                                            onclick="togglePump('{{ $device->device_id }}', '{{ $device->pump_status === 'ON' ? 'OFF' : 'ON' }}')">
                                            Turn {{ $device->pump_status === 'ON' ? 'OFF' : 'ON' }}
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline" onclick="selectDeviceFilter('{{ $device->device_id }}')">
                                            Filter
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">No devices registered yet. Register a device below or send a reading via ESP32.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="safety-note">
                <strong>Actuator Hardware Safety Notice:</strong> Use a suitable relay module or MOSFET driver with an external power supply for the water pump; never drive a pump directly from an ESP32 GPIO pin. ESP32 devices poll <code>GET /api/iot/devices/{device_id}/command</code> with a Bearer token to execute commands.
            </div>

            <!-- Activity C: Register Additional ESP32 Devices -->
            <form class="register-form" id="register-device-form">
                <div class="control-group">
                    <label for="new-device-id">New Device ID</label>
                    <input type="text" id="new-device-id" placeholder="e.g. ESP32-GREENHOUSE-02" maxlength="50" required>
                </div>
                <div class="control-group">
                    <label for="new-device-name">Device Name</label>
                    <input type="text" id="new-device-name" placeholder="e.g. Greenhouse Zone B" maxlength="100" required>
                </div>
                <div class="control-group">
                    <label for="new-device-location">Location (Optional)</label>
                    <input type="text" id="new-device-location" placeholder="e.g. North Wing" maxlength="100">
                </div>
                <div>
                    <button type="submit" class="btn" style="width: 100%;">+ Register ESP32 Device</button>
                </div>
            </form>
            <div class="form-msg" id="register-msg"></div>
        </div>

        <!-- Sensor Readings History Table -->
        <div class="panel">
            <div class="panel-header">
                <h2>Recent Sensor Readings</h2>
                <span class="subtitle">Latest 20 records</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Device ID</th>
                            <th>Temperature (°C)</th>
                            <th>Humidity (%)</th>
                            <th>Status</th>
                            <th>Recorded At</th>
                            <th>Received At</th>
                        </tr>
                    </thead>
                    <tbody id="readings-body">
                        @forelse ($readings as $reading)
                            @php $isHigh = $reading->temperature > $defaultTempThreshold; @endphp
                            <tr class="{{ $isHigh ? 'row-alert' : '' }}">
                                <td>{{ $reading->id }}</td>
                                <td>{{ $reading->device_id }}</td>
                                <td>{{ number_format($reading->temperature, 2) }}</td>
                                <td>{{ number_format($reading->humidity, 2) }}</td>
                                <td>
                                    <span class="badge {{ $isHigh ? 'badge-alert' : 'badge-normal' }}">
                                        {{ $isHigh ? 'High Temp' : 'Normal' }}
                                    </span>
                                </td>
                                <td>{{ $reading->recorded_at ? $reading->recorded_at->format('M d, Y h:i:s A') : 'Not provided' }}</td>
                                <td>{{ $reading->created_at->format('M d, Y h:i:s A') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">No sensor readings yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const deviceFilterEl = document.getElementById('device-filter');
        const thresholdEl = document.getElementById('temp-threshold');

        // Persist configurable threshold in localStorage
        const savedThreshold = localStorage.getItem('iot_temp_threshold');
        if (savedThreshold !== null && !Number.isNaN(Number(savedThreshold))) {
            thresholdEl.value = Number(savedThreshold).toFixed(1);
        }

        let lastReadings = @json($readings->values());
        let telemetryChart = null;

        function getThreshold() {
            const val = parseFloat(thresholdEl.value);
            return Number.isNaN(val) ? 32.0 : val;
        }

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function formatRelativeSeconds(seconds) {
            if (seconds === null || seconds === undefined) return 'Never';
            if (seconds < 60) return `${seconds}s ago`;
            const mins = Math.floor(seconds / 60);
            if (mins < 60) return `${mins}m ${seconds % 60}s ago`;
            const hrs = Math.floor(mins / 60);
            return `${hrs}h ${mins % 60}m ago`;
        }

        function formatShortTime(isoString) {
            if (!isoString) return '';
            const d = new Date(isoString);
            if (Number.isNaN(d.getTime())) return String(isoString);
            return d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        }

        function formatDateTime(isoString) {
            if (!isoString) return 'Not provided';
            const d = new Date(isoString);
            if (Number.isNaN(d.getTime())) return String(isoString);
            return d.toLocaleString([], {
                month: 'short',
                day: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
        }

        // Activity D: Initialize & Update Chart.js
        function renderChart(readings) {
            const threshold = getThreshold();
            const chronological = [...readings].reverse();
            const labels = chronological.map(r => formatShortTime(r.recorded_at ?? r.created_at));
            const temps = chronological.map(r => Number(r.temperature));
            const hums = chronological.map(r => Number(r.humidity));
            const thresholdLine = chronological.map(() => threshold);

            const ctx = document.getElementById('telemetryChart').getContext('2d');

            if (!telemetryChart) {
                telemetryChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels,
                        datasets: [
                            {
                                label: 'Temperature (°C)',
                                data: temps,
                                borderColor: '#38bdf8',
                                backgroundColor: 'rgba(56, 189, 248, 0.12)',
                                tension: 0.3,
                                fill: true,
                                yAxisID: 'yTemp'
                            },
                            {
                                label: 'Humidity (%)',
                                data: hums,
                                borderColor: '#34d399',
                                backgroundColor: 'rgba(52, 211, 153, 0.08)',
                                tension: 0.3,
                                fill: false,
                                yAxisID: 'yHum'
                            },
                            {
                                label: 'Temp Alert Threshold (°C)',
                                data: thresholdLine,
                                borderColor: '#ef4444',
                                borderDash: [6, 6],
                                borderWidth: 1.5,
                                pointRadius: 0,
                                fill: false,
                                yAxisID: 'yTemp'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { labels: { color: '#cbd5e1' } }
                        },
                        scales: {
                            x: {
                                ticks: { color: '#94a3b8', maxRotation: 45 },
                                grid: { color: 'rgba(51, 65, 85, 0.5)' }
                            },
                            yTemp: {
                                type: 'linear',
                                position: 'left',
                                title: { display: true, text: 'Temperature (°C)', color: '#38bdf8' },
                                ticks: { color: '#38bdf8' },
                                grid: { color: 'rgba(51, 65, 85, 0.5)' }
                            },
                            yHum: {
                                type: 'linear',
                                position: 'right',
                                min: 0,
                                max: 100,
                                title: { display: true, text: 'Humidity (%)', color: '#34d399' },
                                ticks: { color: '#34d399' },
                                grid: { drawOnChartArea: false }
                            }
                        }
                    }
                });
            } else {
                telemetryChart.data.labels = labels;
                telemetryChart.data.datasets[0].data = temps;
                telemetryChart.data.datasets[1].data = hums;
                telemetryChart.data.datasets[2].data = thresholdLine;
                telemetryChart.update();
            }
        }

        function renderReadingsUI(readings) {
            lastReadings = readings;
            const threshold = getThreshold();
            const selectedDevice = deviceFilterEl.value;

            document.getElementById('temp-threshold-note').textContent = `Threshold: ${threshold.toFixed(1)} °C`;
            document.getElementById('chart-scope-label').textContent =
                `Showing latest ${readings.length} readings (${selectedDevice || 'All Devices'})`;

            const bannerEl = document.getElementById('temp-alert-banner');
            const bannerTextEl = document.getElementById('temp-alert-text');
            const tempCardEl = document.getElementById('temp-card');

            if (readings.length > 0) {
                const latest = readings[0];
                const tempVal = Number(latest.temperature);
                const humVal = Number(latest.humidity);

                document.getElementById('latest-temp').textContent = `${tempVal.toFixed(2)} °C`;
                document.getElementById('latest-hum').textContent = `${humVal.toFixed(2)} %`;
                document.getElementById('latest-device').textContent = latest.device_id;
                document.getElementById('latest-timestamp').textContent = `Last Received: ${formatDateTime(latest.created_at)}`;

                if (tempVal > threshold) {
                    bannerTextEl.textContent =
                        `Warning: ${latest.device_id} reported ${tempVal.toFixed(2)} °C, exceeding the ${threshold.toFixed(1)} °C threshold!`;
                    bannerEl.classList.add('visible');
                    tempCardEl.classList.add('alert');
                } else {
                    bannerEl.classList.remove('visible');
                    tempCardEl.classList.remove('alert');
                }

                document.getElementById('readings-body').innerHTML = readings.map(r => {
                    const t = Number(r.temperature);
                    const h = Number(r.humidity);
                    const isHigh = t > threshold;
                    return `
                        <tr class="${isHigh ? 'row-alert' : ''}">
                            <td>${escapeHtml(r.id)}</td>
                            <td>${escapeHtml(r.device_id)}</td>
                            <td>${t.toFixed(2)}</td>
                            <td>${h.toFixed(2)}</td>
                            <td><span class="badge ${isHigh ? 'badge-alert' : 'badge-normal'}">${isHigh ? 'High Temp' : 'Normal'}</span></td>
                            <td>${escapeHtml(r.recorded_at ? formatDateTime(r.recorded_at) : 'Not provided')}</td>
                            <td>${escapeHtml(formatDateTime(r.created_at))}</td>
                        </tr>
                    `;
                }).join('');
            } else {
                document.getElementById('latest-temp').textContent = '--';
                document.getElementById('latest-hum').textContent = '--';
                document.getElementById('latest-device').textContent = selectedDevice || 'No data';
                document.getElementById('latest-timestamp').textContent = 'Last Received: No readings for current filter';
                bannerEl.classList.remove('visible');
                tempCardEl.classList.remove('alert');
                document.getElementById('readings-body').innerHTML =
                    '<tr><td colspan="7">No sensor readings found for the selected filter.</td></tr>';
            }

            renderChart(readings);
        }

        function renderDevicesUI(devices) {
            const onlineCount = devices.filter(d => d.is_online).length;
            document.getElementById('online-summary').textContent = `${onlineCount} / ${devices.length}`;

            // Keep dropdown options synced with registered devices
            const currentSelection = deviceFilterEl.value;
            const existingValues = new Set(Array.from(deviceFilterEl.options).map(o => o.value));
            devices.forEach(d => {
                if (!existingValues.has(d.device_id)) {
                    const opt = document.createElement('option');
                    opt.value = d.device_id;
                    opt.textContent = `${d.name} (${d.device_id})`;
                    deviceFilterEl.appendChild(opt);
                }
            });
            deviceFilterEl.value = currentSelection;

            const tbody = document.getElementById('devices-body');
            if (devices.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6">No devices registered yet.</td></tr>';
                return;
            }

            tbody.innerHTML = devices.map(d => {
                const statusBadge = d.is_online
                    ? '<span class="badge badge-online"><span class="dot dot-green"></span>Online</span>'
                    : (d.last_seen_at
                        ? '<span class="badge badge-offline"><span class="dot dot-red"></span>Offline</span>'
                        : '<span class="badge badge-unknown"><span class="dot dot-gray"></span>Never Seen</span>');

                const pumpIsOn = d.pump_status === 'ON';
                const nextPumpState = pumpIsOn ? 'OFF' : 'ON';
                const safeId = escapeHtml(d.device_id);

                return `
                    <tr>
                        <td><strong>${safeId}</strong></td>
                        <td>${escapeHtml(d.name)}<br><span style="color:#94a3b8;font-size:0.8rem;">${escapeHtml(d.location || 'Unassigned')}</span></td>
                        <td>${statusBadge}</td>
                        <td>${escapeHtml(formatRelativeSeconds(d.seconds_since_last_seen))}</td>
                        <td><span class="badge ${pumpIsOn ? 'badge-pump-on' : 'badge-pump-off'}">PUMP ${escapeHtml(d.pump_status)}</span></td>
                        <td>
                            <div class="actions">
                                <button type="button" class="btn btn-sm ${pumpIsOn ? 'btn-pump-off' : 'btn-pump-on'}"
                                    onclick="togglePump('${safeId}', '${nextPumpState}')">
                                    Turn ${nextPumpState}
                                </button>
                                <button type="button" class="btn btn-sm btn-outline"
                                    onclick="selectDeviceFilter('${safeId}')">
                                    Filter
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        // Activity A: Automatic refresh via fetch()
        async function fetchDashboardData() {
            try {
                const selectedDevice = deviceFilterEl.value;
                const readingsUrl = selectedDevice
                    ? `/api/iot/readings?device_id=${encodeURIComponent(selectedDevice)}`
                    : '/api/iot/readings';

                const [readingsRes, devicesRes] = await Promise.all([
                    fetch(readingsUrl, { headers: { 'Accept': 'application/json' } }),
                    fetch('/api/iot/devices', { headers: { 'Accept': 'application/json' } })
                ]);

                if (readingsRes.ok) {
                    const readings = await readingsRes.json();
                    renderReadingsUI(readings);
                }

                if (devicesRes.ok) {
                    const devices = await devicesRes.json();
                    renderDevicesUI(devices);
                }

                document.getElementById('refresh-status').textContent =
                    'Last updated: ' + new Date().toLocaleTimeString();
            } catch (e) {
                document.getElementById('refresh-status').textContent =
                    'Connection error while refreshing.';
            }
        }

        // Activity E: Water-Pump Actuator Toggle
        async function togglePump(deviceId, targetStatus) {
            try {
                const res = await fetch(`/iot-dashboard/devices/${encodeURIComponent(deviceId)}/pump`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ pump_status: targetStatus })
                });

                if (res.ok) {
                    await fetchDashboardData();
                }
            } catch (e) {
                console.error('Failed to update pump status:', e);
            }
        }

        function selectDeviceFilter(deviceId) {
            deviceFilterEl.value = deviceId;
            fetchDashboardData();
        }

        // Activity C: Register New ESP32 Device
        document.getElementById('register-device-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const msgEl = document.getElementById('register-msg');
            msgEl.textContent = '';
            msgEl.className = 'form-msg';

            const payload = {
                device_id: document.getElementById('new-device-id').value.trim(),
                name: document.getElementById('new-device-name').value.trim(),
                location: document.getElementById('new-device-location').value.trim() || null
            };

            try {
                const res = await fetch('/iot-dashboard/devices', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(payload)
                });

                const data = await res.json();
                if (res.ok) {
                    msgEl.textContent = `Registered ${payload.device_id} successfully.`;
                    msgEl.classList.add('ok');
                    e.target.reset();
                    await fetchDashboardData();
                } else {
                    const firstErr = data.errors ? Object.values(data.errors).flat()[0] : (data.message || 'Registration failed.');
                    msgEl.textContent = firstErr;
                    msgEl.classList.add('err');
                }
            } catch (err) {
                msgEl.textContent = 'Network error while registering device.';
                msgEl.classList.add('err');
            }
        });

        deviceFilterEl.addEventListener('change', fetchDashboardData);
        thresholdEl.addEventListener('input', () => {
            localStorage.setItem('iot_temp_threshold', thresholdEl.value);
            renderReadingsUI(lastReadings);
        });

        // Initial render + 5-second auto-refresh
        renderReadingsUI(lastReadings);
        fetchDashboardData();
        setInterval(fetchDashboardData, 5000);
    </script>
</body>
</html>
