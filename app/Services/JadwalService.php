<?php

namespace App\Services;

use App\Models\HariLibur;
use App\Models\MasaPajak;
use App\Models\WajibPajak;
use Carbon\Carbon;
use Illuminate\Support\Str;

class JadwalService
{
    public function geserHariLibur(Carbon $tanggal): Carbon
    {
        while ($tanggal->isWeekend() || HariLibur::whereDate('tanggal', $tanggal->toDateString())->exists()) {
            $tanggal = $tanggal->copy()->addDay();
        }
        return $tanggal;
    }

    public function sinkronkanJadwalMasaPajak(): int
    {
        $count = 0;
        foreach (MasaPajak::where(function ($q) {
            $q->where('status_bayar', '!=', 'terverifikasi')
              ->orWhere('status_lapor', '!=', 'terverifikasi');
        })->get() as $mp) {
            $nextMonth = $mp->bulan === 12 ? 1 : $mp->bulan + 1;
            $nextYear = $mp->bulan === 12 ? $mp->tahun + 1 : $mp->tahun;
            $mp->jadwal_bayar = $this->geserHariLibur(Carbon::create($nextYear, $nextMonth, 10))->toDateString();
            $mp->jadwal_lapor = $this->geserHariLibur(Carbon::create($nextYear, $nextMonth, 15))->toDateString();
            $mp->save();
            $count++;
        }
        return $count;
    }
    public function generateMasaPajak(int $bulan, int $tahun): int
    {
        $count = 0;
        foreach (WajibPajak::where('is_active', true)->get() as $wp) {
            $exists = MasaPajak::where('wajib_pajak_id', $wp->id)
                ->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->exists();
            if ($exists) {
                continue;
            }

            $nextMonth = $bulan === 12 ? 1 : $bulan + 1;
            $nextYear = $bulan === 12 ? $tahun + 1 : $tahun;

            $bayar = $this->geserHariLibur(Carbon::create($nextYear, $nextMonth, 10));
            $lapor = $this->geserHariLibur(Carbon::create($nextYear, $nextMonth, 15));

            MasaPajak::create([
                'wajib_pajak_id' => $wp->id,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'jadwal_bayar' => $bayar->toDateString(),
                'jadwal_lapor' => $lapor->toDateString(),
                'status_bayar' => 'belum',
                'status_lapor' => 'belum',
                'token_bayar' => Str::random(64),
                'token_lapor' => Str::random(64),
            ]);
            $count++;
        }
        return $count;
    }
}