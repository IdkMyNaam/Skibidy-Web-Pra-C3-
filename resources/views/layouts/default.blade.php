<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', config('app.name'))</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="bg-gray-100 text-gray-900 min-h-screen antialiased">

    {{-- Navigation --}}
        @include('layouts.navigation')
    {{-- Header --}}
    <header class="bg-white border-b shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-5">
            @yield('header')
        </div>
    </header>

    {{-- Flash Messages --}}
    @if (session('status'))
        <div class="max-w-7xl mx-auto px-6 mt-4">
            <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-md">
                {{ session('status') }}
            </div>
        </div>
    @endif

    {{-- Main Content --}}
    <main class="max-w-7xl mx-auto px-6 py-8">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t mt-10">
        <div class="max-w-7xl mx-auto px-6 py-6 text-sm text-gray-500 flex justify-between">
            <span>© {{ date('Y') }} {{ config('app.name') }}</span>
            <span>Built with Laravel</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
