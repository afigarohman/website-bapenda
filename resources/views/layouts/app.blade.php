<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#FDF8F9]">
    <div class="min-h-screen flex">
        <!-- Mobile overlay -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-black/20 z-30 hidden md:hidden" onclick="toggleSidebar()"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="w-64 bg-[#FAF0F3] text-[#4A2E38] flex-shrink-0 flex flex-col fixed md:static inset-y-0 left-0 z-40 transform -translate-x-full md:translate-x-0 transition-transform duration-200 border-r border-[#EFE0E5]">
            <div class="p-4 border-b border-[#EFE0E5] flex items-center justify-between">
                <div>
                    <div class="font-bold text-[#4A2E38]">SI-PINTAR PBJT</div>
                    <div class="text-xs text-[#8C6875]">Bapenda Kota Madiun</div>
                </div>
                <button class="md:hidden text-[#8C6875]" onclick="toggleSidebar()">✕</button>
            </div>
            <nav class="flex-1 p-3 space-y-1 text-sm">
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded {{ request()->routeIs('dashboard') ? 'bg-[#C96B84] text-white' : 'text-[#4A2E38] hover:bg-[#F7E8ED]' }}">Dashboard</a>
                <a href="{{ route('admin.wajib-pajak.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('admin.wajib-pajak.*') ? 'bg-[#C96B84] text-white' : 'text-[#4A2E38] hover:bg-[#F7E8ED]' }}">Wajib Pajak</a>
                <a href="{{ route('admin.hari-libur.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('admin.hari-libur.*') ? 'bg-[#C96B84] text-white' : 'text-[#4A2E38] hover:bg-[#F7E8ED]' }}">Hari Libur</a>
                <a href="{{ route('admin.notifikasi.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('admin.notifikasi.index') ? 'bg-[#C96B84] text-white' : 'text-[#4A2E38] hover:bg-[#F7E8ED]' }}">Log Notifikasi</a>
                <a href="{{ route('admin.wa-template.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('admin.wa-template.*') ? 'bg-[#C96B84] text-white' : 'text-[#4A2E38] hover:bg-[#F7E8ED]' }}">Template WA</a>
            </nav>
            <div class="p-3 border-t border-[#EFE0E5] text-xs text-[#8C6875]">
                <div class="mb-2">{{ Auth::user()->name ?? '' }}</div>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-red-400">Logout</button></form>
            </div>
        </aside>

        <!-- Main -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-[#F1E3E8] px-4 md:px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button class="md:hidden text-[#6B3A4B]" onclick="toggleSidebar()">☰</button>
                    <h1 class="text-lg font-semibold text-[#4A2E38]">{{ $header ?? 'Dashboard' }}</h1>
                </div>
                <div class="text-sm text-[#8C6875] hidden sm:block">{{ Auth::user()->name ?? '' }}</div>
            </header>
            <main class="p-4 md:p-6 max-w-7xl w-full mx-auto">
                @if (session('success'))<div class="bg-emerald-50 text-emerald-700 border border-emerald-200 p-3 rounded-lg mb-4">{{ session('success') }}</div>@endif
                @if (session('error'))<div class="bg-rose-50 text-rose-700 border border-rose-200 p-3 rounded-lg mb-4">{{ session('error') }}</div>@endif
                {{ $slot }}
            </main>
        </div>
    </div>
    <script>
        function toggleSidebar() {
            const s = document.getElementById('sidebar');
            const o = document.getElementById('sidebar-overlay');
            s.classList.toggle('-translate-x-full');
            o.classList.toggle('hidden');
        }
    </script>
</body>
</html>

