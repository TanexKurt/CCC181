<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IotDevice extends Model
{
    public const ONLINE_THRESHOLD_SECONDS = 60;

    protected $fillable = [
        'device_id',
        'name',
        'location',
        'pump_status',
        'pump_updated_at',
        'last_seen_at',
    ];

    protected function casts(): array
    {
        return [
            'pump_updated_at' => 'datetime',
            'last_seen_at' => 'datetime',
        ];
    }

    public function readings()
    {
        return $this->hasMany(SensorReading::class, 'device_id', 'device_id');
    }

    public function isOnline(): bool
    {
        if (!$this->last_seen_at) {
            return false;
        }

        return $this->last_seen_at->diffInSeconds(now(), false) <= self::ONLINE_THRESHOLD_SECONDS;
    }

    public function secondsSinceLastSeen(): ?int
    {
        if (!$this->last_seen_at) {
            return null;
        }

        return max(0, (int) $this->last_seen_at->diffInSeconds(now(), false));
    }

    public function toHealthArray(): array
    {
        return [
            'id' => $this->id,
            'device_id' => $this->device_id,
            'name' => $this->name,
            'location' => $this->location,
            'pump_status' => $this->pump_status,
            'pump_updated_at' => $this->pump_updated_at?->toISOString(),
            'last_seen_at' => $this->last_seen_at?->toISOString(),
            'seconds_since_last_seen' => $this->secondsSinceLastSeen(),
            'is_online' => $this->isOnline(),
            'online_threshold_seconds' => self::ONLINE_THRESHOLD_SECONDS,
        ];
    }
}
