<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Display the settings form.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Define all settings keys we want to manage
        $settingKeys = [
            'home_hero_title',
            'home_hero_subtitle',
            'home_hero_image',
            'home_featured_packages_title',
            'home_featured_packages_subtitle',
            'home_stats_title',
            'home_stats_subtitle',
            'home_jamaah_terlayani',
            'home_tahun_pengalaman',
            'home_destinasi',
            'site_primary_color',
            'site_secondary_color',
            'site_accent_color',
            'site_name',
            'site_description',
            'site_contact_address',
            'site_contact_phone',
            'site_contact_email'
        ];

        // Get current settings
        $settings = Setting::getMultiple($settingKeys);

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update the specified settings in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $validatedData = $request->validate([
            'home_hero_title' => 'required|string|max:255',
            'home_hero_subtitle' => 'required|string',
            'home_hero_image_url' => 'nullable|url',
            'home_featured_packages_title' => 'required|string|max:255',
            'home_featured_packages_subtitle' => 'required|string',
            'home_stats_title' => 'required|string|max:255',
            'home_stats_subtitle' => 'required|string',
            'home_jamaah_terlayani' => 'required|string|max:255',
            'home_tahun_pengalaman' => 'required|string|max:255',
            'home_destinasi' => 'required|string|max:255',
            'site_primary_color' => 'required|string|regex:/^#[a-fA-F0-9]{6}$/',
            'site_secondary_color' => 'required|string|regex:/^#[a-fA-F0-9]{6}$/',
            'site_accent_color' => 'required|string|regex:/^#[a-fA-F0-9]{6}$/',
            'site_name' => 'required|string|max:255',
            'site_description' => 'required|string',
            'site_contact_address' => 'required|string',
            'site_contact_phone' => 'required|string',
            'site_contact_email' => 'required|email',
        ]);

        // Update all settings
        foreach ($validatedData as $key => $value) {
            // Skip image URL field as it's handled separately
            if ($key === 'home_hero_image_url') {
                continue;
            }
            
            // Ensure value is not null
            $value = $value ?? '';
            Setting::set($key, $value);
        }

        // Handle image upload if file is provided
        if ($request->hasFile('home_hero_image')) {
            $image = $request->file('home_hero_image');
            $path = $image->store('hero', 'public');
            Setting::set('home_hero_image', Storage::url($path));
        } elseif ($request->filled('home_hero_image_url')) {
            // Use URL if provided and no file uploaded
            Setting::set('home_hero_image', $request->home_hero_image_url);
        }

        return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui.');
    }

    /**
     * Upload hero image.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function uploadHeroImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $path = $image->store('hero', 'public');
            
            return response()->json([
                'success' => true,
                'url' => Storage::url($path)
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Gagal mengupload gambar'
        ]);
    }
}
