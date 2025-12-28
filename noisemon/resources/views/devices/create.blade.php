<x-app-layout>
    <x-slot name="header">
        Add New Device
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="glass-card p-8 rounded-2xl">
            <form action="{{ route('devices.store') }}" method="POST">
                @csrf

                <!-- Name -->
                <div class="mb-6">
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Device Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 text-gray-900 dark:text-white placeholder-gray-500"
                           placeholder="Telkom Hall Sensor">
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                        Device ID & MQTT Topic will be automatically generated.
                    </p>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-end space-x-4">
                    <a href="{{ route('devices.index') }}" class="btn-secondary">
                        Cancel
                    </a>
                    <button type="submit" class="btn-primary">
                        Add Device
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
