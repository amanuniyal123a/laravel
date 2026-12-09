<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', config('app.name', 'Dashboard'))</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="h-full antialiased text-slate-800">
<div class="min-h-full flex">

    {{-- Mobile Sidebar Backdrop --}}
    <div id="sidebar-backdrop"
         class="fixed inset-0 z-30 bg-slate-900/50 hidden lg:hidden"
         onclick="toggleSidebar()"></div>

    {{-- Sidebar --}}
    @include('layouts.sidebar')

    {{-- Main Wrapper --}}
    <div class="flex-1 flex flex-col min-w-0">

        {{-- Header --}}
        @include('layouts.header')

        {{-- Main Content --}}
        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>

        {{-- Footer --}}
        @include('layouts.footer')

    </div>
</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('-translate-x-full');
        document.getElementById('sidebar-backdrop').classList.toggle('hidden');
    }

    function toggleUserMenu() {
        document.getElementById('user-menu').classList.toggle('hidden');
    }

    document.addEventListener('click', function (e) {
        const menu = document.getElementById('user-menu');
        if (menu && !menu.parentElement.contains(e.target)) {
            menu.classList.add('hidden');
        }
    });
</script>
@stack('scripts')
</body>
</html>