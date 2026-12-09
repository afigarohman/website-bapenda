<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bukti;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VerifikasiController extends Controller
{
    public function lihatFile(Bukti $bukti)
    {
        if (!Storage::disk('local')->exists($bukti->file_path)) {
            abort(404);
        }
        return Storage::disk('local')->response($bukti->file_path);
    }

    public function verifikasi(Bukti $bukti, WhatsAppService $waService)
    {
        $bukti->status = 'terverifikasi';
        $bukti->verified_at = now();
        $bukti->catatan_admin = null;
        $bukti->save();

        $mp = $bukti->masaPajak;
        if ($bukti->jenis === 'bayar') {
            $mp->status_bayar = 'terverifikasi';
        } else {
            $mp->status_lapor = 'terverifikasi';
        }
        $mp->save();

        $jenisLabel = $bukti->jenis === 'bayar' ? 'pembayaran' : 'pelaporan SPTPD';
        $pesan = $waService->pesanTerverifikasi($mp, $jenisLabel);
        $waService->kirim($mp->wajibPajak, $mp, 'verifikasi_diterima', $pesan);

        return redirect()->back()->with('success', 'Bukti berhasil diverifikasi.');
    }

    public function tolak(Request $request, Bukti $bukti, WhatsAppService $waService)
    {
        $validated = $request->validate([
            'catatan_admin' => 'required|string|max:500',
        ]);

        $bukti->status = 'ditolak';
        $bukti->catatan_admin = $validated['catatan_admin'];
        $bukti->verified_at = now();
        $bukti->save();

        $mp = $bukti->masaPajak;
        $override = config('services.wa_link_override');
        $link = !empty($override) ? $override : url('/konfirmasi/' . ($bukti->jenis === 'bayar' ? $mp->token_bayar : $mp->token_lapor));
        if ($bukti->jenis === 'bayar') {
            $mp->status_bayar = 'ditolak';
        } else {
            $mp->status_lapor = 'ditolak';
        }
        $mp->save();

        $jenisLabel = $bukti->jenis === 'bayar' ? 'pembayaran' : 'pelaporan SPTPD';
        $pesan = $waService->pesanDitolak($mp, $jenisLabel, $validated['catatan_admin'], $link);
        $waService->kirim($mp->wajibPajak, $mp, 'verifikasi_ditolak', $pesan);

        return redirect()->back()->with('success', 'Bukti ditolak dan notifikasi dikirim.');
    }
}