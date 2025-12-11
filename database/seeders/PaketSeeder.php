<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Paket;

class PaketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create umroh packages
        for ($i = 1; $i <= 10; $i++) {
            Paket::create([
                'nama_paket' => 'Paket Umroh ' . $i,
                'jenis_paket' => 'umroh',
                'harga' => rand(25000000, 35000000),
                'durasi' => '10 Hari 9 Malam',
                'keberangkatan' => now()->addMonths($i),
                'kuota' => 30,
                'tersedia' => rand(5, 25),
                'deskripsi' => 'Paket umroh eksklusif dengan fasilitas lengkap. Termasuk tiket pesawat, akomodasi, makanan, dan pemandu ibadah berpengalaman.',
                'fasilitas' => 'Tiket pesawat PP, Hotel bintang 4/5, Makan 3x sehari, Transportasi, Visa, Airport tax, Asuransi, Pemandu ibadah',
                'status' => 'aktif',
            ]);
        }

        // Create haji packages
        for ($i = 1; $i <= 5; $i++) {
            Paket::create([
                'nama_paket' => 'Paket Haji ' . $i,
                'jenis_paket' => 'haji',
                'harga' => rand(40000000, 55000000),
                'durasi' => '15 Hari 14 Malam',
                'keberangkatan' => now()->addMonths($i + 5),
                'kuota' => 20,
                'tersedia' => rand(3, 15),
                'deskripsi' => 'Paket haji khusus dengan fasilitas premium. Termasuk tiket pesawat, akomodasi, makanan, dan pemandu ibadah berpengalaman.',
                'fasilitas' => 'Tiket pesawat PP, Hotel bintang 5, Makan 3x sehari, Transportasi, Visa, Airport tax, Asuransi, Pemandu ibadah, Kain kafan, Batu aqiqah',
                'status' => 'aktif',
            ]);
        }
    }
}
