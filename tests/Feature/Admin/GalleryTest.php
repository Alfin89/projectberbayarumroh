<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Gallery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class GalleryTest extends TestCase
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
    public function admin_can_view_gallery_index_page()
    {
        $response = $this->actingAs($this->adminUser)
                         ->get(route('admin.gallery.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.gallery.index');
    }

    /** @test */
    public function admin_can_upload_new_gallery_image()
    {
        Storage::fake('public');

        $image = UploadedFile::fake()->image('test-image.jpg');
        
        $galleryData = [
            'judul' => 'Test Gallery Image',
            'deskripsi' => 'Test gallery image description',
            'gambar' => $image,
        ];

        $response = $this->actingAs($this->adminUser)
                         ->post(route('admin.gallery.store'), $galleryData);

        $response->assertRedirect(route('admin.gallery.index'));
        $response->assertSessionHas('success');

        // Check that image was stored
        Storage::disk('public')->assertExists('gallery/' . $image->hashName());

        $this->assertDatabaseHas('galleries', [
            'judul' => 'Test Gallery Image',
        ]);
    }

    /** @test */
    public function admin_can_edit_existing_gallery_image()
    {
        Storage::fake('public');
        
        $gallery = Gallery::factory()->create();
        
        $updatedData = [
            'judul' => 'Updated Gallery Title',
            'deskripsi' => 'Updated gallery description',
        ];

        $response = $this->actingAs($this->adminUser)
                         ->put(route('admin.gallery.update', $gallery), $updatedData);

        $response->assertRedirect(route('admin.gallery.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('galleries', [
            'id' => $gallery->id,
            'judul' => 'Updated Gallery Title',
        ]);
    }

    /** @test */
    public function admin_can_delete_gallery_image()
    {
        Storage::fake('public');
        
        $gallery = Gallery::factory()->create();

        $response = $this->actingAs($this->adminUser)
                         ->delete(route('admin.gallery.destroy', $gallery));

        $response->assertRedirect(route('admin.gallery.index'));
        $response->assertSessionHas('success');

        // Check that image was deleted
        if ($gallery->gambar) {
            Storage::disk('public')->assertMissing($gallery->gambar);
        }

        $this->assertDatabaseMissing('galleries', [
            'id' => $gallery->id,
        ]);
    }

    /** @test */
    public function users_can_view_gallery_images()
    {
        $publishedGallery = Gallery::factory()->create([
            'status' => 'published',
        ]);

        $draftGallery = Gallery::factory()->create([
            'status' => 'draft',
        ]);

        // Test gallery index page
        $response = $this->get(route('gallery.index'));
        $response->assertStatus(200);
        $response->assertSee($publishedGallery->judul);
        $response->assertDontSee($draftGallery->judul);
    }

    /** @test */
    public function gallery_image_requires_valid_data()
    {
        $invalidData = [
            'judul' => '', // Required
        ];

        $response = $this->actingAs($this->adminUser)
                         ->post(route('admin.gallery.store'), $invalidData);

        $response->assertSessionHasErrors(['judul']);
    }

    /** @test */
    public function non_admin_cannot_access_gallery_admin_routes()
    {
        $regularUser = User::factory()->create();

        $gallery = Gallery::factory()->create();

        // Test index
        $response = $this->actingAs($regularUser)
                         ->get(route('admin.gallery.index'));
        $response->assertStatus(403);

        // Test create
        $response = $this->actingAs($regularUser)
                         ->get(route('admin.gallery.create'));
        $response->assertStatus(403);

        // Test store
        $response = $this->actingAs($regularUser)
                         ->post(route('admin.gallery.store'), []);
        $response->assertStatus(403);

        // Test edit
        $response = $this->actingAs($regularUser)
                         ->get(route('admin.gallery.edit', $gallery));
        $response->assertStatus(403);

        // Test update
        $response = $this->actingAs($regularUser)
                         ->put(route('admin.gallery.update', $gallery), []);
        $response->assertStatus(403);

        // Test destroy
        $response = $this->actingAs($regularUser)
                         ->delete(route('admin.gallery.destroy', $gallery));
        $response->assertStatus(403);
    }
}