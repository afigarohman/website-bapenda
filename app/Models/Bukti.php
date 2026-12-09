<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bukti extends Model
{
    use HasFactory;

    protected $table = 'bukti';

    protected $fillable = [
        'masa_pajak_id',
        'jenis',
        'file_path',
        'tanggal_transaksi',
        'nominal',
        'status',
        'catatan_admin',
        'verified_at',
    ];

    protected $casts = [
        'tanggal_transaksi' => 'date',
        'nominal' => 'decimal:2',
        'verified_at' => 'datetime',
    ];

    public function masaPajak(): BelongsTo
    {
        return $this->belongsTo(MasaPajak::class);
    }
}