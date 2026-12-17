<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IotDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class IotDeviceController extends Controller
{
    private function isAuthorizedDevice(Request $request): bool
    {
        $expectedToken = (string) env('IOT_DEVICE_TOKEN', '');
        $providedToken = (string) $request->bearerToken();

        return $expectedToken !== '' && hash_equals($expectedToken, $providedToken);
    }

    /**
     * Activity C & F: List all registered devices with Online/Offline health & pump status.
     */
    public function index()
    {
        $devices = IotDevice::orderBy('device_id')
            ->get()
            ->map(fn (IotDevice $device) => $device->toHealthArray());

        return response()->json($devices);
    }

    /**
     * Activity C: Register a new ESP32 device via authenticated API.
     */
    public function store(Request $request)
    {
        if (!$this->isAuthorizedDevice($request)) {
            return response()->json(['message' => 'Unauthorized device.'], 401);
        }

        $validator = Validator::make($request->all(), [
            'device_id' => 'required|string|max:50|unique:iot_devices,device_id',
            'name' => 'required|string|max:100',
            'location' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $device = IotDevice::create([
            'device_id' => $validator->validated()['device_id'],
            'name' => $validator->validated()['name'],
            'location' => $validator->validated()['location'] ?? null,
            'pump_status' => 'OFF',
        ]);

        return response()->json([
            'message' => 'Device registered successfully.',
            'data' => $device->toHealthArray(),
        ], 201);
    }

    /**
     * Activity E: Secure command endpoint polled by ESP32 to read water-pump command.
     */
    public function getCommand(Request $request, string $deviceId)
    {
        if (!$this->isAuthorizedDevice($request)) {
            return response()->json(['message' => 'Unauthorized device.'], 401);
        }

        $device = IotDevice::where('device_id', $deviceId)->first();

        if (!$device) {
            return response()->json(['message' => 'Device not found.'], 404);
        }

        return response()->json([
            'device_id' => $device->device_id,
            'pump_status' => $device->pump_status,
            'pump_updated_at' => $device->pump_updated_at?->toISOString(),
        ]);
    }

    /**
     * Activity E: Secure command endpoint to update water-pump status (ON / OFF).
     */
    public function updateCommand(Request $request, string $deviceId)
    {
        if (!$this->isAuthorizedDevice($request)) {
            return response()->json(['message' => 'Unauthorized device.'], 401);
        }

        $device = IotDevice::where('device_id', $deviceId)->first();

        if (!$device) {
            return response()->json(['message' => 'Device not found.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'pump_status' => 'required|string|in:ON,OFF',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $device->update([
            'pump_status' => $validator->validated()['pump_status'],
            'pump_updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Pump command updated successfully.',
            'data' => $device->toHealthArray(),
        ]);
    }
}
