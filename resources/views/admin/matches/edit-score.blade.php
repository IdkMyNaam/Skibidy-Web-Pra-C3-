<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Match Score') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <!-- Match Info -->
                    <div class="mb-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold">{{ $game->team1->name }}</span>
                            <span class="text-gray-500">VS</span>
                            <span class="text-lg font-bold">{{ $game->team2->name }}</span>
                        </div>
                        @if($game->time)
                            <div class="text-sm text-gray-600 dark:text-gray-400 mt-2 text-center">
                                {{ \Carbon\Carbon::parse($game->time)->format('l, F j, Y - g:i A') }}
                            </div>
                        @endif
                        @if($game->field)
                            <div class="text-sm text-gray-600 dark:text-gray-400 text-center">
                                📍 {{ $game->field }}
                            </div>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('admin.matches.update-score', $game->id) }}">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-2 gap-6">
                            <!-- Team 1 Score -->
                            <div>
                                <label for="team1_score" class="block text-sm font-medium mb-2">
                                    {{ $game->team1->name }} Score
                                </label>
                                <input type="number"
                                       name="team1_score"
                                       id="team1_score"
                                       value="{{ old('team1_score', $game->team1_score ?? 0) }}"
                                       min="0"
                                       class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-center text-2xl font-bold"
                                       required>
                                @error('team1_score')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Team 2 Score -->
                            <div>
                                <label for="team2_score" class="block text-sm font-medium mb-2">
                                    {{ $game->team2->name }} Score
                                </label>
                                <input type="number"
                                       name="team2_score"
                                       id="team2_score"
                                       value="{{ old('team2_score', $game->team2_score ?? 0) }}"
                                       min="0"
                                       class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-center text-2xl font-bold"
                                       required>
                                @error('team2_score')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-between mt-6">
                            <a href="{{ route('matches.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900">
                                Cancel
                            </a>
                            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-6 rounded">
                                Save Score
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
