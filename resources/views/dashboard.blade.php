<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                </div>
            </div>

            <!-- My Team Section -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-4">My Team</h3>

                    @if(auth()->user()->team)
                        <!-- User is in a team -->
                        <div class="mb-4">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h4 class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                                        {{ auth()->user()->team->name }}
                                    </h4>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ auth()->user()->team->users->count() }} {{ Str::plural('player', auth()->user()->team->users->count()) }}
                                    </p>
                                </div>
                                <a href="{{ route('teams.show', auth()->user()->team->id) }}"
                                   class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-150">
                                    View Team Details
                                </a>
                            </div>
                        </div>

                        <!-- Teammates List -->
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-4">
                            <h5 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-3">Teammates</h5>

                            @if(auth()->user()->team->users->count() > 0)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    @foreach(auth()->user()->team->users as $teammate)
                                        <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg {{ $teammate->id === auth()->id() ? 'border-2 border-blue-500' : '' }}">
                                            <div class="flex-shrink-0">
                                                <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold">
                                                    {{ strtoupper(substr($teammate->name, 0, 1)) }}
                                                </div>
                                            </div>
                                            <div class="ml-3">
                                                <p class="font-medium text-gray-900 dark:text-gray-100">
                                                    {{ $teammate->name }}
                                                    @if($teammate->id === auth()->id())
                                                        <span class="text-xs text-blue-600 dark:text-blue-400">(You)</span>
                                                    @endif
                                                </p>
                                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $teammate->email }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    <p class="text-gray-500 dark:text-gray-400">No teammates yet.</p>
                                </div>
                            @endif
                        </div>
                    @else
                        <!-- User is NOT in a team -->
                        <div class="text-center py-12 bg-yellow-50 dark:bg-yellow-900 border-2 border-yellow-200 dark:border-yellow-700 rounded-lg">
                            <svg class="w-16 h-16 text-yellow-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                            <h4 class="text-xl font-semibold text-yellow-800 dark:text-yellow-200 mb-2">
                                You're not in a team yet
                            </h4>
                            <p class="text-yellow-700 dark:text-yellow-300 mb-4">
                                Join a team or create your own to participate in the tournament!
                            </p>
                            <div class="flex justify-center space-x-3">
                                <a href="{{ route('teams.index') }}"
                                   class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-150">
                                    View All Teams
                                </a>
                                <a href="{{ route('teams.create') }}"
                                   class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-150">
                                    Create Team
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
