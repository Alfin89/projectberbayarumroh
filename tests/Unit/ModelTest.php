<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Paket;
use App\Models\Jamaah;
use App\Models\Blog;
use App\Models\Gallery;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_model_works_correctly()
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 'admin',
        ]);

        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals('Test User', $user->name);
        $this->assertEquals('test@example.com', $user->email);
        $this->assertEquals('admin', $user->role);
    }

    /** @test */
    public function paket_model_works_correctly()
    {
        $paket = Paket::factory()->create([
            'nama_paket' => 'Paket Umroh Premium',
            'jenis_paket' => 'umroh',
            'harga' => 35000000,
            'status' => 'aktif',
        ]);

        $this->assertInstanceOf(Paket::class, $paket);
        $this->assertEquals('Paket Umroh Premium', $paket->nama_paket);
        $this->assertEquals(35000000, $paket->harga);
        $this->assertEquals('aktif', $paket->status);
    }

    /** @test */
    public function jamaah_model_works_correctly()
    {
        $jamaah = Jamaah::factory()->create([
            'nama_lengkap' => 'Test Jamaah',
            'email' => 'jamaah@test.com',
            'status' => 'menunggu',
        ]);

        $this->assertInstanceOf(Jamaah::class, $jamaah);
        $this->assertEquals('Test Jamaah', $jamaah->nama_lengkap);
        $this->assertEquals('jamaah@test.com', $jamaah->email);
        $this->assertEquals('menunggu', $jamaah->status);
    }

    /** @test */
    public function blog_model_works_correctly()
    {
        $blog = Blog::factory()->create([
            'judul' => 'Test Blog Post',
            'status' => 'published',
        ]);

        $this->assertInstanceOf(Blog::class, $blog);
        $this->assertEquals('Test Blog Post', $blog->judul);
        $this->assertEquals('published', $blog->status);
    }

    /** @test */
    public function gallery_model_works_correctly()
    {
        $gallery = Gallery::factory()->create([
            'judul' => 'Test Gallery Image',
            'status' => 'published',
        ]);

        $this->assertInstanceOf(Gallery::class, $gallery);
        $this->assertEquals('Test Gallery Image', $gallery->judul);
        $this->assertEquals('published', $gallery->status);
    }

    /** @test */
    public function setting_model_works_correctly()
    {
        // Test setting creation
        Setting::set('test_key', 'test_value');
        
        // Test setting retrieval
        $this->assertEquals('test_value', Setting::get('test_key'));
        
        // Test default value
        $this->assertEquals('default', Setting::get('nonexistent_key', 'default'));
        
        // Test update or create
        Setting::set('test_key', 'updated_value');
        $this->assertEquals('updated_value', Setting::get('test_key'));
        
        // Test getMultiple
        $keys = ['test_key', 'another_key'];
        $values = Setting::getMultiple($keys);
        $this->assertArrayHasKey('test_key', $values);
        $this->assertArrayHasKey('another_key', $values);
        $this->assertEquals('updated_value', $values['test_key']);
        $this->assertEquals('', $values['another_key']); // Should be empty string for missing key
    }
}