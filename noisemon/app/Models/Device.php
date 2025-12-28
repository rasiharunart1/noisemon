<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Device extends Model
{
    use HasUuids;

    protected $fillable = [
        'device_id',
        'token',
        'name',
        'mqtt_topic',
        'status',
        'last_seen',
    ];

    protected $casts = [
        'last_seen' => 'datetime',
        'token' => 'encrypted', // Encrypt token in database for security
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($device) {
            if (empty($device->token)) {
                $device->token = \Illuminate\Support\Str::random(32);
            }
        });
    }

    public function fftLogs(): HasMany
    {
        return $this->hasMany(FftLog::class);
    }

    public function scopeOnline($query)
    {
        return $query->where('status', 'online');
    }

    public function scopeOffline($query)
    {
        return $query->where('status', 'offline');
    }
}