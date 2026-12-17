<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('iot_devices')) {
            Schema::create('iot_devices', function (Blueprint $table) {
                $table->id();
                $table->string('device_id', 50)->unique();
                $table->string('name', 100);
                $table->string('location', 100)->nullable();
                $table->string('pump_status', 10)->default('OFF');
                $table->timestamp('pump_updated_at')->nullable();
                $table->timestamp('last_seen_at')->nullable();
                $table->timestamps();
            });
        }

        // Backfill any existing devices already present in sensor_readings
        if (Schema::hasTable('sensor_readings')) {
            $existing = DB::table('sensor_readings')
                ->select('device_id', DB::raw('MAX(created_at) as last_seen_at'))
                ->groupBy('device_id')
                ->get();

            foreach ($existing as $row) {
                DB::table('iot_devices')->updateOrInsert(
                    ['device_id' => $row->device_id],
                    [
                        'name' => $row->device_id,
                        'location' => 'Greenhouse Zone 1',
                        'pump_status' => 'OFF',
                        'last_seen_at' => $row->last_seen_at,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('iot_devices');
    }
};
