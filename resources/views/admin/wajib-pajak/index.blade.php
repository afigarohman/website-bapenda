<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Wajib Pajak</h2></x-slot>
    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if (session('success'))<div class="bg-green-100 text-green-800 p-3 rounded mb-3">{{ session('success') }}</div>@endif
        <form method="GET" class="mb-3 flex gap-2">
            <input name="q" value="{{ $q }}" placeholder="Cari..." class="border rounded p-2 flex-1">
            <button class="bg-gray-700 text-white px-4 py-2 rounded">Cari</button>
            <a href="{{ route('admin.wajib-pajak.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah</a>
        </form>
        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100">
                    <tr><th class="p-2 text-left">Nama Objek</th><th class="p-2 text-left">Pemilik</th><th class="p-2 text-left">NPWPD</th><th class="p-2 text-left">Jenis</th><th class="p-2 text-left">No WA</th><th class="p-2 text-left">Aktif</th><th class="p-2 text-left">Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($wps as $wp)
                        <tr class="border-t">
                            <td class="p-2">{{ $wp->nama_objek }}</td>
                            <td class="p-2">{{ $wp->nama_pemilik }}</td>
                            <td class="p-2">{{ $wp->npwpd }}</td>
                            <td class="p-2">{{ $wp->jenis_usaha }}</td>
                            <td class="p-2">{{ $wp->no_wa ?? '-' }}</td>
                            <td class="p-2">{{ $wp->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td class="p-2 flex gap-2">
                                <a href="{{ route('admin.wajib-pajak.edit', $wp) }}" class="text-blue-600">Edit</a>
                                <form method="POST" action="{{ route('admin.wajib-pajak.destroy', $wp) }}" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $wps->links() }}</div>
    </div>
</x-app-layout>
