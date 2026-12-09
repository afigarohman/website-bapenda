<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WajibPajak extends Model
{
    use HasFactory;

    protected $table = 'wajib_pajak';

    protected $fillable = [
        'nama_objek',
        'nama_pemilik',
        'npwpd',
        'jenis_usaha',
        'no_wa',
        'alamat',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function masaPajak(): HasMany
    {
        return $this->hasMany(MasaPajak::class);
    }

    public function notifikasiLog(): HasMany
    {
        return $this->hasMany(NotifikasiLog::class);
    }
}