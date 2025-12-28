<x-app-layout>
    <x-slot name="header">
        Devices Management
    </x-slot>

    <div class="glass-card p-6 rounded-2xl">
        <!-- Header with Add Button -->
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white">All Devices</h3>
            <a href="{{ route('devices.create') }}" class="btn-primary">
                <svg class="w-5 h-5 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
                </svg>
                Add Device
            </a>
        </div>

        <!-- Devices Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase bg-white/5">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-gray-700 dark:text-gray-300">Device ID</th>
                        <th scope="col" class="px-6 py-3 text-gray-700 dark:text-gray-300">Name</th>
                        <th scope="col" class="px-6 py-3 text-gray-700 dark:text-gray-300">MQTT Topic</th>
                        <th scope="col" class="px-6 py-3 text-gray-700 dark:text-gray-300">Status</th>
                        <th scope="col" class="px-6 py-3 text-gray-700 dark:text-gray-300">Last Seen</th>
                        <th scope="col" class="px-6 py-3 text-gray-700 dark:text-gray-300">Logs</th>
                        <th scope="col" class="px-6 py-3 text-gray-700 dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($devices as $device)
                        <tr class="border-b border-white/10 hover:bg-white/5">
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                {{ $device->device_id }}
                            </td>
                            <td class="px-6 py-4 text-gray-900 dark:text-white">
                                {{ $device->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 font-mono text-xs text-gray-600 dark:text-gray-400">
                                {{ $device->mqtt_topic }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $device->status === 'online' ? 'bg-emerald-500/20 text-emerald-600 dark:text-emerald-400' : 'bg-gray-500/20 text-gray-600 dark:text-gray-400' }}">
                                    {{ ucfirst($device->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                                {{ $device->last_seen ? $device->last_seen->diffForHumans() : 'Never' }}
                            </td>
                            <td class="px-6 py-4 text-gray-900 dark:text-white">
                                {{ $device->fft_logs_count }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('devices.show', $device) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400" title="View">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                                        </svg>
                                    </a>
                                    <a href="{{ route('devices.edit', $device) }}" class="text-yellow-600 hover:text-yellow-900 dark:text-yellow-400" title="Edit">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path>
                                        </svg>
                                    </a>
                                    <form action="{{ route('devices.destroy', $device) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this device?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400" title="Delete">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <p class="text-gray-500 dark:text-gray-400">No devices found. Add your first device to get started.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
