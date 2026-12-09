<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HariLibur;
use App\Services\JadwalService;
use Illuminate\Http\Request;

class HariLiburController extends Controller
{
    public function index()
    {
        $hariLibur = HariLibur::orderBy('tanggal', 'asc')->get();
        return view('admin.hari-libur.index', compact('hariLibur'));
    }

    public function store(Request $request, JadwalService $jadwalService)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date|unique:hari_libur,tanggal',
            'keterangan' => 'required|string|max:255',
        ]);
        HariLibur::create($validated);
        $jadwalService->sinkronkanJadwalMasaPajak();
        return redirect()->back()->with('success', 'Hari libur berhasil ditambahkan.');
    }

    public function destroy(HariLibur $hariLibur, JadwalService $jadwalService)
    {
        $hariLibur->delete();
        $jadwalService->sinkronkanJadwalMasaPajak();
        return redirect()->back()->with('success', 'Hari libur berhasil dihapus.');
    }
}