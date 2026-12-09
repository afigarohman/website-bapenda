<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WajibPajak;
use Illuminate\Http\Request;

class WajibPajakController extends Controller
{
    private function normalizeWa(?string $no): ?string
    {
        if (empty($no)) return null;
        $no = preg_replace('/[\s\-\+]/', '', $no);
        if (str_starts_with($no, '08')) {
            $no = '628' . substr($no, 2);
        }
        return $no;
    }

    public function index(Request $request)
    {
        $q = $request->query('q');
        $wps = WajibPajak::query()
            ->when($q, fn ($query) => $query->where('nama_objek', 'like', "%{$q}%")
                ->orWhere('nama_pemilik', 'like', "%{$q}%")
                ->orWhere('npwpd', 'like', "%{$q}%"))
            ->orderBy('nama_objek')
            ->paginate(15);
        return view('admin.wajib-pajak.index', compact('wps', 'q'));
    }

    public function create()
    {
        return view('admin.wajib-pajak.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_objek' => 'required|string|max:255',
            'nama_pemilik' => 'required|string|max:255',
            'npwpd' => 'required|string|max:255|unique:wajib_pajak,npwpd',
            'jenis_usaha' => 'required|string|max:255',
            'no_wa' => 'nullable|string|max:30',
            'alamat' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        $validated['no_wa'] = $this->normalizeWa($validated['no_wa'] ?? null);
        $validated['is_active'] = $request->boolean('is_active', true);
        WajibPajak::create($validated);
        return redirect()->route('admin.wajib-pajak.index')->with('success', 'Wajib pajak berhasil ditambahkan.');
    }

    public function edit(WajibPajak $wajibPajak)
    {
        return view('admin.wajib-pajak.edit', compact('wajibPajak'));
    }

    public function update(Request $request, WajibPajak $wajibPajak)
    {
        $validated = $request->validate([
            'nama_objek' => 'required|string|max:255',
            'nama_pemilik' => 'required|string|max:255',
            'npwpd' => 'required|string|max:255|unique:wajib_pajak,npwpd,' . $wajibPajak->id,
            'jenis_usaha' => 'required|string|max:255',
            'no_wa' => 'nullable|string|max:30',
            'alamat' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        $validated['no_wa'] = $this->normalizeWa($validated['no_wa'] ?? null);
        $validated['is_active'] = $request->boolean('is_active');
        $wajibPajak->update($validated);
        return redirect()->route('admin.wajib-pajak.index')->with('success', 'Wajib pajak berhasil diperbarui.');
    }

    public function destroy(WajibPajak $wajibPajak)
    {
        $wajibPajak->delete();
        return redirect()->route('admin.wajib-pajak.index')->with('success', 'Wajib pajak berhasil dihapus.');
    }
}