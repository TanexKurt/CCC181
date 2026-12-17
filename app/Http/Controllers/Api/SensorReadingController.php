<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IotDevice;
use App\Models\SensorReading;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SensorReadingController extends Controller
{
    public function store(Request $request)
    {
        $expectedToken = (string) env('IOT_DEVICE_TOKEN', '');
        $providedToken = (string) $request->bearerToken();

        if ($expectedToken === '' || !hash_equals($expectedToken, $providedToken)) {
            return response()->json([
                'message' => 'Unauthorized device.',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'device_id' => 'required|string|max:50',
            'temperature' => 'required|numeric|between:-40,85',
            'humidity' => 'required|numeric|between:0,100',
            'recorded_at' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();
        $reading = SensorReading::create($validated);

        // Activity C & F: auto-register device if new and update last_seen_at for health monitoring
        $device = IotDevice::firstOrCreate(
            ['device_id' => $validated['device_id']],
            [
                'name' => $validated['device_id'],
                'location' => 'Unassigned',
                'pump_status' => 'OFF',
            ]
        );
        $device->forceFill(['last_seen_at' => now()])->save();

        return response()->json([
            'message' => 'Sensor reading saved successfully.',
            'data' => $reading,
            'pump_status' => $device->pump_status,
        ], 201);
    }

    public function index(Request $request)
    {
        $limit = min(max((int) $request->query('limit', 20), 1), 100);
        $query = SensorReading::latest('id');

        if ($request->filled('device_id')) {
            $query->where('device_id', $request->query('device_id'));
        }

        return response()->json($query->limit($limit)->get());
    }

    public function latest(Request $request)
    {
        $query = SensorReading::latest('id');

        if ($request->filled('device_id')) {
            $query->where('device_id', $request->query('device_id'));
        }

        $reading = $query->first();

        if (!$reading) {
            return response()->json([
                'message' => 'No sensor readings found.',
            ], 404);
        }

        return response()->json($reading);
    }
}
