<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SI-PINTAR PBJT — Bapenda Kota Madiun</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="max-w-md mx-auto p-4">
        <h1 class="text-xl font-bold text-center text-blue-700 mb-4">SI-PINTAR PBJT — Bapenda Kota Madiun</h1>

        @php
            $bulanId = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
            $masa = $bulanId[$mp->bulan] . ' ' . $mp->tahun;
            $jenisLabel = $jenis === 'bayar' ? 'Pembayaran PBJT' : 'Pelaporan SPTPD';
            $jatuhTempo = $jenis === 'bayar' ? $mp->jadwal_bayar : $mp->jadwal_lapor;
        @endphp

        <div class="bg-white rounded shadow p-4 mb-4">
            <p><span class="font-semibold">Nama Objek Pajak:</span> {{ $mp->wajibPajak->nama_objek }}</p>
            <p><span class="font-semibold">NPWPD:</span> {{ $mp->wajibPajak->npwpd }}</p>
            <p><span class="font-semibold">Masa Pajak:</span> {{ $masa }}</p>
            <p><span class="font-semibold">Jenis Konfirmasi:</span> {{ $jenisLabel }}</p>
            <p><span class="font-semibold">Jatuh Tempo:</span> {{ \Carbon\Carbon::parse($jatuhTempo)->format('d') }} {{ $bulanId[\Carbon\Carbon::parse($jatuhTempo)->month] }} {{ \Carbon\Carbon::parse($jatuhTempo)->year }}</p>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-3">{{ session('success') }}</div>
        @endif
        @if (session('info'))
            <div class="bg-blue-100 text-blue-800 p-3 rounded mb-3">{{ session('info') }}</div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-800 p-3 rounded mb-3">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($status === 'terverifikasi')
            <div class="bg-green-100 text-green-800 p-3 rounded">Bukti Anda telah terverifikasi. Terima kasih atas kepatuhan Anda.</div>
        @elseif ($status === 'menunggu_verifikasi')
            <div class="bg-yellow-100 text-yellow-800 p-3 rounded">Bukti telah diterima dan sedang menunggu verifikasi admin Bapenda.</div>
        @elseif ($status === 'ditolak')
            <div class="bg-red-100 text-red-800 p-3 rounded mb-3">
                Bukti ditolak. Alasan: {{ $lastBukti?->catatan_admin }}
            </div>
            <form action="{{ route('konfirmasi.store', $token) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded shadow p-4">
                @csrf
                <div class="mb-3">
                    <label class="block font-semibold mb-1">File Bukti (PDF/JPG/PNG, max 2MB)</label>
                    <input type="file" name="file_bukti" required class="w-full">
                </div>
                @if ($jenis === 'bayar')
                    <div class="mb-3">
                        <label class="block font-semibold mb-1">Tanggal Transaksi</label>
                        <input type="date" name="tanggal_transaksi" required class="w-full border rounded p-2">
                    </div>
                    <div class="mb-3">
                        <label class="block font-semibold mb-1">Nominal (Rp)</label>
                        <input type="number" step="0.01" min="0" name="nominal" required class="w-full border rounded p-2">
                    </div>
                @else
                    <div class="mb-3">
                        <label class="block font-semibold mb-1">Tanggal Transaksi (opsional)</label>
                        <input type="date" name="tanggal_transaksi" class="w-full border rounded p-2">
                    </div>
                    <div class="mb-3">
                        <label class="block font-semibold mb-1">Nominal (Rp, opsional)</label>
                        <input type="number" step="0.01" min="0" name="nominal" class="w-full border rounded p-2">
                    </div>
                @endif
                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded font-semibold">Kirim Bukti</button>
            </form>
        @else
            <form action="{{ route('konfirmasi.store', $token) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded shadow p-4">
                @csrf
                <div class="mb-3">
                    <label class="block font-semibold mb-1">File Bukti (PDF/JPG/PNG, max 2MB)</label>
                    <input type="file" name="file_bukti" required class="w-full">
                </div>
                @if ($jenis === 'bayar')
                    <div class="mb-3">
                        <label class="block font-semibold mb-1">Tanggal Transaksi</label>
                        <input type="date" name="tanggal_transaksi" required class="w-full border rounded p-2">
                    </div>
                    <div class="mb-3">
                        <label class="block font-semibold mb-1">Nominal (Rp)</label>
                        <input type="number" step="0.01" min="0" name="nominal" required class="w-full border rounded p-2">
                    </div>
                @else
                    <div class="mb-3">
                        <label class="block font-semibold mb-1">Tanggal Transaksi (opsional)</label>
                        <input type="date" name="tanggal_transaksi" class="w-full border rounded p-2">
                    </div>
                    <div class="mb-3">
                        <label class="block font-semibold mb-1">Nominal (Rp, opsional)</label>
                        <input type="number" step="0.01" min="0" name="nominal" class="w-full border rounded p-2">
                    </div>
                @endif
                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded font-semibold">Kirim Bukti</button>
            </form>
        @endif
    </div>
</body>
</html>
