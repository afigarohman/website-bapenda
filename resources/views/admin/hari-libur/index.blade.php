<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Hari Libur</h2></x-slot>
    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8">
        @if (session('success'))<div class="bg-green-100 text-green-800 p-3 rounded mb-3">{{ session('success') }}</div>@endif
        <p class="text-sm text-gray-600 mb-3">Hari libur nasional + Sabtu/Minggu otomatis menggeser jadwal bayar/lapor ke hari kerja berikutnya saat generate masa pajak.</p>
        <form method="POST" action="{{ route('admin.hari-libur.store') }}" class="bg-white shadow rounded p-4 mb-4 flex gap-2 items-end">
            @csrf
            <div><label class="block text-sm">Tanggal</label><input type="date" name="tanggal" required class="border rounded p-2"></div>
            <div class="flex-1"><label class="block text-sm">Keterangan</label><input type="text" name="keterangan" required class="w-full border rounded p-2"></div>
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Tambah</button>
        </form>
        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100"><tr><th class="p-2 text-left">Tanggal</th><th class="p-2 text-left">Keterangan</th><th class="p-2 text-left">Aksi</th></tr></thead>
                <tbody>
                    @foreach ($hariLibur as $hl)
                        <tr class="border-t">
                            <td class="p-2">{{ $hl->tanggal }}</td>
                            <td class="p-2">{{ $hl->keterangan }}</td>
                            <td class="p-2">
                                <form method="POST" action="{{ route('admin.hari-libur.destroy', $hl) }}" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
