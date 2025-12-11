<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Blog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class BlogTest extends TestCase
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
    public function admin_can_view_blog_index_page()
    {
        $response = $this->actingAs($this->adminUser)
                         ->get(route('admin.blog.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.blog.index');
    }

    /** @test */
    public function admin_can_create_new_blog_post()
    {
        Storage::fake('public');

        $blogData = [
            'judul' => 'Test Blog Post',
            'konten' => 'This is a test blog post content',
            'status' => 'published',
        ];

        $response = $this->actingAs($this->adminUser)
                         ->post(route('admin.blog.store'), $blogData);

        $response->assertRedirect(route('admin.blog.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('blogs', [
            'judul' => 'Test Blog Post',
            'status' => 'published',
        ]);
    }

    /** @test */
    public function admin_can_edit_existing_blog_post()
    {
        $blog = Blog::factory()->create();
        
        $updatedData = [
            'judul' => 'Updated Blog Title',
            'konten' => 'Updated blog content',
            'status' => 'published',
        ];

        $response = $this->actingAs($this->adminUser)
                         ->put(route('admin.blog.update', $blog), $updatedData);

        $response->assertRedirect(route('admin.blog.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('blogs', [
            'id' => $blog->id,
            'judul' => 'Updated Blog Title',
        ]);
    }

    /** @test */
    public function admin_can_delete_blog_post()
    {
        $blog = Blog::factory()->create();

        $response = $this->actingAs($this->adminUser)
                         ->delete(route('admin.blog.destroy', $blog));

        $response->assertRedirect(route('admin.blog.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('blogs', [
            'id' => $blog->id,
        ]);
    }

    /** @test */
    public function blog_post_requires_valid_data()
    {
        $invalidData = [
            'judul' => '', // Required
            'konten' => '', // Required
        ];

        $response = $this->actingAs($this->adminUser)
                         ->post(route('admin.blog.store'), $invalidData);

        $response->assertSessionHasErrors(['judul', 'konten']);
    }

    /** @test */
    public function users_can_view_published_blog_posts()
    {
        $publishedBlog = Blog::factory()->create([
            'status' => 'published',
        ]);

        $draftBlog = Blog::factory()->create([
            'status' => 'draft',
        ]);

        // Test blog index page
        $response = $this->get(route('blog.index'));
        $response->assertStatus(200);
        $response->assertSee($publishedBlog->judul);
        $response->assertDontSee($draftBlog->judul);

        // Test individual blog post
        $response = $this->get(route('blog.show', $publishedBlog));
        $response->assertStatus(200);
        $response->assertSee($publishedBlog->judul);

        // Draft blog should not be accessible
        $response = $this->get(route('blog.show', $draftBlog));
        $response->assertStatus(404);
    }

    /** @test */
    public function non_admin_cannot_access_blog_admin_routes()
    {
        $regularUser = User::factory()->create();

        $blog = Blog::factory()->create();

        // Test index
        $response = $this->actingAs($regularUser)
                         ->get(route('admin.blog.index'));
        $response->assertStatus(403);

        // Test create
        $response = $this->actingAs($regularUser)
                         ->get(route('admin.blog.create'));
        $response->assertStatus(403);

        // Test store
        $response = $this->actingAs($regularUser)
                         ->post(route('admin.blog.store'), []);
        $response->assertStatus(403);

        // Test edit
        $response = $this->actingAs($regularUser)
                         ->get(route('admin.blog.edit', $blog));
        $response->assertStatus(403);

        // Test update
        $response = $this->actingAs($regularUser)
                         ->put(route('admin.blog.update', $blog), []);
        $response->assertStatus(403);

        // Test destroy
        $response = $this->actingAs($regularUser)
                         ->delete(route('admin.blog.destroy', $blog));
        $response->assertStatus(403);
    }
}