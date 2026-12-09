<?php

namespace App\Console\Commands;

use App\Services\JadwalService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class BuatMasaPajakCommand extends Command
{
    protected $signature = 'masa-pajak:buat {--bulan=} {--tahun=}';
    protected $description = 'Generate masa pajak untuk bulan tertentu (default bulan lalu)';

    public function handle(JadwalService $jadwalService): int
    {
        $bulan = $this->option('bulan');
        $tahun = $this->option('tahun');

        if (empty($bulan)) {
            $prev = Carbon::now('Asia/Jakarta')->subMonth();
            $bulan = (int) $prev->month;
            $tahun = (int) $prev->year;
        } else {
            $bulan = (int) $bulan;
            $tahun = (int) ($tahun ?: Carbon::now('Asia/Jakarta')->year);
        }

        $created = $jadwalService->generateMasaPajak($bulan, $tahun);
        $this->info("Masa pajak bulan {$bulan}/{$tahun}: {$created} record baru dibuat.");
        return self::SUCCESS;
    }
}