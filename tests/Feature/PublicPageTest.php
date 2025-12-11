<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Paket;
use App\Models\Blog;
use App\Models\Gallery;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPageTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function visitors_can_view_homepage()
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertViewIs('public.welcome');
    }

    /** @test */
    public function homepage_displays_settings_correctly()
    {
        // Set some test settings
        Setting::set('site_name', 'Test Umroh Site');
        Setting::set('home_hero_title', 'Welcome to Test Site');
        Setting::set('site_primary_color', '#FF0000');

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Test Umroh Site');
        $response->assertSee('Welcome to Test Site');
    }

    /** @test */
    public function visitors_can_view_paket_page()
    {
        $activePaket = Paket::factory()->create([
            'status' => 'aktif',
        ]);

        $inactivePaket = Paket::factory()->create([
            'status' => 'nonaktif',
        ]);

        $response = $this->get(route('paket.index'));

        $response->assertStatus(200);
        $response->assertViewIs('public.paket.index');
        $response->assertSee($activePaket->nama_paket);
        $response->assertDontSee($inactivePaket->nama_paket);
    }

    /** @test */
    public function visitors_can_view_individual_paket()
    {
        $paket = Paket::factory()->create([
            'status' => 'aktif',
        ]);

        $response = $this->get(route('paket.show', $paket));

        $response->assertStatus(200);
        $response->assertViewIs('public.paket.show');
        $response->assertSee($paket->nama_paket);
    }

    /** @test */
    public function visitors_cannot_view_inactive_paket()
    {
        $paket = Paket::factory()->create([
            'status' => 'nonaktif',
        ]);

        $response = $this->get(route('paket.show', $paket));

        $response->assertStatus(404);
    }

    /** @test */
    public function visitors_can_view_gallery_page()
    {
        $publishedGallery = Gallery::factory()->create([
            'status' => 'published',
        ]);

        $draftGallery = Gallery::factory()->create([
            'status' => 'draft',
        ]);

        $response = $this->get(route('gallery.index'));

        $response->assertStatus(200);
        $response->assertViewIs('public.gallery.index');
        $response->assertSee($publishedGallery->judul);
        $response->assertDontSee($draftGallery->judul);
    }

    /** @test */
    public function visitors_can_view_blog_page()
    {
        $publishedBlog = Blog::factory()->create([
            'status' => 'published',
        ]);

        $draftBlog = Blog::factory()->create([
            'status' => 'draft',
        ]);

        $response = $this->get(route('blog.index'));

        $response->assertStatus(200);
        $response->assertViewIs('public.blog.index');
        $response->assertSee($publishedBlog->judul);
        $response->assertDontSee($draftBlog->judul);
    }

    /** @test */
    public function visitors_can_view_individual_blog_post()
    {
        $blog = Blog::factory()->create([
            'status' => 'published',
        ]);

        $response = $this->get(route('blog.show', $blog));

        $response->assertStatus(200);
        $response->assertViewIs('public.blog.show');
        $response->assertSee($blog->judul);
    }

    /** @test */
    public function visitors_cannot_view_draft_blog_post()
    {
        $blog = Blog::factory()->create([
            'status' => 'draft',
        ]);

        $response = $this->get(route('blog.show', $blog));

        $response->assertStatus(404);
    }

    /** @test */
    public function visitors_can_view_about_page()
    {
        $response = $this->get(route('about'));

        $response->assertStatus(200);
        $response->assertViewIs('public.about');
    }

    /** @test */
    public function visitors_can_view_contact_page()
    {
        $response = $this->get(route('contact'));

        $response->assertStatus(200);
        $response->assertViewIs('public.contact');
    }

    /** @test */
    public function visitors_can_access_jamaah_registration_form()
    {
        $paket = Paket::factory()->create([
            'status' => 'aktif',
        ]);

        $response = $this->get(route('jamaah.create'));

        $response->assertStatus(200);
        $response->assertViewIs('public.jamaah.create');
        $response->assertSee($paket->nama_paket);
    }
}