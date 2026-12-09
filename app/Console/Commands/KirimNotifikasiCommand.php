<?php

namespace App\Console\Commands;

use App\Models\MasaPajak;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class KirimNotifikasiCommand extends Command
{
    protected $signature = 'notifikasi:kirim';
    protected $description = 'Kirim notifikasi pengingat bayar/lapor yang jatuh tempo hari ini';

    public function handle(WhatsAppService $wa): int
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        $processed = 0;

        $bayarList = MasaPajak::whereDate('jadwal_bayar', $today)
            ->where('status_bayar', 'belum')
            ->get();
        foreach ($bayarList as $mp) {
            $mp->loadMissing('wajibPajak');
            $pesan = $wa->pesanPengingatBayar($mp);
            $wa->kirim($mp->wajibPajak, $mp, 'pengingat_bayar', $pesan);
            $processed++;
        }

        $laporList = MasaPajak::whereDate('jadwal_lapor', $today)
            ->where('status_lapor', 'belum')
            ->get();
        foreach ($laporList as $mp) {
            $mp->loadMissing('wajibPajak');
            $pesan = $wa->pesanPengingatLapor($mp);
            $wa->kirim($mp->wajibPajak, $mp, 'pengingat_lapor', $pesan);
            $processed++;
        }

        $this->info("Notifikasi diproses: {$processed}");
        return self::SUCCESS;
    }
}