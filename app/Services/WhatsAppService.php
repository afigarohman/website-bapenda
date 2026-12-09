<?php

namespace App\Services;

use App\Models\MasaPajak;
use App\Models\NotifikasiLog;
use App\Models\WajibPajak;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    private function namaBulan(int $bulan): string
    {
        $bulanId = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        return $bulanId[$bulan] ?? '';
    }

    private function linkKonfirmasi(string $token): string
    {
        $override = config('services.wa_link_override');
        if (!empty($override)) {
            return $override;
        }
        return url('/konfirmasi/' . $token);
    }
    private function formatTanggal(Carbon $tanggal): string
    {
        return $tanggal->day . ' ' . $this->namaBulan($tanggal->month) . ' ' . $tanggal->year;
    }

    public function kirim(WajibPajak $wp, ?MasaPajak $masaPajak, string $jenis, string $pesan): ?NotifikasiLog
    {
        if (empty($wp->no_wa)) {
            return null;
        }

        $token = config('services.fonnte.token');
        $statusKirim = 'simulasi';
        $responseApi = null;

        if (empty($token)) {
            $statusKirim = 'simulasi';
            $responseApi = 'FONNTE_TOKEN belum diisi (mode simulasi)';
        } else {
            try {
                $response = Http::withHeaders(['Authorization' => $token])
                    ->timeout(15)
                    ->when(app()->isLocal(), fn ($http) => $http->withoutVerifying())
                    ->post('https://api.fonnte.com/send', [
                        'target' => $wp->no_wa,
                        'message' => $pesan,
                    ]);
                $body = $response->body();
                $json = $response->json();
                $success = $response->successful() && (isset($json['status']) ? $json['status'] === true : false);
                $statusKirim = $success ? 'berhasil' : 'gagal';
                $responseApi = $body;
            } catch (\Throwable $e) {
                $statusKirim = 'gagal';
                $responseApi = $e->getMessage();
            }
        }

        return NotifikasiLog::create([
            'wajib_pajak_id' => $wp->id,
            'masa_pajak_id' => $masaPajak?->id,
            'jenis' => $jenis,
            'nomor_tujuan' => $wp->no_wa,
            'pesan' => $pesan,
            'status_kirim' => $statusKirim,
            'response_api' => $responseApi,
        ]);
    }

    public function pesanPengingatBayar(MasaPajak $mp): string
    {
        $mp->loadMissing('wajibPajak');
        $masa = $this->namaBulan($mp->bulan) . ' ' . $mp->tahun;
        $tanggal = $this->formatTanggal(Carbon::parse($mp->jadwal_bayar));
        $link = url('/konfirmasi/' . $mp->token_bayar);
        return "Yth. Pengelola {$mp->wajibPajak->nama_objek},\n\nKami mengingatkan bahwa batas pembayaran PBJT Makanan dan Minuman (PB1) masa pajak {$masa} jatuh pada {$tanggal}.\n\nJika sudah membayar, silakan konfirmasi dan unggah bukti pembayaran melalui tautan berikut:\n{$link}\n\nTerima kasih atas kepatuhan Anda.\nBapenda Kota Madiun";
    }

    public function pesanPengingatLapor(MasaPajak $mp): string
    {
        $mp->loadMissing('wajibPajak');
        $masa = $this->namaBulan($mp->bulan) . ' ' . $mp->tahun;
        $tanggal = $this->formatTanggal(Carbon::parse($mp->jadwal_lapor));
        $link = url('/konfirmasi/' . $mp->token_lapor);
        return "Yth. Pengelola {$mp->wajibPajak->nama_objek},\n\nKami mengingatkan bahwa batas pelaporan SPTPD PBJT Makanan dan Minuman masa pajak {$masa} jatuh pada {$tanggal}.\n\nJika sudah melapor, silakan konfirmasi dan unggah bukti pelaporan melalui tautan berikut:\n{$link}\n\nTerima kasih atas kepatuhan Anda.\nBapenda Kota Madiun";
    }

    public function pesanTerverifikasi(MasaPajak $mp, string $jenis): string
    {
        $mp->loadMissing('wajibPajak');
        $masa = $this->namaBulan($mp->bulan) . ' ' . $mp->tahun;
        return "Yth. Pengelola {$mp->wajibPajak->nama_objek},\n\nBukti {$jenis} PBJT Makanan dan Minuman masa pajak {$masa} telah kami terima dan diverifikasi.\n\nTerima kasih.\nBapenda Kota Madiun";
    }

    public function pesanDitolak(MasaPajak $mp, string $jenis, string $catatan, string $link): string
    {
        $mp->loadMissing('wajibPajak');
        $masa = $this->namaBulan($mp->bulan) . ' ' . $mp->tahun;
        return "Yth. Pengelola {$mp->wajibPajak->nama_objek},\n\nBukti {$jenis} masa pajak {$masa} belum dapat kami terima.\nAlasan: {$catatan}\n\nMohon unggah ulang bukti yang sesuai melalui tautan berikut:\n{$link}\n\nBapenda Kota Madiun";
    }
}
