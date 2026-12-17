<?php

namespace App\Http\Controllers;

use App\Models\IotDevice;
use App\Models\SensorReading;
use Illuminate\Http\Request;

class SensorDashboardController extends Controller
{
    public function index(Request $request)
    {
        $selectedDevice = $request->query('device_id');
        $defaultTempThreshold = (float) env('IOT_TEMP_ALERT_THRESHOLD', 32.0);

        $devices = IotDevice::orderBy('device_id')->get();

        $readingsQuery = SensorReading::latest('id');
        if (!empty($selectedDevice)) {
            $readingsQuery->where('device_id', $selectedDevice);
        }

        $readings = $readingsQuery->limit(20)->get();
        $latest = $readings->first();

        return view('iot-dashboard', [
            'latest' => $latest,
            'readings' => $readings,
            'devices' => $devices,
            'selectedDevice' => $selectedDevice,
            'defaultTempThreshold' => $defaultTempThreshold,
            'onlineThresholdSeconds' => IotDevice::ONLINE_THRESHOLD_SECONDS,
        ]);
    }

    public function registerDevice(Request $request)
    {
        $validated = $request->validate([
            'device_id' => 'required|string|max:50|unique:iot_devices,device_id',
            'name' => 'required|string|max:100',
            'location' => 'nullable|string|max:100',
        ]);

        $device = IotDevice::create([
            'device_id' => trim($validated['device_id']),
            'name' => trim($validated['name']),
            'location' => isset($validated['location']) ? trim($validated['location']) : null,
            'pump_status' => 'OFF',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Device registered successfully.',
                'data' => $device->toHealthArray(),
            ], 201);
        }

        return redirect()->route('iot.dashboard')->with('status', 'Device registered successfully.');
    }

    public function updatePump(Request $request, string $deviceId)
    {
        $validated = $request->validate([
            'pump_status' => 'required|string|in:ON,OFF',
        ]);

        $device = IotDevice::where('device_id', $deviceId)->firstOrFail();
        $device->update([
            'pump_status' => $validated['pump_status'],
            'pump_updated_at' => now(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Water pump status updated.',
                'data' => $device->toHealthArray(),
            ]);
        }

        return redirect()->route('iot.dashboard')->with('status', 'Water pump status updated.');
    }
}
