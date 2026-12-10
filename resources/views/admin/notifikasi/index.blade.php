<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Log Notifikasi</h2>
    </x-slot>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded p-4 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-2 text-left">Waktu</th>
                            <th class="p-2 text-left">WP</th>
                            <th class="p-2 text-left">Jenis</th>
                            <th class="p-2 text-left">Nomor</th>
                            <th class="p-2 text-left">Status</th>
                            <th class="p-2 text-left">Pesan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($logs as $log)
                            <tr class="border-t">
                                <td class="p-2">{{ $log->created_at }}</td>
                                <td class="p-2">{{ $log->wajibPajak->nama_objek ?? '-' }}</td>
                                <td class="p-2">{{ $log->jenis }}</td>
                                <td class="p-2">{{ $log->nomor_tujuan }}</td>
                                <td class="p-2">
                                    <span class="px-2 py-1 rounded text-xs {{ $log->status_kirim=='berhasil'?'bg-green-100 text-green-800':($log->status_kirim=='simulasi'?'bg-yellow-100 text-yellow-800':'bg-red-100 text-red-800') }}">{{ $log->status_kirim }}</span>
                                </td>
                                <td class="p-2"><details><summary>Lihat</summary><pre class="whitespace-pre-wrap text-xs">{{ $log->pesan }}</pre>@if($log->response_api)<div class="mt-2 text-xs {{ $log->status_kirim=='gagal' ? 'text-rose-700 bg-rose-50 p-2 rounded' : 'text-slate-600' }}">Respons Fonnte: {{ $log->response_api }}</div>@endif</details></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $logs->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
