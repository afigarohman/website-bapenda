<?php

namespace Database\Seeders;

use App\Models\HariLibur;
use App\Models\User;
use App\Models\WajibPajak;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@bapenda.go.id'],
            [
                'name' => 'Admin Bapenda Madiun',
                'password' => Hash::make('password123'),
            ]
        );

        $data = [
            ['Aloha', 'Budi Santoso', 'P.2.0001.01.01', 'Kafe', '6282131961830', 'Jl. Pahlawan No. 10, Madiun'],
            ['Chattime', 'Siti Aminah', 'P.2.0002.01.01', 'Minuman', null, 'Sun City Mall Madiun'],
            ['Hurricane', 'Andi Wijaya', 'P.2.0003.01.01', 'Restoran', null, 'Jl. Cokroaminoto No. 25, Madiun'],
            ['Umayumcha', 'Dewi Lestari', 'P.2.0004.01.01', 'Kafe', null, 'Jl. Dr. Sutomo No. 12, Madiun'],
            ['Warung Enggal', 'Hendra Pratama', 'P.2.0005.01.01', 'Rumah Makan', null, 'Jl. Diponegoro No. 40, Madiun'],
            ['Kopi Kenangan Madiun', 'Rina Kusuma', 'P.2.0006.01.01', 'Kafe', null, 'Jl. Panglima Sudirman No. 5, Madiun'],
        ];

        foreach ($data as [$nama, $pemilik, $npwpd, $jenis, $wa, $alamat]) {
            WajibPajak::firstOrCreate(
                ['npwpd' => $npwpd],
                [
                    'nama_objek' => $nama,
                    'nama_pemilik' => $pemilik,
                    'jenis_usaha' => $jenis,
                    'no_wa' => $wa,
                    'alamat' => $alamat,
                    'is_active' => true,
                ]
            );
        }

        $libur = [
            ['2027-01-01', 'Tahun Baru 2027'],
            ['2027-08-17', 'HUT RI ke-82'],
            ['2027-12-25', 'Hari Raya Natal'],
            ['2026-12-25', 'Hari Raya Natal 2026'],
        ];

        foreach ($libur as [$tanggal, $ket]) {
            HariLibur::firstOrCreate(
                ['tanggal' => $tanggal],
                ['keterangan' => $ket]
            );
        }
    }
}