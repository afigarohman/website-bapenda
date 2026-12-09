<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotifikasiLog extends Model
{
    use HasFactory;

    protected $table = 'notifikasi_log';

    protected $fillable = [
        'wajib_pajak_id',
        'masa_pajak_id',
        'jenis',
        'nomor_tujuan',
        'pesan',
        'status_kirim',
        'response_api',
    ];

    public function wajibPajak(): BelongsTo
    {
        return $this->belongsTo(WajibPajak::class);
    }

    public function masaPajak(): BelongsTo
    {
        return $this->belongsTo(MasaPajak::class);
    }
}