@extends('layouts.default')

@section('title', 'Home Page')

@section('header')
    <h1 class="text-2xl font-semibold">Dashboard</h1>
@endsection

@section('content')

    <h1>Create New Team</h1>
    <form action="{{ route('teams.store') }}" method="POST">
        @csrf
        <div>
            <label for="name">Team Name:</label>
            <input type="text" id="name" name="name" required>
        </div>

        <button type="submit">Create Team</button>
    </form>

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
