@extends('layouts.default')

@section('title', $team->name)

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-bold text-gray-900">{{ $team->name }}</h1>
        <a href="{{ route('teams.index') }}" class="text-blue-600 hover:text-blue-800">
            Back to Teams
        </a>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Team Info -->
            <div>
                <h2 class="text-xl font-semibold mb-4">Team Information</h2>
                <div class="space-y-2">
                    <p><strong>Team ID:</strong> {{ $team->id }}</p>
                    <p><strong>Points:</strong> <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">{{ $team->points }} pts</span></p>
                    <p><strong>Creator:</strong> {{ $team->creator->name }}</p>
                </div>
            </div>

            <!-- Team Players -->
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-semibold">Team Players ({{ $team->users->count() }})</h2>
                    @if(auth()->id() === $team->creator_id || auth()->user()->admin)
                        <a href="{{ route('teams.manage-players', $team->id) }}"
                           class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-150">
                            Manage Players
                        </a>
                    @endif
                </div>

                @if($team->users->count() > 0)
                    <ul class="space-y-2">
                        @foreach($team->users as $user)
                            <li class="flex items-center p-3 bg-gray-50 rounded-lg">
                                <svg class="w-5 h-5 text-gray-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                                <div>
                                    <span class="font-medium text-gray-900">{{ $user->name }}</span>
                                    <span class="text-sm text-gray-500 block">{{ $user->email }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-center py-8 bg-gray-50 rounded-lg">
                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <p class="text-gray-500 font-medium">No players in this team yet.</p>
                        @if(auth()->id() === $team->creator_id || auth()->user()->admin)
                            <p class="text-gray-400 text-sm mt-1">Click "Manage Players" to add players</p>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Actions (only for team creator or admin) -->
    @if(auth()->id() === $team->creator_id || auth()->user()->admin)
        <div class="flex space-x-3">
            <a href="{{ route('teams.edit', $team->id) }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-150">
                Edit Team
            </a>
            <form action="{{ route('teams.destroy', $team->id) }}"
                  method="POST"
                  class="inline"
                  onsubmit="return confirm('Are you sure you want to delete this team?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-150">
                    Delete Team
                </button>
            </form>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    console.log('Team page loaded.');
</script>
@endpush
