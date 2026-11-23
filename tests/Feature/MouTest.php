<?php

namespace Tests\Feature;

use App\Models\Mou;
use App\Models\Perusahaan;
use App\Models\ProgramKerjasama;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MouTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_mou(): void
    {
        $this->get('/mou')->assertRedirect('/login');
    }

    public function test_admin_and_staff_can_access_mou_index(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();

        $this->actingAs($admin)->get('/mou')->assertOk();
        $this->actingAs($staff)->get('/mou')->assertOk();
    }

    public function test_industri_can_access_mou_index_and_sees_only_own_mou(): void
    {
        $perusahaanA = Perusahaan::factory()->create();
        $perusahaanB = Perusahaan::factory()->create();

        $userIndustriA = User::factory()->industri()->create(['perusahaan_id' => $perusahaanA->id]);

        $mouA = Mou::factory()->create(['perusahaan_id' => $perusahaanA->id, 'judul' => 'Kerjasama PT A']);
        $mouB = Mou::factory()->create(['perusahaan_id' => $perusahaanB->id, 'judul' => 'Kerjasama PT B']);

        $response = $this->actingAs($userIndustriA)->get('/mou');

        $response->assertOk();
        $response->assertSee('Kerjasama PT A');
        $response->assertDontSee('Kerjasama PT B');
    }

    public function test_industri_can_view_own_mou_detail_but_forbidden_for_other_mou(): void
    {
        $perusahaanA = Perusahaan::factory()->create();
        $perusahaanB = Perusahaan::factory()->create();

        $userIndustriA = User::factory()->industri()->create(['perusahaan_id' => $perusahaanA->id]);

        $mouA = Mou::factory()->create(['perusahaan_id' => $perusahaanA->id]);
        $mouB = Mou::factory()->create(['perusahaan_id' => $perusahaanB->id]);

        $this->actingAs($userIndustriA)->get("/mou/{$mouA->id}")->assertOk();
        $this->actingAs($userIndustriA)->get("/mou/{$mouB->id}")->assertForbidden();
    }

    public function test_industri_cannot_create_or_mutate_mou(): void
    {
        $perusahaan = Perusahaan::factory()->create();
        $userIndustri = User::factory()->industri()->create(['perusahaan_id' => $perusahaan->id]);
        $mou = Mou::factory()->create(['perusahaan_id' => $perusahaan->id]);

        $this->actingAs($userIndustri)->get('/mou/create')->assertForbidden();
        $this->actingAs($userIndustri)->post('/mou', [])->assertForbidden();
        $this->actingAs($userIndustri)->get("/mou/{$mou->id}/edit")->assertForbidden();
        $this->actingAs($userIndustri)->put("/mou/{$mou->id}", [])->assertForbidden();
        $this->actingAs($userIndustri)->delete("/mou/{$mou->id}")->assertForbidden();
        $this->actingAs($userIndustri)->patch("/mou/{$mou->id}/status", [])->assertForbidden();
    }

    public function test_industri_cannot_mutate_programs(): void
    {
        $perusahaan = Perusahaan::factory()->create();
        $userIndustri = User::factory()->industri()->create(['perusahaan_id' => $perusahaan->id]);
        $mou = Mou::factory()->create(['perusahaan_id' => $perusahaan->id]);
        $program = ProgramKerjasama::factory()->create(['mou_id' => $mou->id]);

        $this->actingAs($userIndustri)->get("/mou/{$mou->id}/program/create")->assertForbidden();
        $this->actingAs($userIndustri)->post("/mou/{$mou->id}/program", [])->assertForbidden();
        $this->actingAs($userIndustri)->get("/program/{$program->id}/edit")->assertForbidden();
        $this->actingAs($userIndustri)->put("/program/{$program->id}", [])->assertForbidden();
        $this->actingAs($userIndustri)->delete("/program/{$program->id}")->assertForbidden();
    }
}
