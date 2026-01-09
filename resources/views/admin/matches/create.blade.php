<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create Match') }}
        </h2>
    </x-slot>
<!-- Error Message -->
@if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 relative">
        <strong class="font-bold">Error!</strong>
        <span class="block sm:inline">{{ session('error') }}</span>
    </div>
@endif
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('admin.matches.store') }}">
                        @csrf

                        <!-- Team 1 -->
                        <div class="mb-4">
                            <label for="team1_id" class="block text-sm font-medium mb-2">Team 1</label>
                            <select name="team1_id" id="team1_id" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900" required>
                                <option value="">Select Team 1</option>
                                @foreach($teams as $team)
                                    <option value="{{ $team->id }}" {{ old('team1_id') == $team->id ? 'selected' : '' }}>
                                        {{ $team->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('team1_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Team 2 -->
                        <div class="mb-4">
                            <label for="team2_id" class="block text-sm font-medium mb-2">Team 2</label>
                            <select name="team2_id" id="team2_id" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900" required>
                                <option value="">Select Team 2</option>
                                @foreach($teams as $team)
                                    <option value="{{ $team->id }}" {{ old('team2_id') == $team->id ? 'selected' : '' }}>
                                        {{ $team->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('team2_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>


                        <!-- Match Date -->
<div class="mb-4">
    <label for="match_date" class="block text-sm font-medium mb-2">Match Date</label>
    <input type="date" name="match_date" id="match_date"
           value="{{ old('match_date') }}"
           class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900"
           required>
    @error('match_date')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<!-- Match Time -->
<div class="mb-4">
    <label for="match_time" class="block text-sm font-medium mb-2">Match Time</label>
    <input type="time" name="match_time" id="match_time"
           value="{{ old('match_time') }}"
           class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900"
           required>
    @error('match_time')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

                        <!-- Field -->
                        <div class="mb-4">
                            <label for="field" class="block text-sm font-medium mb-2">Field/Location</label>
                            <input type="text" name="field" id="field"
                                   value="{{ old('field') }}"
                                   class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900"
                                   placeholder="e.g., Main Stadium"
                                   required>
                            @error('field')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Referee ID -->
                        <div class="mb-4">
                            <label for="referee_id" class="block text-sm font-medium mb-2">Referee ID (Optional)</label>
                            <input type="number" name="referee_id" id="referee_id"
                                   value="{{ old('referee_id') }}"
                                   class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900"
                                   placeholder="Enter referee ID or leave empty">
                            @error('referee_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-between">
                            <a href="{{ route('matches.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900">
                                Cancel
                            </a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Create Match
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
