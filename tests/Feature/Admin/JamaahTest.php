<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Jamaah;
use App\Models\Paket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JamaahTest extends TestCase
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
    public function admin_can_view_jamaah_index_page()
    {
        $response = $this->actingAs($this->adminUser)
                         ->get(route('admin.jamaah.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.jamaah.index');
    }

    /** @test */
    public function admin_can_approve_jamaah()
    {
        $jamaah = Jamaah::factory()->create([
            'status' => 'menunggu',
        ]);

        $response = $this->actingAs($this->adminUser)
                         ->patch(route('admin.jamaah.approve', $jamaah));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('jamaahs', [
            'id' => $jamaah->id,
            'status' => 'disetujui',
        ]);
    }

    /** @test */
    public function admin_can_reject_jamaah()
    {
        $jamaah = Jamaah::factory()->create([
            'status' => 'menunggu',
        ]);

        $response = $this->actingAs($this->adminUser)
                         ->patch(route('admin.jamaah.reject', $jamaah));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('jamaahs', [
            'id' => $jamaah->id,
            'status' => 'ditolak',
        ]);
    }

    /** @test */
    public function admin_can_delete_jamaah()
    {
        $jamaah = Jamaah::factory()->create();

        $response = $this->actingAs($this->adminUser)
                         ->delete(route('admin.jamaah.destroy', $jamaah));

        $response->assertRedirect(route('admin.jamaah.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('jamaahs', [
            'id' => $jamaah->id,
        ]);
    }

    /** @test */
    public function non_admin_cannot_access_jamaah_routes()
    {
        $regularUser = User::factory()->create();

        $jamaah = Jamaah::factory()->create();

        // Test index
        $response = $this->actingAs($regularUser)
                         ->get(route('admin.jamaah.index'));
        $response->assertStatus(403);

        // Test approve
        $response = $this->actingAs($regularUser)
                         ->patch(route('admin.jamaah.approve', $jamaah));
        $response->assertStatus(403);

        // Test reject
        $response = $this->actingAs($regularUser)
                         ->patch(route('admin.jamaah.reject', $jamaah));
        $response->assertStatus(403);

        // Test destroy
        $response = $this->actingAs($regularUser)
                         ->delete(route('admin.jamaah.destroy', $jamaah));
        $response->assertStatus(403);
    }

    /** @test */
    public function jamaah_can_register_through_public_form()
    {
        $paket = Paket::factory()->create([
            'status' => 'aktif',
        ]);

        $jamaahData = [
            'nama_lengkap' => 'Test Jamaah',
            'email' => 'jamaah@test.com',
            'no_telepon' => '081234567890',
            'alamat' => 'Test Address',
            'tanggal_lahir' => '1990-01-01',
            'jenis_kelamin' => 'laki-laki',
            'paket_id' => $paket->id,
            'catatan' => 'Test notes',
        ];

        $response = $this->post(route('jamaah.store'), $jamaahData);

        $response->assertRedirect(route('jamaah.success'));

        $this->assertDatabaseHas('jamaahs', [
            'nama_lengkap' => 'Test Jamaah',
            'email' => 'jamaah@test.com',
            'status' => 'menunggu',
        ]);
    }

    /** @test */
    public function jamaah_registration_requires_valid_data()
    {
        $invalidData = [
            'nama_lengkap' => '', // Required
            'email' => 'invalid-email', // Should be valid email
            'no_telepon' => '', // Required
            'paket_id' => 999, // Should exist
        ];

        $response = $this->post(route('jamaah.store'), $invalidData);

        $response->assertSessionHasErrors(['nama_lengkap', 'email', 'no_telepon', 'paket_id']);
    }
}