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

        $token = trim((string) config('services.fonnte.token'));
        $endpoint = (string) config('services.fonnte.endpoint', 'https://api.fonnte.com/send');
        $statusKirim = 'simulasi';
        $responseApi = null;

        $templateKeyMap = [
            'pengingat_bayar' => 'pengingat_bayar',
            'pengingat_lapor' => 'pengingat_lapor',
            'verifikasi_diterima' => 'terverifikasi',
            'verifikasi_ditolak' => 'ditolak',
        ];
        $template = null;
        if (isset($templateKeyMap[$jenis])) {
            $template = \App\Models\WaTemplate::getOrCreateDefault($templateKeyMap[$jenis]);
        }

        $wp->no_wa = preg_replace('/[\s\-\+]/', '', (string) $wp->no_wa);
        if (str_starts_with($wp->no_wa, '08')) {
            $wp->no_wa = '628' . substr($wp->no_wa, 2);
        }

        if (empty($wp->no_wa)) {
            return null;
        }

        if (empty($token)) {
            $statusKirim = 'gagal';
            $responseApi = 'FONNTE_TOKEN belum dikonfigurasi / kosong';
        } else {
            $send = function (array $payload) use ($token, $endpoint) {
                return Http::asForm()
                    ->withHeaders(['Authorization' => $token])
                    ->timeout(15)
                    ->when(app()->isLocal(), fn ($http) => $http->withoutVerifying())
                    ->post($endpoint, $payload);
            };

            $payload = [
                'target' => $wp->no_wa,
                'message' => $pesan,
            ];
            if ($template && !empty($template->image_data)) {
                $payload['url'] = route('wa-template.media', $template->key);
            }

            try {
                $response = $send($payload);
                $json = $response->json();
                $success = $response->successful() && (($json['status'] ?? false) === true);
                if (!$success && isset($payload['url'])) {
                    // retry text only
                    unset($payload['url']);
                    $response = $send($payload);
                    $json = $response->json();
                    $success = $response->successful() && (($json['status'] ?? false) === true);
                    $responseApi = $response->body() . ' (fallback teks saja)';
                } else {
                    $responseApi = $response->body();
                }
                $statusKirim = $success ? 'berhasil' : 'gagal';
                if (!$success && empty($responseApi)) {
                    $responseApi = $response->body();
                }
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
        $template = \App\Models\WaTemplate::getOrCreateDefault('pengingat_bayar');
        $masa = $this->namaBulan($mp->bulan) . ' ' . $mp->tahun;
        $tanggal = $this->formatTanggal(Carbon::parse($mp->jadwal_bayar));
        $link = $this->linkKonfirmasi($mp->token_bayar);
        $vars = [
            '{nama_objek}' => $mp->wajibPajak->nama_objek,
            '{masa_pajak}' => $masa,
            '{tanggal_bayar}' => $tanggal,
            '{link}' => $link,
        ];
        return strtr($template->content, $vars);
    }

    public function pesanPengingatLapor(MasaPajak $mp): string
    {
        $template = \App\Models\WaTemplate::getOrCreateDefault('pengingat_lapor');
        $mp->loadMissing('wajibPajak');
        $masa = $this->namaBulan($mp->bulan) . ' ' . $mp->tahun;
        $tanggal = $this->formatTanggal(Carbon::parse($mp->jadwal_lapor));
        $link = $this->linkKonfirmasi($mp->token_lapor);
        $vars = [
            '{nama_objek}' => $mp->wajibPajak->nama_objek,
            '{masa_pajak}' => $masa,
            '{tanggal_lapor}' => $tanggal,
            '{link}' => $link,
        ];
        return strtr($template->content, $vars);
    }

    public function pesanTerverifikasi(MasaPajak $mp, string $jenis): string
    {
        $template = \App\Models\WaTemplate::getOrCreateDefault('terverifikasi');
        $mp->loadMissing('wajibPajak');
        $masa = $this->namaBulan($mp->bulan) . ' ' . $mp->tahun;
        $vars = [
            '{nama_objek}' => $mp->wajibPajak->nama_objek,
            '{masa_pajak}' => $masa,
            '{jenis}' => $jenis,
        ];
        return strtr($template->content, $vars);
    }

    public function pesanDitolak(MasaPajak $mp, string $jenis, string $catatan, string $link): string
    {
        $template = \App\Models\WaTemplate::getOrCreateDefault('ditolak');
        $mp->loadMissing('wajibPajak');
        $masa = $this->namaBulan($mp->bulan) . ' ' . $mp->tahun;
        $vars = [
            '{nama_objek}' => $mp->wajibPajak->nama_objek,
            '{masa_pajak}' => $masa,
            '{jenis}' => $jenis,
            '{catatan}' => $catatan,
            '{link}' => $link,
        ];
        return strtr($template->content, $vars);
    }
}
