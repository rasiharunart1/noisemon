<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-gradient-to-br from-red-600 to-red-800 rounded-lg flex items-center justify-center shadow-lg shadow-red-500/30">
                <!-- Chart Bar Icon -->
                <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>
            <div>
                <h2 class="text-2xl font-bold bg-gradient-to-r from-red-600 to-red-800 bg-clip-text text-transparent">
                    {{ $device->name ?? $device->device_id }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-mono">{{ $device->device_id }}</p>
            </div>
        </div>
    </x-slot>

    <!-- Device Status Card -->
    <div class="glass-card p-6 rounded-2xl mb-8 relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-64 h-64 bg-red-500/10 rounded-full blur-3xl -mr-32 -mt-32 transition-all group-hover:bg-red-500/20"></div>
        
        <div class="flex flex-col md:flex-row items-center justify-between relative z-10">
            <div class="flex items-center space-x-6 mb-4 md:mb-0">
                <div class="relative">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-900 flex items-center justify-center shadow-inner">
                        <svg class="w-10 h-10 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
                        </svg>
                    </div>
                    <div class="absolute -bottom-1 -right-1 w-6 h-6 rounded-full border-4 border-white dark:border-gray-900 flex items-center justify-center {{ $device->status === 'online' ? 'bg-emerald-500 animate-pulse' : 'bg-gray-400' }}" id="status-indicator">
                    </div>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Device Status</h3>
                    <div class="flex items-center space-x-2 mb-2">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $device->status === 'online' ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20' : 'bg-gray-500/10 text-gray-600 dark:text-gray-400 border border-gray-500/20' }}" id="status-text">
                            {{ ucfirst($device->status) }}
                        </span>
                        <span class="text-xs text-gray-500 dark:text-gray-400">
                            Last seen: <span id="last-seen">{{ $device->last_seen ? $device->last_seen->diffForHumans() : 'Never' }}</span>
                        </span>
                    </div>

                    <!-- Device Token -->
                    <div class="flex items-center space-x-2" x-data="{ show: false, copied: false }">
                        <div class="text-xs font-mono bg-gray-100 dark:bg-gray-800 px-2 py-1 rounded text-gray-600 dark:text-gray-400 border border-gray-200 dark:border-gray-700 max-w-[150px] truncate cursor-pointer"
                             @click="show = !show" 
                             title="Click to toggle visibility">
                            <span x-show="!show">••••••••••••••••</span>
                            <span x-show="show">{{ $device->token }}</span>
                        </div>
                        <button class="text-gray-500 hover:text-red-500 transition-colors"
                                @click="navigator.clipboard.writeText('{{ $device->token }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                title="Copy Token">
                            <svg x-show="!copied" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            <svg x-show="copied" class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex space-x-3">
                <a href="{{ route('devices.edit', $device) }}" class="btn-secondary flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit
                </a>
                <form action="{{ route('devices.destroy', $device) }}" method="POST" onsubmit="return confirm('Delete this device?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-4 py-3 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition-colors font-semibold shadow-sm">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Charts Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- RMS Chart -->
        <div class="glass-card p-6 rounded-2xl border-t-4 border-red-600">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center">
                    <span class="w-2 h-2 rounded-full bg-red-600 mr-2"></span>
                    RMS History
                </h3>
                <span class="text-2xl font-bold text-red-600 dark:text-red-400" id="current-rms">0.000</span>
            </div>
            <div class="h-64">
                <canvas id="rmsChart"></canvas>
            </div>
        </div>

        <!-- Frequency Chart -->
        <div class="glass-card p-6 rounded-2xl border-t-4 border-gray-600 dark:border-gray-400">
             <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center">
                    <span class="w-2 h-2 rounded-full bg-gray-600 dark:bg-gray-400 mr-2"></span>
                    Peak Frequency
                </h3>
                <span class="text-2xl font-bold text-gray-900 dark:text-white" id="current-freq">0 Hz</span>
            </div>
            <div class="h-64">
                <canvas id="frequencyChart"></canvas>
            </div>
        </div>

        <!-- Energy Chart -->
        <div class="glass-card p-6 rounded-2xl border-t-4 border-red-800">
             <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center">
                    <span class="w-2 h-2 rounded-full bg-red-800 mr-2"></span>
                    Total Energy
                </h3>
                <span class="text-2xl font-bold text-red-800 dark:text-red-300" id="current-energy">0</span>
            </div>
            <div class="h-64">
                <canvas id="energyChart"></canvas>
            </div>
        </div>

        <!-- Band Chart -->
        <div class="glass-card p-6 rounded-2xl border-t-4 border-orange-500">
             <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center">
                    <span class="w-2 h-2 rounded-full bg-orange-500 mr-2"></span>
                    Band Distribution
                </h3>
            </div>
            <div class="h-64">
                <canvas id="bandChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Logs -->
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="p-6 border-b border-white/10 flex justify-between items-center bg-gray-50/50 dark:bg-white/5">
            <h3 class="font-bold text-lg text-gray-900 dark:text-white">Recent Data Logs</h3>
            <a href="{{ route('logs.fft', ['device_id' => $device->id]) }}" class="text-sm text-red-600 hover:text-red-500 font-medium">View All &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-white/5 text-gray-500 dark:text-gray-400 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-4 font-semibold text-left">Timestamp</th>
                        <th class="px-6 py-4 font-semibold text-right">RMS</th>
                        <th class="px-6 py-4 font-semibold text-right">Peak Freq</th>
                        <th class="px-6 py-4 font-semibold text-right">Energy</th>
                        <th class="px-6 py-4 font-semibold text-right">ZCR</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-white/10" id="logs-table-body">
                    @forelse($recentLogs as $log)
                        <tr class="hover:bg-red-50/50 dark:hover:bg-red-900/10 transition-colors">
                            <td class="px-6 py-4 text-gray-900 dark:text-white font-mono">{{ $log->created_at->format('H:i:s') }}</td>
                            <td class="px-6 py-4 text-right font-medium text-red-600 dark:text-red-400">{{ number_format($log->rms, 4) }}</td>
                            <td class="px-6 py-4 text-right text-gray-700 dark:text-gray-300">{{ number_format($log->peak_frequency, 1) }} Hz</td>
                            <td class="px-6 py-4 text-right text-gray-700 dark:text-gray-300">{{ number_format($log->total_energy, 0) }}</td>
                            <td class="px-6 py-4 text-right text-gray-500 dark:text-gray-400">{{ number_format($log->zcr, 3) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">No data received yet</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
    <script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        // --- Telkom Theme Colors ---
        const colors = {
            primary: '#E31E24',      // Telkom Red
            primaryDark: '#8B0000',  // Dark Red
            secondary: '#d4d4d8',    // Gray-300
            grid: 'rgba(255, 255, 255, 0.05)',
            text: '#9ca3af'
        };

        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { color: colors.grid }, ticks: { color: colors.text } },
                y: { grid: { color: colors.grid }, ticks: { color: colors.text } }
            },
            animation: { duration: 0 } // Disable animation for realtime performance
        };

        // --- Charts Initialization ---
        
        // 1. RMS Chart (Red)
        const rmsChart = new Chart(document.getElementById('rmsChart'), {
            type: 'line',
            data: {
                labels: [],
                datasets: [{
                    data: [],
                    borderColor: colors.primary,
                    backgroundColor: 'rgba(227, 30, 36, 0.1)',
                    borderWidth: 2,
                    pointRadius: 0,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                ...commonOptions,
                scales: {
                    ...commonOptions.scales,
                    y: { ...commonOptions.scales.y, beginAtZero: true, suggestedMax: 0.5 }
                }
            }
        });

        // 2. Frequency Chart (Dark/White)
        const frequencyChart = new Chart(document.getElementById('frequencyChart'), {
            type: 'line',
            data: {
                labels: [],
                datasets: [{
                    data: [],
                    borderColor: '#9ca3af',
                    backgroundColor: 'rgba(156, 163, 175, 0.1)',
                    borderWidth: 2,
                    pointRadius: 0,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: commonOptions
        });

        // 3. Energy Chart (Dark Red)
        const energyChart = new Chart(document.getElementById('energyChart'), {
            type: 'line',
            data: {
                labels: [],
                datasets: [{
                    data: [],
                    borderColor: colors.primaryDark,
                    backgroundColor: 'rgba(139, 0, 0, 0.1)',
                    borderWidth: 2,
                    pointRadius: 0,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: commonOptions
        });

        // 4. Band Chart (Bar)
        const bandChart = new Chart(document.getElementById('bandChart'), {
            type: 'bar',
            data: {
                labels: ['Low', 'Mid', 'High'],
                datasets: [{
                    data: [0, 0, 0],
                    backgroundColor: [colors.primaryDark, colors.primary, '#ef4444'],
                    borderRadius: 8,
                    barThickness: 40
                }]
            },
            options: {
                ...commonOptions,
                animation: { duration: 500 }
            }
        });

        // --- Load Initial Data ---
        @if($recentLogs->count() > 0)
            const initialLogs = @json($recentLogs->reverse()->values());
            initialLogs.forEach(log => {
                const time = new Date(log.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                
                // Add data to charts
                [rmsChart, frequencyChart, energyChart].forEach(chart => {
                    chart.data.labels.push(time);
                    if (chart.data.labels.length > 50) chart.data.labels.shift();
                });

                rmsChart.data.datasets[0].data.push(log.rms);
                frequencyChart.data.datasets[0].data.push(log.peak_frequency);
                energyChart.data.datasets[0].data.push(log.total_energy);

                [rmsChart, frequencyChart, energyChart].forEach(chart => {
                    if (chart.data.datasets[0].data.length > 50) chart.data.datasets[0].data.shift();
                });
            });

            // Update Band Chart
            const latest = initialLogs[initialLogs.length - 1];
            bandChart.data.datasets[0].data = [latest.band_low, latest.band_mid, latest.band_high];

            // Update All
            [rmsChart, frequencyChart, energyChart, bandChart].forEach(chart => chart.update());
        @endif

        // --- MQTT Realtime Update ---
        
        // Update credentials from backend
        const mqttHost = "{{ config('mqtt.host', env('MQTT_HOST')) }}";
        const mqttPort = "8884"; // WebSocket Port
        const mqttUser = "{{ config('mqtt.username', env('MQTT_USERNAME')) }}"; 
        const mqttPass = "{{ config('mqtt.password', env('MQTT_PASSWORD')) }}";
        const topic = "{{ $device->mqtt_topic }}";

        console.log(`Connecting to wss://${mqttHost}:${mqttPort}/mqtt...`);

        const client = mqtt.connect(`wss://${mqttHost}:${mqttPort}/mqtt`, {
            username: mqttUser,
            password: mqttPass,
            clientId: 'noisemon_detail_' + Math.random().toString(16).substr(2, 8)
        });

        client.on('connect', () => {
            console.log('Connected to MQTT!');
            client.subscribe(topic);
            console.log('Subscribed to:', topic);

            // Subscribe to status topic
            const statusTopic = topic.replace('/data', '/status');
            client.subscribe(statusTopic);
            console.log('Subscribed to:', statusTopic);
        });

        client.on('message', (topic, message) => {
            try {
                const data = JSON.parse(message.toString());
                const now = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });

                // Handle Status Update
                if (data.status) {
                    const indicator = document.getElementById('status-indicator');
                    const text = document.getElementById('status-text');
                    
                    if (data.status === 'online') {
                        indicator.className = "absolute -bottom-1 -right-1 w-6 h-6 rounded-full border-4 border-white dark:border-gray-900 flex items-center justify-center bg-emerald-500 animate-pulse";
                        text.className = "px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20";
                        text.innerHTML = "Online";
                    } else {
                        indicator.className = "absolute -bottom-1 -right-1 w-6 h-6 rounded-full border-4 border-white dark:border-gray-900 flex items-center justify-center bg-gray-400";
                        text.className = "px-3 py-1 rounded-full text-xs font-semibold bg-gray-500/10 text-gray-600 dark:text-gray-400 border border-gray-500/20";
                        text.innerHTML = "Offline";
                    }
                    return; // Exit if only status update
                }

                // Update Big Numbers
                if (data.audio) {
                    document.getElementById('current-rms').innerText = data.audio.rms.toFixed(4);
                }
                if (data.fft) {
                    document.getElementById('current-freq').innerText = data.fft.peak_frequency.toFixed(1) + ' Hz';
                    document.getElementById('current-energy').innerText = Math.round(data.fft.total_energy);
                }
                document.getElementById('last-seen').innerText = "Just now";

                // Update Charts only if data exists
                if (data.audio && data.fft) {
                    [rmsChart, frequencyChart, energyChart].forEach(chart => {
                        chart.data.labels.push(now);
                        if (chart.data.labels.length > 50) chart.data.labels.shift();
                    });

                    // Push new data
                    rmsChart.data.datasets[0].data.push(data.audio.rms);
                    frequencyChart.data.datasets[0].data.push(data.fft.peak_frequency);
                    energyChart.data.datasets[0].data.push(data.fft.total_energy);

                    // Start shifting old data
                    [rmsChart, frequencyChart, energyChart].forEach(chart => {
                        if (chart.data.datasets[0].data.length > 50) chart.data.datasets[0].data.shift();
                        chart.update();
                    });

                    // Update Band Chart
                    bandChart.data.datasets[0].data = [
                        data.fft.band_energy.low,
                        data.fft.band_energy.mid,
                        data.fft.band_energy.high
                    ];
                    bandChart.update();

                    // Update Table (Optional: Add row to top)
                    const tbody = document.getElementById('logs-table-body');
                    const row = `
                        <tr class="animate-pulse bg-red-50/20">
                            <td class="px-6 py-4 text-gray-900 dark:text-white font-mono">${now}</td>
                            <td class="px-6 py-4 text-right font-medium text-red-600 dark:text-red-400">${data.audio.rms.toFixed(4)}</td>
                            <td class="px-6 py-4 text-right text-gray-700 dark:text-gray-300">${data.fft.peak_frequency.toFixed(1)} Hz</td>
                            <td class="px-6 py-4 text-right text-gray-700 dark:text-gray-300">${Math.round(data.fft.total_energy)}</td>
                            <td class="px-6 py-4 text-right text-gray-500 dark:text-gray-400">${data.fft.zcr.toFixed(3)}</td>
                        </tr>
                    `;
                    tbody.insertAdjacentHTML('afterbegin', row);
                    if (tbody.children.length > 10) tbody.removeChild(tbody.lastElementChild);
                }

            } catch (e) {
                console.error("Error parsing MQTT message:", e);
            }
        });
    </script>
    @endpush
</x-app-layout>
