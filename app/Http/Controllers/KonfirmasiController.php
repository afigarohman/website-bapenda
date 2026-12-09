<?php

namespace App\Http\Controllers;

use App\Models\Bukti;
use App\Models\MasaPajak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KonfirmasiController extends Controller
{
    private function findMasaPajak(string $token): array
    {
        $mp = MasaPajak::with(['wajibPajak', 'bukti'])
            ->where('token_bayar', $token)
            ->first();
        if ($mp) {
            return [$mp, 'bayar'];
        }
        $mp = MasaPajak::with(['wajibPajak', 'bukti'])
            ->where('token_lapor', $token)
            ->first();
        if ($mp) {
            return [$mp, 'lapor'];
        }
        abort(404);
    }

    public function show(string $token)
    {
        [$mp, $jenis] = $this->findMasaPajak($token);

        $status = $jenis === 'bayar' ? $mp->status_bayar : $mp->status_lapor;
        $lastBukti = $mp->bukti->where('jenis', $jenis)->sortByDesc('created_at')->first();

        return view('konfirmasi.show', compact('mp', 'jenis', 'status', 'lastBukti'));
    }

    public function store(Request $request, string $token)
    {
        [$mp, $jenis] = $this->findMasaPajak($token);

        $status = $jenis === 'bayar' ? $mp->status_bayar : $mp->status_lapor;
        if (in_array($status, ['terverifikasi', 'menunggu_verifikasi'])) {
            return redirect()->back()->with('info', 'Bukti sudah diterima/diproses, tidak dapat diunggah ulang.');
        }

        $rules = [
            'file_bukti' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ];
        if ($jenis === 'bayar') {
            $rules['tanggal_transaksi'] = 'required|date';
            $rules['nominal'] = 'required|numeric|min:0';
        } else {
            $rules['tanggal_transaksi'] = 'nullable|date';
            $rules['nominal'] = 'nullable|numeric|min:0';
        }

        $validated = $request->validate($rules);

        $path = $request->file('file_bukti')->store('bukti', 'local');

        Bukti::create([
            'masa_pajak_id' => $mp->id,
            'jenis' => $jenis,
            'file_path' => $path,
            'tanggal_transaksi' => $validated['tanggal_transaksi'] ?? null,
            'nominal' => $validated['nominal'] ?? null,
            'status' => 'menunggu',
        ]);

        if ($jenis === 'bayar') {
            $mp->status_bayar = 'menunggu_verifikasi';
        } else {
            $mp->status_lapor = 'menunggu_verifikasi';
        }
        $mp->save();

        return redirect()->to('/konfirmasi/' . $token)->with('success', 'Bukti berhasil diunggah, menunggu verifikasi admin.');
    }
}