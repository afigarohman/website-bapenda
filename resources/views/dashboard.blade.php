<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard SI-PINTAR PBJT</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="bg-green-100 text-green-800 p-3 rounded">{{ session('success') }}</div>
            @endif

            <!-- Filter & Generate & Demo -->
            <div class="bg-white shadow rounded p-4 flex flex-wrap gap-4 items-end">
                <form method="GET" action="{{ route('dashboard') }}" class="flex gap-2 items-end">
                    <div>
                        <label class="block text-sm">Bulan</label>
                        <select name="bulan" class="border rounded p-2">
                            @for ($i=1;$i<=12;$i++)
                                <option value="{{ $i }}" {{ $i==$bulan?'selected':'' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm">Tahun</label>
                        <input type="number" name="tahun" value="{{ $tahun }}" class="border rounded p-2 w-24">
                    </div>
                    <button class="bg-gray-700 text-white px-4 py-2 rounded">Filter</button>
                </form>

                <form method="POST" action="{{ route('admin.masa-pajak.generate') }}" class="flex gap-2 items-end">
                    @csrf
                    <input type="hidden" name="bulan" value="{{ $bulan }}">
                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                    <button class="bg-blue-600 text-white px-4 py-2 rounded">Generate Masa Pajak</button>
                </form>

                <form method="POST" action="{{ route('admin.notifikasi.kirim-demo') }}" class="flex gap-2 items-end">
                    @csrf
                    <input type="hidden" name="bulan" value="{{ $bulan }}">
                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                    <button class="bg-orange-500 text-white px-4 py-2 rounded font-semibold">Kirim Notifikasi Sekarang (Demo)</button>
                </form>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white shadow rounded p-4"><p class="text-sm text-gray-500">Total WP Aktif</p><p class="text-2xl font-bold">{{ $totalWpAktif }}</p></div>
                <div class="bg-white shadow rounded p-4"><p class="text-sm text-gray-500">Sudah Bayar</p><p class="text-2xl font-bold text-green-600">{{ $sudahBayar }}</p></div>
                <div class="bg-white shadow rounded p-4"><p class="text-sm text-gray-500">Sudah Lapor SPTPD</p><p class="text-2xl font-bold text-green-600">{{ $sudahLapor }}</p></div>
                <div class="bg-white shadow rounded p-4"><p class="text-sm text-gray-500">Menunggu Verifikasi</p><p class="text-2xl font-bold text-yellow-600">{{ $menunggu }}</p></div>
            </div>

            <!-- Antrean Verifikasi -->
            @if ($antrean->count())
                <div class="bg-white shadow rounded p-4">
                    <h3 class="font-semibold mb-3">Antrean Verifikasi Bukti</h3>
                    <div class="space-y-3">
                        @foreach ($antrean as $b)
                            <div class="border rounded p-3 flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <p class="font-semibold">{{ $b->masaPajak->wajibPajak->nama_objek }}</p>
                                    <p class="text-sm text-gray-600">{{ $b->jenis === 'bayar' ? 'Bayar' : 'Lapor' }} | {{ $b->tanggal_transaksi }} | {{ $b->nominal }}</p>
                                </div>
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.bukti.file', $b) }}" target="_blank" class="bg-gray-600 text-white px-3 py-1 rounded text-sm">Lihat Bukti</a>
                                    <form method="POST" action="{{ route('admin.bukti.verifikasi', $b) }}">@csrf<button class="bg-green-600 text-white px-3 py-1 rounded text-sm">Verifikasi</button></form>
                                    <form method="POST" action="{{ route('admin.bukti.tolak', $b) }}" class="flex gap-1">
                                        @csrf
                                        <input type="text" name="catatan_admin" placeholder="Alasan" required class="border rounded px-2 py-1 text-sm">
                                        <button class="bg-red-600 text-white px-3 py-1 rounded text-sm">Tolak</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Rekap -->
            <div class="bg-white shadow rounded p-4 overflow-x-auto">
                <h3 class="font-semibold mb-3">Rekap Kepatuhan Wajib Pajak</h3>
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-2 text-left">Nama Objek / NPWPD</th>
                            <th class="p-2 text-left">No WA</th>
                            <th class="p-2 text-left">Bayar</th>
                            <th class="p-2 text-left">Lapor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($masaList as $mp)
                            <tr class="border-t">
                                <td class="p-2">{{ $mp->wajibPajak->nama_objek }}<br><span class="text-xs text-gray-500">{{ $mp->wajibPajak->npwpd }}</span></td>
                                <td class="p-2">{{ $mp->wajibPajak->no_wa ?? '-' }}</td>
                                <td class="p-2">
                                    @php $sb=$mp->status_bayar; @endphp
                                    <span class="px-2 py-1 rounded text-xs {{ $sb=='terverifikasi'?'bg-green-100 text-green-800':($sb=='menunggu_verifikasi'?'bg-yellow-100 text-yellow-800':($sb=='ditolak'?'bg-red-100 text-red-800':'bg-gray-100 text-gray-800')) }}">{{ $sb }}</span>
                                    <div class="text-xs mt-1">JT: {{ \Carbon\Carbon::parse($mp->jadwal_bayar)->format('d M Y') }}</div>
                                    @if ($mp->wajibPajak->no_wa)
                                        <form method="POST" action="{{ route('admin.notifikasi.kirim-demo') }}" class="inline">@csrf
                                            <input type="hidden" name="masa_pajak_id" value="{{ $mp->id }}">
                                            <input type="hidden" name="jenis" value="bayar">
                                            <button class="text-blue-600 text-xs">Kirim WA Bayar</button>
                                        </form>
                                        <button onclick="navigator.clipboard.writeText('{{ url('/konfirmasi/'.$mp->token_bayar) }}')" class="text-gray-600 text-xs">Copy Link</button>
                                    @endif
                                </td>
                                <td class="p-2">
                                    @php $sl=$mp->status_lapor; @endphp
                                    <span class="px-2 py-1 rounded text-xs {{ $sl=='terverifikasi'?'bg-green-100 text-green-800':($sl=='menunggu_verifikasi'?'bg-yellow-100 text-yellow-800':($sl=='ditolak'?'bg-red-100 text-red-800':'bg-gray-100 text-gray-800')) }}">{{ $sl }}</span>
                                    <div class="text-xs mt-1">JT: {{ \Carbon\Carbon::parse($mp->jadwal_lapor)->format('d M Y') }}</div>
                                    @if ($mp->wajibPajak->no_wa)
                                        <form method="POST" action="{{ route('admin.notifikasi.kirim-demo') }}" class="inline">@csrf
                                            <input type="hidden" name="masa_pajak_id" value="{{ $mp->id }}">
                                            <input type="hidden" name="jenis" value="lapor">
                                            <button class="text-blue-600 text-xs">Kirim WA Lapor</button>
                                        </form>
                                        <button onclick="navigator.clipboard.writeText('{{ url('/konfirmasi/'.$mp->token_lapor) }}')" class="text-gray-600 text-xs">Copy Link</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
