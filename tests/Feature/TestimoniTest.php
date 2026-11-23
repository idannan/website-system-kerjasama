<?php

namespace Tests\Feature;

use App\Enums\TestimoniStatus;
use App\Models\Testimoni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TestimoniTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_can_view_testimoni_page(): void
    {
        $approved = Testimoni::factory()->create([
            'nama' => 'Budi Santoso',
            'isi' => 'Siswa sangat kompeten dan disiplin tinggi.',
            'status' => TestimoniStatus::Approved,
        ]);

        $pending = Testimoni::factory()->pending()->create([
            'nama' => 'Pending Reviewer',
            'isi' => 'Pesan ini masih menunggu moderasi.',
        ]);

        $rejected = Testimoni::factory()->rejected()->create([
            'nama' => 'Rejected Reviewer',
            'isi' => 'Pesan ini ditolak admin.',
        ]);

        $response = $this->get('/testimoni');

        $response->assertOk();
        $response->assertSee('Budi Santoso');
        $response->assertSee('Siswa sangat kompeten dan disiplin tinggi.');
        $response->assertDontSee('Pending Reviewer');
        $response->assertDontSee('Pesan ini masih menunggu moderasi.');
        $response->assertDontSee('Rejected Reviewer');
        $response->assertDontSee('Pesan ini ditolak admin.');
    }

    public function test_public_can_submit_testimoni_and_it_is_pending(): void
    {
        $payload = [
            'nama' => 'Ahmad Fauzi',
            'jabatan' => 'Branch Manager',
            'perusahaan' => 'PT Mitra Cipta Solusi',
            'kategori' => 'Prakerin',
            'bidang' => 'Teknik Komputer Jaringan',
            'rating' => 5,
            'isi' => 'Sangat puas dengan kinerja anak magang dari SMK Kosgoro.',
        ];

        $response = $this->post('/testimoni', $payload);

        $response->assertRedirect('/testimoni');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('testimoni', [
            'nama' => 'Ahmad Fauzi',
            'perusahaan' => 'PT Mitra Cipta Solusi',
            'status' => TestimoniStatus::Pending->value,
            'is_highlight' => false,
        ]);
    }

    public function test_validation_errors_when_submitting_testimoni(): void
    {
        $response = $this->post('/testimoni', [
            'nama' => '',
            'isi' => 'pendek', // min 10
        ]);

        $response->assertSessionHasErrors(['nama', 'jabatan', 'perusahaan', 'kategori', 'rating', 'isi']);
    }

    public function test_guest_is_redirected_from_admin_testimoni(): void
    {
        $this->get('/kelola-testimoni')->assertRedirect('/login');
    }

    public function test_industri_is_forbidden_from_admin_testimoni(): void
    {
        $industri = User::factory()->industri()->create();

        $this->actingAs($industri)->get('/kelola-testimoni')->assertForbidden();
    }

    public function test_admin_and_staff_can_view_admin_testimoni(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();
        $testimoni = Testimoni::factory()->create();

        $this->actingAs($admin)->get('/kelola-testimoni')
            ->assertOk()
            ->assertSee($testimoni->nama);

        $this->actingAs($staff)->get('/kelola-testimoni')
            ->assertOk()
            ->assertSee($testimoni->nama);
    }

    public function test_admin_can_approve_testimoni(): void
    {
        $admin = User::factory()->admin()->create();
        $testimoni = Testimoni::factory()->pending()->create();

        $response = $this->actingAs($admin)->patch("/kelola-testimoni/{$testimoni->id}/approve");

        $response->assertRedirect();
        $this->assertDatabaseHas('testimoni', [
            'id' => $testimoni->id,
            'status' => TestimoniStatus::Approved->value,
        ]);
    }

    public function test_admin_can_reject_testimoni(): void
    {
        $admin = User::factory()->admin()->create();
        $testimoni = Testimoni::factory()->create(['status' => TestimoniStatus::Approved]);

        $response = $this->actingAs($admin)->patch("/kelola-testimoni/{$testimoni->id}/reject");

        $response->assertRedirect();
        $this->assertDatabaseHas('testimoni', [
            'id' => $testimoni->id,
            'status' => TestimoniStatus::Rejected->value,
            'is_highlight' => false,
        ]);
    }

    public function test_admin_can_highlight_testimoni(): void
    {
        $admin = User::factory()->admin()->create();
        $t1 = Testimoni::factory()->create(['is_highlight' => true]);
        $t2 = Testimoni::factory()->create(['is_highlight' => false]);

        $response = $this->actingAs($admin)->patch("/kelola-testimoni/{$t2->id}/highlight");

        $response->assertRedirect();
        $this->assertTrue($t2->fresh()->is_highlight);
        $this->assertFalse($t1->fresh()->is_highlight);
    }

    public function test_admin_can_delete_testimoni(): void
    {
        $admin = User::factory()->admin()->create();
        $testimoni = Testimoni::factory()->create();

        $response = $this->actingAs($admin)->delete("/kelola-testimoni/{$testimoni->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('testimoni', [
            'id' => $testimoni->id,
        ]);
    }
}
