<x-app-layout>
    <x-slot name="header">
    <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Matches') }}
        </h2>
        @if(auth()->user()->admin)
            <div class="flex space-x-3">
                <a href="{{ route('admin.matches.generate') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Generate Schedule
                </a>
                <a href="{{ route('admin.matches.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Create Match
                </a>
            </div>
        @endif
    </div>
</x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 relative">
                    <strong class="font-bold">Success!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">All Matches</h3>

                    @if($games->count() > 0)
                        <div class="space-y-4">
                            @foreach($games as $game)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                                    <!-- Teams and Score -->
                                    <div class="flex justify-between items-center mb-3">
                                        <div class="text-center flex-1">
                                            <span class="font-semibold text-lg">{{ $game->team1->name }}</span>
                                            @if($game->team1_score !== null)
                                                <div class="text-2xl font-bold text-blue-600 dark:text-blue-400 mt-1">
                                                    {{ $game->team1_score }}
                                                </div>
                                            @endif
                                        </div>

                                        <span class="text-gray-500 font-bold px-4">VS</span>

                                        <div class="text-center flex-1">
                                            <span class="font-semibold text-lg">{{ $game->team2->name }}</span>
                                            @if($game->team2_score !== null)
                                                <div class="text-2xl font-bold text-blue-600 dark:text-blue-400 mt-1">
                                                    {{ $game->team2_score }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Date and Time -->
                                    @if($game->time)
                                        <div class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                                            📅 {{ \Carbon\Carbon::parse($game->time)->format('l, F j, Y - g:i A') }}
                                        </div>
                                    @endif

                                    <!-- Field/Location -->
                                    @if($game->field)
                                        <div class="text-sm text-gray-600 dark:text-gray-400 mb-3">
                                            📍 {{ $game->field }}
                                        </div>
                                    @endif

                                    <!-- Edit Score Button -->
                                    @auth
                                        <div class="mt-3">
                                            <a href="{{ route('admin.matches.edit-score', $game->id) }}"
                                               class="bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-bold py-2 px-4 rounded">
                                                {{ $game->team1_score !== null ? 'Edit Score' : 'Enter Score' }}
                                            </a>
                                        </div>
                                    @endauth
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">No matches found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
