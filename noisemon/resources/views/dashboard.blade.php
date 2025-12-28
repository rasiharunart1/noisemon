<x-app-layout>
    <x-slot name="header">
        Dashboard
    </x-slot>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="metric-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total Devices</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $devices->count() }}</p>
                </div>
                <div class="p-3 bg-purple-500/20 rounded-lg">
                    <svg class="w-8 h-8 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7 2a2 2 0 00-2 2v12a2 2 0 002 2h6a2 2 0 002-2V4a2 2 0 00-2-2H7zm3 14a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="metric-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Online</p>
                    <p class="text-3xl font-bold text-emerald-600 dark:text-emerald-400">{{ $devices->where('status', 'online')->count() }}</p>
                </div>
                <div class="p-3 bg-emerald-500/20 rounded-lg">
                    <svg class="w-8 h-8 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="metric-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Offline</p>
                    <p class="text-3xl font-bold text-gray-600 dark:text-gray-400">{{ $devices->where('status', 'offline')->count() }}</p>
                </div>
                <div class="p-3 bg-gray-500/20 rounded-lg">
                    <svg class="w-8 h-8 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="metric-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">MQTT Topic</p>
                    <p class="text-sm font-mono text-gray-900 dark:text-white break-all">{{ $mqttTopic }}</p>
                </div>
                <div class="p-3 bg-indigo-500/20 rounded-lg">
                    <svg class="w-8 h-8 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 5a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2H9l-3 3v-3H4a2 2 0 01-2-2V5z"></path>
                        <path d="M15 7v2a4 4 0 01-4 4H9.828l-1.766 1.767c.28.149.599.233.938.233h2l3 3v-3h2a2 2 0 002-2V9a2 2 0 00-2-2h-1z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Device Cards Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
        @forelse($devices as $device)
            <div class="glass-card p-6 hover:scale-105 transition-transform duration-300" data-device-id="{{ $device->device_id }}">
                <!-- Device Header -->
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">
                            {{ $device->name ?? $device->device_id }}
                        </h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $device->device_id }}</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="{{ $device->status === 'online' ? 'status-online' : 'status-offline' }}"></div>
                        <span class="text-sm font-medium {{ $device->status === 'online' ? 'text-emerald-600 dark:text-emerald-400' : 'text-gray-600 dark:text-gray-400' }}">
                            {{ ucfirst($device->status) }}
                        </span>
                    </div>
                </div>

                <!-- Realtime Data Display -->
                <div class="space-y-3">
                    <!-- Audio Metrics -->
                    <div class="bg-white/5 rounded-lg p-3">
                        <h4 class="text-xs font-semibold text-gray-600 dark:text-gray-400 mb-2">AUDIO</h4>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">RMS</p>
                                <p class="text-lg font-bold text-gray-900 dark:text-white" data-metric="rms">-</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Peak Amp</p>
                                <p class="text-lg font-bold text-gray-900 dark:text-white" data-metric="peak_amplitude">-</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Noise Floor</p>
                                <p class="text-lg font-bold text-gray-900 dark:text-white" data-metric="noise_floor">-</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Gain</p>
                                <p class="text-lg font-bold text-gray-900 dark:text-white" data-metric="gain">-</p>
                            </div>
                        </div>
                    </div>

                    <!-- FFT Metrics -->
                    <div class="bg-white/5 rounded-lg p-3">
                        <h4 class="text-xs font-semibold text-gray-600 dark:text-gray-400 mb-2">FFT</h4>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Peak Freq (Hz)</p>
                                <p class="text-lg font-bold text-purple-600 dark:text-purple-400" data-metric="peak_frequency">-</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Peak Mag</p>
                                <p class="text-lg font-bold text-purple-600 dark:text-purple-400" data-metric="peak_magnitude">-</p>
                            </div>
                            <div class="col-span-2">
                                <p class="text-xs text-gray-500 dark:text-gray-400">Total Energy</p>
                                <p class="text-lg font-bold text-indigo-600 dark:text-indigo-400" data-metric="total_energy">-</p>
                            </div>
                        </div>
                    </div>

                    <!-- Band Energy -->
                    <div class="bg-white/5 rounded-lg p-3">
                        <h4 class="text-xs font-semibold text-gray-600 dark:text-gray-400 mb-2">BAND ENERGY</h4>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-500 dark:text-gray-400">Low</span>
                                <span class="text-sm font-bold text-gray-900 dark:text-white" data-metric="band_low">-</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-500 dark:text-gray-400">Mid</span>
                                <span class="text-sm font-bold text-gray-900 dark:text-white" data-metric="band_mid">-</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-500 dark:text-gray-400">High</span>
                                <span class="text-sm font-bold text-gray-900 dark:text-white" data-metric="band_high">-</span>
                            </div>
                        </div>
                    </div>

                    <!-- Advanced Metrics -->
                    <div class="grid grid-cols-2 gap-2">
                        <div class="bg-white/5 rounded-lg p-2">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Spectral Centroid</p>
                            <p class="text-sm font-bold text-gray-900 dark:text-white" data-metric="spectral_centroid">-</p>
                        </div>
                        <div class="bg-white/5 rounded-lg p-2">
                            <p class="text-xs text-gray-500 dark:text-gray-400">ZCR</p>
                            <p class="text-sm font-bold text-gray-900 dark:text-white" data-metric="zcr">-</p>
                        </div>
                    </div>
                </div>

                <!-- Last Update -->
                <div class="mt-4 pt-4 border-t border-white/10">
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Last update: <span data-metric="last_seen">{{ $device->last_seen ? $device->last_seen->diffForHumans() : 'Never' }}</span>
                    </p>
                </div>

                <!-- View Detail Button -->
                <a href="{{ route('devices.show', $device) }}" class="mt-4 block text-center btn-secondary">
                    View Details
                </a>
            </div>
        @empty
            <div class="col-span-full glass-card p-12 text-center">
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">No Devices Found</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-4">Add your first device to start monitoring</p>
                <a href="{{ route('devices.create') }}" class="btn-primary inline-block">
                    Add Device
                </a>
            </div>
        @endforelse
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/mqtt@5.0.0/dist/mqtt.min.js"></script>
    <script>
        // MQTT WebSocket Connection
        const mqttHost = '{{ $mqttHost }}';
        const mqttTopic = '{{ $mqttTopic }}';
        const mqttUser = "{{ config('mqtt.username', env('MQTT_USERNAME')) }}";
        const mqttPass = "{{ config('mqtt.password', env('MQTT_PASSWORD')) }}";
        
        // Use standard WSS port 8884 for HiveMQ Cloud, or 8083/9001 for others
        // Better to verify connection in setting test first
        const mqttPort = "8884"; 

        const client = mqtt.connect(`wss://${mqttHost}:${mqttPort}/mqtt`, {
            clientId: 'dashboard_' + Math.random().toString(16).substr(2, 8),
            clean: true,
            reconnectPeriod: 5000,
            username: mqttUser,
            password: mqttPass
        });

        client.on('connect', () => {
            console.log('MQTT Connected');
            document.getElementById('mqtt-status').className = 'status-online';
            document.getElementById('mqtt-status-text').textContent = 'Connected';
            
            // Subscribe to all device topics
            client.subscribe(mqttTopic, { qos: 1 });
            console.log('Subscribed to:', mqttTopic);

            // Subscribe to status topic (derived from data topic)
            const statusTopic = mqttTopic.replace('/data', '/status');
            client.subscribe(statusTopic, { qos: 1 });
            console.log('Subscribed to:', statusTopic);
        });

        client.on('error', (err) => {
            console.error('MQTT Error:', err);
            document.getElementById('mqtt-status').className = 'status-offline';
            document.getElementById('mqtt-status-text').textContent = 'Disconnected';
        });

        client.on('message', (topic, message) => {
            try {
                const data = JSON.parse(message.toString());
                updateDeviceCard(data);
            } catch (e) {
                console.error('Failed to parse MQTT message:', e);
            }
        });

        function updateDeviceCard(data) {
            const card = document.querySelector(`[data-device-id="${data.device_id}"]`);
            if (!card) return;

            // Update Status
            if (data.status) {
                const statusIndicator = card.querySelector('.status-online, .status-offline');
                const statusText = card.querySelector('span.text-sm.font-medium');
                
                if (data.status === 'online') {
                    statusIndicator.className = 'status-online';
                    statusText.className = 'text-sm font-medium text-emerald-600 dark:text-emerald-400';
                    statusText.textContent = 'Online';
                } else {
                    statusIndicator.className = 'status-offline';
                    statusText.className = 'text-sm font-medium text-gray-600 dark:text-gray-400';
                    statusText.textContent = 'Offline';
                }
            }

            // Update audio metrics
            if (data.audio) {
                card.querySelector('[data-metric="rms"]').textContent = data.audio.rms.toFixed(3);
                card.querySelector('[data-metric="peak_amplitude"]').textContent = data.audio.peak_amplitude.toFixed(2);
                card.querySelector('[data-metric="noise_floor"]').textContent = data.audio.noise_floor.toFixed(3);
                card.querySelector('[data-metric="gain"]').textContent = data.audio.gain.toFixed(2);
            }

            // Update FFT metrics
            if (data.fft) {
                card.querySelector('[data-metric="peak_frequency"]').textContent = data.fft.peak_frequency.toFixed(1);
                card.querySelector('[data-metric="peak_magnitude"]').textContent = data.fft.peak_magnitude.toFixed(1);
                card.querySelector('[data-metric="total_energy"]').textContent = data.fft.total_energy.toFixed(0);
                card.querySelector('[data-metric="band_low"]').textContent = data.fft.band_energy.low.toFixed(0);
                card.querySelector('[data-metric="band_mid"]').textContent = data.fft.band_energy.mid.toFixed(0);
                card.querySelector('[data-metric="band_high"]').textContent = data.fft.band_energy.high.toFixed(0);
                card.querySelector('[data-metric="spectral_centroid"]').textContent = data.fft.spectral_centroid.toFixed(1);
                card.querySelector('[data-metric="zcr"]').textContent = data.fft.zcr.toFixed(2);
            }

            // Update last seen
            card.querySelector('[data-metric="last_seen"]').textContent = 'Just now';
            
            // Add flash effect
            card.classList.add('animate-pulse');
            setTimeout(() => card.classList.remove('animate-pulse'), 500);
        }
    </script>
    @endpush
</x-app-layout>
