<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $settings = [
            // Home Page Settings
            [
                'key' => 'home_hero_title',
                'value' => 'Pelayanan Umroh & Haji Terbaik',
                'description' => 'Judul utama di hero section halaman home'
            ],
            [
                'key' => 'home_hero_subtitle',
                'value' => 'Kami menyediakan paket umroh dan haji dengan fasilitas lengkap, pelayanan profesional, dan harga terjangkau untuk memudahkan ibadah Anda.',
                'description' => 'Subjudul di hero section halaman home'
            ],
            [
                'key' => 'home_hero_image',
                'value' => 'https://images.unsplash.com/photo-1564769662533-4f00a87547ef?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80',
                'description' => 'URL gambar untuk hero section halaman home'
            ],
            [
                'key' => 'home_featured_packages_title',
                'value' => 'Paket Unggulan',
                'description' => 'Judul section paket unggulan'
            ],
            [
                'key' => 'home_featured_packages_subtitle',
                'value' => 'Paket umroh dan haji terbaik dengan fasilitas lengkap',
                'description' => 'Subjudul section paket unggulan'
            ],
            [
                'key' => 'home_stats_title',
                'value' => 'Statistik Kami',
                'description' => 'Judul section statistik'
            ],
            [
                'key' => 'home_stats_subtitle',
                'value' => 'Pengalaman dan kepercayaan dari ribuan jamaah',
                'description' => 'Subjudul section statistik'
            ],
            [
                'key' => 'home_jamaah_terlayani',
                'value' => '5000',
                'description' => 'Jumlah jamaah terlayani'
            ],
            [
                'key' => 'home_tahun_pengalaman',
                'value' => '10',
                'description' => 'Tahun pengalaman'
            ],
            [
                'key' => 'home_destinasi',
                'value' => '20',
                'description' => 'Jumlah destinasi'
            ],
            [
                'key' => 'site_primary_color',
                'value' => '#22C55E',
                'description' => 'Warna utama situs (hijau islami)'
            ],
            [
                'key' => 'site_secondary_color',
                'value' => '#F59E0B',
                'description' => 'Warna sekunder situs (emas)'
            ],
            [
                'key' => 'site_accent_color',
                'value' => '#10B981',
                'description' => 'Warna aksen situs'
            ],
            [
                'key' => 'site_name',
                'value' => 'Umroh Management',
                'description' => 'Nama situs'
            ],
            [
                'key' => 'site_description',
                'value' => 'Penyelenggara ibadah umroh dan haji terpercaya',
                'description' => 'Deskripsi singkat situs'
            ],
            [
                'key' => 'site_contact_address',
                'value' => 'Jl. Contoh Alamat No. 123, Jakarta, Indonesia 12345',
                'description' => 'Alamat kontak'
            ],
            [
                'key' => 'site_contact_phone',
                'value' => '(021) 12345678',
                'description' => 'Nomor telepon kontak'
            ],
            [
                'key' => 'site_contact_email',
                'value' => 'info@umrohmanagement.com',
                'description' => 'Email kontak'
            ]
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
