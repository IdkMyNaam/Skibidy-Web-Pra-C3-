@extends('layouts.default')

@section('title', 'Home Page')

@section('header')
    <h1 class="text-2xl font-semibold">Dashboard</h1>
@endsection

@section('content')

    <h1>{{ $team->name }}</h1>
    <p>Team ID: {{ $team->id }}</p>
    <p>Creator ID: {{ $team->creator_id }}</p>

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
