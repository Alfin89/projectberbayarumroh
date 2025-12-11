<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Gallery;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create gallery images
        for ($i = 1; $i <= 30; $i++) {
            Gallery::create([
                'title' => 'Gambar Gallery ' . $i,
                'description' => 'Deskripsi dari gambar gallery ' . $i . '. Ini adalah contoh deskripsi untuk gambar dalam gallery.',
                'image' => 'gallery-' . $i . '.jpg', // Adding the required image field
                'kategori' => ['umroh', 'haji', 'fasilitas', 'kegiatan'][rand(0, 3)],
                'status' => 'aktif',
            ]);
        }
    }
}
