<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create admin user
        $this->adminUser = User::factory()->admin()->create();
    }

    /** @test */
    public function admin_can_view_settings_page()
    {
        $response = $this->actingAs($this->adminUser)
                         ->get(route('admin.settings.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.settings.index');
    }

    /** @test */
    public function non_admin_cannot_view_settings_page()
    {
        $regularUser = User::factory()->create();

        $response = $this->actingAs($regularUser)
                         ->get(route('admin.settings.index'));

        $response->assertStatus(403);
    }

    /** @test */
    public function guest_cannot_view_settings_page()
    {
        $response = $this->get(route('admin.settings.index'));

        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function admin_can_update_settings()
    {
        $settingsData = [
            'home_hero_title' => 'Test Hero Title',
            'home_hero_subtitle' => 'Test Hero Subtitle',
            'home_featured_packages_title' => 'Test Packages Title',
            'home_featured_packages_subtitle' => 'Test Packages Subtitle',
            'home_stats_title' => 'Test Stats Title',
            'home_stats_subtitle' => 'Test Stats Subtitle',
            'home_jamaah_terlayani' => '1000',
            'home_tahun_pengalaman' => '5',
            'home_destinasi' => '10',
            'site_primary_color' => '#FF0000',
            'site_secondary_color' => '#00FF00',
            'site_accent_color' => '#0000FF',
            'site_name' => 'Test Site Name',
            'site_description' => 'Test Site Description',
            'site_contact_address' => 'Test Address',
            'site_contact_phone' => '123456789',
            'site_contact_email' => 'test@example.com',
        ];

        $response = $this->actingAs($this->adminUser)
                         ->post(route('admin.settings.update'), $settingsData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Check that settings were saved
        foreach ($settingsData as $key => $value) {
            $this->assertEquals($value, Setting::get($key));
        }
    }

    /** @test */
    public function settings_page_displays_current_settings()
    {
        // Set some test settings
        $testSettings = [
            'home_hero_title' => 'Current Hero Title',
            'site_name' => 'Current Site Name',
            'site_primary_color' => '#123456',
        ];

        foreach ($testSettings as $key => $value) {
            Setting::set($key, $value);
        }

        $response = $this->actingAs($this->adminUser)
                         ->get(route('admin.settings.index'));

        $response->assertStatus(200);
        
        // Check that current settings are displayed
        foreach ($testSettings as $key => $value) {
            $response->assertSee($value);
        }
    }

    /** @test */
    public function settings_require_valid_data()
    {
        $invalidData = [
            'site_primary_color' => 'invalid-color', // Should be hex color
            'site_contact_email' => 'invalid-email', // Should be valid email
        ];

        $response = $this->actingAs($this->adminUser)
                         ->post(route('admin.settings.update'), $invalidData);

        $response->assertSessionHasErrors(['site_primary_color', 'site_contact_email']);
    }
}