<?php

namespace Tests\Feature;

use App\Enums\RekrutmenJenis;
use App\Enums\RekrutmenStatus;
use App\Models\Perusahaan;
use App\Models\Rekrutmen;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RekrutmenTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_rekrutmen(): void
    {
        $this->get('/rekrutmen')->assertRedirect('/login');
    }

    public function test_admin_and_staff_can_view_all_rekrutmen(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();
        $rekrutmen = Rekrutmen::factory()->create();

        $this->actingAs($admin)->get('/rekrutmen')
            ->assertOk()
            ->assertSee($rekrutmen->judul_lowongan);

        $this->actingAs($staff)->get('/rekrutmen')
            ->assertOk()
            ->assertSee($rekrutmen->judul_lowongan);
    }

    public function test_industri_can_view_only_own_rekrutmen(): void
    {
        $perusahaanA = Perusahaan::factory()->create();
        $perusahaanB = Perusahaan::factory()->create();

        $userIndustriA = User::factory()->industri()->create(['perusahaan_id' => $perusahaanA->id]);

        $lokerA = Rekrutmen::factory()->create([
            'perusahaan_id' => $perusahaanA->id,
            'judul_lowongan' => 'Lowongan Khusus PT A',
        ]);
        $lokerB = Rekrutmen::factory()->create([
            'perusahaan_id' => $perusahaanB->id,
            'judul_lowongan' => 'Lowongan Khusus PT B',
        ]);

        $response = $this->actingAs($userIndustriA)->get('/rekrutmen');

        $response->assertOk();
        $response->assertSee('Lowongan Khusus PT A');
        $response->assertDontSee('Lowongan Khusus PT B');
    }

    public function test_admin_can_create_rekrutmen_for_any_perusahaan(): void
    {
        $admin = User::factory()->admin()->create();
        $perusahaan = Perusahaan::factory()->create();

        $payload = [
            'perusahaan_id' => $perusahaan->id,
            'judul_lowongan' => 'Staff IT Baru',
            'jenis_kerja' => RekrutmenJenis::Fulltime->value,
            'lokasi_kerja' => 'Kota Bogor',
            'kuota' => 2,
            'batas_pendaftaran' => now()->addMonth()->format('Y-m-d'),
            'status' => RekrutmenStatus::Open->value,
            'deskripsi_pekerjaan' => 'Mengelola jaringan sekolah dan server lab komputer.',
            'persyaratan' => 'Lulusan SMK jurusan TKJ / RPL.',
            'link_gform' => 'https://forms.gle/test-form',
        ];

        $response = $this->actingAs($admin)->post('/rekrutmen', $payload);

        $this->assertDatabaseHas('rekrutmen', [
            'judul_lowongan' => 'Staff IT Baru',
            'perusahaan_id' => $perusahaan->id,
            'lokasi_kerja' => 'Kota Bogor',
        ]);

        $rekrutmen = Rekrutmen::where('judul_lowongan', 'Staff IT Baru')->first();
        $response->assertRedirect(route('rekrutmen.show', $rekrutmen));
    }

    public function test_industri_can_create_rekrutmen_for_own_perusahaan(): void
    {
        $perusahaan = Perusahaan::factory()->create();
        $userIndustri = User::factory()->industri()->create(['perusahaan_id' => $perusahaan->id]);

        $payload = [
            'judul_lowongan' => 'Junior Web Developer',
            'jenis_kerja' => RekrutmenJenis::Magang->value,
            'lokasi_kerja' => 'Remote / WFH',
            'kuota' => 3,
            'batas_pendaftaran' => now()->addWeeks(3)->format('Y-m-d'),
            'status' => RekrutmenStatus::Open->value,
            'deskripsi_pekerjaan' => 'Membantu pengembangan aplikasi web berbasis Laravel.',
            'persyaratan' => 'Memahami HTML, CSS, PHP dasar, dan Git.',
        ];

        $response = $this->actingAs($userIndustri)->post('/rekrutmen', $payload);

        $this->assertDatabaseHas('rekrutmen', [
            'judul_lowongan' => 'Junior Web Developer',
            'perusahaan_id' => $perusahaan->id,
        ]);

        $rekrutmen = Rekrutmen::where('judul_lowongan', 'Junior Web Developer')->first();
        $response->assertRedirect(route('rekrutmen.show', $rekrutmen));
    }

    public function test_industri_cannot_view_or_edit_or_delete_other_company_rekrutmen(): void
    {
        $perusahaanA = Perusahaan::factory()->create();
        $perusahaanB = Perusahaan::factory()->create();

        $userIndustriA = User::factory()->industri()->create(['perusahaan_id' => $perusahaanA->id]);
        $lokerB = Rekrutmen::factory()->create(['perusahaan_id' => $perusahaanB->id]);

        $this->actingAs($userIndustriA)->get("/rekrutmen/{$lokerB->id}")->assertForbidden();
        $this->actingAs($userIndustriA)->get("/rekrutmen/{$lokerB->id}/edit")->assertForbidden();
        $this->actingAs($userIndustriA)->put("/rekrutmen/{$lokerB->id}", [
            'judul_lowongan' => 'Hacked',
        ])->assertForbidden();
        $this->actingAs($userIndustriA)->delete("/rekrutmen/{$lokerB->id}")->assertForbidden();
        $this->actingAs($userIndustriA)->patch("/rekrutmen/{$lokerB->id}/status", [
            'status' => RekrutmenStatus::Closed->value,
        ])->assertForbidden();
    }

    public function test_industri_can_edit_and_update_own_rekrutmen(): void
    {
        $perusahaan = Perusahaan::factory()->create();
        $userIndustri = User::factory()->industri()->create(['perusahaan_id' => $perusahaan->id]);
        $loker = Rekrutmen::factory()->create(['perusahaan_id' => $perusahaan->id, 'judul_lowongan' => 'Judul Lama']);

        $this->actingAs($userIndustri)->get("/rekrutmen/{$loker->id}/edit")->assertOk();

        $response = $this->actingAs($userIndustri)->put("/rekrutmen/{$loker->id}", [
            'judul_lowongan' => 'Judul Diperbarui',
            'jenis_kerja' => RekrutmenJenis::Fulltime->value,
            'lokasi_kerja' => 'Jakarta Barat',
            'kuota' => 5,
            'batas_pendaftaran' => now()->addMonth()->format('Y-m-d'),
            'status' => RekrutmenStatus::Open->value,
            'deskripsi_pekerjaan' => 'Deskripsi pekerjaan baru.',
            'persyaratan' => 'Persyaratan baru.',
        ]);

        $response->assertRedirect(route('rekrutmen.show', $loker));
        $this->assertDatabaseHas('rekrutmen', [
            'id' => $loker->id,
            'judul_lowongan' => 'Judul Diperbarui',
        ]);
    }

    public function test_industri_can_update_status_of_own_rekrutmen(): void
    {
        $perusahaan = Perusahaan::factory()->create();
        $userIndustri = User::factory()->industri()->create(['perusahaan_id' => $perusahaan->id]);
        $loker = Rekrutmen::factory()->create([
            'perusahaan_id' => $perusahaan->id,
            'status' => RekrutmenStatus::Open,
        ]);

        $response = $this->actingAs($userIndustri)->patch("/rekrutmen/{$loker->id}/status", [
            'status' => RekrutmenStatus::Closed->value,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('rekrutmen', [
            'id' => $loker->id,
            'status' => RekrutmenStatus::Closed->value,
        ]);
    }

    public function test_industri_can_delete_own_rekrutmen(): void
    {
        $perusahaan = Perusahaan::factory()->create();
        $userIndustri = User::factory()->industri()->create(['perusahaan_id' => $perusahaan->id]);
        $loker = Rekrutmen::factory()->create(['perusahaan_id' => $perusahaan->id]);

        $response = $this->actingAs($userIndustri)->delete("/rekrutmen/{$loker->id}");

        $response->assertRedirect(route('rekrutmen.index'));
        $this->assertDatabaseMissing('rekrutmen', [
            'id' => $loker->id,
        ]);
    }

    public function test_validation_errors_when_creating_rekrutmen(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post('/rekrutmen', []);

        $response->assertSessionHasErrors([
            'perusahaan_id',
            'judul_lowongan',
            'jenis_kerja',
            'lokasi_kerja',
            'batas_pendaftaran',
            'status',
            'deskripsi_pekerjaan',
            'persyaratan',
        ]);
    }
}
