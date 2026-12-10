<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaTemplate extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'name', 'content', 'default_content', 'description', 'image_data', 'image_mime', 'image_name', 'content_html'];

    public static function defaults(): array
    {
        return [
            'pengingat_bayar' => [
                'name' => 'Pengingat Bayar',
                'description' => 'Pengingat batas pembayaran PBJT',
                'content' => "Yth. Pengelola {nama_objek},\n\nKami mengingatkan bahwa batas pembayaran PBJT Makanan dan Minuman (PB1) masa pajak {masa_pajak} jatuh pada {tanggal_bayar}.\n\nJika sudah membayar, silakan konfirmasi dan unggah bukti pembayaran melalui tautan berikut:\n{link}\n\nTerima kasih atas kepatuhan Anda.\nBapenda Kota Madiun",
            ],
            'pengingat_lapor' => [
                'name' => 'Pengingat Lapor',
                'description' => 'Pengingat batas pelaporan SPTPD',
                'content' => "Yth. Pengelola {nama_objek},\n\nKami mengingatkan bahwa batas pelaporan SPTPD PBJT Makanan dan Minuman masa pajak {masa_pajak} jatuh pada {tanggal_lapor}.\n\nJika sudah melapor, silakan konfirmasi dan unggah bukti pelaporan melalui tautan berikut:\n{link}\n\nTerima kasih atas kepatuhan Anda.\nBapenda Kota Madiun",
            ],
            'terverifikasi' => [
                'name' => 'Verifikasi Diterima',
                'description' => 'Notifikasi bukti diterima & diverifikasi',
                'content' => "Yth. Pengelola {nama_objek},\n\nBukti {jenis} PBJT Makanan dan Minuman masa pajak {masa_pajak} telah kami terima dan diverifikasi.\n\nTerima kasih.\nBapenda Kota Madiun",
            ],
            'ditolak' => [
                'name' => 'Verifikasi Ditolak',
                'description' => 'Notifikasi bukti ditolak',
                'content' => "Yth. Pengelola {nama_objek},\n\nBukti {jenis} masa pajak {masa_pajak} belum dapat kami terima.\nAlasan: {catatan}\n\nMohon unggah ulang bukti yang sesuai melalui tautan berikut:\n{link}\n\nBapenda Kota Madiun",
            ],
        ];
    }

    public static function getOrCreateDefault(string $key): self
    {
        $defaults = self::defaults();
        $def = $defaults[$key] ?? ['name' => $key, 'description' => null, 'content' => ''];
        return self::firstOrCreate(
            ['key' => $key],
            [
                'name' => $def['name'],
                'content' => $def['content'],
                'default_content' => $def['content'],
                'description' => $def['description'],
            ]
        );
    }
}