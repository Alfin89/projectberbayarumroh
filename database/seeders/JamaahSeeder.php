<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Jamaah;
use App\Models\Paket;

class JamaahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $packages = Paket::all();
        
        if ($packages->count() == 0) {
            return;
        }

        // Create jamaah registrations
        for ($i = 1; $i <= 25; $i++) {
            $package = $packages->random();
            
            Jamaah::create([
                'paket_id' => $package->id,
                'nama_lengkap' => 'Jamaah ' . $i,
                'email' => 'jamaah' . $i . '@example.com',
                'phone' => '0812345678' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'alamat' => 'Jl. Jamaah ' . $i . ' No. ' . $i . ', Jakarta',
                'jenis_kelamin' => rand(0, 1) ? 'L' : 'P',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => now()->subYears(rand(25, 60))->subMonths(rand(1, 12))->subDays(rand(1, 30)),
                'no_ktp' => '12345678901234' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'no_passport' => 'P1234567' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'status_pendaftaran' => ['pending', 'approved', 'rejected'][rand(0, 2)],
                'tanggal_daftar' => now()->subDays(rand(1, 30)),
                'keterangan' => rand(0, 1) ? 'Catatan untuk jamaah ' . $i : null,
            ]);
        }
    }
}
