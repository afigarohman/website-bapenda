<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bukti;
use App\Models\MasaPajak;
use App\Models\WajibPajak;
use App\Services\JadwalService;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $latest = MasaPajak::orderByDesc('tahun')->orderByDesc('bulan')->first();
        $bulan = (int) ($request->query('bulan', $latest?->bulan ?? Carbon::now('Asia/Jakarta')->subMonth()->month));
        $tahun = (int) ($request->query('tahun', $latest?->tahun ?? Carbon::now('Asia/Jakarta')->subMonth()->year));

        $masaList = MasaPajak::with(['wajibPajak', 'bukti'])
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->get()
            ->sortBy(fn ($m) => $m->wajibPajak->nama_objek)
            ->values();

        $totalWpAktif = WajibPajak::where('is_active', true)->count();
        $sudahBayar = $masaList->where('status_bayar', 'terverifikasi')->count();
        $sudahLapor = $masaList->where('status_lapor', 'terverifikasi')->count();
        $menunggu = Bukti::where('status', 'menunggu')->count();

        $antrean = Bukti::with(['masaPajak.wajibPajak'])
            ->where('status', 'menunggu')
            ->latest()
            ->get();

        return view('dashboard', compact('masaList', 'bulan', 'tahun', 'totalWpAktif', 'sudahBayar', 'sudahLapor', 'menunggu', 'antrean'));
    }

    public function generateMasaPajak(Request $request, JadwalService $jadwalService)
    {
        $validated = $request->validate([
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2024|max:2030',
        ]);
        $created = $jadwalService->generateMasaPajak($validated['bulan'], $validated['tahun']);
        return redirect()->back()->with('success', "Generate masa pajak selesai: {$created} record baru dibuat.");
    }

    public function kirimNotifikasiDemo(Request $request, WhatsAppService $waService)
    {
        $processed = 0;

        if ($request->filled('masa_pajak_id') && $request->filled('jenis')) {
            $mp = MasaPajak::with('wajibPajak')->findOrFail($request->masa_pajak_id);
            $jenis = $request->jenis;
            if ($jenis === 'bayar' && $mp->status_bayar !== 'terverifikasi') {
                $waService->kirim($mp->wajibPajak, $mp, 'pengingat_bayar', $waService->pesanPengingatBayar($mp));
                $processed++;
            }
            if ($jenis === 'lapor' && $mp->status_lapor !== 'terverifikasi') {
                $waService->kirim($mp->wajibPajak, $mp, 'pengingat_lapor', $waService->pesanPengingatLapor($mp));
                $processed++;
            }
        } else {
            $bulan = (int) $request->input('bulan', Carbon::now('Asia/Jakarta')->month);
            $tahun = (int) $request->input('tahun', Carbon::now('Asia/Jakarta')->year);
            $list = MasaPajak::with('wajibPajak')->where('bulan', $bulan)->where('tahun', $tahun)->get();
            foreach ($list as $mp) {
                if (in_array($mp->status_bayar, ['belum', 'ditolak'])) {
                    $waService->kirim($mp->wajibPajak, $mp, 'pengingat_bayar', $waService->pesanPengingatBayar($mp));
                    $processed++;
                }
                if (in_array($mp->status_lapor, ['belum', 'ditolak'])) {
                    $waService->kirim($mp->wajibPajak, $mp, 'pengingat_lapor', $waService->pesanPengingatLapor($mp));
                    $processed++;
                }
            }
        }

        return redirect()->back()->with('success', "Notifikasi demo diproses: {$processed}.");
    }
}