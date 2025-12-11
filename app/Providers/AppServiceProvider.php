<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Setting;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Share settings with all views
        View::composer('*', function ($view) {
            // Define commonly used settings
            $settingKeys = [
                'site_name',
                'site_description',
                'site_primary_color',
                'site_secondary_color',
                'site_accent_color',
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
                'site_contact_address',
                'site_contact_phone',
                'site_contact_email'
            ];

            $settings = Setting::getMultiple($settingKeys);
            
            $view->with('site_settings', $settings);
        });
    }
}
