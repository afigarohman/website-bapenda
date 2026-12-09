<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans antialiased bg-slate-50">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-slate-200 hidden md:flex flex-col">
            <div class="p-4 border-b border-slate-200">
                <div class="font-bold text-indigo-700">SI-PINTAR PBJT</div>
                <div class="text-xs text-slate-500">Bapenda Kota Madiun</div>
            </div>
            <nav class="flex-1 p-3 space-y-1 text-sm">
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-100' }}">Dashboard</a>
                <a href="{{ route('admin.wajib-pajak.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('admin.wajib-pajak.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-100' }}">Wajib Pajak</a>
                <a href="{{ route('admin.hari-libur.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('admin.hari-libur.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-100' }}">Hari Libur</a>
                <a href="{{ route('admin.notifikasi.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('admin.notifikasi.index') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-100' }}">Log Notifikasi</a>
            </nav>
            <div class="p-3 border-t border-slate-200 text-xs text-slate-500">
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-red-600">Logout</button></form>
            </div>
        </aside>

        <!-- Main -->
        <div class="flex-1 flex flex-col">
            <header class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between">
                <h1 class="text-lg font-semibold text-slate-800">{{ $header ?? 'Dashboard' }}</h1>
                <div class="text-sm text-slate-600">{{ Auth::user()->name ?? '' }}</div>
            </header>
            <main class="p-6">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>