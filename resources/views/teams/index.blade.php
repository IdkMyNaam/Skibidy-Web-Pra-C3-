@extends('layouts.default')

@section('title', 'Home Page')

@section('header')
    <h1 class="text-2xl font-semibold">Dashboard</h1>
@endsection

@section('content')

    @auth
            <a href="{{ Route('teams.create')}}">Create new team</a>
    @endauth

    <table>
        <thead>
            <tr>
                <th>Team id</th>
                <th>Team Name</th>
                <th>Points</th>
                <th>Creator</th>
                @auth
                    @if (auth()->user())
                        <th>Actions</th>
                    @endif
                @endauth
            </tr>
        </thead>
        <tbody>
            @foreach ($teams as $team)
                <tr>
                    <td>{{ $team->id }}</td>
                    <td> <a href="{{ route('teams.show', $team->id)}}">{{ $team->name }}</a></td>
                    <td>{{ $team->points }}</td>
                    <td>{{ $team->creator->name }}</td>
                    @auth
                        @if (auth()->user()->is_admin)
                            <td>
                                <a href="{{ route('teams.edit', $team->id) }}">Edit</a>
                                <form action="{{ route('teams.destroy', $team->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure you want to delete this team?')">Delete</button>
                                </form>
                            </td>
                            @elseif (auth()->user()->id === $team->creator_id)
                            <td>
                                <a href="{{ route('teams.edit', $team->id) }}">Edit</a>
                                <form action="{{ route('teams.destroy', $team->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure you want to delete this team?')">Delete</button>
                                </form>
                            </td>
                        @endif
                    @endauth
                </tr>
            @endforeach
        </tbody>
    </table>

@endsection

@push('scripts')
<script>
    console.log('Home page loaded.');
</script>
@endpush
