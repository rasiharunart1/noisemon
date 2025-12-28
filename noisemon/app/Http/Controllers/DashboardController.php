<?php

namespace App\Http\Controllers;

use App\Models\Device;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with all devices
     */
    public function index()
    {
        $devices = Device::orderBy('device_id')->get();
        
        return view('dashboard', [
            'devices' => $devices,
            'mqttHost' => config('mqtt.host', env('MQTT_HOST')),
            'mqttTopic' => config('mqtt.topic_pattern', env('MQTT_TOPIC_PATTERN', 'audio/+/data')),
        ]);
    }

    /**
     * API endpoint for getting device status
     */
    public function getDeviceStatus()
    {
        $devices = Device::select('id', 'device_id', 'status', 'last_seen')
            ->get()
            ->map(function ($device) {
                return [
                    'device_id' => $device->device_id,
                    'status' => $device->status,
                    'last_seen' => $device->last_seen?->diffForHumans(),
                ];
            });

        return response()->json($devices);
    }
}
