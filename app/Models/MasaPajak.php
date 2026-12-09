<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasaPajak extends Model
{
    use HasFactory;

    protected $table = 'masa_pajak';

    protected $fillable = [
        'wajib_pajak_id',
        'bulan',
        'tahun',
        'jadwal_bayar',
        'jadwal_lapor',
        'status_bayar',
        'status_lapor',
        'token_bayar',
        'token_lapor',
    ];

    protected $casts = [
        'jadwal_bayar' => 'date',
        'jadwal_lapor' => 'date',
    ];

    public function wajibPajak(): BelongsTo
    {
        return $this->belongsTo(WajibPajak::class);
    }

    public function bukti(): HasMany
    {
        return $this->hasMany(Bukti::class);
    }

    public function notifikasiLog(): HasMany
    {
        return $this->hasMany(NotifikasiLog::class);
    }
}