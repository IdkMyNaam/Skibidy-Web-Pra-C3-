@extends('layouts.default')

@section('title', 'Home Page')

@section('header')
    <h1 class="text-2xl font-semibold">Dashboard</h1>
@endsection

@section('content')

    <h1>Edit Team: {{ $team->name }}</h1>
    <form action="{{ route('teams.update', $team->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="name">Team Name:</label>
            <input type="text" id="name" name="name" value="{{ $team->name }}" required>
        </div>

        <div>
            <label for="points">Points:</label>
            <input type="number" id="points" name="points" value="{{ $team->points }}" required>
        </div>

        <button type="submit">Update Team</button>

    <p class="text-gray-700">
        This is your homepage content.
        You can put anything here — tables, components, forms, etc.
    </p>
@endsection

@push('scripts')
<script>
    console.log('Home page loaded.');
</script>
@endpush
