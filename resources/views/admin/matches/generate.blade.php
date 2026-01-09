<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Generate Match Schedule') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <!-- Info Box -->
                    <div class="mb-6 p-4 bg-blue-50 dark:bg-blue-900 rounded-lg border border-blue-200 dark:border-blue-700">
                        <h3 class="font-semibold text-blue-900 dark:text-blue-100 mb-2">📋 Schedule Information</h3>
                        <p class="text-sm text-blue-800 dark:text-blue-200">
                            Currently <strong>{{ $teamCount }} teams</strong> registered.
                            This will generate <strong>{{ $teamCount * ($teamCount - 1) / 2 }} matches</strong>
                            (each team plays every other team once).
                        </p>
                    </div>

                    <!-- Error Message -->
                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 relative">
                            <strong class="font-bold">Error!</strong>
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.matches.generate.store') }}">
                        @csrf

                        <!-- Start Date -->
                        <div class="mb-4">
                            <label for="start_date" class="block text-sm font-medium mb-2">Tournament Start Date</label>
                            <input type="date"
                                   name="start_date"
                                   id="start_date"
                                   value="{{ old('start_date', date('Y-m-d')) }}"
                                   class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900"
                                   required>
                            @error('start_date')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Start Time -->
                        <div class="mb-4">
                            <label for="start_time" class="block text-sm font-medium mb-2">First Match Time</label>
                            <input type="time"
                                   name="start_time"
                                   id="start_time"
                                   value="{{ old('start_time', '09:00') }}"
                                   class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900"
                                   required>
                            @error('start_time')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Match Duration -->
                        <div class="mb-4">
                            <label for="match_duration" class="block text-sm font-medium mb-2">Match Duration (minutes)</label>
                            <select name="match_duration"
                                    id="match_duration"
                                    class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900"
                                    required>
                                <option value="30" {{ old('match_duration') == 30 ? 'selected' : '' }}>30 minutes</option>
                                <option value="45" {{ old('match_duration') == 45 ? 'selected' : '' }}>45 minutes</option>
                                <option value="60" {{ old('match_duration', 60) == 60 ? 'selected' : '' }}>60 minutes</option>
                                <option value="90" {{ old('match_duration') == 90 ? 'selected' : '' }}>90 minutes</option>
                            </select>
                            @error('match_duration')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Number of Fields -->
                        <div class="mb-4">
                            <label for="number_of_fields" class="block text-sm font-medium mb-2">Number of Fields Available</label>
                            <input type="number"
                                   name="number_of_fields"
                                   id="number_of_fields"
                                   value="{{ old('number_of_fields', 2) }}"
                                   min="1"
                                   max="10"
                                   class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900"
                                   required>
                            <p class="text-xs text-gray-500 mt-1">More fields = more matches can be played simultaneously</p>
                            @error('number_of_fields')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Field Location -->
                        <div class="mb-4">
                            <label for="field_location" class="block text-sm font-medium mb-2">Field Location/Name</label>
                            <input type="text"
                                   name="field_location"
                                   id="field_location"
                                   value="{{ old('field_location', 'Main Stadium') }}"
                                   class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900"
                                   placeholder="e.g., Main Stadium, Sports Complex"
                                   required>
                            <p class="text-xs text-gray-500 mt-1">Field numbers will be added automatically (e.g., "Main Stadium - Field 1")</p>
                            @error('field_location')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Warning Box -->
                        <div class="mb-6 p-4 bg-yellow-50 dark:bg-yellow-900 rounded-lg border border-yellow-200 dark:border-yellow-700">
                            <p class="text-sm text-yellow-800 dark:text-yellow-200">
                                ⚠️ <strong>Warning:</strong> This will delete all existing unplayed matches and create a new schedule.
                            </p>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-between">
                            <a href="{{ route('matches.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900">
                                Cancel
                            </a>
                            <button type="submit"
                                    class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-6 rounded"
                                    onclick="return confirm('Are you sure you want to generate a new schedule? This will delete all unplayed matches.')">
                                Generate Schedule
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
