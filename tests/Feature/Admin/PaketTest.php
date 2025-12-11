<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Paket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PaketTest extends TestCase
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
    public function admin_can_view_paket_index_page()
    {
        $response = $this->actingAs($this->adminUser)
                         ->get(route('admin.paket.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.paket.index');
    }

    /** @test */
    public function admin_can_create_new_paket()
    {
        Storage::fake('public');

        $paketData = [
            'nama_paket' => 'Paket Umroh Premium',
            'deskripsi' => 'Paket umroh dengan fasilitas lengkap',
            'harga' => 35000000,
            'durasi' => 10,
            'fasilitas' => 'Hotel bintang 5, makan 3x sehari, transportasi',
            'jadwal_keberangkatan' => 'Setiap bulan',
            'status' => 'aktif',
        ];

        $response = $this->actingAs($this->adminUser)
                         ->post(route('admin.paket.store'), $paketData);

        $response->assertRedirect(route('admin.paket.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pakets', [
            'nama_paket' => 'Paket Umroh Premium',
            'harga' => 35000000,
        ]);
    }

    /** @test */
    public function admin_can_edit_existing_paket()
    {
        $paket = Paket::factory()->create();
        
        $updatedData = [
            'nama_paket' => 'Updated Paket Name',
            'deskripsi' => 'Updated description',
            'harga' => 40000000,
            'durasi' => 12,
            'fasilitas' => 'Updated facilities',
            'jadwal_keberangkatan' => 'Every month',
            'status' => 'aktif',
        ];

        $response = $this->actingAs($this->adminUser)
                         ->put(route('admin.paket.update', $paket), $updatedData);

        $response->assertRedirect(route('admin.paket.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pakets', [
            'id' => $paket->id,
            'nama_paket' => 'Updated Paket Name',
            'harga' => 40000000,
        ]);
    }

    /** @test */
    public function admin_can_delete_paket()
    {
        $paket = Paket::factory()->create();

        $response = $this->actingAs($this->adminUser)
                         ->delete(route('admin.paket.destroy', $paket));

        $response->assertRedirect(route('admin.paket.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('pakets', [
            'id' => $paket->id,
        ]);
    }

    /** @test */
    public function paket_requires_valid_data()
    {
        $invalidData = [
            'nama_paket' => '', // Required
            'harga' => 'invalid', // Should be numeric
            'durasi' => 'invalid', // Should be integer
        ];

        $response = $this->actingAs($this->adminUser)
                         ->post(route('admin.paket.store'), $invalidData);

        $response->assertSessionHasErrors(['nama_paket', 'harga', 'durasi']);
    }

    /** @test */
    public function non_admin_cannot_access_paket_routes()
    {
        $regularUser = User::factory()->create();

        $paket = Paket::factory()->create();

        // Test index
        $response = $this->actingAs($regularUser)
                         ->get(route('admin.paket.index'));
        $response->assertStatus(403);

        // Test create
        $response = $this->actingAs($regularUser)
                         ->get(route('admin.paket.create'));
        $response->assertStatus(403);

        // Test store
        $response = $this->actingAs($regularUser)
                         ->post(route('admin.paket.store'), []);
        $response->assertStatus(403);

        // Test edit
        $response = $this->actingAs($regularUser)
                         ->get(route('admin.paket.edit', $paket));
        $response->assertStatus(403);

        // Test update
        $response = $this->actingAs($regularUser)
                         ->put(route('admin.paket.update', $paket), []);
        $response->assertStatus(403);

        // Test destroy
        $response = $this->actingAs($regularUser)
                         ->delete(route('admin.paket.destroy', $paket));
        $response->assertStatus(403);
    }
}